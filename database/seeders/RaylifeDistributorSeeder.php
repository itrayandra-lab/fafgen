<?php

namespace Database\Seeders;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use App\Services\AffiliateRates;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Distributor internal "RayLife": parent bawaan untuk affiliate yang mendaftar tanpa kode undangan.
 * Hanya untuk pencatatan, tidak menerima payout dan tidak punya link undangan.
 * Aman dijalankan berulang: yang sudah ada tidak diubah.
 */
class RaylifeDistributorSeeder extends Seeder
{
    private const NOTE = 'Parent default — affiliate tanpa kode referral masuk ke sini';

    public function run(): void
    {
        // Akun ini tidak untuk login: password acak yang tidak diketahui siapa pun
        $user = User::firstOrCreate(
            ['email' => 'raylife@raylife.id'],
            ['name' => 'FAFGEN', 'username' => 'raylife', 'password' => Hash::make(Str::random(40)), 'role' => 'user']
        );

        Affiliate::firstOrCreate(['user_id' => $user->id], [
            'tier' => 'distributor',
            'agent_tier' => AffiliateRates::startLevel(),
            'referral_code' => Affiliate::generateReferralCode('RayLife'),
            'channel' => 'raylife',
            'discount_percent' => 20,
            'commission_rate' => 20,
            'monthly_valid_sales' => 0,
            'status' => 'active',
            'notes' => self::NOTE,
        ]);

        Distributor::firstOrCreate(['user_id' => $user->id], [
            'referral_code' => Distributor::generateReferralCode('RayLife'),
            'channel' => 'raylife',
            'status' => 'active',
            'notes' => self::NOTE,
        ]);

        $this->command?->info('Distributor internal RayLife siap (raylife@raylife.id).');
    }
}
