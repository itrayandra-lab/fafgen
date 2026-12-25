<?php

namespace Database\Seeders;

use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Katalog Mirani (sumber dan keterbatasannya ada di database/data/mirani.php). Stok dan berat masih angka contoh. */
class MiraniCatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('data/mirani.php') as $categoryName => $products) {
            $category = Category::firstOrCreate(['slug' => Str::slug($categoryName)], ['name' => $categoryName, 'status' => 'active']);

            foreach ($products as [$sku, $name, $price, $bpom, $photo, $active, $featured, $summary]) {
                Product::firstOrCreate(['slug' => Str::slug($name)], [
                    'name' => $name, 'brand' => 'mirani', 'category_id' => $category->id, 'price' => $price, 'stock' => 100, 'weight' => 250,
                    'description' => $summary.($bpom ? "\n\nNotifikasi BPOM: {$bpom}" : '')
                        ."\n\nBaca label pada kemasan sebelum dipakai. Hentikan pemakaian bila timbul iritasi.",
                    'image' => $this->photo($photo),
                    'status' => $active ? 'active' : 'draft', 'is_featured' => $featured,
                ]);
            }
        }
    }

    private function photo(?string $name): ?string
    {
        if (! $name) {
            return null;
        }

        return file_exists(public_path("img/stage/card-{$name}.webp")) ? "img/stage/card-{$name}.webp" : "img/mirani/{$name}.webp";
    }
}
