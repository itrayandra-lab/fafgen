<?php

namespace App\Models\Affiliate;

use Illuminate\Database\Eloquent\Model;

class RewardLedger extends Model
{
    protected $table = 'reward_ledger';

    protected $fillable = [
        'affiliate_id',
        'period',
        'sales_amount',
        'reward_rule_id',
        'reward_value',
        'status',
        'issued_at',
    ];

    protected $casts = [
        'sales_amount' => 'decimal:2',
        'reward_value' => 'decimal:2',
        'issued_at'    => 'datetime',
    ];

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function rewardRule()
    {
        return $this->belongsTo(RewardRule::class);
    }
}
