<?php

namespace App\Support;

/**
 * Username sosial media yang diketik pengguna (boleh pakai @, spasi, atau menempel link profil)
 * dirapikan jadi username bersih, dicek formatnya sesuai aturan tiap platform, lalu dibuatkan link profilnya.
 */
class SocialHandle
{
    /** platform => [nama, domain, awalan link profil, pola username yang sah, contoh] */
    public const PLATFORMS = [
        'tiktok'    => ['TikTok', 'tiktok.com', 'https://www.tiktok.com/@', '/^(?!.*\.$)[A-Za-z0-9_.]{2,24}$/', 'contoh: sari.shop'],
        'instagram' => ['Instagram', 'instagram.com', 'https://www.instagram.com/', '/^(?!\.)(?!.*\.\.)(?!.*\.$)[A-Za-z0-9_.]{1,30}$/', 'contoh: sari.shop'],
        'youtube'   => ['YouTube', 'youtube.com', 'https://www.youtube.com/@', '/^[A-Za-z0-9_.\-]{3,30}$/', 'contoh: sarivlog'],
        'facebook'  => ['Facebook', 'facebook.com', 'https://www.facebook.com/', '/^(?:[A-Za-z0-9.]{5,50}|\d{5,20})$/', 'contoh: sari.wulandari'],
        'threads'   => ['Threads', 'threads.net', 'https://www.threads.net/@', '/^(?!\.)(?!.*\.\.)(?!.*\.$)[A-Za-z0-9_.]{1,30}$/', 'contoh: sari.shop'],
    ];

    /**
     * Ketikan pengguna menjadi username bersih, atau null bila kosong.
     * "@Sari.Shop ", "https://www.tiktok.com/@sari.shop?lang=id", dan "tiktok.com/@sari.shop" semuanya menjadi "sari.shop" (huruf asli dipertahankan).
     */
    public static function clean(string $platform, ?string $input): ?string
    {
        $v = trim((string) $input);
        if ($v === '') {
            return null;
        }

        $domain = self::PLATFORMS[$platform][1];
        if (preg_match('#(?:^|//|\.)(?:[a-z]+\.)?' . preg_quote($domain, '#') . '/(.*)$#i', $v, $m)) {
            $path = $m[1];
            // Facebook tanpa username: facebook.com/profile.php?id=123
            if ($platform === 'facebook' && preg_match('/profile\.php\?(?:.*&)?id=(\d+)/', $path, $id)) {
                return $id[1];
            }
            $segments = explode('/', preg_split('/[?#]/', $path)[0]);
            // Link postingan/video/channel, bukan profil: dibiarkan dengan "/" supaya gagal validasi dan pengguna diminta username
            $v = in_array(strtolower($segments[0]), ['channel', 'c', 'user', 'people', 'share', 'groups', 'pages', 'p', 'reel', 'reels', 'video', 'watch', 'stories'], true)
                ? implode('/', array_slice($segments, 0, 2))
                : $segments[0];
        }

        $v = preg_replace('/\s+/', '', ltrim($v, '@'));

        return $v === '' ? null : $v;
    }

    public static function isValid(string $platform, string $username): bool
    {
        return (bool) preg_match(self::PLATFORMS[$platform][3], $username);
    }

    public static function url(string $platform, string $username): string
    {
        if ($platform === 'facebook' && ctype_digit($username)) {
            return 'https://www.facebook.com/profile.php?id=' . $username;
        }

        return self::PLATFORMS[$platform][2] . $username;
    }

    /** Username dari link yang tersimpan (untuk YouTube, Facebook, dan Threads yang hanya menyimpan link). */
    public static function fromUrl(string $platform, ?string $url): ?string
    {
        return $url ? self::clean($platform, $url) : null;
    }
}
