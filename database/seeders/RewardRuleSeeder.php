<?php

namespace Database\Seeders;

use App\Models\Affiliate\RewardRule;
use Illuminate\Database\Seeder;

class RewardRuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'name' => 'Hadiah Langsung Starter',
                'threshold_amount' => 5000000,
                'reward_type' => 'fixed',
                'fixed_value' => 50000,
                'reward_rate' => 0,
                'max_value' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Hadiah Langsung Growth',
                'threshold_amount' => 10000000,
                'reward_type' => 'fixed',
                'fixed_value' => 150000,
                'reward_rate' => 0,
                'max_value' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Performance Achiever',
                'threshold_amount' => 15000000,
                'reward_type' => 'percentage',
                'fixed_value' => 0,
                'reward_rate' => 2,
                'max_value' => 500000,
                'is_active' => true,
            ],
            [
                'name' => 'Top Performance',
                'threshold_amount' => 30000000,
                'reward_type' => 'percentage',
                'fixed_value' => 0,
                'reward_rate' => 2.5,
                'max_value' => 1000000,
                'is_active' => true,
            ],
        ];

        foreach ($rules as $rule) {
            RewardRule::updateOrCreate(
                ['name' => $rule['name']],
                $rule
            );
        }
    }
}
