<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Level affiliate dan angka komisi, dikelola admin di halaman Pengaturan Komisi (tabel affiliate_tiers + settings).
 *
 * Aturan FAFGEN (nilai bawaan, dipakai bila tabel belum ada / kosong):
 *   Basic 7% (mulai Rp 0), Growth 10% (mulai Rp 10 jt, level awal pendaftar), Champion 15% (mulai Rp 15 jt);
 *   Distributor 20% dari penjualan sendiri, override dari affiliate bawahan Basic / Growth / Champion = 13% / 10% / 5%.
 *
 * Level ditentukan dari TOTAL PENJUALAN satu periode (26-25): level tertinggi yang batas minimumnya terlampaui.
 * Admin bisa menambah, mengubah, atau menghapus level; semua perhitungan (tutup buku, dashboard, tampilan admin)
 * memakai kelas ini sehingga angka yang ditampilkan selalu sama dengan yang dibayarkan.
 */
final class AffiliateRates
{
    public const DEFAULT_TIERS = [
        ['key' => 'basic', 'name' => 'Basic', 'min_sales' => 0.0, 'rate' => 7.0, 'override' => 13.0, 'is_start' => false],
        ['key' => 'growth', 'name' => 'Growth', 'min_sales' => 10_000_000.0, 'rate' => 10.0, 'override' => 10.0, 'is_start' => true],
        ['key' => 'champion', 'name' => 'Champion', 'min_sales' => 15_000_000.0, 'rate' => 15.0, 'override' => 5.0, 'is_start' => false],
    ];

    public const DEFAULT_DISTRIBUTOR_DIRECT = 20.0;
    public const DISTRIBUTOR_SETTING_KEY = 'commission_distributor_direct';

    private const CACHE_KEY = 'affiliate_rates_v2';
    private const MEMO_SECONDS = 60;

    private static ?array $memo = null;
    private static float $memoAt = 0.0;

    /** Dipanggil setelah admin menyimpan pengaturan agar angka baru langsung berlaku. */
    public static function forget(): void
    {
        self::$memo = null;
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
            // cache tidak tersedia: tidak masalah
        }
    }

    /** @return array{tiers: array<int, array{key:string,name:string,min_sales:float,rate:float,override:float,is_start:bool}>, distributor: float} */
    private static function load(): array
    {
        if (self::$memo !== null && (microtime(true) - self::$memoAt) < self::MEMO_SECONDS) {
            return self::$memo;
        }

        $stored = null;
        try {
            $stored = Cache::remember(self::CACHE_KEY, 300, function () {
                try {
                    $tiers = DB::table('affiliate_tiers')->orderBy('min_sales')->orderBy('id')->get()
                        ->map(fn ($t) => [
                        'key' => (string) $t->key,
                        'name' => (string) $t->name,
                        'min_sales' => (float) $t->min_sales,
                        'rate' => (float) $t->commission_rate,
                        'override' => (float) $t->override_rate,
                        'is_start' => (bool) $t->is_start,
                    ])->all();
                } catch (\Throwable) {
                    $tiers = []; // tabel level belum ada: pakai level bawaan
                }

                try {
                    $distributor = DB::table('settings')->where('key', self::DISTRIBUTOR_SETTING_KEY)->value('value');
                } catch (\Throwable) {
                    $distributor = null; // tabel settings belum ada: pakai bawaan 20%
                }

                return ['tiers' => $tiers, 'distributor' => is_numeric($distributor) ? (float) $distributor : null];
            });
        } catch (\Throwable $e) {
            // Tabel belum ada (mis. sebelum migrasi) atau database bermasalah: pakai aturan bawaan.
            Log::debug('AffiliateRates: pakai level bawaan', ['error' => $e->getMessage()]);
        }

        $tiers = $stored['tiers'] ?? [];
        // Harus ada level yang batasnya 0, kalau tidak ada penjualan kecil tidak punya level.
        if (!$tiers || min(array_column($tiers, 'min_sales')) > 0) {
            $tiers = self::DEFAULT_TIERS;
        }
        usort($tiers, fn ($a, $b) => $a['min_sales'] <=> $b['min_sales']);

        $distributor = $stored['distributor'] ?? null;
        if ($distributor === null || $distributor < 0 || $distributor > 100) {
            $distributor = self::DEFAULT_DISTRIBUTOR_DIRECT;
        }

        self::$memoAt = microtime(true);

        return self::$memo = ['tiers' => $tiers, 'distributor' => (float) $distributor];
    }

    /** Semua level, dari batas terendah ke tertinggi. */
    public static function tiers(): array
    {
        return self::load()['tiers'];
    }

    public static function find(string $key): ?array
    {
        foreach (self::tiers() as $tier) {
            if ($tier['key'] === $key) {
                return $tier;
            }
        }

        return null;
    }

    public static function exists(string $key): bool
    {
        return self::find($key) !== null;
    }

    /** Level terendah (batas penjualan 0). */
    public static function lowestLevel(): string
    {
        return self::tiers()[0]['key'];
    }

    /** Level awal untuk pendaftar baru (bawaan: Growth). */
    public static function startLevel(): string
    {
        foreach (self::tiers() as $tier) {
            if ($tier['is_start']) {
                return $tier['key'];
            }
        }

        return self::lowestLevel();
    }

    /** Level menurut total penjualan satu periode. */
    public static function levelFor(float $sales): string
    {
        $level = self::tiers()[0]['key'];
        foreach (self::tiers() as $tier) {
            if ($sales >= $tier['min_sales']) {
                $level = $tier['key'];
            }
        }

        return $level;
    }

    /** Level berikutnya di atas penjualan ini, atau null bila sudah di level tertinggi. */
    public static function nextTier(float $sales): ?array
    {
        foreach (self::tiers() as $tier) {
            if ($tier['min_sales'] > $sales) {
                return $tier;
            }
        }

        return null;
    }

    /** Persen komisi langsung untuk sebuah level. Level yang tidak dikenal memakai level awal. */
    public static function affiliateRate(string $level): float
    {
        return (self::find($level) ?? self::find(self::startLevel()))['rate'];
    }

    /** Persen override distributor atas penjualan affiliate bawahan pada level tertentu. */
    public static function overrideRate(string $level): float
    {
        return (self::find($level) ?? self::find(self::startLevel()))['override'];
    }

    public static function levelName(string $level): string
    {
        return (self::find($level) ?? self::find(self::startLevel()))['name'];
    }

    /** Persen komisi terendah dan tertinggi di antara level (untuk teks "komisi 7–15%"). */
    public static function minRate(): float
    {
        if (config('fafra.enabled')) {
            return (float) min(array_column(config('fafra.tiers'), 'discount'));
        }
        return min(array_column(self::tiers(), 'rate'));
    }

    public static function maxRate(): float
    {
        if (config('fafra.enabled')) {
            return (float) max(array_column(config('fafra.tiers'), 'discount'));
        }
        return max(array_column(self::tiers(), 'rate'));
    }

    /** Persen komisi distributor (tanpa ambang). */
    public static function distributorDirect(): float
    {
        return self::load()['distributor'];
    }

    /** Ringkasan aturan level untuk teks ke affiliate, ikut pengaturan admin. */
    public static function summary(): string
    {
        if (config('fafra.enabled')) {
            return 'Komisi mengikuti peringkat mitra, ' . self::format(self::minRate()) . '% sampai ' . self::format(self::maxRate())
                . '%. Peringkat naik dari penjualan pribadi dan tim; rinciannya di halaman Peringkat & Tim.';
        }
        $tiers = self::tiers();
        $start = self::find(self::startLevel());
        $parts = [];

        foreach ($tiers as $i => $tier) {
            $next = $tiers[$i + 1] ?? null;
            if ($i === 0 && $next) {
                $parts[] = 'di bawah Rp ' . self::format($next['min_sales']) . ' = ' . self::format($tier['rate']) . '%';
            } elseif ($next) {
                $parts[] = 'Rp ' . self::format($tier['min_sales']) . '–' . self::format($next['min_sales']) . ' = ' . self::format($tier['rate']) . '%';
            } else {
                $parts[] = ($i === 0 ? 'berapa pun' : 'mulai Rp ' . self::format($tier['min_sales'])) . ' = ' . self::format($tier['rate']) . '%';
            }
        }

        return 'Level awal ' . $start['name'] . ' ' . self::format($start['rate']) . '%. Tiap tutup buku level mengikuti penjualan periode: '
            . implode(', ', $parts) . '.';
    }

    /** Angka untuk tampilan: 7 -> "7", 7.5 -> "7,5", 10000000 -> "10.000.000". */
    public static function format(float $value): string
    {
        $text = number_format($value, 2, ',', '.');

        return rtrim(rtrim($text, '0'), ',');
    }
}
