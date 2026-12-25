<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->string('type', 20)->default('text');
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('group');
            $table->index('key');
        });

        // Seed default commission settings
        $this->seedDefaults();
    }

    private function seedDefaults()
    {
        \DB::table('settings')->insert([
            // Commission Rates
            [
                'key' => 'commission_distributor_direct',
                'value' => '20',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Komisi Distributor Direct',
                'description' => 'Komisi langsung distributor dari penjualan sendiri (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_affiliate_basic',
                'value' => '7',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Komisi Affiliate Basic',
                'description' => 'Komisi affiliate tier Basic (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_affiliate_growth',
                'value' => '10',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Komisi Affiliate Growth',
                'description' => 'Komisi affiliate tier Growth (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_affiliate_champion',
                'value' => '15',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Komisi Affiliate Champion',
                'description' => 'Komisi affiliate tier Champion (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Override Commission (Distributor dapat dari affiliate bawahan)
            [
                'key' => 'commission_override_basic',
                'value' => '13',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Override dari Affiliate Basic',
                'description' => 'Komisi distributor dari affiliate Basic bawahan (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_override_growth',
                'value' => '10',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Override dari Affiliate Growth',
                'description' => 'Komisi distributor dari affiliate Growth bawahan (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'commission_override_champion',
                'value' => '5',
                'group' => 'commission',
                'type' => 'number',
                'label' => 'Override dari Affiliate Champion',
                'description' => 'Komisi distributor dari affiliate Champion bawahan (%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Tier Thresholds
            [
                'key' => 'tier_threshold_growth',
                'value' => '10000000',
                'group' => 'tier',
                'type' => 'number',
                'label' => 'Threshold Growth',
                'description' => 'Minimum penjualan per bulan untuk tier Growth (Rp)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'tier_threshold_champion',
                'value' => '15000000',
                'group' => 'tier',
                'type' => 'number',
                'label' => 'Threshold Champion',
                'description' => 'Minimum penjualan per bulan untuk tier Champion (Rp)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'tier_threshold_basic',
                'value' => '0',
                'group' => 'tier',
                'type' => 'number',
                'label' => 'Threshold Basic',
                'description' => 'Minimum penjualan per bulan untuk tier Basic (Rp)',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Tier Auto Upgrade
            [
                'key' => 'tier_auto_upgrade',
                'value' => '1',
                'group' => 'tier',
                'type' => 'boolean',
                'label' => 'Auto Upgrade Tier',
                'description' => 'Otomatis naikkan tier berdasarkan penjualan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'tier_auto_downgrade',
                'value' => '1',
                'group' => 'tier',
                'type' => 'boolean',
                'label' => 'Auto Downgrade Tier',
                'description' => 'Otomatis turunkan tier jika penjualan di bawah threshold',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
