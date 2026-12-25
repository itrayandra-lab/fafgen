<?php

namespace Database\Seeders;

use App\Models\Fafra\Tier;
use Illuminate\Database\Seeder;

class FafraRankSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('fafra.tiers') as $row) {
            Tier::firstOrCreate(['level' => $row['level']], $row);
        }
    }
}
