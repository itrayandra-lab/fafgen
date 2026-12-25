<?php

namespace Tests\Feature;

use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DropshipComingSoonTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('username')->nullable(); $t->string('email')->nullable(); $t->string('role')->default('user');
            $t->string('password')->nullable(); $t->string('active_mode')->nullable(); $t->string('erp_employee_id')->nullable(); $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('slug')->nullable(); $t->string('status')->default('active'); $t->timestamps(); });
        Schema::create('dropshippers', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->integer('discount_percent')->default(15); $t->timestamps();
        });
        foreach (['affiliates', 'distributors'] as $tbl) {
            Schema::create($tbl, function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        }
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('employee_status')->default('active'); $t->integer('employee_rate')->default(60); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('mode_used')->nullable(); $t->string('status')->default('pending_payment'); $t->timestamps(); });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->string('group')->nullable(); $t->string('description')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
    }

    private function dropshipper(): User
    {
        $u = User::unguarded(fn () => User::create(['name' => 'Toko A', 'username' => 'a', 'email' => 'a@a.id', 'password' => Hash::make('x'), 'active_mode' => 'dropshipper']));
        \App\Models\Dropship\Dropshipper::unguarded(fn () => \App\Models\Dropship\Dropshipper::create(['user_id' => $u->id, 'status' => 'active', 'discount_percent' => 15]));

        return $u;
    }

    public function test_the_feature_is_off_by_default(): void
    {
        $this->assertFalse(feature('dropship'));
    }

    public function test_dropship_pages_show_coming_soon_and_posts_go_back_to_the_store(): void
    {
        $mw = new \App\Http\Middleware\FeatureEnabled();
        $next = fn () => response('terbuka');

        $get = $mw->handle(\Illuminate\Http\Request::create('/dropship/daftar', 'GET'), $next, 'dropship');
        $this->assertSame('coming-soon', $get->original->name());                  // halaman segera hadir

        $post = $mw->handle(\Illuminate\Http\Request::create('/dropship/daftar/mulai', 'POST'), $next, 'dropship');
        $this->assertSame(route('shop.index'), $post->getTargetUrl());              // kirim formulir kembali ke toko

        config(['features.dropship' => true]);
        $this->assertSame('terbuka', $mw->handle(\Illuminate\Http\Request::create('/dropship/daftar', 'GET'), $next, 'dropship')->getContent());

        // semua route dropship (kecuali webhook pembayaran) memakai penjaga ini
        $guarded = collect(\Route::getRoutes())->filter(fn ($r) => str_starts_with($r->uri(), 'dropship/') && !str_contains($r->uri(), 'payment/callback'));
        $this->assertGreaterThan(10, $guarded->count());
        $guarded->each(fn ($r) => $this->assertContains('feature:dropship', $r->gatherMiddleware(), $r->uri()));
    }

    public function test_an_existing_dropshipper_account_gets_no_discount_and_no_mode_while_off(): void
    {
        $u = $this->dropshipper();
        $this->actingAs($u);

        $this->assertFalse($u->isDropshipper());
        $this->assertSame('customer', app(\App\Services\ModeService::class)->effectiveMode($u));
        $this->assertSame(100000.0, priceForMode(100000));
        $this->assertFalse(hasDiscountPrice());
    }

    public function test_turning_the_flag_on_brings_the_feature_back(): void
    {
        config(['features.dropship' => true]);
        $u = $this->dropshipper();
        $this->actingAs($u);

        $this->assertTrue($u->isDropshipper());
        $this->assertSame(85000.0, priceForMode(100000));
    }
}
