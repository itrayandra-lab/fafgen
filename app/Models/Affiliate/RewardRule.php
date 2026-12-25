<?php

namespace App\Models\Affiliate;

use Illuminate\Database\Eloquent\Model;

class RewardRule extends Model
{
    protected $fillable = [
        'name',
        'threshold_amount',
        'reward_type',
        'fixed_value',
        'reward_rate',
        'max_value',
        'is_active',
    ];

    protected $casts = [
        'threshold_amount' => 'decimal:2',
        'fixed_value'      => 'decimal:2',
        'reward_rate'      => 'decimal:2',
        'max_value'        => 'decimal:2',
        'is_active'        => 'boolean',
    ];

    public function ledgerEntries()
    {
        return $this->hasMany(RewardLedger::class);
    }

    /**
     * Calculate the reward value based on sales amount.
     */
    public function calculateReward(float $salesAmount): float
    {
        if ($this->reward_type === 'fixed') {
            return (float) $this->fixed_value;
        }

        // percentage
        $reward = $salesAmount * ($this->reward_rate / 100);
        if ($this->max_value > 0) {
            $reward = min($reward, (float) $this->max_value);
        }

        return round($reward);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
