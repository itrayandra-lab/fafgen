<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\OrderItem;
use App\Models\Ecommerce\Product;
use App\Models\Ecommerce\Voucher;
use App\Models\Ecommerce\VoucherUsage;
use App\Models\User\User;
use App\Services\MidtransService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PaymentLifecycleTest extends TestCase
{
    private const KEY = 'SB-Mid-server-test';

    protected function setUp(): void
    {
        parent::setUp();
        config(['midtrans.server_key' => self::KEY]);

        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('username')->nullable(); $t->string('email')->nullable(); $t->string('role')->default('user');
            $t->string('password')->nullable(); $t->timestamps();
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary(); $t->string('type'); $t->morphs('notifiable'); $t->text('data'); $t->timestamp('read_at')->nullable(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->nullable(); $t->decimal('price', 12, 2)->default(0); $t->integer('stock')->default(0);
            $t->string('status')->default('active'); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->unique();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('affiliate_id')->nullable();
            $t->string('status')->default('pending_payment');
            $t->string('payment_status')->default('unpaid');
            $t->decimal('subtotal', 14, 2)->default(0);
            $t->decimal('shipping_cost', 14, 2)->default(0);
            $t->decimal('voucher_discount', 14, 2)->default(0);
            $t->string('voucher_code')->nullable();
            $t->decimal('shipping_voucher_discount', 14, 2)->default(0);
            $t->string('shipping_voucher_code')->nullable();
            $t->decimal('total', 14, 2)->default(0);
            $t->string('shipping_courier')->nullable();
            $t->string('shipping_service')->nullable();
            $t->string('payment_type')->nullable();
            $t->string('payment_external_id')->nullable();
            $t->text('payment_callback_data')->nullable();
            $t->string('snap_token')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamp('cancelled_at')->nullable();
            $t->string('cancellation_reason')->nullable();
            $t->timestamp('payment_expired_at')->nullable();
            $t->boolean('stock_reserved')->default(false);
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('order_id'); $t->unsignedBigInteger('product_id'); $t->string('product_name')->nullable();
            $t->decimal('product_price', 14, 2)->default(0); $t->integer('quantity'); $t->decimal('subtotal', 14, 2)->default(0); $t->timestamps();
        });
        Schema::create('vouchers', function (Blueprint $t) {
            $t->id(); $t->string('code')->nullable(); $t->integer('usage_count')->default(0); $t->timestamps();
        });
        Schema::create('voucher_usages', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('voucher_id'); $t->unsignedBigInteger('user_id')->nullable(); $t->unsignedBigInteger('order_id')->nullable();
            $t->decimal('discount_amount', 14, 2)->default(0); $t->timestamps();
        });
        // PosService dan komisi hanya dipanggil bila tabelnya ada; tes ini menjaga uang dan stok
    }

    private function admin(): User
    {
        return User::unguarded(fn () => User::create(['name' => 'Admin', 'username' => 'adm', 'email' => 'a@a.id', 'role' => 'admin', 'password' => Hash::make('x')]));
    }

    /** Pesanan Rp 150.000 untuk 2 unit; stok sudah dipesan seperti saat checkout. */
    private function order(int $stock = 8, bool $reserved = true): array
    {
        $buyer = User::unguarded(fn () => User::create(['name' => 'Pembeli', 'username' => 'b', 'email' => 'b@b.id', 'password' => Hash::make('x')]));
        $p = Product::unguarded(fn () => Product::create(['name' => 'Serum A', 'slug' => 'serum-a', 'price' => 75000, 'stock' => $stock]));
        $o = Order::unguarded(fn () => Order::create([
            'order_number' => 'RL-TEST01', 'user_id' => $buyer->id, 'total' => 150000, 'subtotal' => 150000,
            'stock_reserved' => $reserved, 'payment_expired_at' => now()->addDay(),
        ]));
        OrderItem::unguarded(fn () => OrderItem::create(['order_id' => $o->id, 'product_id' => $p->id, 'product_name' => 'Serum A', 'product_price' => 75000, 'quantity' => 2, 'subtotal' => 150000]));

        return [$o->fresh(), $p];
    }

    private function notify(Order $o, string $status, string $gross = '150000.00', ?string $key = null)
    {
        $code = '200';
        return $this->postJson('/payment/callback', [
            'order_id' => $o->order_number, 'status_code' => $code, 'gross_amount' => $gross,
            'transaction_status' => $status, 'payment_type' => 'bank_transfer', 'transaction_id' => 'trx-1',
            'signature_key' => $key ?? hash('sha512', $o->order_number . $code . $gross . self::KEY),
        ]);
    }

    public function test_an_unsigned_or_forged_notification_is_refused(): void
    {
        [$o] = $this->order();
        $this->notify($o, 'settlement', '150000.00', 'palsu')->assertStatus(403);
        $this->assertSame('unpaid', $o->fresh()->payment_status);
    }

    public function test_a_card_capture_flagged_by_fraud_detection_is_not_treated_as_paid(): void
    {
        [$o] = $this->order();
        $gross = '150000.00';
        $this->postJson('/payment/callback', [
            'order_id' => $o->order_number, 'status_code' => '200', 'gross_amount' => $gross,
            'transaction_status' => 'capture', 'fraud_status' => 'challenge', 'payment_type' => 'credit_card', 'transaction_id' => 'trx-2',
            'signature_key' => hash('sha512', $o->order_number . '200' . $gross . self::KEY),
        ])->assertOk();

        $this->assertSame('unpaid', $o->fresh()->payment_status);
    }

    public function test_a_valid_settlement_confirms_the_order_and_keeps_the_stock_taken_once(): void
    {
        [$o, $p] = $this->order(stock: 8);
        $this->admin();

        $this->notify($o, 'settlement')->assertOk();
        $this->notify($o, 'settlement')->assertOk();            // notifikasi berulang

        $o->refresh();
        $this->assertSame('paid', $o->payment_status);
        $this->assertSame('processing', $o->status);
        $this->assertSame(8, $p->fresh()->stock);               // sudah dipesan saat checkout, tidak dikurangi lagi
    }

    public function test_a_payment_with_the_wrong_amount_is_not_treated_as_paid_and_admin_is_told(): void
    {
        [$o] = $this->order();
        $admin = $this->admin();

        $this->notify($o, 'settlement', '15000.00')->assertOk();

        $this->assertSame('unpaid', $o->fresh()->payment_status);
        $this->assertSame('pembayaran', $admin->fresh()->notifications()->first()->data['category']);
    }

    public function test_expiry_returns_stock_and_voucher_once(): void
    {
        [$o, $p] = $this->order(stock: 8);
        $v = Voucher::unguarded(fn () => Voucher::create(['code' => 'HEMAT', 'usage_count' => 1]));
        VoucherUsage::unguarded(fn () => VoucherUsage::create(['voucher_id' => $v->id, 'order_id' => $o->id, 'user_id' => $o->user_id]));

        $this->notify($o, 'expire')->assertOk();
        $this->notify($o, 'expire')->assertOk();                // berulang

        $this->assertSame('cancelled', $o->fresh()->status);
        $this->assertSame(10, $p->fresh()->stock);              // 8 + 2, sekali saja
        $this->assertSame(0, $v->fresh()->usage_count);
        $this->assertSame(0, VoucherUsage::count());
    }

    public function test_an_expire_notice_arriving_after_payment_does_not_cancel_a_paid_order(): void
    {
        [$o, $p] = $this->order();
        $this->admin();
        $this->notify($o, 'settlement');
        $this->notify($o, 'expire');

        $this->assertSame('paid', $o->fresh()->payment_status);
        $this->assertSame('processing', $o->fresh()->status);
    }

    public function test_a_late_payment_after_cancellation_reserves_stock_again_when_available(): void
    {
        [$o, $p] = $this->order(stock: 8);
        $this->admin();
        $this->notify($o, 'expire');                            // stok kembali jadi 10
        $this->assertSame(10, $p->fresh()->stock);

        $this->notify($o->fresh(), 'settlement');               // lalu uangnya tetap masuk

        $this->assertSame('paid', $o->fresh()->payment_status);
        $this->assertSame('processing', $o->fresh()->status);
        $this->assertSame(8, $p->fresh()->stock);               // stok dipesan lagi
    }

    public function test_a_late_payment_with_no_stock_left_is_recorded_and_admin_is_alerted_without_negative_stock(): void
    {
        [$o, $p] = $this->order(stock: 0);
        $admin = $this->admin();
        $this->notify($o, 'expire');                            // stok jadi 2
        Product::whereKey($p->id)->update(['stock' => 0]);     // lalu terjual ke orang lain

        $this->notify($o->fresh(), 'settlement');

        $this->assertSame('paid', $o->fresh()->payment_status);
        $this->assertSame(0, $p->fresh()->stock);               // tidak pernah minus
        $this->assertStringContainsString('stok tidak cukup', mb_strtolower($admin->fresh()->notifications()->first()->data['title']));
    }

    public function test_the_midtrans_bill_always_adds_up_including_a_shipping_voucher(): void
    {
        [$o] = $this->order();
        $o->forceFill([
            'subtotal' => 150000, 'shipping_cost' => 20000, 'shipping_courier' => 'jne', 'shipping_service' => 'REG',
            'shipping_voucher_discount' => 10000, 'shipping_voucher_code' => 'ONGKIR', 'voucher_discount' => 5000, 'voucher_code' => 'HEMAT',
            'total' => 155000,
        ])->save();

        $params = app(MidtransService::class)->snapParams($o->fresh()->load('user'));

        $sum = array_sum(array_map(fn ($i) => $i['price'] * $i['quantity'], $params['item_details']));
        $this->assertSame(155000, $params['transaction_details']['gross_amount']);
        $this->assertSame($params['transaction_details']['gross_amount'], $sum);   // dulu kurang 10.000 -> Midtrans menolak
        $this->assertSame('minute', $params['expiry']['unit']);                    // batas bayar sama dengan batas pesanan
    }
}
