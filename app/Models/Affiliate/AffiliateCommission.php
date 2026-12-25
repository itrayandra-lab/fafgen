<?php

namespace App\Models\Affiliate;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ecommerce\Order;

class AffiliateCommission extends Model
{
    protected $fillable = [
        'affiliate_id', 'order_id', 'order_total',
        'commission_percent', 'commission_type', 'commission_amount',
        'status', 'paid_at', 'void_at', 'period', 'source_affiliate_id', 'note',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'void_at' => 'datetime',
    ];

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getCommissionAmountFormattedAttribute(): string
    {
        return formatRupiah($this->commission_amount);
    }
}
