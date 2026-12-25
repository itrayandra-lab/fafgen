<?php

namespace App\Services;

use App\Models\Ecommerce\Order;
use App\Models\SiteSetting;
use App\Models\User\User;

/**
 * Batas belanja dengan diskon karyawan: jumlah TRANSAKSI per bulan kalender.
 * Angkanya diatur admin (menu Karyawan), bukan di kode, karena aturannya dari bagian produksi.
 * Setelah jatah habis, karyawan tetap bisa belanja dengan harga normal.
 */
class EmployeeQuota
{
    public const KEY = 'employee_max_orders_per_month';
    public const DEFAULT = 3;

    public static function limit(): int
    {
        try {
            $value = SiteSetting::get(self::KEY);
        } catch (\Throwable $e) {
            $value = null;
        }

        return filled($value) ? max(1, (int) $value) : self::DEFAULT;
    }

    /** Transaksi berdiskon karyawan bulan ini yang masih berlaku (yang dibatalkan tidak dihitung). */
    public static function used(User $user): int
    {
        return Order::where('user_id', $user->id)
            ->where('mode_used', 'employee')
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
    }

    public static function remaining(User $user): int
    {
        return max(0, self::limit() - self::used($user));
    }
}
