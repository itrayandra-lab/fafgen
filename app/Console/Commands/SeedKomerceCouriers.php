<?php

namespace App\Console\Commands;

use App\Models\ShippingMethod;
use Illuminate\Console\Command;

class SeedKomerceCouriers extends Command
{
    protected $signature = 'komerce:seed-couriers {--force : Hapus data lama dan seed ulang}';
    protected $description = 'Seed popular courier shipping methods from Komerce (JNE, J&T, SiCepat, dll)';

    public function handle(): int
    {
        $couriers = [
            [
                'code' => 'jne_reg',
                'name' => 'JNE Reguler',
                'courier' => 'jne',
                'service' => 'REG',
                'description' => 'Layanan reguler — estimasi 3-5 hari kerja',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'jne_oke',
                'name' => 'JNE OKE',
                'courier' => 'jne',
                'service' => 'OKE',
                'description' => 'Layanan ekonomi — estimasi 5-7 hari kerja',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'jne_yes',
                'name' => 'JNE YES',
                'courier' => 'jne',
                'service' => 'YES',
                'description' => 'Layanan express — estimasi 1-2 hari kerja',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'jnt_reg',
                'name' => 'J&T Reguler',
                'courier' => 'jnt',
                'service' => 'REG',
                'description' => 'Layanan reguler J&T — estimasi 3-5 hari kerja',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'jnt_yes',
                'name' => 'J&T YES',
                'courier' => 'jnt',
                'service' => 'YES',
                'description' => 'Layanan express J&T — estimasi 1-2 hari kerja',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'sicepat_reg',
                'name' => 'SiCepat Reguler',
                'courier' => 'sicepat',
                'service' => 'REG',
                'description' => 'Layanan reguler SiCepat — estimasi 2-4 hari kerja',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'sicepat_hds',
                'name' => 'SiCepat HDS',
                'courier' => 'sicepat',
                'service' => 'HDS',
                'description' => 'Hari Yang Sama — estimasi stesso hari (kota besar)',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'sicepat_best',
                'name' => 'SiCepat BEST',
                'courier' => 'sicepat',
                'service' => 'BEST',
                'description' => 'Best express — estimasi 1 hari kerja',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'code' => 'pos_reg',
                'name' => 'POS Reguler',
                'courier' => 'pos',
                'service' => 'REG',
                'description' => 'Layanan reguler POS Indonesia — estimasi 4-7 hari kerja',
                'is_active' => false,
                'sort_order' => 9,
            ],
            [
                'code' => 'tiki_reg',
                'name' => 'TIKI Reguler',
                'courier' => 'tiki',
                'service' => 'REG',
                'description' => 'Layanan reguler TIKI — estimasi 3-5 hari kerja',
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'code' => 'tiki_ons',
                'name' => 'TIKI ONS',
                'courier' => 'tiki',
                'service' => 'ONS',
                'description' => 'Over Night Service — estimasi 1 hari kerja',
                'is_active' => true,
                'sort_order' => 11,
            ],
            [
                'code' => 'ninja_reg',
                'name' => 'Ninja Express',
                'courier' => 'ninja',
                'service' => 'NINJA',
                'description' => 'Layanan ekspres Ninja — estimasi 1-2 hari kerja',
                'is_active' => false,
                'sort_order' => 12,
            ],
            [
                'code' => 'grab_reg',
                'name' => 'Grab Express',
                'courier' => 'grab',
                'service' => 'INSTANT',
                'description' => 'Layanan instant Grab — stesso hari (area Covered)',
                'is_active' => false,
                'sort_order' => 13,
            ],
            [
                'code' => 'gojek_reg',
                'name' => 'Gojek Sameday',
                'courier' => 'gojek',
                'service' => 'INSTANT',
                'description' => 'Layanan instant Gojek — stesso hari (area Covered)',
                'is_active' => false,
                'sort_order' => 14,
            ],
        ];

        if ($this->option('force')) {
            ShippingMethod::truncate();
            $this->info('Data lama dihapus. Seed baru dimulai...');
        }

        $count = 0;
        foreach ($couriers as $c) {
            $exists = ShippingMethod::where('code', $c['code'])->exists();
            if ($exists) {
                $this->line("⏭️  Skip (sudah ada): {$c['name']}");
                continue;
            }
            ShippingMethod::create($c);
            $status = $c['is_active'] ? '✅ Aktif' : '⭕ Nonaktif';
            $this->info("✅ {$status} — {$c['name']} ({$c['courier']} / {$c['service']})");
            $count++;
        }

        $total = ShippingMethod::count();
        $active = ShippingMethod::where('is_active', true)->count();

        $this->newLine();
        $this->info("Selesai! Total: {$total} metode | Aktif: {$active} | Baru ditambahkan: {$count}");

        return Command::SUCCESS;
    }
}
