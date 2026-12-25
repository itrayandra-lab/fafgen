<?php

namespace App\Models\Dropship;

use App\Models\User\User;
use App\Models\Ecommerce\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DropshipOrder extends Model
{
    protected $fillable = [
        'order_number',
        'dropshipper_id',
        'user_id',
        'items',
        'subtotal',
        'shipping_cost',
        'discount_percent',
        'total',
        'resi_path',
        'resi_filename',
        'platform_source',
        'external_order_id',
        'snap_token',
        'payment_url',
        'payment_expired_at',
        'payment_type',
        'payment_external_id',
        'payment_status',
        'payment_proof_path',
        'payment_amount',
        'payment_confirmed_by',
        'payment_confirmed_at',
        'shipping_courier',
        'shipping_service',
        'shipping_awb',
        'shipped_at',
        'status',
        'admin_notes',
        'customer_notes',
    ];

    protected $casts = [
        'items' => 'array',
        'stock_reserved' => 'boolean',
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'total' => 'decimal:2',
        'payment_amount' => 'decimal:2',
        'payment_expired_at' => 'datetime',
        'payment_confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
    ];

    // Status constants
    public const STATUS_PENDING_PAYMENT    = 'pending_payment';
    public const STATUS_PAYMENT_SUBMITTED  = 'payment_submitted';
    public const STATUS_CONFIRMED          = 'confirmed';
    public const STATUS_PROCESSING         = 'processing';
    public const STATUS_SHIPPED           = 'shipped';
    public const STATUS_DELIVERED         = 'delivered';
    public const STATUS_CANCELLED         = 'cancelled';

    // Payment status constants
    public const PAYMENT_UNPAID    = 'unpaid';
    public const PAYMENT_PAID     = 'paid';
    public const PAYMENT_CONFIRMED = 'confirmed';

    public const STATUS_LABELS = [
        self::STATUS_PENDING_PAYMENT   => 'Menunggu Pembayaran',
        self::STATUS_PAYMENT_SUBMITTED => 'Bukti Bayar Diupload',
        self::STATUS_CONFIRMED        => 'Dikonfirmasi',
        self::STATUS_PROCESSING       => 'Diproses',
        self::STATUS_SHIPPED          => 'Dikirim',
        self::STATUS_DELIVERED        => 'Selesai',
        self::STATUS_CANCELLED        => 'Dibatalkan',
    ];

    public const PAYMENT_STATUS_LABELS = [
        self::PAYMENT_UNPAID     => 'Belum Bayar',
        self::PAYMENT_PAID       => 'Sudah Bayar',
        self::PAYMENT_CONFIRMED  => 'Dikonfirmasi',
    ];

    // Relationships

    public function dropshipper(): BelongsTo
    {
        return $this->belongsTo(Dropshipper::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_confirmed_by');
    }

    // Scopes

    public function scopePending($query)
    {
        return $query->whereIn('status', [
            self::STATUS_PENDING_PAYMENT,
            self::STATUS_PAYMENT_SUBMITTED,
        ]);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            self::STATUS_CANCELLED,
            self::STATUS_DELIVERED,
        ]);
    }

    // Helpers

    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        do {
            $number = 'DO-' . $date . '-' . strtoupper(Str::random(4));
        } while (self::where('order_number', $number)->exists());

        return $number;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUS_LABELS[$this->payment_status] ?? $this->payment_status;
    }

    public function getItemsCountAttribute(): int
    {
        $items = $this->items ?? [];
        return collect($items)->sum('quantity');
    }

    public function getItemsFormattedAttribute(): array
    {
        $items = $this->items ?? [];
        return collect($items)->map(function ($item) {
            return [
                'product_name' => $item['product_name'] ?? 'Unknown',
                'quantity' => $item['quantity'] ?? 0,
                'product_price' => formatRupiah($item['product_price'] ?? 0),
                'subtotal' => formatRupiah($item['subtotal'] ?? 0),
            ];
        })->toArray();
    }

    public function getHasResiAttribute(): bool
    {
        return !empty($this->resi_path);
    }

    public function getResiUrlAttribute(): ?string
    {
        return $this->resi_path ? route('dropship.orders.resi', $this->order_number) : null;
    }

    /** New uploads live on the private disk; older ones are still on the public disk. */
    public function resiFilePath(): ?string
    {
        foreach (['local', 'public'] as $disk) {
            if ($this->resi_path && Storage::disk($disk)->exists($this->resi_path)) {
                return Storage::disk($disk)->path($this->resi_path);
            }
        }

        return null;
    }

    public function getShippingAwbUrlAttribute(): ?string
    {
        if (!$this->shipping_awb) return null;

        // Generate tracking URL based on courier
        $courier = strtolower($this->shipping_courier ?? '');
        return match($courier) {
            'jne' => 'https://checkjne.com/?resi=' . $this->shipping_awb,
            'jnt', 'j&t' => 'https://jet.co.id/track/' . $this->shipping_awb,
            'sicepat' => 'https://sicepat.com/track/' . $this->shipping_awb,
            'pos' => 'https://www.posindonesia.co.id/track',
            default => null,
        };
    }
}
