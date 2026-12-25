<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StorefrontSeoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('role')->default('user'); $t->string('active_mode')->nullable(); $t->timestamps(); });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug'); $t->string('image')->nullable(); $t->string('status')->default('active'); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->nullable(); $t->text('description')->nullable(); $t->unsignedBigInteger('category_id')->nullable();
            $t->decimal('price', 12, 2)->default(0); $t->decimal('discount_price', 12, 2)->nullable(); $t->integer('stock')->default(0);
            $t->integer('weight')->nullable(); $t->string('image')->nullable(); $t->string('lynk_id_link')->nullable(); $t->string('status')->default('active');
            $t->boolean('is_featured')->default(false); $t->text('needs')->nullable(); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('needs', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug'); $t->text('brands')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });

        $cat = Category::create(['name' => 'Dermond', 'slug' => 'dermond', 'status' => 'active']);
        Product::create(['name' => 'Serum Pria', 'slug' => 'serum-pria', 'description' => '<p>Serum untuk kulit pria.</p>', 'category_id' => $cat->id, 'price' => 120000, 'discount_price' => 99000, 'stock' => 3, 'image' => 'http://img.test/a.jpg', 'status' => 'active']);
        Product::create(['name' => 'Produk Draf', 'slug' => 'produk-draf', 'category_id' => $cat->id, 'price' => 1, 'stock' => 1, 'status' => 'inactive']);
    }

    public function test_catalog_survives_array_query_params(): void
    {
        $this->get('/store/katalog?sort[]=x&q[]=y&kategori[]=z&needs[]=w')->assertOk();
        $this->get('/katalog?kategori=dermond&sort=harga_asc')->assertOk()->assertSee('Serum Pria')->assertSee('noindex', false);
    }

    public function test_product_page_has_seo_tags_and_json_ld(): void
    {
        $res = $this->get('/katalog/serum-pria')->assertOk();

        $res->assertSee('<link rel="canonical" href="' . route('shop.product.show', 'serum-pria') . '">', false)
            ->assertSee('property="og:image" content="http://img.test/a.jpg"', false)
            ->assertSee('<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Product"', false)
            ->assertSee('"price":"99000"', false)
            ->assertSee('"availability":"https://schema.org/InStock"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_home_has_website_json_ld(): void
    {
        Schema::create('sliders', function (Blueprint $t) { $t->id(); $t->string('image')->nullable(); $t->string('link')->nullable(); $t->string('label')->nullable(); $t->boolean('is_active')->default(true); $t->integer('sort_order')->default(0); $t->timestamps(); });

        $this->get('/store')->assertOk()->assertSee('{"@context":"https://schema.org","@graph":[{"@type":"Organization"', false)->assertSee('"@type":"WebSite"', false)->assertSee('"@type":"SearchAction"', false);
    }

    public function test_sitemap_lists_only_published_products_and_categories(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee(route('shop.product.show', 'serum-pria'), false)
            ->assertSee(e(route('shop.catalog', ['kategori' => 'dermond'])), false)
            ->assertDontSee('produk-draf');
    }

    public function test_llms_txt_lists_brands_and_products(): void
    {
        $this->get('/llms.txt')->assertOk()
            ->assertSee('# FAFGEN')
            ->assertSee('[Dermond](' . route('shop.catalog', ['kategori' => 'dermond']) . '): 1 produk', false)
            ->assertSee('[Serum Pria](' . route('shop.product.show', 'serum-pria') . '): Rp 99.000', false)
            ->assertDontSee('Produk Draf');
    }
}
