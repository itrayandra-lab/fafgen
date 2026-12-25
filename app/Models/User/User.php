<?php

namespace App\Models\User;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Cart;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'active_mode',
        'phone',
        'google_id',
        'avatar_url',
        'erp_employee_id',
        'last_login_ip',
        'last_erp_login',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_is_set' => 'boolean',
            'last_erp_login' => 'datetime',
        ];
    }

    /** Akun yang masuk lewat Google dan belum membuat password sendiri (passwordnya acak, tidak diketahui siapa pun). */
    public function isGoogleOnly(): bool
    {
        return $this->google_id !== null && !$this->password_is_set;
    }

    /** Email reset password berbahasa Indonesia (bawaan Laravel berbahasa Inggris). */
    public function sendPasswordResetNotification($token): void
    {
        // Host dari APP_URL, bukan dari header Host permintaan (mencegah tautan reset diarahkan ke domain penyerang)
        $url = rtrim(config('app.url'), '/') . route('password.reset', ['token' => $token, 'email' => $this->email], false);
        $minutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        \Illuminate\Support\Facades\Mail::raw(
            "Halo {$this->name},\n\nKami menerima permintaan reset password untuk akun FAFGEN Anda.\n"
            . "Buka tautan berikut untuk melanjutkan (berlaku {$minutes} menit):\n\n{$url}\n\n"
            . "Jika Anda tidak merasa meminta ini, abaikan saja email ini; password Anda tidak berubah.",
            fn ($m) => $m->to($this->email)->subject('Reset password akun FAFGEN')
        );
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function affiliate(): HasOne
    {
        return $this->hasOne(\App\Models\Affiliate\Affiliate::class);
    }

    public function distributor(): HasOne
    {
        return $this->hasOne(\App\Models\Distributor\Distributor::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAffiliate(): bool
    {
        return $this->affiliate !== null && $this->affiliate->status === 'active';
    }

    public function getAffiliateTier(): ?string
    {
        return $this->affiliate?->tier;
    }

    public function getAffiliateDiscount(): float
    {
        if ($this->isAffiliate()) {
            return (float) $this->affiliate->discount_percent;
        }
        return 0;
    }

    public function isContentManager(): bool
    {
        return in_array($this->role, ['admin', 'content_manager']);
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function employeeProfile(): HasOne
    {
        return $this->hasOne(\App\Models\User\EmployeeProfile::class);
    }

    public function isActiveEmployee(): bool
    {
        if (!$this->isEmployee()) return false;
        // Kalau punya erp_employee_id, langsung aktif (provisioned via ERP)
        if ($this->erp_employee_id) return true;
        // Legacy: cek employee profile
        $profile = $this->employeeProfile;
        return $profile && $profile->employee_status === 'active';
    }

    public function dropshipper(): HasOne
    {
        return $this->hasOne(\App\Models\Dropship\Dropshipper::class);
    }

    public function contentCreator(): HasOne
    {
        return $this->hasOne(\App\Models\ContentCreator\ContentCreator::class);
    }

    public function isContentCreator(): bool
    {
        return $this->contentCreator !== null && $this->contentCreator->status === 'active';
    }

    public function isDropshipper(): bool
    {
        if (!feature('dropship')) {
            return false;   // fitur belum dibuka
        }

        return $this->dropshipper !== null && $this->dropshipper->status === 'active';
    }

    /**
     * Check if user HAS a dropshipper record (regardless of status)
     */
    public function hasDropshipper(): bool
    {
        if (!feature('dropship')) {
            return false;
        }

        return $this->dropshipper !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | MODE SWITCHING HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Check if user is in customer mode
     */
    public function isInCustomerMode(): bool
    {
        return ($this->active_mode ?? 'customer') === 'customer';
    }

    /**
     * Check if user is in affiliate mode
     */
    public function isInAffiliateMode(): bool
    {
        return ($this->active_mode ?? 'customer') === 'affiliate' && $this->isAffiliate();
    }

    /**
     * Check if user is in dropshipper mode
     */
    public function isInDropshipperMode(): bool
    {
        return ($this->active_mode ?? 'customer') === 'dropshipper' && $this->isDropshipper();
    }

    /**
     * Check if user is in distributor mode
     */
    public function isInDistributorMode(): bool
    {
        return ($this->active_mode ?? 'customer') === 'distributor' && $this->distributor !== null;
    }

    /**
     * Check if user is in employee mode
     */
    public function isInEmployeeMode(): bool
    {
        return ($this->active_mode ?? 'customer') === 'employee' && $this->isActiveEmployee();
    }
}
