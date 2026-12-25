<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ecommerce\Product;

class LinktreeLink extends Model
{
    protected $fillable = [
        'linktree_page_id', 'title', 'subtitle', 'url', 'icon',
        'icon_color', 'type', 'product_id', 'is_featured', 'position', 'is_active',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(LinktreePage::class, 'linktree_page_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the URL with referral code appended for product links.
     */
    public function getTrackedUrlAttribute(): string
    {
        if ($this->type === 'product' || $this->type === 'store') {
            $refCode = $this->page?->affiliate?->referral_code;
            if ($refCode) {
                $separator = str_contains($this->url, '?') ? '&' : '?';
                return $this->url . $separator . 'ref=' . $refCode;
            }
        }
        return $this->url;
    }
}
