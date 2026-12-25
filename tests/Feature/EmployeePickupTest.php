<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Order;
use App\Models\User\EmployeeProfile;
use App\Models\User\User;
use App\Services\MidtransService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeePickupTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('username')->nullable(); $t->string('email')->nullable(); $t->string('role')->default('user');
            $t->string('password')->nullable(); $t->string('active_mode')->nullable(); $t->string('erp_employee_id')->nullable(); $t->timestamps();
        });
        foreach (['affiliates', 'distributors', 'dropshippers'] as $tbl) {
            Schema::create($tbl, function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        }
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('employee_status')->default('active'); $t->integer('employee_rate')->default(60); $t->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->string('group')->nullable(); $t->string('description')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number')->nullable(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('mode_used')->nullable();
            $t->string('delivery_method')->nullable(); $t->string('status')->default('pending_payment'); $t->string('payment_status')->default('unpaid');
            $t->decimal('total', 14, 2)->default(0); $t->decimal('subtotal', 14, 2)->default(0); $t->decimal('shipping_cost', 14, 2)->default(0);
            $t->decimal('voucher_discount', 14, 2)->default(0); $t->decimal('shipping_voucher_discount', 14, 2)->default(0);
            $t->string('phone')->nullable(); $t->string('recipient_name')->nullable(); $t->text('notes')->nullable();
            $t->string('shipping_address')->nullable(); $t->string('shipping_street')->nullable(); $t->string('shipping_city')->nullable(); $t->string('shipping_postal_code')->nullable();
            $t->timestamp('payment_expired_at')->nullable(); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('order_id'); $t->unsignedBigInteger('product_id'); $t->string('product_name')->nullable();
            $t->decimal('product_price', 14, 2)->default(0); $t->integer('quantity'); $t->decimal('subtotal', 14, 2)->default(0); $t->timestamps();
        });
    }

    private function employee(): User
    {
        $u = User::unguarded(fn () => User::create([
            'name' => 'Bu Sari', 'username' => 'sari', 'email' => 's@raylife.id', 'role' => 'employee',
            'erp_employee_id' => '26149', 'password' => Hash::make('x'), 'active_mode' => 'employee',
        ]));
        EmployeeProfile::unguarded(fn () => EmployeeProfile::create(['user_id' => $u->id, 'employee_rate' => 60]));

        return $u;
    }

    public function test_pickup_keeps_the_name_of_the_person_who_will_collect_it(): void
    {
        $u = $this->employee();

        $this->actingAs($u)->post(route('checkout.processShipping'), [
            'delivery_method' => 'pickup', 'recipient_name' => 'Pak Budi (suami)', 'phone' => '081200000000', 'notes' => 'Ambil sore',
        ])->assertRedirect(route('checkout.payment'));

        $s = session('checkout_shipping');
        $this->assertSame('pickup', $s['delivery_method']);
        $this->assertSame('Pak Budi (suami)', $s['recipient_name']);     // dulu selalu nama akun
        $this->assertSame(0, $s['shipping_cost']);
        $this->assertNull($s['shipping_courier']);
    }

    public function test_pickup_is_not_available_outside_employee_mode(): void
    {
        $u = $this->employee();
        $u->update(['active_mode' => 'customer']);

        // pesanan ambil sendiri ditolak: kembali memakai validasi alamat biasa
        $this->actingAs($u)->post(route('checkout.processShipping'), ['delivery_method' => 'pickup', 'phone' => '0812'])
            ->assertSessionHasErrors('shipping_street');
    }

    public function test_pickup_status_words_make_sense_and_midtrans_gets_no_empty_address(): void
    {
        $u = $this->employee();
        $o = Order::unguarded(fn () => Order::create([
            'order_number' => 'RL-P1', 'user_id' => $u->id, 'delivery_method' => 'pickup', 'status' => 'shipped', 'payment_status' => 'paid',
            'total' => 60000, 'subtotal' => 60000, 'phone' => '081200000000', 'recipient_name' => 'Pak Budi',
        ]));
        \App\Models\Ecommerce\OrderItem::unguarded(fn () => \App\Models\Ecommerce\OrderItem::create(['order_id' => $o->id, 'product_id' => 1, 'product_name' => 'Serum', 'product_price' => 60000, 'quantity' => 1, 'subtotal' => 60000]));

        $this->assertSame('Siap diambil', $o->fresh()->status_label);
        $o->update(['status' => 'delivered']);
        $this->assertSame('Sudah diambil', $o->fresh()->status_label);

        $params = app(MidtransService::class)->snapParams($o->fresh()->load('user', 'items'));
        $this->assertArrayNotHasKey('shipping_address', $params['customer_details']);
        $this->assertSame(60000, $params['transaction_details']['gross_amount']);
    }
}
