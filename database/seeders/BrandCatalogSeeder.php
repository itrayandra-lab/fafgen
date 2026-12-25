<?php

namespace Database\Seeders;

use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Brand produk lama = Mirani; brand lain diisi produk konsep (stok 0 sampai dibuka dari Admin > Produk). */
class BrandCatalogSeeder extends Seeder
{
    public function run(): void
    {
        Product::whereNull('brand')->update(['brand' => 'mirani']);

        // Foto asli Mirani dari tim.
        foreach (require database_path('data/mirani_foto.php') as $name => $photo) {
            Product::where('slug', Str::slug($name))->update(['image' => "img/brand/{$photo}.jpg"]);
        }

        foreach (require database_path('data/brand_produk.php') as $brand => $products) {
            $name = config("brands.{$brand}.name");
            $category = Category::firstOrCreate(['slug' => $brand], ['name' => $name, 'status' => 'active']);

            foreach ($products as [$title, $price, $promo, $photo, $featured, $summary]) {
                Product::firstOrCreate(['slug' => Str::slug($title)], [
                    'name' => $title, 'brand' => $brand, 'category_id' => $category->id,
                    'price' => $price, 'discount_price' => $promo, 'stock' => 0, 'weight' => 250,
                    'description' => $summary."\n\nBelum bisa dibeli di sini. Harga masih rencana dan dapat berubah.",
                    'image' => "img/brand/{$photo}.jpg", 'status' => 'active', 'is_featured' => $featured,
                ]);
            }
        }
    }
}
