<?php

namespace App\Models\Affiliate;

use Illuminate\Database\Eloquent\Model;

/** Level affiliate yang dikelola admin. Dibaca perhitungan lewat App\Services\AffiliateRates. */
class AffiliateTier extends Model
{
    protected $table = 'affiliate_tiers';

    protected $fillable = ['key', 'name', 'min_sales', 'commission_rate', 'override_rate', 'is_start', 'sort_order'];

    protected $casts = [
        'min_sales' => 'float',
        'commission_rate' => 'float',
        'override_rate' => 'float',
        'is_start' => 'boolean',
    ];
}
