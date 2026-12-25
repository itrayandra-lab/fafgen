<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\OrderController;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\OrderItem;
use App\Models\Ecommerce\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminOrderStatusTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->nullable(); $t->decimal('price', 12, 2)->default(0); $t->integer('stock')->default(0);
            $t->string('status')->default('active'); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number')->nullable(); $t->unsignedBigInteger('user_id')->nullable(); $t->unsignedBigInteger('affiliate_id')->nullable();
            $t->string('status')->default('pending_payment'); $t->string('payment_status')->default('unpaid');
            $t->string('shipping_awb')->nullable(); $t->string('shipping_courier')->nullable(); $t->string('shipping_service')->nullable();
            $t->timestamp('shipped_at')->nullable(); $t->timestamp('delivered_at')->nullable(); $t->timestamp('cancelled_at')->nullable();
            $t->string('cancellation_reason')->nullable(); $t->boolean('stock_reserved')->default(false); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('order_id'); $t->unsignedBigInteger('product_id'); $t->integer('quantity'); $t->timestamps();
        });
        Schema::create('vouchers', function (Blueprint $t) { $t->id(); $t->integer('usage_count')->default(0); $t->timestamps(); });
        Schema::create('voucher_usages', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('voucher_id'); $t->unsignedBigInteger('user_id')->nullable(); $t->unsignedBigInteger('order_id')->nullable(); $t->decimal('discount_amount', 12, 2)->default(0); $t->timestamps();
        });
    }

    private function order(array $o = []): array
    {
        $p = Product::unguarded(fn () => Product::create(['name' => 'Serum A', 'slug' => 'a', 'price' => 1, 'stock' => 8]));
        $order = Order::unguarded(fn () => Order::create($o + ['order_number' => 'RL-1', 'stock_reserved' => true]));
        OrderItem::unguarded(fn () => OrderItem::create(['order_id' => $order->id, 'product_id' => $p->id, 'quantity' => 2]));

        return [$order->fresh(), $p];
    }

    private function setStatus(Order $o, string $status)
    {
        return app(OrderController::class)->update(new Request(['status' => $status]), $o);
    }

    public function test_an_unpaid_order_cannot_be_processed_shipped_or_given_a_tracking_number(): void
    {
        [$o] = $this->order();

        $this->setStatus($o, 'shipped');
        $this->assertSame('pending_payment', $o->fresh()->status);

        app(OrderController::class)->updateShipping(new Request(['shipping_awb' => 'JNE123']), $o);
        $this->assertNull($o->fresh()->shipping_awb);
        $this->assertSame('pending_payment', $o->fresh()->status);
    }

    public function test_a_paid_order_moves_forward_and_gets_timestamps(): void
    {
        [$o] = $this->order(['status' => 'confirmed', 'payment_status' => 'paid', 'shipping_awb' => 'JNE123']);

        $this->setStatus($o, 'processing');
        $this->setStatus($o->fresh(), 'shipped');
        $this->assertNotNull($o->fresh()->shipped_at);
        $this->setStatus($o->fresh(), 'delivered');
        $this->assertNotNull($o->fresh()->delivered_at);
    }

    public function test_shipping_requires_a_tracking_number(): void
    {
        [$o] = $this->order(['status' => 'confirmed', 'payment_status' => 'paid']);

        $this->setStatus($o, 'shipped');
        $this->assertSame('confirmed', $o->fresh()->status);
    }

    public function test_cancelling_a_paid_order_returns_stock_once_and_it_cannot_be_reopened(): void
    {
        [$o, $p] = $this->order(['status' => 'confirmed', 'payment_status' => 'paid']);

        $this->setStatus($o, 'cancelled');
        $this->assertSame(10, $p->fresh()->stock);
        $this->assertSame('cancelled', $o->fresh()->status);

        $this->setStatus($o->fresh(), 'processing');          // dulu bisa "dibuka" lagi dan stok jadi selisih
        $this->assertSame('cancelled', $o->fresh()->status);
        $this->setStatus($o->fresh(), 'cancelled');
        $this->assertSame(10, $p->fresh()->stock);             // tidak bertambah dua kali
    }

    public function test_a_shipped_order_cannot_be_cancelled_from_here(): void
    {
        [$o, $p] = $this->order(['status' => 'shipped', 'payment_status' => 'paid']);

        $this->setStatus($o, 'cancelled');

        $this->assertSame('shipped', $o->fresh()->status);
        $this->assertSame(8, $p->fresh()->stock);
    }
}
