<?php

namespace App\Services;

use App\Models\User\User;

class ModeService
{
    /*
    |--------------------------------------------------------------------------
    | MODE DEFINITIONS
    |--------------------------------------------------------------------------
    |
    | Definisi semua mode yang tersedia dalam sistem. Setiap mode memiliki:
    | - label: Nama tampilan
    | - icon: Emoji/icon
    | - color: Warna untuk UI (hex)
    | - price_modifier: Pengali harga (1.0 = normal, 0.85 = -15%, 0.6 = -40%)
    | - can_earn_commission: Apakah mode ini bisa mendapat komisi
    | - dashboard_url: URL redirect ke dashboard mode
    |
    */

    public const MODES = [
        'customer' => [
            'label' => 'Customer',
            'icon' => '',
            'color' => '#6b7280',
            'price_modifier' => 1.0,
            'can_earn_commission' => false,
            'dashboard_url' => '/store',
            'description' => 'Mode belanja normal',
        ],
        'affiliate' => [
            'label' => 'Affiliate',
            'icon' => '',
            'color' => '#f59e0b',
            'price_modifier' => 1.0,
            'can_earn_commission' => true,
            'dashboard_url' => '/affiliate',
            'description' => 'Bisa dapat komisi dari referral',
        ],
        'distributor' => [
            'label' => 'Distributor',
            'icon' => '',
            'color' => '#f43f5e',
            'price_modifier' => 1.0,
            'can_earn_commission' => true,
            'dashboard_url' => '/distributor',
            'description' => 'Distributor FAFGEN dengan jaringan affiliate',
        ],
        'dropshipper' => [
            'label' => 'Dropshipper',
            'icon' => '',
            'color' => '#3b82f6',
            'price_modifier' => 0.85,
            'can_earn_commission' => false,
            'dashboard_url' => '/dropship/dashboard',
            'description' => 'Diskon 15% + upload resi',
        ],
        'employee' => [
            'label' => 'Karyawan',
            'icon' => '',
            'color' => '#10b981',
            'price_modifier' => 0.6,
            'can_earn_commission' => false,
            'dashboard_url' => '/store',
            'description' => 'Diskon 40% dari HET',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | VALID MODES (for validation)
    |--------------------------------------------------------------------------
    */
    public const VALID_MODES = ['customer', 'affiliate', 'distributor', 'dropshipper', 'employee'];

    /*
    |--------------------------------------------------------------------------
    | GET AVAILABLE MODES FOR USER
    |--------------------------------------------------------------------------
    |
    | Mengembalikan array mode yang tersedia untuk user berdasarkan profile.
    | Semua user mendapat 'customer' mode.
    |
    */

    /**
     * Get available modes for a user based on their profiles
     *
     * Customer mode HANYA tampil untuk user biasa (tanpa profile affiliate/distributor/dropshipper/employee).
     * User yang punya profile lain = switch mode disembunyikan karena beda fitur.
     * Affiliate, Distributor, Dropshipper, Employee = dashboard masing-masing, customer mode membingungkan.
     *
     * @param User $user
     * @return array
     */
    public function getAvailableModes(User $user): array
    {
        // Cek apakah user punya profile aktif (affiliate/distributor/dropshipper/employee)
        // Jika punya profile aktif, customer mode disembunyikan dari dropdown switcher
        $hasActiveProfile = $this->userHasDistributorAccess($user)
            || $this->userHasAffiliateAccess($user)
            || $this->userHasDropshipperAccess($user)
            || $this->userHasEmployeeAccess($user);

        // Customer mode: hanya untuk user biasa tanpa profile aktif
        $modes = $hasActiveProfile ? [] : ['customer'];

        // Distributor punya mode sendiri (prioritas tinggi)
        if ($this->userHasDistributorAccess($user)) {
            $modes[] = 'distributor';
        }
        // Affiliate (bukan distributor) — distributor sudah ditangani di atas
        elseif ($this->userHasAffiliateAccess($user)) {
            $modes[] = 'affiliate';
        }

        if ($this->userHasDropshipperAccess($user)) {
            $modes[] = 'dropshipper';
        }

        if ($this->userHasEmployeeAccess($user)) {
            $modes[] = 'employee';
        }

        return $modes;
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK USER ACCESS
    |--------------------------------------------------------------------------
    */

    /**
     * Check if user can access a specific mode
     *
     * @param User $user
     * @param string $mode
     * @return bool
     */
    public function canAccessMode(User $user, string $mode): bool
    {
        // Customer mode bisa diakses semua orang
        if ($mode === 'customer') {
            return true;
        }

        return in_array($mode, $this->getAvailableModes($user));
    }

    /**
     * Check if user has affiliate access (excludes distributors — they use 'distributor' mode)
     */
    public function userHasAffiliateAccess(User $user): bool
    {
        // Distributor tidak masuk mode affiliate — mereka punya mode sendiri
        if ($user->distributor) {
            return false;
        }
        return $user->isAffiliate();
    }

    /**
     * Check if user has distributor access
     */
    public function userHasDistributorAccess(User $user): bool
    {
        return $user->distributor !== null && $user->distributor->status === 'active';
    }

    /**
     * Check if user has dropshipper access
     */
    public function userHasDropshipperAccess(User $user): bool
    {
        // Cek apakah user PUNYA record dropshipper (pending atau active)
        return $user->hasDropshipper();
    }

    /**
     * Check if user has employee access
     */
    public function userHasEmployeeAccess(User $user): bool
    {
        return $user->isActiveEmployee();
    }

    /*
    |--------------------------------------------------------------------------
    | SET ACTIVE MODE
    |--------------------------------------------------------------------------
    */

    /**
     * Set user's active mode in database
     *
     * @param User $user
     * @param string $mode
     * @return bool
     */
    public function setActiveMode(User $user, string $mode): bool
    {
        if (!$this->canAccessMode($user, $mode)) {
            return false;
        }

        $user->update(['active_mode' => $mode]);

        return true;
    }

    /**
     * Reset mode to customer (called on logout)
     *
     * @param User $user
     * @return bool
     */
    public function resetToCustomer(User $user): bool
    {
        return $user->update(['active_mode' => 'customer']);
    }

    /*
    |--------------------------------------------------------------------------
    | GET MODE INFO
    |--------------------------------------------------------------------------
    */

    /**
     * Get current active mode for user
     *
     * @param User $user
     * @return string
     */
    public function getCurrentMode(User $user): string
    {
        return $user->active_mode ?? 'customer';
    }

    /**
     * Mode yang benar-benar berlaku untuk harga dan fitur: mode aktif hanya dihormati bila akun
     * memang masih berhak atasnya. Selain itu dianggap customer (harga normal).
     */
    public function effectiveMode(User $user): string
    {
        $mode = $user->active_mode ?? 'customer';
        if ($mode === 'customer') {
            return 'customer';
        }

        return $this->canAccessMode($user, $mode) ? $mode : 'customer';
    }

    /**
     * Tentukan mode awal setelah login dan simpan. Aturannya sama untuk login email, NIK, dan Google:
     * - satu profil  -> langsung masuk mode itu
     * - 2+ profil    -> mode direset ke customer sampai pengguna memilih (supaya diskon mode sebelumnya tidak terbawa)
     * - tanpa profil -> customer (mode lama yang usang dibersihkan)
     * Mengembalikan nama mode, atau 'choose' bila pengguna harus memilih.
     */
    public function settleLoginMode(User $user): string
    {
        $profiles = [];
        if ($this->userHasDistributorAccess($user)) {
            $profiles[] = 'distributor';
        } elseif ($user->isAffiliate()) {
            $profiles[] = 'affiliate';
        }
        if ($user->isDropshipper()) {
            $profiles[] = 'dropshipper';
        }
        if ($user->isActiveEmployee()) {
            $profiles[] = 'employee';
        }

        $mode = count($profiles) === 1 ? $profiles[0] : 'customer';
        $user->update(['active_mode' => $mode]);
        session(['active_mode' => $mode]);

        return count($profiles) >= 2 ? 'choose' : $mode;
    }

    /** Tujuan setelah login sesuai mode awal (lihat settleLoginMode). */
    public function redirectAfterLogin(User $user, string $greeting): \Illuminate\Http\RedirectResponse
    {
        return match ($this->settleLoginMode($user)) {
            'choose'      => redirect()->route('choose-mode'),
            'distributor' => redirect()->route('distributor.dashboard')->with('success', $greeting),
            'affiliate'   => redirect()->route('affiliate.dashboard')->with('success', $greeting),
            'dropshipper' => redirect()->route('shop.index')->with('success', $greeting . ' 📦 Diskon Dropshipper aktif.'),
            'employee'    => redirect()->route('shop.index')->with('success', $greeting . ' 💼 Diskon Karyawan aktif.'),
            default       => redirect()->intended(route('shop.index'))->with('success', $greeting),
        };
    }
    /** Diskon karyawan HANYA di mode karyawan, bukan karena role akunnya. */
    public function employeeDiscountApplies(User $user): bool
    {
        return $user->isActiveEmployee()
            && $this->effectiveMode($user) === 'employee'
            && EmployeeQuota::remaining($user) > 0;   // jatah transaksi bulan ini (diatur admin)
    }

    /** Diskon dropshipper HANYA di mode dropshipper dan bila akun dropshipper aktif. */
    public function dropshipperDiscountApplies(User $user): bool
    {
        return $user->isDropshipper() && $this->effectiveMode($user) === 'dropshipper';
    }

    /**
     * Get mode information by mode key
     *
     * @param string $mode
     * @return array
     */
    public function getModeInfo(string $mode): array
    {
        return self::MODES[$mode] ?? self::MODES['customer'];
    }

    /**
     * Get all available modes info
     *
     * @param User $user
     * @return array
     */
    public function getAvailableModesWithInfo(User $user): array
    {
        $available = $this->getAvailableModes($user);
        $result = [];

        foreach ($available as $mode) {
            $result[$mode] = $this->getModeInfo($mode);
        }

        return $result;
    }

    /*
    |--------------------------------------------------------------------------
    | PRICE CALCULATION
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate price based on mode
     *
     * @param float $basePrice
     * @param string $mode
     * @return float
     */
    public function getPriceForMode(float $basePrice, string $mode): float
    {
        $modifier = self::MODES[$mode]['price_modifier'] ?? 1.0;
        return round($basePrice * $modifier);
    }

    /**
     * Get price modifier for mode
     *
     * @param string $mode
     * @return float
     */
    public function getPriceModifier(string $mode): float
    {
        return self::MODES[$mode]['price_modifier'] ?? 1.0;
    }

    /**
     * Calculate price with employee's individual rate (if employee mode)
     *
     * @param float $basePrice
     * @param User $user
     * @return float
     */
    public function getPriceForUser(float $basePrice, User $user): float
    {
        $mode = $this->getCurrentMode($user);

        if ($mode === 'employee' && $user->isActiveEmployee()) {
            // Use employee's individual rate
            $rate = $user->employeeProfile?->employee_rate ?? 60;
            return round($basePrice * ($rate / 100));
        }

        return $this->getPriceForMode($basePrice, $mode);
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD & REDIRECT
    |--------------------------------------------------------------------------
    */

    /**
     * Get redirect URL for mode
     *
     * @param string $mode
     * @param User|null $user
     * @return string
     */
    public function getDashboardUrl(string $mode, ?User $user = null): string
    {
        return self::MODES[$mode]['dashboard_url'] ?? '/store';
    }

    /**
     * Nama route "Dashboard" untuk mode yang sedang berlaku. Dipakai menu dashboard supaya tiap mode tetap di
     * dashboard-nya sendiri (dulu semuanya mengarah ke dashboard affiliate).
     */
    public function dashboardRouteName(User $user): string
    {
        return match ($this->effectiveMode($user)) {
            'distributor' => 'distributor.dashboard',
            'affiliate'   => 'affiliate.dashboard',
            'dropshipper' => 'dropship.dashboard',
            'employee'    => 'employee.content-creator.dashboard',
            default       => 'shop.index',
        };
    }

    /**
     * Tujuan saat nama akun diketuk: pemilik mode affiliate/distributor dibawa ke dashboard-nya (bukan profil yang
     * memuat hal khusus karyawan). Mode lain tetap ke profil. Profil tetap bisa dibuka lewat ikon akun dan menu.
     */
    public function accountUrl(User $user): string
    {
        $mode = $this->effectiveMode($user);

        return in_array($mode, ['affiliate', 'distributor'], true)
            ? $this->getDashboardUrl($mode, $user)
            : route('profile.index');
    }

    /**
     * Get dashboard URL for user based on their current mode
     *
     * @param User $user
     * @return string
     */
    public function getUserDashboardUrl(User $user): string
    {
        return $this->getDashboardUrl($this->getCurrentMode($user), $user);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    /**
     * Check if mode is valid
     *
     * @param string $mode
     * @return bool
     */
    public function isValidMode(string $mode): bool
    {
        return in_array($mode, self::VALID_MODES);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER FOR VIEWS
    |--------------------------------------------------------------------------
    */

    /**
     * Check if user should see price based on their mode
     * Used to determine if we should show the "mode price" or "original price"
     *
     * @param User $user
     * @return bool
     */
    public function userHasCustomPricing(User $user): bool
    {
        $mode = $this->getCurrentMode($user);

        // Customer, affiliate & distributor tidak dapat diskon khusus
        if (in_array($mode, ['customer', 'affiliate', 'distributor'])) {
            return false;
        }

        return true;
    }

    /**
     * Get the mode badge/label for display
     *
     * @param User $user
     * @return string
     */
    public function getUserModeLabel(User $user): string
    {
        $mode = $this->getCurrentMode($user);
        $info = $this->getModeInfo($mode);

        return $info['icon'] . ' ' . $info['label'];
    }
}
