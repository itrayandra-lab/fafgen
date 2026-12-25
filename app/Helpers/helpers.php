<?php

if (!function_exists('formatRupiah')) {
    function formatRupiah(float|int|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (!function_exists('cartCount')) {
    function cartCount(): int
    {
        if (auth()->check()) {
            $cart = \App\Models\Ecommerce\Cart::where('user_id', auth()->id())
                ->with('items')
                ->first();
            return $cart ? $cart->items->sum('quantity') : 0;
        }

        $cartItems = session('cart', []);
        return array_sum(array_column($cartItems, 'quantity'));
    }
}

/*
|--------------------------------------------------------------------------
| Mode-Based Pricing Helpers
|--------------------------------------------------------------------------
*/

if (!function_exists('feature')) {
    /** Apakah fitur sudah dibuka (lihat config/features.php). */
    function feature(string $name): bool
    {
        return (bool) config("features.{$name}", false);
    }
}

if (!function_exists('priceForMode')) {
    /**
     * Get price based on user's current mode
     * Cek active_mode DAN role — employee discount aktif kalau:
     * - active_mode = 'employee' ATAU
     * - role = 'employee' (akun employee ERP yang active_mode-nya customer)
     */
    function priceForMode(float $basePrice, ?string $mode = null): float
    {
        $modeService = app(\App\Services\ModeService::class);
        $user = auth()->user();

        if (!$mode) {
            $mode = $user ? $modeService->effectiveMode($user) : 'customer';
        }

        // Diskon karyawan hanya di mode karyawan (bukan karena role akun)
        if ($mode === 'employee') {
            if ($user && $modeService->employeeDiscountApplies($user)) {
                $rate = $user->employeeProfile?->employee_rate ?? 60;
                return round($basePrice * ($rate / 100));
            }
            return round($basePrice);   // bukan karyawan aktif, atau jatah diskon bulan ini habis
        }

        // Diskon dropshipper hanya untuk dropshipper yang aktif
        if ($mode === 'dropshipper' && !($user && $user->isDropshipper())) {
            return round($basePrice);
        }

        return $modeService->getPriceForMode($basePrice, $mode);
    }
}

if (!function_exists('priceForCurrentMode')) {
    /**
     * Get price based on user's current active mode
     */
    function priceForCurrentMode(float $basePrice): float
    {
        return priceForMode($basePrice);
    }
}

if (!function_exists('formatPriceForMode')) {
    /**
     * Format price for display based on user's current mode
     */
    function formatPriceForMode(float $basePrice, ?string $mode = null): string
    {
        $price = priceForMode($basePrice, $mode);
        return formatRupiah($price);
    }
}

if (!function_exists('getCurrentModeInfo')) {
    /**
     * Get current mode info
     */
    function getCurrentModeInfo(): array
    {
        if (!auth()->check()) {
            return app(\App\Services\ModeService::class)->getModeInfo('customer');
        }

        $svc = app(\App\Services\ModeService::class);
        return $svc->getModeInfo($svc->effectiveMode(auth()->user()));
    }
}

if (!function_exists('getModeLabel')) {
    /**
     * Get mode label
     * Cek active_mode DAN role — kalau role=employee tapi active_mode=customer, tampilkan "Karyawan"
     */
    function getModeLabel(?string $mode = null): string
    {
        $user = auth()->user();

        if (!$mode && $user) {
            $mode = app(\App\Services\ModeService::class)->effectiveMode($user);
        }

        $mode = $mode ?? 'customer';
        $info = app(\App\Services\ModeService::class)->getModeInfo($mode);
        return $info['label'];
    }
}

if (!function_exists('hasDiscountPrice')) {
    /**
     * Check if current mode has special pricing (not customer/affiliate)
     * Cek active_mode DAN role — dropshipper ATAU employee (role atau active_mode)
     */
    function hasDiscountPrice(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $svc = app(\App\Services\ModeService::class);
        $user = auth()->user();

        return $svc->dropshipperDiscountApplies($user) || $svc->employeeDiscountApplies($user);
    }
}

if (!function_exists('setting')) {
    /**
     * Get a store setting value by key.
     * Used in blade: {{ setting('store_about_image_left') }}
     */
    function setting(string $key, mixed $default = null): mixed
    {
        $setting = \App\Models\SiteSetting::where('key', $key)->where('is_active', true)->first();
        return $setting ? $setting->value : $default;
    }
}

if (!function_exists('statusLabel')) {
    /** Status mentah dari database (pending, paid, ...) dalam bahasa Indonesia untuk tampilan admin. */
    function statusLabel(?string $status): string
    {
        return [
            'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak',
            'active' => 'Aktif', 'inactive' => 'Nonaktif', 'suspended' => 'Dibekukan', 'draft' => 'Draf',
            'paid' => 'Dibayar', 'unpaid' => 'Belum bayar', 'confirmed' => 'Dikonfirmasi', 'failed' => 'Gagal',
            'cancelled' => 'Dibatalkan', 'canceled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa', 'refunded' => 'Dikembalikan',
            'processing' => 'Diproses', 'shipped' => 'Dikirim', 'delivered' => 'Diterima', 'completed' => 'Selesai',
            'verified' => 'Terverifikasi', 'basic' => 'Basic', 'growth' => 'Growth',
        ][strtolower((string) $status)] ?? ucfirst((string) $status);
    }
}
