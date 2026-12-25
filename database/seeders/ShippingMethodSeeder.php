<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'code' => 'jne_reg',
                'name' => 'JNE Reguler',
                'courier' => 'jne',
                'service' => 'reg',
                'description' => 'JNE Regular - 3-5 hari kerja',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'jne_ok',
                'name' => 'JNE OKE',
                'courier' => 'jne',
                'service' => 'OKE',
                'description' => 'JNE OKE - 5-7 hari kerja',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'jne_kilat',
                'name' => 'JNE Kilat',
                'courier' => 'jne',
                'service' => 'kilat',
                'description' => 'JNE Kilat - 1-2 hari kerja',
                'is_active' => false,
                'sort_order' => 3,
            ],
            [
                'code' => 'jnt_reg',
                'name' => 'J&T Express',
                'courier' => 'jnt',
                'service' => 'reg',
                'description' => 'J&T Regular - 2-4 hari kerja',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'jnt_yes',
                'name' => 'J&T YES',
                'courier' => 'jnt',
                'service' => 'YES',
                'description' => 'J&T YES - 1 hari kerja',
                'is_active' => false,
                'sort_order' => 5,
            ],
            [
                'code' => 'sicepat_reg',
                'name' => 'SiCepat Reguler',
                'courier' => 'sicepat',
                'service' => 'reg',
                'description' => 'SiCepat Regular - 2-4 hari kerja',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'sicepat_hds',
                'name' => 'SiCepat HDS',
                'courier' => 'sicepat',
                'service' => 'HDS',
                'description' => 'SiCepat HDS (Hari Dikirim Sampai)',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'pos_reg',
                'name' => 'POS Indonesia',
                'courier' => 'pos',
                'service' => 'pos',
                'description' => 'POS Indonesia Regular',
                'is_active' => false,
                'sort_order' => 8,
            ],
            [
                'code' => 'tiki_reg',
                'name' => 'TIKI',
                'courier' => 'tiki',
                'service' => 'reg',
                'description' => 'TIKI Regular - 3-5 hari kerja',
                'is_active' => false,
                'sort_order' => 9,
            ],
        ];

        foreach ($methods as $method) {
            ShippingMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}
