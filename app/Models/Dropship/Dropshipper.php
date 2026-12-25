<?php

namespace App\Models\Dropship;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Dropshipper extends Model
{
    protected $fillable = [
        'user_id',
        'dropshipper_code',
        'store_name',
        'platform',        // Legacy - single platform (for compatibility)
        'platforms',       // JSON array - multiple platforms
        'platform_other', // Custom platform if "lainnya" selected
        'discount_percent',
        'status',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected $casts = [
        'discount_percent' => 'decimal:2',
        'approved_at' => 'datetime',
        'platforms' => 'array', // Auto-cast JSON to array
    ];

    // Status constants
    public const STATUS_PENDING    = 'pending';
    public const STATUS_ACTIVE     = 'active';
    public const STATUS_SUSPENDED  = 'suspended';

    public const STATUS_LABELS = [
        self::STATUS_PENDING   => 'Menunggu Approval',
        self::STATUS_ACTIVE    => 'Aktif',
        self::STATUS_SUSPENDED => 'Di Suspend',
    ];

    // Platform constants
    public const PLATFORM_TIKTOK    = 'tiktok';
    public const PLATFORM_SHOPEE    = 'shopee';
    public const PLATFORM_INSTAGRAM = 'instagram';
    public const PLATFORM_FACEBOOK  = 'facebook';
    public const PLATFORM_LAZADA    = 'lazada';
    public const PLATFORM_TOKOPEDIA = 'tokopedia';
    public const PLATFORM_WHATSAPP  = 'whatsapp';
    public const PLATFORM_LAINNYA   = 'lainnya';

    public const PLATFORM_LABELS = [
        self::PLATFORM_TIKTOK    => 'TikTok Shop',
        self::PLATFORM_SHOPEE    => 'Shopee',
        self::PLATFORM_INSTAGRAM => 'Instagram',
        self::PLATFORM_FACEBOOK  => 'Facebook',
        self::PLATFORM_LAZADA    => 'Lazada',
        self::PLATFORM_TOKOPEDIA => 'Tokopedia',
        self::PLATFORM_WHATSAPP  => 'WhatsApp Store',
        self::PLATFORM_LAINNYA   => 'Lainnya',
    ];

    public const PLATFORM_ICONS = [
        self::PLATFORM_TIKTOK    => '🎵',
        self::PLATFORM_SHOPEE    => '🛒',
        self::PLATFORM_INSTAGRAM => '📷',
        self::PLATFORM_FACEBOOK  => '👥',
        self::PLATFORM_LAZADA    => '📦',
        self::PLATFORM_TOKOPEDIA => '🛍️',
        self::PLATFORM_WHATSAPP  => '💬',
        self::PLATFORM_LAINNYA   => '✨',
    ];

    // Relationships

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(DropshipOrder::class);
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // Helpers

    public static function generateCode(): string
    {
        do {
            $code = 'DS-' . strtoupper(Str::random(6));
        } while (self::where('dropshipper_code', $code)->exists());

        return $code;
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Get platform label (single - legacy)
     */
    public function getPlatformLabelAttribute(): string
    {
        // Priority: use platforms array if available
        if (!empty($this->platforms)) {
            return $this->getPlatformsLabelAttribute();
        }
        return self::PLATFORM_LABELS[$this->platform] ?? $this->platform ?? '-';
    }

    /**
     * Get platforms labels (multiple)
     */
    public function getPlatformsLabelAttribute(): string
    {
        if (empty($this->platforms)) {
            return $this->platform ? (self::PLATFORM_LABELS[$this->platform] ?? $this->platform) : '-';
        }

        $labels = [];
        foreach ($this->platforms as $platform) {
            if ($platform === self::PLATFORM_LAINNYA && $this->platform_other) {
                $labels[] = $this->platform_other;
            } else {
                $labels[] = self::PLATFORM_LABELS[$platform] ?? $platform;
            }
        }

        return implode(', ', $labels);
    }

    /**
     * Get platforms as array
     */
    public function getPlatformsArrayAttribute(): array
    {
        if (!empty($this->platforms)) {
            return $this->platforms;
        }
        return $this->platform ? [$this->platform] : [];
    }

    /**
     * Check if has specific platform
     */
    public function hasPlatform(string $platform): bool
    {
        return in_array($platform, $this->platformsArray);
    }

    /**
     * Check if has "lainnya" platform
     */
    public function hasOtherPlatform(): bool
    {
        return in_array(self::PLATFORM_LAINNYA, $this->platformsArray);
    }

    /**
     * Get platform badges for display
     */
    public function getPlatformBadgesAttribute(): array
    {
        $badges = [];
        foreach ($this->platformsArray as $platform) {
            $label = $platform === self::PLATFORM_LAINNYA
                ? ($this->platform_other ?? 'Lainnya')
                : (self::PLATFORM_LABELS[$platform] ?? $platform);

            $badges[] = [
                'platform' => $platform,
                'label' => $label,
                'icon' => self::PLATFORM_ICONS[$platform] ?? '✨',
            ];
        }
        return $badges;
    }

    public function getTotalOrdersAttribute(): int
    {
        return $this->orders()->count();
    }

    public function getTotalPenjualanAttribute(): float
    {
        return $this->orders()
            ->whereIn('payment_status', ['paid', 'confirmed'])
            ->sum('total');
    }
}
