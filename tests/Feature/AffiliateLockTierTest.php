<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\User\User;
use App\Services\AffiliateRates;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Admin mengunci seorang affiliate pada level khusus, dan melepasnya lagi. */
class AffiliateLockTierTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        AffiliateRates::forget();
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 9, 0, 0, config('app.timezone')));
        $this->withoutMiddleware([\App\Http\Middleware\AdminMiddleware::class, \Illuminate\Auth\Middleware\Authenticate::class]);

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('agent_tier')->nullable();
            $t->string('status')->default('active');
            $t->decimal('commission_rate', 5, 2)->default(0);
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->string('locked_tier', 30)->nullable();
            $t->string('locked_tier_note')->nullable();
            $t->timestamps();
        });
        Schema::create('products', fn (Blueprint $t) => [$t->id(), $t->decimal('price', 12, 2), $t->timestamps()]);
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('affiliate_id')->nullable();
            $t->string('payment_status')->default('unpaid');
            $t->string('status')->default('pending_payment');
            $t->dateTime('paid_at')->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('order_id');
            $t->unsignedBigInteger('product_id')->nullable();
            $t->decimal('product_price', 12, 2);
            $t->decimal('het_price', 12, 2)->nullable();
            $t->integer('quantity');
            $t->timestamps();
        });
    }

    protected function tearDown(): void
    {
        AffiliateRates::forget();
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function affiliate(string $tier = 'affiliate', array $attrs = []): Affiliate
    {
        $user = User::unguarded(fn () => User::create(['name' => 'Ibu Sari', 'email' => 'sari@example.test']));

        return Affiliate::create($attrs + ['user_id' => $user->id, 'tier' => $tier, 'agent_tier' => 'basic', 'commission_rate' => 7]);
    }

    public function test_admin_locks_an_affiliate_on_a_level_with_a_reason(): void
    {
        $a = $this->affiliate();

        $this->post(route('admin.affiliates.lock-tier', $a), ['locked_tier' => 'champion', 'locked_tier_note' => 'Kesepakatan kerja sama Q4'])
            ->assertSessionHas('success')
            ->assertSessionMissing('error');

        $a->refresh();
        $this->assertSame('champion', $a->locked_tier);
        $this->assertSame('Kesepakatan kerja sama Q4', $a->locked_tier_note);
        $this->assertSame('champion', $a->agent_tier);          // tampilan ikut
        $this->assertSame(15.0, (float) $a->commission_rate);
    }

    public function test_only_affiliates_and_existing_levels_can_be_locked(): void
    {
        $distributor = $this->affiliate('distributor');
        $affiliate = $this->affiliate();

        $this->post(route('admin.affiliates.lock-tier', $distributor), ['locked_tier' => 'champion'])->assertSessionHas('error');
        $this->post(route('admin.affiliates.lock-tier', $affiliate), ['locked_tier' => 'tidak_ada'])->assertSessionHas('error');
        $this->post(route('admin.affiliates.lock-tier', $affiliate), [])->assertSessionHasErrors('locked_tier');

        $this->assertNull($distributor->fresh()->locked_tier);
        $this->assertNull($affiliate->fresh()->locked_tier);
    }

    public function test_unlocking_returns_the_level_to_the_automatic_one_from_sales(): void
    {
        $a = $this->affiliate('affiliate', ['locked_tier' => 'champion', 'locked_tier_note' => 'x', 'agent_tier' => 'champion', 'commission_rate' => 15]);
        $productId = DB::table('products')->insertGetId(['price' => 100_000]);
        $orderId = DB::table('orders')->insertGetId(['affiliate_id' => $a->id, 'payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => '2026-10-27 10:00:00']);
        DB::table('order_items')->insert(['order_id' => $orderId, 'product_id' => $productId, 'product_price' => 100_000, 'quantity' => 120]); // Rp 12 jt periode ini

        $this->post(route('admin.affiliates.unlock-tier', $a))->assertSessionHas('success');

        $a->refresh();
        $this->assertNull($a->locked_tier);
        $this->assertNull($a->locked_tier_note);
        $this->assertSame('growth', $a->agent_tier);     // Rp 12 jt = Growth
        $this->assertSame(10.0, (float) $a->commission_rate);
    }

    public function test_lock_routes_are_admin_only_post_actions(): void
    {
        foreach (['admin.affiliates.lock-tier', 'admin.affiliates.unlock-tier'] as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, $name);
            $this->assertContains('admin', $route->gatherMiddleware(), $name);
            $this->assertContains('auth', $route->gatherMiddleware(), $name);
            $this->assertSame(['POST'], $route->methods(), $name);
        }
    }
}
