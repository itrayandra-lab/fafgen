<?php

namespace App\Services;

use App\Models\User\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Mencocokkan akun Google dengan akun FAFGEN.
 *
 * Aturan (dibuat sederhana untuk pengguna awam):
 * - Tidak ada kode verifikasi tambahan: Google sudah memverifikasi emailnya.
 * - Sudah punya akun dengan email yang sama -> akun itu dihubungkan ke Google, lalu masuk.
 * - Belum punya akun -> dibuat otomatis lalu masuk.
 * - Email Google yang belum terverifikasi ditolak (kalau tidak, orang lain bisa mengaku punya email itu).
 * - Akun yang dibuat lewat Google memakai password acak yang tidak diketahui siapa pun
 *   (password_is_set = false); pemiliknya bisa membuat password sendiri di halaman profil bila mau.
 */
class GoogleAccountService
{
    /** Password placeholder lama yang tertulis di source; hanya dipakai untuk mendeteksi akun lama. */
    public const LEGACY_PLACEHOLDER = '$2y$12$GoogleLoginPlaceholder';

    /**
     * @return array{0: User, 1: bool} [akun, true bila baru dibuat]
     *
     * @throws \DomainException pesan aman ditampilkan ke pengguna
     */
    public function resolve(string $googleId, ?string $email, bool $emailVerified, ?string $name, ?string $avatar): array
    {
        $email = strtolower(trim((string) $email));
        if ($email === '' || !$emailVerified) {
            throw new \DomainException('Email akun Google kamu belum terverifikasi, jadi belum bisa dipakai untuk masuk. Silakan masuk dengan email dan password.');
        }

        $user = User::where('google_id', $googleId)->first();
        if ($user) {
            return [$user, false];
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if ($user) {
            if ($user->google_id && $user->google_id !== $googleId) {
                throw new \DomainException('Email ini sudah terhubung dengan akun Google yang lain.');
            }

            $user->forceFill([
                'google_id' => $googleId,
                'avatar_url' => $user->avatar_url ?: $avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            return [$user, false];
        }

        $user = new User();
        $user->forceFill([
            'name' => $name ?: Str::before($email, '@'),
            'username' => $this->uniqueUsername($email),
            'email' => $email,
            'google_id' => $googleId,
            'avatar_url' => $avatar,
            'role' => 'user',
            'password' => Hash::make(Str::random(64)),
            'password_is_set' => false,
            'email_verified_at' => now(),
        ])->save();

        return [$user, true];
    }

    private function uniqueUsername(string $email): string
    {
        $base = strtolower(preg_replace('/[^a-z0-9]/i', '', Str::before($email, '@'))) ?: 'user';
        $username = $base;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }

        return $username;
    }
}
