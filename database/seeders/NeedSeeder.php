<?php

namespace Database\Seeders;

use App\Models\Shop\Need;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NeedSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'Bayi',       'brands' => ['babylatory']],
            ['name' => 'Ibu Hamil', 'brands' => ['mommylatory', 'beautylatory']],
            ['name' => 'Anak',       'brands' => ['sun-and-moon']],
            ['name' => 'Laki-Laki', 'brands' => ['dermond']],
            ['name' => 'Wanita',     'brands' => ['adhwa', 'momalaya', 'eggshellent', 'cosmetory', 'creya', 'dermalink', 'sheluna', 'lueciellederm']],
        ];

        foreach ($defaults as $need) {
            Need::updateOrCreate(
                ['slug' => Str::slug($need['name'])],
                [
                    'name' => $need['name'],
                    'brands' => $need['brands'], // already an array
                    'is_active' => true,
                ]
            );
        }
    }
}
