<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Tabel minimal di SQLite in-memory; middleware admin dilewati karena yang diuji adalah logika simpan berat. */
class ProductWeightsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware();

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->integer('weight')->default(200);
            $t->timestamps();
            $t->softDeletes();
        });

        foreach (['A' => 200, 'B' => 200, 'C' => 450] as $name => $weight) {
            Product::unguarded(fn () => Product::create(['name' => $name, 'weight' => $weight]));
        }
    }

    public function test_updates_only_changed_weights_and_reports_how_many(): void
    {
        $this->post(route('admin.products.weights.update'), ['weights' => [1 => 250, 2 => 200, 3 => 450]])
            ->assertRedirect(route('admin.products.weights'))
            ->assertSessionHas('success', 'Berat 1 produk diperbarui.');

        $this->assertSame([250, 200, 450], Product::orderBy('id')->pluck('weight')->all());
    }

    public function test_rejects_invalid_weights_without_saving_anything(): void
    {
        foreach ([0, -5, 'abc', '', 100001, 12.5] as $bad) {
            $this->post(route('admin.products.weights.update'), ['weights' => [1 => 300, 2 => $bad]])
                ->assertSessionHasErrors();
        }

        $this->assertSame([200, 200, 450], Product::orderBy('id')->pluck('weight')->all());
    }

    public function test_ignores_ids_that_are_not_products(): void
    {
        $this->post(route('admin.products.weights.update'), ['weights' => [999 => 300]])
            ->assertSessionHas('success', 'Tidak ada perubahan berat.');

        $this->assertSame([200, 200, 450], Product::orderBy('id')->pluck('weight')->all());
    }
}
