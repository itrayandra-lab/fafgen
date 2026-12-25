<?php

namespace Tests\Feature;

use App\Models\Dropship\DropshipOrder;
use App\Models\Dropship\Dropshipper;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DropshipPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['features.dropship' => true]);

        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('username')->nullable(); $t->string('email')->nullable(); $t->string('phone')->nullable();
            $t->string('role')->default('user'); $t->string('password')->nullable(); $t->string('active_mode')->nullable();
            $t->string('google_id')->nullable(); $t->string('erp_employee_id')->nullable(); $t->boolean('must_change_password')->default(false); $t->timestamps();
        });
        Schema::create('dropshippers', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('dropshipper_code')->nullable(); $t->string('store_name')->nullable();
            $t->string('platform')->nullable(); $t->text('platforms')->nullable(); $t->string('platform_other')->nullable();
            $t->integer('discount_percent')->default(15); $t->string('status')->default('active');
            $t->unsignedBigInteger('approved_by')->nullable(); $t->timestamp('approved_at')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('dropship_orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number'); $t->unsignedBigInteger('dropshipper_id'); $t->unsignedBigInteger('user_id')->nullable();
            $t->text('items')->nullable(); $t->decimal('subtotal', 12, 2)->default(0); $t->decimal('shipping_cost', 12, 2)->default(0);
            $t->decimal('discount_percent', 5, 2)->default(15); $t->decimal('total', 12, 2)->default(0);
            $t->string('resi_path')->nullable(); $t->string('resi_filename')->nullable(); $t->string('platform_source')->nullable(); $t->string('external_order_id')->nullable();
            $t->string('snap_token')->nullable(); $t->string('payment_url')->nullable(); $t->timestamp('payment_expired_at')->nullable();
            $t->string('payment_type')->nullable(); $t->string('payment_external_id')->nullable(); $t->string('payment_status')->default('paid');
            $t->string('payment_proof_path')->nullable(); $t->decimal('payment_amount', 12, 2)->nullable(); $t->unsignedBigInteger('payment_confirmed_by')->nullable();
            $t->timestamp('payment_confirmed_at')->nullable(); $t->string('shipping_courier')->nullable(); $t->string('shipping_service')->nullable();
            $t->string('shipping_awb')->nullable(); $t->timestamp('shipped_at')->nullable(); $t->string('status')->default('confirmed');
            $t->text('admin_notes')->nullable(); $t->text('customer_notes')->nullable(); $t->boolean('stock_reserved')->default(false); $t->timestamps();
        });
        foreach (['affiliates', 'distributors'] as $tbl) {
            Schema::create($tbl, function (Blueprint $t) {
                $t->id(); $t->unsignedBigInteger('user_id'); $t->string('referral_code')->nullable(); $t->string('tier')->default('affiliate');
                $t->string('verification_status')->nullable(); $t->string('status')->default('active'); $t->timestamps();
            });
        }
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('employee_status')->default('active'); $t->integer('employee_rate')->default(60); $t->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->string('group')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary(); $t->string('type'); $t->morphs('notifiable'); $t->text('data'); $t->timestamp('read_at')->nullable(); $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug'); $t->string('status')->default('active'); $t->timestamps();
        });
        Schema::create('carts', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('session_id')->nullable(); $t->timestamps(); });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('cart_id'); $t->unsignedBigInteger('product_id'); $t->integer('quantity')->default(1); $t->decimal('price', 12, 2)->default(0); $t->boolean('is_selected')->default(true); $t->timestamps();
        });
    }

    private function dropshipper(string $name = 'Dina'): array
    {
        $u = User::unguarded(fn () => User::create(['name' => $name, 'username' => strtolower($name), 'email' => strtolower($name) . '@a.id', 'password' => Hash::make('x'), 'active_mode' => 'dropshipper']));
        $d = Dropshipper::unguarded(fn () => Dropshipper::create(['user_id' => $u->id, 'dropshipper_code' => 'DS-' . $u->id, 'store_name' => 'Toko ' . $name]));

        return [$u, $d];
    }

    private function order(Dropshipper $d, array $o = []): DropshipOrder
    {
        return DropshipOrder::unguarded(fn () => DropshipOrder::create($o + [
            'order_number' => 'DO-' . $d->id, 'dropshipper_id' => $d->id, 'user_id' => $d->user_id, 'total' => 85000,
            'items' => [['product_name' => 'Serum', 'quantity' => 1, 'product_price' => 85000, 'subtotal' => 85000]],
            'resi_path' => 'dropship/resi/a.jpg', 'resi_filename' => 'a.jpg',
        ]));
    }

    public function test_dropshipper_pages_render(): void
    {
        [$u, $d] = $this->dropshipper();
        $o = $this->order($d);
        $this->actingAs($u);

        $this->get(route('dropship.dashboard'))->assertOk();
        $this->get(route('dropship.orders.index'))->assertOk();
        $this->get(route('dropship.orders.show', $o->order_number))->assertOk()->assertSee(route('dropship.orders.resi', $o->order_number), false);
        $this->get(route('dropship.checkout.index'))->assertOk();
        $this->get(route('dropship.checkout.success', $o->order_number))->assertOk();
        $this->get(route('dropship.catalog'))->assertRedirect(route('shop.catalog'));
        $this->get(route('dropship.profile'))->assertRedirect(route('profile.index'));
    }

    public function test_admin_can_open_a_dropship_order(): void
    {
        [, $d] = $this->dropshipper();
        $o = $this->order($d);
        $admin = User::unguarded(fn () => User::create(['name' => 'Admin', 'role' => 'admin', 'password' => Hash::make('x')]));
        foreach (['sample_requests', 'content_creator_sample_requests'] as $tbl) {
            Schema::create($tbl, function (Blueprint $t) { $t->id(); $t->string('status')->default('pending'); $t->timestamps(); });
        }

        $this->actingAs($admin)->get(route('admin.dropship.orders.show', $o->id))->assertOk()->assertSee($o->order_number);
    }

    public function test_new_resi_is_private_and_only_owner_or_admin_can_open_it(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('local')->put('dropship/resi/a.jpg', UploadedFile::fake()->image('a.jpg')->getContent());

        [$owner, $d] = $this->dropshipper();
        [$other] = $this->dropshipper('Budi');
        $admin = User::unguarded(fn () => User::create(['name' => 'Admin', 'role' => 'admin', 'password' => Hash::make('x')]));
        $o = $this->order($d);
        $url = route('dropship.orders.resi', $o->order_number);

        $this->get($url)->assertRedirect();
        $this->actingAs($other)->get($url)->assertForbidden();
        $this->actingAs($owner)->get($url)->assertOk();
        $this->actingAs($admin)->get($url)->assertOk();
        $this->actingAs($admin)->get(route('admin.dropship.orders.downloadResi', $o->id))->assertOk();
    }

    public function test_checkout_stores_the_resi_on_the_private_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->nullable(); $t->unsignedBigInteger('category_id')->nullable(); $t->decimal('price', 12, 2)->default(0);
            $t->decimal('discount_price', 12, 2)->nullable(); $t->integer('stock')->default(0); $t->string('image')->nullable(); $t->string('status')->default('active');
            $t->timestamps(); $t->softDeletes();
        });
        $this->mock(\App\Services\MidtransService::class, fn ($m) => $m->shouldReceive('createSnapTokenForDropship')->andReturn('snap-1'));

        [$u] = $this->dropshipper();
        $p = \App\Models\Ecommerce\Product::unguarded(fn () => \App\Models\Ecommerce\Product::create(['name' => 'Serum', 'slug' => 'serum', 'price' => 100000, 'stock' => 5]));
        $cart = \App\Models\Ecommerce\Cart::unguarded(fn () => \App\Models\Ecommerce\Cart::create(['user_id' => $u->id]));
        \App\Models\Ecommerce\CartItem::unguarded(fn () => \App\Models\Ecommerce\CartItem::create(['cart_id' => $cart->id, 'product_id' => $p->id, 'quantity' => 1, 'price' => 100000]));

        $this->actingAs($u)->post(route('dropship.checkout.store'), ['resi' => UploadedFile::fake()->image('resi.jpg')])->assertRedirect();

        $order = DropshipOrder::firstOrFail();
        Storage::disk('local')->assertExists($order->resi_path);
        Storage::disk('public')->assertMissing($order->resi_path);
    }

    public function test_old_resi_on_the_public_disk_still_works(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('public')->put('dropship/resi/a.jpg', 'old');

        [$owner, $d] = $this->dropshipper();
        $o = $this->order($d);

        $this->actingAs($owner)->get(route('dropship.orders.resi', $o->order_number))->assertOk();

        Storage::disk('public')->delete('dropship/resi/a.jpg');
        $this->actingAs($owner)->get(route('dropship.orders.resi', $o->order_number))->assertNotFound();
    }

    public function test_mode_switch_needs_post(): void
    {
        [$u] = $this->dropshipper();
        \App\Models\Affiliate\Affiliate::unguarded(fn () => \App\Models\Affiliate\Affiliate::create(['user_id' => $u->id, 'referral_code' => 'DIN-1']));
        $this->actingAs($u);

        $this->get('/mode/affiliate')->assertStatus(405);
        $this->assertSame('dropshipper', $u->fresh()->active_mode);

        $this->post(route('mode.switch', 'affiliate'))->assertRedirect();
        $this->assertSame('affiliate', $u->fresh()->active_mode);
    }
}
