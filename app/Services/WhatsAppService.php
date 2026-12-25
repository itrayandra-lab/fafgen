<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Kirim pesan WhatsApp lewat server WAHA milik FAFGEN (nomor tersambung via QR).
 * Alamat, kunci, dan sesi dibaca dari .env, tidak ditulis di kode.
 */
class WhatsAppService
{
    public static function configured(): bool
    {
        return filled(config('services.waha.url')) && filled(config('services.waha.key'));
    }

    /** Ubah 0812…, 812…, +62812… menjadi 62812…; null jika bukan nomor seluler Indonesia. */
    public static function normalize(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return preg_match('/^628\d{8,11}$/', $digits) ? $digits : null;
    }

    public static function send(string $normalizedPhone, string $text): bool
    {
        if (!self::configured()) {
            Log::warning('WhatsApp belum dikonfigurasi (WAHA_URL / WAHA_API_KEY).');
            return false;
        }

        try {
            $res = Http::timeout(15)
                ->withHeaders(['X-Api-Key' => config('services.waha.key')])
                ->acceptJson()
                ->post(rtrim(config('services.waha.url'), '/') . '/api/sendText', [
                    'chatId'  => $normalizedPhone . '@c.us',
                    'text'    => $text,
                    'session' => config('services.waha.session', 'default'),
                ]);

            if (!$res->successful()) {
                Log::warning('WAHA sendText gagal', ['status' => $res->status()]);
            }

            return $res->successful();
        } catch (\Throwable $e) {
            Log::warning('WAHA tidak terjangkau: ' . $e->getMessage());
            return false;
        }
    }
}
