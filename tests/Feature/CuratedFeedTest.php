<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CuratedFeedTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->nullable();
            $t->string('status')->default('active');
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->unsignedBigInteger('category_id')->nullable();
            $t->decimal('price', 12, 2)->default(0);
            $t->decimal('discount_price', 12, 2)->nullable();
            $t->integer('stock')->default(0);
            $t->integer('weight')->nullable();
            $t->string('image')->nullable();
            $t->string('lynk_id_link')->nullable();
            $t->string('status')->default('active');
            $t->boolean('is_featured')->default(false);
            $t->json('needs')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    private function product(array $o): Product
    {
        return Product::unguarded(fn () => Product::create($o + ['image' => 'https://img.test/p.png', 'price' => 100000, 'stock' => 5, 'status' => 'active', 'is_featured' => true]));
    }

    public function test_only_active_featured_in_stock_products_are_listed_with_live_prices(): void
    {
        $this->product(['name' => 'Serum A', 'slug' => 'serum-a', 'price' => 150000, 'discount_price' => 142000]);
        $this->product(['name' => 'Biasa', 'slug' => 'biasa', 'is_featured' => false]);
        $this->product(['name' => 'Habis', 'slug' => 'habis', 'stock' => 0]);
        $this->product(['name' => 'Draft', 'slug' => 'draft', 'status' => 'draft']);

        $res = $this->getJson(route('api.curated-products'))->assertOk();

        $res->assertHeader('Access-Control-Allow-Origin', '*');
        $items = $res->json('products');
        $this->assertCount(1, $items);
        $this->assertSame('Serum A', $items[0]['name']);
        $this->assertSame(142000, $items[0]['price']);          // harga yang benar-benar dibayar
        $this->assertSame(150000, $items[0]['normal_price']);   // harga normal untuk coretan
        $this->assertStringContainsString('/serum-a', $items[0]['url']);
    }

    public function test_a_price_change_shows_up_after_the_short_cache_expires(): void
    {
        $p = $this->product(['name' => 'Serum A', 'slug' => 'serum-a', 'price' => 150000]);
        $this->assertSame(150000, $this->getJson(route('api.curated-products'))->json('products.0.price'));

        $p->forceFill(['price' => 160000])->save();
        Cache::flush();   // sama dengan cache 5 menit yang habis

        $this->assertSame(160000, $this->getJson(route('api.curated-products'))->json('products.0.price'));
    }
}
