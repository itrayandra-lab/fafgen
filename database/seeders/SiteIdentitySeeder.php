<?php

namespace Database\Seeders;

use App\Models\SiteIdentity;
use Illuminate\Database\Seeder;

class SiteIdentitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if already seeded
        if (SiteIdentity::count() > 0) {
            return;
        }

        // Seed default warehouse - Gudang Utama Bandung
        SiteIdentity::create([
            'name' => 'Gudang Utama Bandung',
            'city_id' => '23', // Bandung - Raja Ongkir city ID
            'city_name' => 'Bandung',
            'komerce_destination_id' => 5142,   // Margaasih, Kab. Bandung (tujuan Komerce untuk hitung ongkir)
            'province_name' => 'Jawa Barat',
            'address' => 'Nanjung Industrial Park, Jl. Terusan Nanjung Kav.9, Sukabirus, Kec. Margaasih, Kabupaten Bandung, Jawa Barat 40217',
            'phone' => '022-1234567',
            'contact_person' => null,
            'is_default' => true,
            'is_active' => true,
        ]);
    }
}
