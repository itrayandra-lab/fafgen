<?php

namespace App\Services;

use App\Models\Ecommerce\Cart;
use App\Models\ShippingMethod;
use App\Models\SiteIdentity;
use App\Services\Shipping\KomerceDestinationMatcher;
use App\Services\Shipping\ShippingException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * RajaOngkirService — integrasi RajaOngkir by Komerce.
 *
 * Alur ongkir:
 *  1. Dropdown provinsi -> kelurahan memakai database lokal (tidak memakai kuota API).
 *  2. Kelurahan lokal dipetakan SEKALI ke ID tujuan Komerce (pencarian + pencocokan nama/kode pos),
 *     lalu disimpan permanen di tabel komerce_destinations.
 *  3. Tarif dihitung lewat POST /calculate/domestic-cost dengan ID Komerce (asal & tujuan), semua kurir aktif
 *     dalam satu panggilan, di-cache 30 menit.
 *  4. Checkout menghitung ulang di server (verifyQuote/verifyRate); angka dari browser tidak dipercaya.
 *
 * Tidak ada tarif karangan: bila API gagal dan tidak ada salinan lama, pembeli diberi tahu ongkir belum tersedia.
 * Batas gratis Komerce: 100 request/hari.
 */
class RajaOngkirService
{
    /** Layanan non-retail (trucking, kargo, motor kurir, dll.) yang tidak ditawarkan ke pembeli. */
    private const NON_RETAIL_SERVICES = [
        '/^JTR/i',          // JNE Trucking (JTR, JTR<130, JTR>130)
        '/^TRC\b/i',        // TIKI Trucking
        '/^CARGO\b/i',
        '/^T\d+\b/i',       // T60, T25, T15 (kurir motor)
        '/^SPAREPART\b/i',
        '/^FRAGILE\b/i',
        '/HAND\s*CARRY/i',
        '/^ECONOMI/i',
        '/^PARCEL/i',
    ];

    public function __construct(private KomerceDestinationMatcher $matcher)
    {
    }

    // ─────────────────────────────────────────────────────────────────
    // DROPDOWN ALAMAT — database lokal (hemat kuota, selalu tersedia)
    // ─────────────────────────────────────────────────────────────────
    public function getProvinces(): array
    {
        return Cache::remember('komerce_provinces_v2', 86400, function () {
            return DB::table('indonesia_provinces')
                ->select('id', 'code', 'name')
                ->orderBy('name')
                ->get()
                ->map(fn ($p) => [
                    'province_id' => (string) $p->code,
                    'id' => (string) $p->code,
                    'province' => $p->name,
                ])
                ->toArray();
        });
    }

    public function getCities(?string $provinceCode = null): array
    {
        if (!$provinceCode) {
            return [];
        }

        return Cache::remember('komerce_cities_v2_' . $provinceCode, 86400, function () use ($provinceCode) {
            return DB::table('indonesia_cities')
                ->where('province_code', $provinceCode)
                ->select('id', 'code as city_id', 'name as city_name', 'province_code')
                ->orderBy('name')
                ->get()
                ->map(function ($c) {
                    $c->type = '';

                    return (array) $c;
                })
                ->toArray();
        });
    }

    public function getDistricts(string $cityCode): array
    {
        if ($cityCode === '') {
            return [];
        }

        return Cache::remember('komerce_districts_v2_' . $cityCode, 86400, function () use ($cityCode) {
            return DB::table('indonesia_districts')
                ->where('city_code', $cityCode)
                ->select('id', 'code', 'name')
                ->orderBy('name')
                ->get()
                ->map(fn ($d) => [
                    'district_id' => (string) $d->code,
                    'district_name' => $d->name,
                    'zip_code' => '',
                    '_local_id' => (string) $d->id,
                ])
                ->toArray();
        });
    }

    public function getVillages(string $districtCode): array
    {
        if ($districtCode === '') {
            return [];
        }

        return Cache::remember('komerce_villages_v2_' . $districtCode, 86400, function () use ($districtCode) {
            return DB::table('indonesia_villages')
                ->where('district_code', $districtCode)
                ->select('id', 'code', 'name', 'meta', 'district_code')
                ->orderBy('name')
                ->get()
                ->map(function ($v) {
                    $meta = json_decode($v->meta, true);

                    return [
                        'id' => (string) $v->id,
                        'name' => $v->name,
                        'code' => (string) $v->code,
                        'postal_code' => $meta['pos'] ?? '',
                        'district_code' => (string) ($v->district_code ?? ''),
                    ];
                })
                ->toArray();
        });
    }

    // ─────────────────────────────────────────────────────────────────
    // ASAL & TUJUAN
    // ─────────────────────────────────────────────────────────────────

    /** ID tujuan Komerce gudang asal. Tidak ada tebakan: bila belum diatur, ongkir dinyatakan belum tersedia. */
    public function originId(): int
    {
        $id = SiteIdentity::getDefault()?->komerce_destination_id ?: config('rajaongkir.origin_destination_id');

        if (!$id) {
            throw ShippingException::unavailable('Lokasi gudang asal belum diatur, ongkir belum dapat dihitung.');
        }

        return (int) $id;
    }

    /**
     * Nama wilayah tujuan dari database lokal (dipercaya), berdasarkan pilihan dropdown.
     *
     * @param string|null $villageId   ID lokal kelurahan (nilai dropdown), opsional
     * @param string|null $districtCode kode kecamatan, dipakai bila kelurahan tidak dipilih
     * @return array{village_code: ?string, village: ?string, district_code: string, district: string, city: ?string, province: ?string, zip: ?string}
     */
    public function destinationFromLocal(?string $villageId, ?string $districtCode): array
    {
        $village = null;
        if ($villageId !== null && ctype_digit($villageId)) {
            $village = DB::table('indonesia_villages')->where('id', $villageId)->first();
        }

        $districtCode = $village->district_code ?? $districtCode;
        $district = $districtCode ? DB::table('indonesia_districts')->where('code', $districtCode)->first() : null;

        if (!$district) {
            throw ShippingException::invalid('Pilih provinsi, kota, dan kecamatan tujuan dulu, lalu pilih kurir.');
        }

        $city = DB::table('indonesia_cities')->where('code', $district->city_code)->first();
        $province = $city ? DB::table('indonesia_provinces')->where('code', $city->province_code)->first() : null;
        $meta = $village ? (json_decode($village->meta, true) ?: []) : [];

        return [
            'village_code' => $village->code ?? null,
            'village' => $village->name ?? null,
            'district_code' => (string) $district->code,
            'district' => $district->name,
            'city' => $city->name ?? null,
            'province' => $province->name ?? null,
            'zip' => $meta['pos'] ?? null,
        ];
    }

    /**
     * ID tujuan Komerce untuk sebuah wilayah lokal. Dicari sekali, lalu disimpan di komerce_destinations.
     */
    public function resolveDestinationId(array $loc): int
    {
        $key = $loc['village_code'] ?? ('D' . ($loc['district_code'] ?? ''));

        $saved = DB::table('komerce_destinations')->where('village_code', $key)->first();
        if ($saved) {
            return (int) $saved->komerce_id;
        }

        $keyword = $loc['village'] ?: $loc['district'];
        $best = $this->matcher->pickBest($this->search($keyword), [
            'village' => $loc['village'] ?? null,
            'district' => $loc['district'] ?? null,
            'city' => $loc['city'] ?? null,
            'province' => $loc['province'] ?? null,
            'zip' => $loc['zip'] ?? null,
        ]);

        // Cadangan: cari lewat kode pos bila nama tidak membuahkan hasil yang cocok.
        if (!$best && !empty($loc['zip'])) {
            $best = $this->matcher->pickBest($this->search($loc['zip']), [
                'village' => $loc['village'] ?? null,
                'district' => $loc['district'] ?? null,
                'city' => $loc['city'] ?? null,
                'province' => $loc['province'] ?? null,
                'zip' => $loc['zip'],
            ]);
        }

        if (!$best) {
            Log::warning('Komerce: tujuan tidak cocok', ['target' => $loc]);
            throw ShippingException::invalid('Alamat tujuan belum dikenali oleh layanan ongkir. Coba pilih kelurahan atau periksa kode pos.');
        }

        DB::table('komerce_destinations')->updateOrInsert(
            ['village_code' => $key],
            ['komerce_id' => $best['id'], 'label' => $best['label'] ?? null, 'created_at' => now(), 'updated_at' => now()]
        );

        return (int) $best['id'];
    }

    /** Pencarian tujuan Komerce. Melempar ShippingException bila API gagal (hasil gagal tidak pernah di-cache). */
    public function search(string $keyword, int $limit = 30): array
    {
        $response = $this->send(fn (PendingRequest $http) => $http->get('/destination/domestic-destination', [
            'search' => $keyword,
            'limit' => $limit,
            'offset' => 0,
        ]), 'pencarian tujuan');

        return $response->json('data') ?: [];
    }

    // ─────────────────────────────────────────────────────────────────
    // TARIF
    // ─────────────────────────────────────────────────────────────────

    /**
     * Semua layanan retail untuk satu tujuan & berat, dari kurir yang diminta (default: kurir aktif).
     * Sekali panggilan API untuk semua kurir; hasil di-cache. Bila API gagal, salinan lama dipakai kalau ada.
     *
     * @return array<int, array{code: string, name: string, service: string, description: string, cost: int, etd: ?string}>
     */
    public function rates(int $destinationId, int $weight, ?array $couriers = null): array
    {
        $couriers = $couriers ?? $this->activeCouriers();
        if (!$couriers) {
            throw ShippingException::unavailable('Pengiriman sedang ditutup sementara. Silakan hubungi kami lewat halaman Kontak.');
        }
        sort($couriers);

        $origin = $this->originId();
        $weight = max(1, $weight);
        $key = 'komerce_rates_' . sha1(implode('|', [$origin, $destinationId, $weight, implode(',', $couriers)]));

        if (($fresh = Cache::get($key)) !== null) {
            return $fresh;
        }

        try {
            $response = $this->send(fn (PendingRequest $http) => $http->asForm()->post('/calculate/domestic-cost', [
                'origin' => $origin,
                'destination' => $destinationId,
                'weight' => $weight,
                'courier' => implode(':', $couriers),
            ]), 'hitung ongkir');

            $rates = $this->normalizeRates($response->json('data') ?: []);
            if (!$rates) {
                throw ShippingException::unavailable('Belum ada layanan pengiriman ke alamat ini. Coba pilih kurir lain, atau periksa lagi kelurahan dan kode posnya.');
            }
        } catch (ShippingException $e) {
            $stale = Cache::get($key . ':stale');
            if ($stale !== null) {
                Log::warning('Komerce: API gagal, memakai tarif lama', ['reason' => $e->getMessage()]);

                return $stale;
            }

            throw $e;
        }

        Cache::put($key, $rates, config('rajaongkir.rate_ttl'));
        Cache::put($key . ':stale', $rates, config('rajaongkir.stale_ttl'));

        return $rates;
    }

    /**
     * Layanan satu kurir untuk tujuan (format yang dipakai halaman checkout).
     */
    public function quote(array $loc, int $weight, string $courier): array
    {
        $courier = strtolower($courier);
        $active = $this->activeCouriers();
        if (!in_array($courier, $active, true)) {
            throw ShippingException::invalid('Kurir ini belum bisa dipakai untuk alamatmu. Coba pilih kurir lain.');
        }

        $destinationId = $this->resolveDestinationId($loc);
        $services = array_values(array_filter(
            $this->onlyEnabled($this->rates($destinationId, $weight, $active)),
            fn ($r) => $r['code'] === $courier
        ));
        usort($services, fn ($a, $b) => $a['cost'] <=> $b['cost']);

        if (!$services) {
            return [];
        }

        return [[
            'code' => $courier,
            'name' => $services[0]['name'],
            'destination_id' => $destinationId,
            'costs' => array_map(fn ($s) => [
                'service' => $s['service'],
                'description' => $s['description'],
                'cost' => [['value' => $s['cost'], 'etd' => $s['etd'], 'note' => '']],
            ], $services),
        ]];
    }

    /** Hitung ulang di server untuk pilihan pembeli. Lihat verifyRate(). */
    public function verifyQuote(array $loc, int $weight, string $courier, string $service, int $claimedCost): array
    {
        return $this->verifyRate($this->resolveDestinationId($loc), $weight, $courier, $service, $claimedCost);
    }

    /**
     * Pastikan kurir + layanan + ongkir yang dipilih sama dengan tarif Komerce saat ini.
     *
     * @return array{destination_id: int, courier: string, service: string, cost: int, etd: ?string}
     */
    public function verifyRate(int $destinationId, int $weight, string $courier, string $service, int $claimedCost): array
    {
        $courier = strtolower($courier);
        $active = $this->activeCouriers();
        if (!in_array($courier, $active, true)) {
            throw ShippingException::invalid('Kurir ini belum bisa dipakai untuk alamatmu. Coba pilih kurir lain.');
        }

        foreach ($this->onlyEnabled($this->rates($destinationId, $weight, $active)) as $rate) {
            if ($rate['code'] === $courier && strcasecmp($rate['service'], $service) === 0) {
                if ($rate['cost'] !== $claimedCost) {
                    throw ShippingException::changed(
                        'Ongkir berubah menjadi Rp ' . number_format($rate['cost'], 0, ',', '.') . '. Silakan pilih ulang layanan pengiriman.'
                    );
                }

                return [
                    'destination_id' => $destinationId,
                    'courier' => strtoupper($courier),
                    'service' => $rate['service'],
                    'cost' => $rate['cost'],
                    'etd' => $rate['etd'],
                ];
            }
        }

        throw ShippingException::invalid('Layanan pengiriman tidak tersedia untuk tujuan ini.');
    }

    /** Berat (gram) item keranjang yang dipilih untuk checkout, dihitung di server. */
    public function selectedCartWeight(int $userId): int
    {
        $cart = Cart::where('user_id', $userId)->with('items.product')->first();
        if (!$cart) {
            return 0;
        }

        return (int) $cart->items
            ->where('is_selected', true)
            ->sum(fn ($item) => ($item->product->weight ?? 200) * $item->quantity);
    }

    /** Kode kurir yang diaktifkan admin dan dikenal Komerce. */
    public function activeCouriers(): array
    {
        $codes = array_map('strtolower', ShippingMethod::activeCourierCodes());

        return array_values(array_intersect($codes, config('rajaongkir.supported_couriers', [])));
    }

    // ─────────────────────────────────────────────────────────────────
    // INTERNAL
    // ─────────────────────────────────────────────────────────────────

    private function client(): PendingRequest
    {
        $apiKey = config('rajaongkir.api_key');
        if (!$apiKey) {
            throw ShippingException::unavailable('Ongkos kirim belum bisa dihitung sekarang. Coba lagi sebentar lagi, atau hubungi kami lewat halaman Kontak.');
        }

        return Http::baseUrl(rtrim(config('rajaongkir.base_url'), '/'))
            ->withHeaders(['key' => $apiKey])
            ->acceptJson()
            ->timeout(config('rajaongkir.timeout', 10));
    }

    /** Kirim request; semua kegagalan (jaringan, kuota, 4xx/5xx) diubah menjadi ShippingException. */
    private function send(callable $request, string $what): Response
    {
        try {
            $response = $request($this->client());
        } catch (ConnectionException $e) {
            Log::warning("Komerce {$what}: koneksi gagal", ['error' => $e->getMessage()]);
            throw ShippingException::unavailable('Layanan ongkir tidak dapat dihubungi. Coba lagi sebentar lagi.');
        }

        if ($response->successful()) {
            return $response;
        }

        Log::warning("Komerce {$what} gagal", [
            'status' => $response->status(),
            'message' => $response->json('meta.message'),
        ]);

        throw ShippingException::unavailable(
            $response->status() === 429
                ? 'Layanan ongkir sedang sibuk. Coba lagi sebentar lagi.'
                : 'Ongkir belum dapat dihitung untuk tujuan ini. Coba lagi sebentar lagi.'
        );
    }

    private function normalizeRates(array $data): array
    {
        $rates = [];

        foreach ($data as $item) {
            $service = trim((string) ($item['service'] ?? ''));
            $description = (string) ($item['description'] ?? '');
            $cost = (int) ($item['cost'] ?? 0);

            if ($service === '' || $cost <= 0 || !isset($item['code']) || $this->isNonRetail($service, $description)) {
                continue;
            }

            $etd = trim((string) preg_replace('/\s*(days?|hari)\s*/i', '', (string) ($item['etd'] ?? '')));

            $rates[] = [
                'code' => strtolower($item['code']),
                'name' => (string) ($item['name'] ?? strtoupper($item['code'])),
                'service' => $service,
                'description' => $description,
                'cost' => $cost,
                'etd' => $etd === '' ? null : $etd,
            ];
        }

        return $rates;
    }

    private function isNonRetail(string $service, string $description): bool
    {
        foreach (self::NON_RETAIL_SERVICES as $pattern) {
            if (preg_match($pattern, $service)) {
                return true;
            }
        }

        return (bool) preg_match('/cargo|kargo|trucking/i', $description);
    }

    /** Buang layanan yang dimatikan admin (baris shipping_methods dengan kurir+layanan sama dan is_active = 0). */
    private function onlyEnabled(array $rates): array
    {
        $disabled = ShippingMethod::where('is_active', false)
            ->get(['courier', 'service'])
            ->mapWithKeys(fn ($m) => [strtolower($m->courier) . '|' . strtoupper((string) $m->service) => true]);

        return array_values(array_filter(
            $rates,
            fn ($r) => !isset($disabled[$r['code'] . '|' . strtoupper($r['service'])])
        ));
    }
}
