<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'type', 'scope', 'value', 'min_purchase',
        'max_discount', 'usage_limit', 'usage_count', 'usage_limit_per_user',
        'is_active', 'valid_from', 'valid_until',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            });
    }

    public function isForShipping(): bool
    {
        return $this->scope === 'shipping';
    }

    /**
     * Base amount the discount percentage/cap is calculated against:
     * product subtotal for product-scope vouchers, shipping cost for shipping-scope vouchers.
     */
    public function discountBase(float $subtotal, float $shippingCost): float
    {
        return $this->isForShipping() ? $shippingCost : $subtotal;
    }

    public function calculateDiscount(float $subtotal, float $shippingCost): float
    {
        $base = $this->discountBase($subtotal, $shippingCost);

        if ($base <= 0) {
            return 0;
        }

        if ($this->type === 'percentage') {
            $discount = $base * ((float) $this->value / 100);
            if ($this->max_discount) {
                $discount = min($discount, (float) $this->max_discount);
            }
        } else {
            $discount = (float) $this->value;
        }

        return min($discount, $base);
    }

    /**
     * Validate voucher eligibility against the current cart. Returns a
     * translated error message key/string, or null when the voucher may be applied.
     */
    public function validationError(float $subtotal, ?int $userId): ?string
    {
        if (!$this->is_active) {
            return __('messages.checkout_voucher_not_found');
        }
        if ($this->valid_from && now()->lt($this->valid_from)) {
            return __('messages.checkout_voucher_not_valid_yet');
        }
        if ($this->valid_until && now()->gt($this->valid_until)) {
            return __('messages.checkout_voucher_expired');
        }
        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) {
            return __('messages.checkout_voucher_usage_limit_reached');
        }
        if ($this->usage_limit_per_user && $userId) {
            $userUsage = VoucherUsage::where('voucher_id', $this->id)
                ->where('user_id', $userId)
                ->count();
            if ($userUsage >= $this->usage_limit_per_user) {
                return __('messages.checkout_voucher_already_used');
            }
        }
        if ($this->min_purchase && $subtotal < $this->min_purchase) {
            return __('messages.checkout_voucher_min_purchase', ['amount' => formatRupiah($this->min_purchase)]);
        }

        return null;
    }
}
