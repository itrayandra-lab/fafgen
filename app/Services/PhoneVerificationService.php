<?php

namespace App\Services;

use App\Models\User\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

/**
 * Kode 6 digit lewat WhatsApp untuk membuktikan nomor HP affiliate benar dan aktif.
 * Hanya dipakai saat verifikasi affiliate; daftar akun biasa tidak memerlukannya.
 */
class PhoneVerificationService
{
    private const TTL_MINUTES = 10;
    private const MAX_WRONG = 5;
    private const COOLDOWN_SECONDS = 60;
    private const MAX_SENDS_PER_HOUR = 5;

    /** @return array{ok:bool,message:string} */
    public static function send(User $user, string $rawPhone): array
    {
        $phone = WhatsAppService::normalize($rawPhone);
        if (!$phone) {
            return ['ok' => false, 'message' => 'Nomor tidak valid. Gunakan nomor WhatsApp aktif, contoh 081234567890.'];
        }

        $coolKey = "phone-otp-cool:{$user->id}";
        if (Cache::has($coolKey)) {
            return ['ok' => false, 'message' => 'Tunggu sebentar sebelum meminta kode lagi.'];
        }
        $hourKey = "phone-otp-hour:{$user->id}";
        if ((int) Cache::get($hourKey, 0) >= self::MAX_SENDS_PER_HOUR) {
            return ['ok' => false, 'message' => 'Terlalu banyak permintaan kode. Coba lagi dalam 1 jam.'];
        }

        $code = (string) random_int(100000, 999999);
        $sent = WhatsAppService::send(
            $phone,
            "Kode verifikasi FAFGEN kamu: *{$code}*\nBerlaku " . self::TTL_MINUTES . " menit. Jangan berikan kode ini ke siapa pun."
        );
        if (!$sent) {
            return ['ok' => false, 'message' => 'Kode belum bisa dikirim ke WhatsApp. Coba lagi sebentar lagi.'];
        }

        Cache::put("phone-otp:{$user->id}", [
            'phone' => $phone,
            'hash'  => Hash::make($code),
            'wrong' => 0,
        ], now()->addMinutes(self::TTL_MINUTES));
        Cache::put($coolKey, 1, now()->addSeconds(self::COOLDOWN_SECONDS));
        Cache::put($hourKey, (int) Cache::get($hourKey, 0) + 1, now()->addHour());

        return ['ok' => true, 'message' => 'Kode dikirim ke WhatsApp ' . self::mask($phone) . '.'];
    }

    /** @return array{ok:bool,message:string} */
    public static function verify(User $user, string $code): array
    {
        $key = "phone-otp:{$user->id}";
        $otp = Cache::get($key);
        if (!$otp) {
            return ['ok' => false, 'message' => 'Kode sudah kedaluwarsa. Minta kode baru.'];
        }
        if ($otp['wrong'] >= self::MAX_WRONG) {
            Cache::forget($key);
            return ['ok' => false, 'message' => 'Terlalu banyak salah. Minta kode baru.'];
        }
        if (!Hash::check(trim($code), $otp['hash'])) {
            $otp['wrong']++;
            Cache::put($key, $otp, now()->addMinutes(self::TTL_MINUTES));
            return ['ok' => false, 'message' => 'Kode salah.'];
        }

        Cache::forget($key);
        $user->forceFill([
            'phone'                 => $otp['phone'],
            'phone_verified_number' => $otp['phone'],
            'phone_verified_at'     => now(),
        ])->save();

        return ['ok' => true, 'message' => 'Nomor WhatsApp terverifikasi. ✓'];
    }

    /** Terverifikasi hanya jika nomor yang tersimpan sekarang sama dengan yang dibuktikan. */
    public static function isVerified(User $user): bool
    {
        $current = WhatsAppService::normalize($user->phone);

        return $current !== null
            && $user->phone_verified_at !== null
            && $user->phone_verified_number === $current;
    }

    private static function mask(string $phone): string
    {
        return substr($phone, 0, 4) . str_repeat('•', max(0, strlen($phone) - 7)) . substr($phone, -3);
    }
}
