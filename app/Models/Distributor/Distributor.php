<?php

namespace App\Models\Distributor;

use App\Models\User\User;
use App\Models\Affiliate\Affiliate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Distributor — FAFGEN top-level partner.
 *
 * Distributor dapat:
 * - Membangun jaringan affiliate bawahan
 * - Mendapat override commission dari affiliate
 * - Invite member baru via /invite/{code}
 * - Generate laporan penjualan tim
 *
 * Setiap distributor punya relasi hasMany ke Affiliate (bawahannya).
 */
class Distributor extends Model
{
    protected $fillable = [
        'user_id',
        'referral_code',
        'channel',
        'status',
        // Distributor-specific: opsional, bisa dipakai nanti
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_LABELS = [
        self::STATUS_ACTIVE    => 'Aktif',
        self::STATUS_INACTIVE  => 'Tidak Aktif',
        self::STATUS_SUSPENDED => 'D suspend',
    ];

    // ─── Relationships ───

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Affiliate bawahan langsung di bawah distributor ini.
     */
    public function affiliates()
    {
        return $this->hasMany(Affiliate::class, 'distributor_id');
    }

    /**
     * Semua affiliate + sub-children (jika ada multi-level).
     * Untuk saat ini FAFGEN 2-tier (distributor → affiliate), jadi ini = affiliates().
     */
    public function team()
    {
        return $this->hasManyThrough(
            Affiliate::class,
            Affiliate::class,
            'distributor_id', // foreign key on affiliates table pointing to distributors
            'parent_id',      // foreign key on affiliate_children pointing to this model
            'id',             // local key on distributors
            'id'              // local key on affiliates
        );
    }

    // ─── Scopes ───

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    // ─── Helpers ───

    public static function generateReferralCode(?string $name = null): string
    {
        $prefix = '';
        if ($name) {
            $cleanName = preg_replace('/^(dr|apt|prof|ir|hj|h)\.\s*/i', '', trim($name));
            $firstName = strtoupper(explode(' ', trim($cleanName))[0]);
            $prefix = substr(preg_replace('/[^A-Z]/', '', $firstName), 0, 6);
        }
        if (!$prefix || strlen($prefix) < 2) {
            $prefix = 'RAY';
        }
        do {
            $suffix = strtoupper(Str::random(4));
            $code = $prefix . '-' . $suffix;
        } while (static::where('referral_code', $code)->exists());
        return $code;
    }

    public function getInviteLinkAttribute(): string
    {
        return route('distributor.invite', $this->referral_code);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getTotalAffiliatesAttribute(): int
    {
        return $this->affiliates()->count();
    }

    public function getActiveAffiliatesAttribute(): int
    {
        return $this->affiliates()->active()->count();
    }

    // ─── Commission & Sales Calculations ───

    /**
     * Hitung override commission distributor dari satu affiliate bawahan.
     */
    public function getOverrideCommissionFrom(Affiliate $affiliate): float
    {
        $sales = app(\App\Services\AffiliateCommissionService::class)
            ->salesFor($affiliate->id, \App\Support\CommissionPeriod::current());

        return self::overrideOn($sales);
    }

    /** Override untuk penjualan $sales sebuah affiliate: level dari penjualan itu, persen dari pengaturan admin. */
    private static function overrideOn(float $sales): float
    {
        if ($sales <= 0) return 0;
        $level = \App\Services\AffiliateRates::levelFor($sales);

        return round($sales * \App\Services\AffiliateRates::overrideRate($level) / 100, 2);
    }

    /**
     * Total override commission distributor dari semua affiliate bawahan pada periode berjalan (26-25).
     */
    public function getTotalOverrideCommission(): float
    {
        $sales = app(\App\Services\AffiliateCommissionService::class)->salesByAffiliate(
            \App\Support\CommissionPeriod::current(),
            $this->affiliates()->pluck('id')->all()
        );

        return round(array_sum(array_map(fn ($s) => self::overrideOn((float) $s), $sales)), 2);
    }

    /**
     * Total sales affiliate bawahan bulan ini (HET × qty).
     */
    public function getTeamSales(): float
    {
        $service = app(\App\Services\AffiliateCommissionService::class);
        $sales = $service->salesByAffiliate(\App\Support\CommissionPeriod::current(), $this->affiliates()->pluck('id')->all());

        return (float) array_sum($sales);
    }

        /**
     * Proyeksi total komisi distributor bulan ini (direct 20% + override).
     * Direct commission: 20% dari penjualan sendiri (TANPA threshold).
     * Override commission: 5-13% dari penjualan affiliate bawahan (TANPA threshold).
     */
    public function getProjectedTotalCommission(): float
    {
        // Direct commission: 20% of own sales this month
        $directCommission = $this->getOwnSalesThisMonth()
            * \App\Services\AffiliateRates::distributorDirect() / 100;

        // Override commission from affiliates
        $overrideCommission = $this->getTotalOverrideCommission();

        return round($directCommission + $overrideCommission, 2);
    }

    /**
     * Penjualan distributor sendiri bulan ini (HET × qty).
     * Distributor dapat komisi dari orders yang ditempatkan secara langsung (bukan via affiliate link).
     * Orders ini di-track via user_id karena distributor bukan affiliate.
     */
    public function getOwnSalesThisMonth(): float
    {
        $affiliateId = Affiliate::where('user_id', $this->user_id)->value('id');
        if (!$affiliateId) {
            return 0.0;
        }

        return app(\App\Services\AffiliateCommissionService::class)
            ->salesFor((int) $affiliateId, \App\Support\CommissionPeriod::current());
    }

    /**
     * Breakdown proyeksi komisi distributor bulan ini.
     * Returns array with direct and override breakdown.
     */
    public function getCommissionBreakdown(): array
    {
        $direct = $this->getOwnSalesThisMonth();
        $directRate = \App\Services\AffiliateRates::distributorDirect();
        $directAmount = round($direct * $directRate / 100, 2);

        $team = $this->affiliates;
        $teamSales = app(\App\Services\AffiliateCommissionService::class)
            ->salesByAffiliate(\App\Support\CommissionPeriod::current(), $team->pluck('id')->all());

        $overrides = [];
        $overrideTotal = 0;
        foreach ($team as $affiliate) {
            $sales = (float) ($teamSales[$affiliate->id] ?? 0);
            if ($sales <= 0) continue;
            $rate = \App\Services\AffiliateRates::overrideRate(\App\Services\AffiliateRates::levelFor($sales));
            $amount = round($sales * $rate / 100, 2);
            $overrides[] = [
                'affiliate' => $affiliate,
                'rate'     => $rate,
                'amount'   => $amount,
            ];
            $overrideTotal += $amount;
        }

        return [
            'direct_rate'   => $directRate,
            'direct_sales'  => $direct,
            'direct_amount' => $directAmount,
            'override_total'=> $overrideTotal,
            'override_list' => $overrides,
            'total'         => round($directAmount + $overrideTotal, 2),
        ];
    }

    /** Distributor internal FAFGEN: menampung affiliate tanpa atasan, tanpa kode undangan, tanpa payout. */
    public function isInternal(): bool
    {
        $default = static::getDefaultDistributor();

        return $default !== null && (int) $default->id === (int) $this->id;
    }

    /** Distributor aktif yang boleh mengundang tim lewat kode ini (distributor internal tidak boleh). */
    public static function findInvitable(?string $code): ?self
    {
        $code = trim((string) $code);
        if ($code === '') {
            return null;
        }

        $distributor = static::where('referral_code', $code)->active()->first();

        return ($distributor && !$distributor->isInternal()) ? $distributor : null;
    }

    /**
     * Distributor default FAFGEN (parent untuk affiliate tanpa kode referral).
     *
     * Finds via user_id of raylife@raylife.id user — more reliable than channel query
     * since the Distributor record may not have been created yet.
     * Also ensures a Distributor record exists in the distributors table if only
     * the affiliates table record was created (e.g. via migration).
     */
    public static function getDefaultDistributor(): ?Distributor
    {
        // Method 1: Find by user_id (reliable — raylife@raylife.id user always exists)
        $raylifeUser = \App\Models\User\User::where('email', 'raylife@raylife.id')->first();
        if ($raylifeUser) {
            $dist = static::where('user_id', $raylifeUser->id)->active()->first();
            if ($dist) return $dist;
        }

        // Method 2: Fallback — try channel query (for edge cases)
        return static::where('channel', 'raylife')->active()->first();
    }
}
