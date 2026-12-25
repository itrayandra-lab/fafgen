<?php

namespace App\Services\Shipping;

use App\Models\Ecommerce\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Lacak paket otomatis lewat RajaOngkir by Komerce (POST /track/waybill, kunci API yang sama dengan ongkir).
 * Hasilnya dipakai untuk menampilkan perjalanan paket ke pelanggan dan admin, serta menandai pesanan
 * "Selesai" otomatis begitu paket diterima, jadi tidak ada yang perlu dicatat manual.
 */
class ShipmentTracker
{
    private const TTL_MOVING = 600;          // 10 menit selagi dalam perjalanan
    private const TTL_DELIVERED = 86400;     // paket sudah sampai: tidak perlu dicek ulang
    private const TTL_STALE = 604800;        // salinan lama bila API sedang gagal

    public static function supports(?string $courier): bool
    {
        return in_array(strtolower(trim((string) $courier)), config('rajaongkir.supported_couriers', []), true);
    }

    /**
     * @return array{ok:bool,delivered:bool,status:string,receiver:?string,events:array<int,array<string,string>>,message:?string,checked_at:?string}
     */
    public function track(Order $order, bool $fresh = false): array
    {
        $awb = trim((string) $order->shipping_awb);
        $courier = strtolower(trim((string) $order->shipping_courier));

        if ($awb === '') {
            return $this->empty('Resi belum dibuat. Biasanya muncul setelah paket diserahkan ke kurir.');
        }
        if (!self::supports($courier)) {
            return $this->empty('Pelacakan otomatis belum tersedia untuk kurir ini. Gunakan tombol cek di situs kurir.');
        }

        $key = "track:{$order->id}:{$awb}";
        if (!$fresh && ($cached = Cache::get($key))) {
            return $cached;
        }

        try {
            $result = $this->guardAgainstWrongAwb($order, $this->fetch($awb, $courier, (string) $order->phone));
            Cache::put($key, $result, $result['delivered'] ? self::TTL_DELIVERED : self::TTL_MOVING);
            Cache::put("{$key}:stale", $result, self::TTL_STALE);

            return $result;
        } catch (\Throwable $e) {
            Log::warning('Lacak resi gagal', ['order' => $order->order_number, 'error' => $e->getMessage()]);

            return Cache::get("{$key}:stale")
                ?? $this->empty('Info perjalanan belum bisa ditampilkan sekarang. Coba lagi sebentar, atau cek lewat tombol di bawah.');
        }
    }

    private function fetch(string $awb, string $courier, string $phone): array
    {
        $digits = preg_replace('/\D+/', '', $phone);
        $last5 = $digits !== '' ? substr($digits, -5) : '';

        $response = Http::withHeaders(['key' => (string) config('rajaongkir.api_key')])
            ->acceptJson()
            ->timeout(8)
            ->asForm()
            ->post(rtrim(config('rajaongkir.base_url'), '/') . '/track/waybill?' . http_build_query(['awb' => $awb, 'courier' => $courier]), array_filter([
                'last_phone_number' => $last5,
            ]));

        if ($response->status() === 404) {
            return $this->invalid();
        }
        if (!$response->successful()) {
            throw new \RuntimeException('HTTP ' . $response->status());
        }

        $data = $response->json('data');
        if (!is_array($data)) {
            return $this->invalid();
        }

        $events = collect($data['manifest'] ?? [])
            ->map(fn ($m) => [
                'date'        => (string) ($m['manifest_date'] ?? ''),
                'time'        => (string) ($m['manifest_time'] ?? ''),
                'description' => trim(str_replace('_', ' ', (string) ($m['manifest_description'] ?? ''))),
                'city'        => trim(explode(' - ', str_replace('_', ' ', (string) ($m['city_name'] ?? '')))[0]),   // "BALARAJA - INFINITY BIZPARK" menjadi "BALARAJA"
            ])
            ->filter(fn ($e) => $e['description'] !== '')
            ->sortByDesc(fn ($e) => $e['date'] . ' ' . $e['time'])
            ->values()
            ->all();

        $raw = strtoupper((string) ($data['delivery_status']['status'] ?? $data['summary']['status'] ?? ''));
        $delivered = (bool) ($data['delivered'] ?? false) || str_contains($raw, 'DELIVERED') || str_contains($raw, 'TERKIRIM');

        return [
            'ok'         => true,
            'delivered'  => $delivered,
            'status'     => $this->humanStatus($raw, $delivered, $events),
            'receiver'   => ($data['delivery_status']['pod_receiver'] ?? null) ?: null,
            'events'     => $events,
            'message'    => null,
            'checked_at' => now()->toIso8601String(),
        ];
    }

    private function humanStatus(string $raw, bool $delivered, array $events): string
    {
        if ($delivered) {
            return 'Paket sudah diterima';
        }
        if (str_contains($raw, 'RETURN') || str_contains($raw, 'RETUR')) {
            return 'Paket dikembalikan ke pengirim';
        }
        if ($events === []) {
            return 'Menunggu diambil kurir';
        }

        return 'Sedang dalam perjalanan';
    }

    private function invalid(): array
    {
        return ['invalid' => true] + $this->empty('Nomor resi belum dikenali kurir. Periksa lagi nomornya dan pilihan kurirnya. Kalau paket baru diserahkan ke kurir, bisa butuh beberapa jam.');
    }

    /**
     * Perjalanan paket yang dimulai sebelum pesanan ini dibuat pasti milik paket lain (resi salah ketik).
     * Tidak ditampilkan dan tidak dipakai menandai pesanan selesai.
     */
    private function guardAgainstWrongAwb(Order $order, array $result): array
    {
        if (!$result['ok'] || $result['events'] === [] || !$order->created_at) {
            return $result;
        }
        $oldest = collect($result['events'])->map(function ($e) {
            try {
                return \Illuminate\Support\Carbon::parse($e['date'] . ' ' . $e['time']);
            } catch (\Throwable) {
                return null;
            }
        })->filter()->min();

        if ($oldest && $oldest->lt($order->created_at->copy()->subDay())) {
            return ['invalid' => true, 'suspect' => true] + $this->empty('Perjalanan paket ini dimulai sebelum pesanan dibuat, jadi nomor resinya kemungkinan salah. Periksa lagi nomor resinya.');
        }

        return $result;
    }

    private function empty(string $message): array
    {
        return ['ok' => false, 'delivered' => false, 'status' => '', 'receiver' => null, 'events' => [], 'message' => $message, 'checked_at' => null];
    }

    /** Pesanan dikirim yang sudah sampai ditandai Selesai otomatis. */
    public function syncOrder(Order $order, bool $fresh = false): array
    {
        $result = $this->track($order, $fresh);

        if ($result['ok'] && $result['delivered'] && $order->status === 'shipped') {
            $order->update(['status' => 'delivered', 'delivered_at' => now()]);
        }

        return $result;
    }
}
