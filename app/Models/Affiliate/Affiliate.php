<?php

namespace App\Models\Affiliate;

use App\Casts\EncryptedString;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Ecommerce\Order;

class Affiliate extends Model
{
    protected $fillable = [
        'user_id', 'parent_id', 'distributor_id', 'tier', 'referral_code',
        'channel', 'discount_percent', 'commission_rate',
        'agent_tier', 'monthly_valid_sales', 'status', 'notes',
        'locked_tier', 'locked_tier_note',
        // Payout & Address
        'bank_name', 'bank_branch', 'bank_account', 'account_holder',
        'npwp', 'address', 'province', 'city', 'postal_code',
        // Verification Status
        'verification_status', 'verification_submitted_at', 'verification_verified_at',
        'rejection_reason',
        // KTP
        'ktp_number', 'ktp_number_hash', 'ktp_photo_path', 'selfie_photo_path',
        'ktp_nama', 'ktp_tempat_lahir', 'ktp_tanggal_lahir',
        'ktp_jenis_kelamin', 'ktp_alamat',
        // A. Data Identitas
        'nickname', 'gender', 'birth_date',
        // D. Sosmed Profile
        'tiktok_username', 'tiktok_url',
        'instagram_username', 'instagram_url',
        'youtube_url', 'facebook_url', 'threads_url',
        // C. E-Wallet
        'dana_number', 'ovo_number', 'gopay_number',
        // E. Pengalaman Affiliate
        'has_affiliate_experience', 'previous_affiliate_platforms', 'other_brand_name',
        // F. Komitmen
        'commit_no_spam', 'commit_no_false_claim', 'commit_follow_rules', 'commit_use_official_material',
        'commit_accurate_data',
    ];

    protected $casts = [
        'ktp_tanggal_lahir' => 'date',
        'birth_date' => 'date',
        'verification_submitted_at' => 'datetime',
        'verification_verified_at' => 'datetime',
        'previous_affiliate_platforms' => 'array',
        'has_affiliate_experience' => 'boolean',
        'commit_no_spam' => 'boolean',
        'commit_no_false_claim' => 'boolean',
        'commit_follow_rules' => 'boolean',
        'commit_use_official_material' => 'boolean',
        'commit_accurate_data' => 'boolean',
        // ── Encrypted sensitive data ──
        'ktp_number'      => EncryptedString::class,
        'npwp'            => EncryptedString::class,
        'bank_account'    => EncryptedString::class,
        'dana_number'     => EncryptedString::class,
        'ovo_number'      => EncryptedString::class,
        'gopay_number'    => EncryptedString::class,
    ];

    // Verification status constants
    public const VERIFICATION_PENDING    = 'pending';
    public const VERIFICATION_SUBMITTED  = 'submitted';
    public const VERIFICATION_VERIFIED  = 'verified';
    public const VERIFICATION_REJECTED  = 'rejected';

    /** Pilihan bank di langkah Pembayaran verifikasi. "Lainnya" berarti pengguna menulis nama banknya sendiri. */
    public const BANKS = ['BCA', 'Mandiri', 'BNI', 'BRI', 'BTN', 'BTPN', 'CIMB Niaga', 'Permata', 'BSI', 'Danamon', 'OCBC NISP', 'SeaBank', 'Blu by BCA', 'Bank Jago', 'Lainnya'];

    public const VERIFICATION_STATUS_LABELS = [
        'pending'   => 'Belum Verifikasi',
        'submitted' => 'Menunggu Review',
        'verified'  => 'Terverifikasi',
        'rejected'  => 'Ditolak',
    ];

    public const VERIFICATION_STEPS = [
        1 => 'ktp',
        2 => 'bank',
        3 => 'npwp',
    ];

    // Tier discount defaults
    public const TIER_DISCOUNTS = [
        'distributor' => 20,
        'affiliate'   => 0,
    ];

    /**
     * Commission rates — FAFGEN Affiliate System:
     *
     * DISTRIBUTOR (tier: distributor):
     *   - 20% direct commission dari penjualan sendiri via link referral
     *   - Override commission dari affiliate bawahan (bedasarkan tier affiliate):
     *       Basic (7%)    → Distributor override 13%
     *       Growth (10%)  → Distributor override 10%
     *       Champion (15%)→ Distributor override  5%
     *
     * AFFILIATE (tier: affiliate, agent_tier: basic/growth/champion):
     *   - Basic:   7%  (sales < Rp 10jt/bulan)
     *   - Growth:  10% (sales Rp 10-15jt/bulan) — DEFAULT untuk yang baru daftar
     *   - Champion: 15% (sales >= Rp 15jt/bulan)
     *
     * Perhitungan komisi dihitung dari TOTAL PENJUALAN BULANAN saat tutup buku (tanggal 25),
     * BUKAN per-transaksi.
     */
    public const COMMISSION_RATES = [
        'distributor_direct'   => 20,
        'distributor_override_basic'      => 13,  // dari affiliate basic
        'distributor_override_growth'     => 10,  // dari affiliate growth
        'distributor_override_champion'   => 5,   // dari affiliate champion
        'affiliate_basic'      => 7,
        'affiliate_growth'     => 10,  // DEFAULT untuk yang baru daftar
        'affiliate_champion'   => 15,
    ];

    /** Flat commission rate for growth tier (new affiliates default) */
    public const COMMISSION_RATE = 10;

    /** Minimum monthly sales to qualify for commission (Rp 10jt) */
    public const COMMISSION_THRESHOLD = 10_000_000;

    /**
     * Monthly sales thresholds (IDR) for affiliate sub-tier evaluation.
     */
    public const AFFILIATE_TIER_THRESHOLDS = [
        'growth'   => 10_000_000,  // Rp 10 jt
        'champion' => 15_000_000,  // Rp 15 jt
    ];

    public const TIER_LABELS = [
        'distributor' => 'FAFGEN Distributor',
        'affiliate'   => 'FAFGEN Affiliate',
    ];

    public const AFFILIATE_SUB_TIER_LABELS = [
        'basic'    => 'Basic (7%)',
        'growth'   => 'Growth (10%)',
        'champion' => 'Champion (15%)',
    ];

    /**
     * Get the current direct commission rate for this affiliate.
     */
    public function getCurrentCommissionRate(): float
    {
        if ($this->tier === 'distributor') {
            return \App\Services\AffiliateRates::distributorDirect();
        }

        return \App\Services\AffiliateRates::affiliateRate($this->agent_tier ?? \App\Services\AffiliateRates::startLevel());
    }

    /**
     * Proyeksi komisi langsung periode berjalan (26-25).
     * Dihitung dengan fungsi yang sama dengan tutup buku (penjualan periode -> level -> persen),
     * jadi angkanya sama dengan yang nanti dibayarkan selama penjualan tidak berubah.
     */
    public function getProjectedCommission(): float
    {
        $service = app(\App\Services\AffiliateCommissionService::class);
        $sales = $service->salesFor($this->id, \App\Support\CommissionPeriod::current());
        if ($sales <= 0) return 0;

        return round($sales * \App\Services\AffiliateCommissionService::directRate($this, $sales) / 100, 2);
    }

    /**
     * Get the override rate a distributor gets from an affiliate child.
     * Returns: Basic=13%, Growth=10%, Champion=5%
     *
     * NOTE: This is a distributor concern. Call via Distributor::getOverrideRate().
     */
    public static function getOverrideRate(string $agentTier): float
    {
        return \App\Services\AffiliateRates::overrideRate($agentTier);
    }

    /**
     * Proyeksi override commission dari affiliate bawahan.
     * NOTE: Perhitungan tim (override) sebaiknya dilakukan di Distributor model
     *       agar tidak tercampur concern affiliate vs distributor.
     */
    public function getProjectedOverrideCommission(): float
    {
        // Delegate ke distributor jika ada
        if ($this->distributor) {
            return $this->distributor->getOverrideCommissionFrom($this);
        }
        return 0;
    }

    /**
     * Team monthly sales — untuk distributor, ini sales affiliate bawahan.
     * NOTE: Sebaiknya dihitung dari Distributor model.
     */
    public function getTeamMonthlySales(): float
    {
        if ($this->distributor) {
            return $this->distributor->getTeamSales();
        }
        return $this->monthly_valid_sales;
    }

    /**
     * Proyeksi total komisi (direct + override).
     * NOTE: Override hanya berlaku jika affiliate punya distributor parent.
     */
    public function getProjectedTotalCommission(): float
    {
        return $this->getProjectedCommission() + $this->getProjectedOverrideCommission();
    }

    /**
     * Sidik jari NIK (HMAC-SHA256 dengan kunci aplikasi). NIK sendiri tersimpan terenkripsi dan tidak bisa
     * dicari; hash ini dipakai untuk mendeteksi satu KTP yang dipakai di dua akun.
     */
    public static function hashKtp(string $nik): string
    {
        return hash_hmac('sha256', preg_replace('/\D+/', '', $nik), (string) config('app.key'));
    }

    public function getSubTierLabelAttribute(): string
    {
        if ($this->tier !== 'affiliate') return '';
        $level = $this->agent_tier ?? \App\Services\AffiliateRates::startLevel();

        return \App\Services\AffiliateRates::levelName($level) . ' (' . \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::affiliateRate($level)) . '%)';
    }

    // ─── Relationships ───

    public function user()
    {
        return $this->belongsTo(\App\Models\User\User::class);
    }

    /**
     * Distributor parent dari affiliate ini.
     */
    public function distributor()
    {
        return $this->belongsTo(\App\Models\Distributor\Distributor::class, 'distributor_id');
    }

    public function commissions()
    {
        return $this->hasMany(AffiliateCommission::class);
    }

    public function parent()
    {
        return $this->belongsTo(Affiliate::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Affiliate::class, 'parent_id');
    }

    public function orders()
    {
        return $this->hasMany(\App\Models\Ecommerce\Order::class, 'affiliate_id');
    }

    // ─── Scopes ───

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDistributors($query)
    {
        return $query->where('tier', 'distributor');
    }

    public function scopeAffiliators($query)
    {
        return $query->where('tier', 'affiliate');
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

    public function getReferralLinkAttribute(): string
    {
        return route('referral.redirect', $this->referral_code);
    }

    public function getTierLabelAttribute(): string
    {
        return self::TIER_LABELS[$this->tier] ?? $this->tier;
    }

    public function getRootDistributor(): ?Affiliate
    {
        if ($this->tier === 'distributor') return $this;
        $parent = $this->parent;
        while ($parent) {
            if ($parent->tier === 'distributor') return $parent;
            $parent = $parent->parent;
        }
        return null;
    }

    public function getChainAttribute(): array
    {
        $chain = [];
        $current = $this;
        while ($current) {
            array_unshift($chain, $current);
            $current = $current->parent;
        }
        return $chain;
    }

    public function getHasPayoutInfoAttribute(): bool
    {
        return $this->bank_name && $this->bank_account && $this->account_holder;
    }

    public function getBankSummaryAttribute(): ?string
    {
        if (!$this->bank_name || !$this->bank_account) return null;
        return "{$this->bank_name} - {$this->bank_account} (a.n. {$this->account_holder})";
    }

    public function getHasNpwpAttribute(): bool
    {
        return !empty($this->npwp);
    }

    // ─── Verification helpers ───

    public function getIsVerifiedAttribute(): bool
    {
        return $this->verification_status === self::VERIFICATION_VERIFIED;
    }

    public function getIsPendingVerificationAttribute(): bool
    {
        return $this->verification_status === self::VERIFICATION_PENDING;
    }

    public function getIsAwaitingReviewAttribute(): bool
    {
        return $this->verification_status === self::VERIFICATION_SUBMITTED;
    }

    public function getIsRejectedAttribute(): bool
    {
        return $this->verification_status === self::VERIFICATION_REJECTED;
    }

    public function getNeedsVerificationAttribute(): bool
    {
        return $this->verification_status === self::VERIFICATION_PENDING
            || $this->verification_status === self::VERIFICATION_REJECTED;
    }

    public function getVerificationStepAttribute(): int
    {
        // Fresh affiliate = belum punya nickname (verifikasi baru, bukan migrasi dari sistem lama)
        $isFreshAffiliate = !$this->nickname;
        $hasIdentity   = $this->nickname && $this->gender && $this->birth_date;
        // KTP valid hanya kalau identitas juga sudah lengkap
        $hasKtp        = $hasIdentity && $this->ktp_number && $this->ktp_photo_path;
        // Payment info: untuk fresh affiliate, cek langsung field-field yang diperlukan
        $hasPayment    = $this->bank_name && $this->bank_account && $this->account_holder;
        $hasSosmed     = $this->tiktok_username || $this->instagram_username
                       || $this->youtube_url || $this->facebook_url || $this->threads_url;
        $hasExperience = $this->has_affiliate_experience === true || $this->has_affiliate_experience === 1;
        $hasCommitment = $this->commit_no_spam === true && $this->commit_no_false_claim === true
                       && $this->commit_follow_rules === true && $this->commit_use_official_material === true;

        if ($hasCommitment)  return 6;
        if ($hasExperience) return 5;
        if ($hasSosmed)     return 4;
        if ($hasPayment)    return 3;
        if ($hasKtp)        return 2;
        if ($hasIdentity)   return 1;
        return 0;
    }

    public function getVerificationStatusLabelAttribute(): string
    {
        return self::VERIFICATION_STATUS_LABELS[$this->verification_status] ?? $this->verification_status;
    }
}
