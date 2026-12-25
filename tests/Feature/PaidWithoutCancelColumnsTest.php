<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Order;
use App\Services\OrderLifecycle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Kasus nyata: database dari dump tidak punya kolom pembatalan; menandai lunas tidak boleh gagal karenanya. */
class PaidWithoutCancelColumnsTest extends TestCase
{
    public function test_marking_paid_works_even_when_the_cancellation_columns_do_not_exist(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number')->nullable(); $t->unsignedBigInteger('user_id')->nullable(); $t->unsignedBigInteger('affiliate_id')->nullable();
            $t->string('status')->default('pending_payment'); $t->string('payment_status')->default('unpaid');
            $t->timestamp('paid_at')->nullable(); $t->boolean('stock_reserved')->default(true); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('order_id'); $t->unsignedBigInteger('product_id'); $t->integer('quantity'); $t->timestamps(); });
        $o = Order::unguarded(fn () => Order::create(['order_number' => 'RL-X']));

        OrderLifecycle::markPaid($o);

        $this->assertSame('paid', $o->fresh()->payment_status);
        $this->assertSame('processing', $o->fresh()->status);
    }
}
