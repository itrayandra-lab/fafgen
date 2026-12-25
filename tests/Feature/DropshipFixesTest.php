<?php

namespace Tests\Feature;

use App\Models\Dropship\DropshipOrder;
use App\Models\Dropship\Dropshipper;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DropshipFixesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['midtrans.server_key' => 'SERVERKEY']);

        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('username')->nullable(); $t->string('email')->nullable(); $t->string('phone')->nullable();
            $t->string('role')->default('user'); $t->string('password')->nullable(); $t->string('active_mode')->nullable();
            $t->string('google_id')->nullable(); $t->string('erp_employee_id')->nullable(); $t->timestamps();
        });
        Schema::create('dropshippers', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('dropshipper_code')->nullable(); $t->string('store_name')->nullable();
            $t->string('platform')->nullable(); $t->text('platforms')->nullable(); $t->string('platform_other')->nullable();
            $t->integer('discount_percent')->default(15); $t->string('status')->default('pending');
            $t->unsignedBigInteger('approved_by')->nullable(); $t->timestamp('approved_at')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('dropship_orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number'); $t->unsignedBigInteger('dropshipper_id'); $t->unsignedBigInteger('user_id')->nullable();
            $t->text('items')->nullable(); $t->decimal('total', 12, 2)->default(0); $t->string('status')->default('pending_payment');
            $t->string('payment_status')->default('unpaid'); $t->string('payment_type')->nullable(); $t->string('payment_external_id')->nullable();
            $t->timestamp('payment_expired_at')->nullable();
            $t->boolean('stock_reserved')->default(false); $t->timestamps();
        });
        foreach (['affiliates', 'distributors'] as $tbl) {
            Schema::create($tbl, function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        }
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('employee_status')->default('active'); $t->integer('employee_rate')->default(60); $t->timestamps();
        });
    }

    private function order(float $total = 100000): DropshipOrder
    {
        $u = User::unguarded(fn () => User::create(['name' => 'A', 'username' => 'a', 'email' => 'a@a.id', 'password' => Hash::make('x')]));
        $d = Dropshipper::unguarded(fn () => Dropshipper::create(['user_id' => $u->id, 'status' => 'active']));

        return DropshipOrder::unguarded(fn () => DropshipOrder::create(['order_number' => 'DSO-1', 'dropshipper_id' => $d->id, 'user_id' => $u->id, 'total' => $total]));
    }

    private function notify(array $over = []): array
    {
        $p = array_merge(['order_id' => 'DSO-1', 'status_code' => '200', 'gross_amount' => '100000.00', 'transaction_status' => 'settlement', 'payment_type' => 'qris'], $over);
        $p['signature_key'] = $over['signature_key'] ?? hash('sha512', $p['order_id'] . $p['status_code'] . $p['gross_amount'] . 'SERVERKEY');

        return $p;
    }

    public function test_webhook_rejects_a_bad_signature(): void
    {
        $o = $this->order();
        $this->postJson('/dropship/payment/callback', $this->notify(['signature_key' => 'palsu']))->assertStatus(403);
        $this->assertSame('unpaid', $o->fresh()->payment_status);
    }

    public function test_webhook_marks_paid_with_a_valid_signature_and_rejects_wrong_amount(): void
    {
        $o = $this->order();

        $this->postJson('/dropship/payment/callback', $this->notify(['gross_amount' => '5000.00']))->assertStatus(422);
        $this->assertSame('unpaid', $o->fresh()->payment_status);

        $this->postJson('/dropship/payment/callback', $this->notify())->assertOk();
        $this->assertSame('paid', $o->fresh()->payment_status);
        $this->assertSame('confirmed', $o->fresh()->status);
    }

    public function test_a_paid_order_is_not_cancelled_by_a_later_notification(): void
    {
        $o = $this->order();
        $this->postJson('/dropship/payment/callback', $this->notify())->assertOk();
        $this->postJson('/dropship/payment/callback', $this->notify(['transaction_status' => 'cancel']))->assertOk();

        $this->assertSame('paid', $o->fresh()->payment_status);
        $this->assertNotSame('cancelled', $o->fresh()->status);
    }

    public function test_a_pending_dropshipper_cannot_register_twice(): void
    {
        config(['features.dropship' => true]);
        $u = User::unguarded(fn () => User::create(['name' => 'B', 'username' => 'b', 'email' => 'b@b.id', 'password' => Hash::make('x'), 'phone' => '0811']));
        Dropshipper::unguarded(fn () => Dropshipper::create(['user_id' => $u->id, 'status' => 'pending']));

        $data = ['store_name' => 'Toko', 'platforms' => ['shopee'], 'phone' => '0811'];
        $this->actingAs($u)->post('/dropship/upgrade', $data)->assertRedirect();
        $this->actingAs($u)->post('/dropship/daftar/mulai', $data)->assertRedirect(route('dropship.dashboard'));

        $this->assertSame(1, Dropshipper::where('user_id', $u->id)->count());
    }

    public function test_a_guest_can_register_without_a_dropshipper_role(): void
    {
        config(['features.dropship' => true]);
        $this->post('/dropship/daftar/mulai', [
            'name' => 'Cici', 'phone' => '0822', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'store_name' => 'Toko C', 'platforms' => ['tiktok'],
        ])->assertRedirect(route('dropship.dashboard'));

        $this->assertNotSame('dropshipper', User::where('phone', '0822')->value('role'));
        $this->assertSame('pending', Dropshipper::first()->status);
    }

    public function test_expired_unpaid_orders_are_cancelled_but_paid_ones_stay(): void
    {
        $old = $this->order();
        DropshipOrder::whereKey($old->id)->update(['created_at' => now()->subHours(30)]);

        $paid = DropshipOrder::unguarded(fn () => DropshipOrder::create(['order_number' => 'DSO-2', 'dropshipper_id' => $old->dropshipper_id, 'total' => 1, 'payment_status' => 'paid', 'status' => 'confirmed']));
        DropshipOrder::whereKey($paid->id)->update(['created_at' => now()->subHours(30)]);

        $mid = \Mockery::mock(\App\Services\MidtransService::class);
        $mid->shouldReceive('checkAndUpdateDropshipStatus')->andReturnNull();
        $this->app->instance(\App\Services\MidtransService::class, $mid);

        $this->artisan('dropship:cancel-expired')->assertExitCode(0);

        $this->assertSame('cancelled', $old->fresh()->status);
        $this->assertSame('confirmed', $paid->fresh()->status);
    }
}
