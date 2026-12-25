<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\OrderItem;
use App\Models\Ecommerce\Product;
use App\Services\InsufficientStockException;
use App\Services\StockService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StockIntegrityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->nullable();
            $t->decimal('price', 12, 2)->default(0);
            $t->integer('stock')->default(0);
            $t->string('status')->default('active');
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->nullable();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('status')->default('pending_payment');
            $t->string('payment_status')->default('unpaid');
            $t->boolean('stock_reserved')->default(false);
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('order_id');
            $t->unsignedBigInteger('product_id');
            $t->integer('quantity');
            $t->timestamps();
        });
        Schema::create('dropship_orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->nullable();
            $t->json('items')->nullable();
            $t->boolean('stock_reserved')->default(false);
            $t->timestamps();
        });
        Schema::create('sample_requests', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('product_id');
            $t->integer('quantity')->default(1);
            $t->string('status')->default('pending');
            $t->boolean('stock_reserved')->default(false);
            $t->timestamps();
        });
    }

    private function product(int $stock, string $name = 'Serum A'): Product
    {
        return Product::unguarded(fn () => Product::create(['name' => $name, 'slug' => str($name)->slug(), 'price' => 100000, 'stock' => $stock]));
    }

    private function order(array $lines, array $o = []): Order
    {
        $order = Order::unguarded(fn () => Order::create($o + ['order_number' => 'RL-T']));
        foreach ($lines as [$product, $qty]) {
            OrderItem::unguarded(fn () => OrderItem::create(['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => $qty]));
        }

        return $order->fresh();
    }

    public function test_reserving_takes_stock_once_and_releasing_gives_it_back_once(): void
    {
        $p = $this->product(10);
        $o = $this->order([[$p, 3]]);

        StockService::reserveForOrder($o);
        $this->assertSame(7, $p->fresh()->stock);
        $this->assertTrue($o->fresh()->stock_reserved);

        StockService::releaseForOrder($o->fresh());
        StockService::releaseForOrder($o->fresh());          // dipanggil lagi: tidak menambah dua kali
        $this->assertSame(10, $p->fresh()->stock);
        $this->assertFalse($o->fresh()->stock_reserved);
    }

    public function test_an_unpaid_order_that_never_reserved_does_not_inflate_stock_when_cancelled(): void
    {
        $p = $this->product(10);
        $legacyUnpaid = $this->order([[$p, 4]], ['stock_reserved' => false]);   // pesanan lama: stok belum pernah dikurangi

        StockService::releaseForOrder($legacyUnpaid);        // dulu: stok naik jadi 14

        $this->assertSame(10, $p->fresh()->stock);
    }

    public function test_not_enough_stock_blocks_the_order_and_changes_nothing(): void
    {
        $a = $this->product(5, 'Serum A');
        $b = $this->product(1, 'Toner B');
        $o = $this->order([[$a, 2], [$b, 3]]);

        try {
            StockService::reserveForOrder($o);
            $this->fail('seharusnya gagal');
        } catch (InsufficientStockException $e) {
            $this->assertStringContainsString('Toner B', $e->getMessage());
        }

        $this->assertSame(5, $a->fresh()->stock);            // Serum A yang sempat dikurangi dikembalikan
        $this->assertSame(1, $b->fresh()->stock);
        $this->assertFalse($o->fresh()->stock_reserved);
    }

    public function test_a_legacy_paid_order_is_reserved_at_payment_and_a_reserved_one_is_not_taken_twice(): void
    {
        $p = $this->product(10);
        $legacy = $this->order([[$p, 2]], ['stock_reserved' => false]);
        $this->assertTrue(StockService::ensureReservedOnPayment($legacy));
        $this->assertSame(8, $p->fresh()->stock);

        $this->assertTrue(StockService::ensureReservedOnPayment($legacy->fresh()));   // notifikasi Midtrans berulang
        $this->assertSame(8, $p->fresh()->stock);
    }

    public function test_an_approved_sample_reserves_stock_and_a_rejected_one_gives_it_back(): void
    {
        $p = $this->product(3);
        $s = \App\Models\SampleRequest::unguarded(fn () => \App\Models\SampleRequest::create(['product_id' => $p->id, 'quantity' => 2]));

        StockService::reserveForSample($s);
        $this->assertSame(1, $p->fresh()->stock);

        StockService::reserveForSample($s->fresh());          // tidak ganda
        $this->assertSame(1, $p->fresh()->stock);

        StockService::releaseForSample($s->fresh());
        $this->assertSame(3, $p->fresh()->stock);
    }

    public function test_a_sample_is_refused_when_stock_is_short(): void
    {
        $p = $this->product(1);
        $s = \App\Models\SampleRequest::unguarded(fn () => \App\Models\SampleRequest::create(['product_id' => $p->id, 'quantity' => 2]));

        $this->expectException(InsufficientStockException::class);
        StockService::reserveForSample($s);
    }
    public function test_dropship_orders_reserve_and_release_stock_once_and_refuse_when_short(): void
    {
        $p = $this->product(5);
        $o = \App\Models\Dropship\DropshipOrder::unguarded(fn () => \App\Models\Dropship\DropshipOrder::create([
            'order_number' => 'DS-1', 'items' => [['product_id' => $p->id, 'quantity' => 3]],
        ]));

        StockService::reserveForDropship($o);
        StockService::reserveForDropship($o->fresh());                 // tidak ganda
        $this->assertSame(2, $p->fresh()->stock);

        StockService::releaseForDropship($o->fresh());
        StockService::releaseForDropship($o->fresh());
        $this->assertSame(5, $p->fresh()->stock);

        $big = \App\Models\Dropship\DropshipOrder::unguarded(fn () => \App\Models\Dropship\DropshipOrder::create([
            'order_number' => 'DS-2', 'items' => [['product_id' => $p->id, 'quantity' => 9]],
        ]));
        $this->expectException(InsufficientStockException::class);
        StockService::reserveForDropship($big);
    }
}