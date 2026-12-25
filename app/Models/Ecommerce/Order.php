<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User\User;
use App\Models\Affiliate\Affiliate;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'affiliate_id', 'referral_code',
        'status', 'mode_used', 'delivery_method', 'subtotal', 'shipping_cost',
        'voucher_code', 'voucher_discount',
        'shipping_voucher_code', 'shipping_voucher_discount',
        'shipping_courier', 'shipping_service',
        'shipping_etd', 'shipping_awb', 'rajaongkir_destination_id', 'shipping_weight',
        'total', 'payment_status', 'payment_gateway', 'payment_type',
        'payment_external_id', 'payment_url', 'snap_token', 'payment_expired_at',
        'payment_callback_data', 'shipping_address', 'shipping_street', 'shipping_city',
        'shipping_district', 'shipping_village', 'shipping_province',
        'province_code', 'city_code', 'district_code', 'village_code',
        'shipping_postal_code', 'phone', 'recipient_name', 'notes', 'paid_at', 'shipped_at',
        'delivered_at', 'cancelled_at', 'cancellation_reason',
        'pos_transaction_id', 'pos_transaction_code', 'sync_status', 'sync_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'payment_expired_at' => 'datetime',
        'sync_at' => 'datetime',
        'stock_reserved' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function voucherUsages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'Belum Bayar',
            'confirmed', 'processing' => 'Sedang diproses',   // "confirmed" = data lama sebelum tahap itu ditiadakan
            'shipped' => $this->isPickup() ? 'Siap diambil' : 'Dikirim',
            'delivered' => $this->isPickup() ? 'Sudah diambil' : 'Selesai',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kadaluarsa',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'warning',
            'confirmed', 'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            'expired' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Check if payment is still pending and not expired
     */
    public function isPaymentPending(): bool
    {
        return $this->payment_status === 'unpaid'
            && $this->status === 'pending_payment'
            && (!$this->payment_expired_at || now()->lt($this->payment_expired_at));
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled' || $this->cancelled_at !== null;
    }

    /**
     * Check if order is a factory pickup (no shipping/courier involved)
     */
    public function isPickup(): bool
    {
        return $this->delivery_method === 'pickup';
    }

    /**
     * Get remaining time for payment in seconds, returns null if expired
     */
    public function getPaymentRemainingSeconds(): ?int
    {
        if (!$this->payment_expired_at || now()->gte($this->payment_expired_at)) {
            return null;
        }
        return (int) now()->diffInSeconds($this->payment_expired_at, false);
    }

    /**
     * Format remaining time for display
     */
    public function getPaymentRemainingFormatted(): string
    {
        $seconds = $this->getPaymentRemainingSeconds();

        if ($seconds === null) {
            return 'Expired';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }

    /**
     * Generate tracking URL based on courier
     */
    public function getTrackingUrlAttribute(): ?string
    {
        if (!$this->shipping_awb || !$this->shipping_courier) {
            return null;
        }

        $courier = strtolower($this->shipping_courier);
        $awb = $this->shipping_awb;

        return match ($courier) {
            'jne' => 'https://www.jne.co.id/id/tracking/trace?awb=' . urlencode($awb),
            'jnt', 'j&t', 'jet' => 'https://jet.co.id/track/' . urlencode($awb),
            'tiki' => 'https://tiki.id/track-and-trace.html?trackingId=' . urlencode($awb),
            'pos', 'pos indonesia' => 'https://www.posindonesia.co.id/track',
            'sicepat' => 'https://sicepat.com/track/' . urlencode($awb),
            'anteraja' => 'https://anteraja.id/track',
            'ninja', 'ninja express' => 'https://ninjaxpress.co.id/track',
            'grab' => 'https://www.grab.com/id/track/',
            'gojek' => 'https://g.co/trackme',
            'borzo' => 'https://borzo.co.id/track/',
            'delhivery' => 'https://www.delhivery.com/track/package/' . urlencode($awb),
            default => null,
        };
    }

    /**
     * Check if order has tracking number
     */
    public function getHasTrackingAttribute(): bool
    {
        return !empty($this->shipping_awb);
    }

    /**
     * Get courier display name
     */
    public function getCourierNameAttribute(): ?string
    {
        if (!$this->shipping_courier) {
            return null;
        }

        $courier = strtolower($this->shipping_courier);

        return match ($courier) {
            'jne' => 'JNE',
            'jnt', 'j&t', 'jet' => 'J&T Express',
            'tiki' => 'TIKI',
            'pos', 'pos indonesia' => 'POS Indonesia',
            'sicepat' => 'SiCepat',
            'anteraja' => 'AnterAja',
            'ninja', 'ninja express' => 'Ninja Express',
            'grab' => 'GrabExpress',
            'gojek' => 'Gojek',
            'borzo' => 'Borzo',
            'delhivery' => 'Delhivery',
            default => strtoupper($this->shipping_courier),
        };
    }
}
