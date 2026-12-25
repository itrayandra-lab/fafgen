<?php

namespace App\Models\Ecommerce;

use App\Models\Media;
use App\Services\Fafra\Plan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'category_id', 'brand', 'price',
        'discount_price', 'stock', 'weight', 'image', 'lynk_id_link',
        'status', 'is_featured', 'needs', 'cost_price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'needs' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Decrement stock with database locking (race condition handling)
     * Returns true if success, false if stok tidak cukup
     */
    public function decrementStock(int $quantity): bool
    {
        return \DB::transaction(function () use ($quantity) {
            $product = self::lockForUpdate()->find($this->id);

            if ($product->stock < $quantity) {
                return false;
            }

            $product->decrement('stock', $quantity);

            return true;
        });
    }

    public function getPriceFormattedAttribute(): string
    {
        return formatRupiah($this->price);
    }

    public function getDiscountPriceFormattedAttribute(): ?string
    {
        if ($this->discount_price) {
            return formatRupiah($this->discount_price);
        }

        return null;
    }

    public function media()
    {
        return $this->hasMany(Media::class, 'model_id')
            ->where('model_type', 'App\\Models\\Ecommerce\\Product')
            ->where('collection_name', 'product_images');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            if (str_starts_with($this->image, 'img/')) {
                return asset($this->image); // foto bawaan katalog di public/img
            }

            return Storage::url($this->image);
        }

        // Fallback to media table (Spatie Media Library)
        $media = $this->media->first();
        if ($media) {
            return asset('storage/'.$media->id.'/'.$media->file_name);
        }

        if (Plan::enabled()) {
            return asset('img/fafra/foto-menyusul.svg');
        }

        return 'https://placehold.co/400x400/f8f9fa/6c757d?text=No+Image';
    }

    public function getShopeeUrlAttribute(): ?string
    {
        if (! $this->lynk_id_link) {
            return null;
        }
        $url = $this->lynk_id_link;
        $separator = str_contains($url, '?') ? '&' : '?';

        return $url.$separator.'utm_source=raylife&utm_medium=referral&utm_campaign=phase1';
    }

    public function getEffectivePriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    /**
     * Check if product has weight set
     */
    public function getHasWeightAttribute(): bool
    {
        return $this->weight !== null && $this->weight > 0;
    }

    /**
     * Get weight formatted with unit
     */
    public function getWeightFormattedAttribute(): ?string
    {
        if (! $this->has_weight) {
            return null;
        }

        return $this->weight.' g';
    }

    /**
     * Get weight status for display
     */
    public function getWeightStatusAttribute(): array
    {
        if (! $this->has_weight) {
            return [
                'status' => 'warning',
                'label' => 'BELUM ISI',
                'icon' => '⚠️',
                'text_class' => 'text-danger font-semibold',
            ];
        }

        return [
            'status' => 'ok',
            'label' => $this->weight_formatted,
            'icon' => '✅',
            'text_class' => 'text-success',
        ];
    }
}
