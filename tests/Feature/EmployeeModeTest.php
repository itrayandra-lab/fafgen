<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\User\User;
use App\Services\ErpService;
use App\Services\ModeService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeModeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['erp' => ['enabled' => true, 'base_url' => 'https://erp.test', 'api_key' => 'k', 'employee_check_key' => 'ck', 'timeout' => 5]]);

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->string('phone')->nullable();
            $t->string('active_mode')->nullable();
            $t->string('erp_employee_id')->nullable();
            $t->boolean('must_change_password')->default(false);
            $t->boolean('password_is_set')->default(true);
            $t->string('last_login_ip')->nullable();
            $t->timestamp('last_erp_login')->nullable();
            $t->timestamps();
        });
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('department')->nullable();
            $t->string('employee_status')->default('active');
            $t->integer('employee_rate')->default(60);
            $t->integer('monthly_quota')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('distributor_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('status')->default('active');
            $t->string('referral_code')->nullable();
            $t->timestamps();
        });
        Schema::create('distributors', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('referral_code')->nullable();
            $t->string('channel')->default('raylife');
            $t->string('status')->default('active');
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('mode_used')->nullable();
            $t->string('status')->default('pending_payment');
            $t->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->string('group')->nullable();
            $t->string('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('dropshippers', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('status')->default('active');
            $t->integer('discount_percent')->default(15);
            $t->timestamps();
        });
    }

    private function employee(array $o = []): User
    {
        $u = User::unguarded(fn () => User::create($o + [
            'name' => 'Taufan', 'username' => 'taufan', 'email' => 't@raylife.id', 'role' => 'employee',
            'erp_employee_id' => '26149', 'password' => Hash::make('rahasia-baru'), 'active_mode' => 'employee',
        ]));
        \App\Models\User\EmployeeProfile::unguarded(fn () => \App\Models\User\EmployeeProfile::create(['user_id' => $u->id, 'employee_rate' => 60]));

        return $u;
    }

    private function withAffiliate(User $u): void
    {
        Affiliate::unguarded(fn () => Affiliate::create(['user_id' => $u->id, 'referral_code' => 'TAU-1']));
    }

    // ── Diskon karyawan tidak boleh terbawa ke peran lain ─────────────

    public function test_the_employee_discount_applies_only_in_employee_mode(): void
    {
        $u = $this->employee();
        $this->withAffiliate($u);
        $svc = app(ModeService::class);

        $this->actingAs($u);
        $this->assertSame(60000.0, priceForMode(100000));                       // mode karyawan: 40% off

        $u->update(['active_mode' => 'affiliate']);
        $this->actingAs($u->fresh());
        $this->assertFalse($svc->employeeDiscountApplies($u->fresh()));
        $this->assertSame(100000.0, priceForMode(100000));                      // dulu masih 60.000 karena role
        $this->assertFalse(hasDiscountPrice());
    }

    public function test_a_stale_employee_mode_on_a_non_employee_gives_no_discount(): void
    {
        $u = $this->employee(['role' => 'user', 'erp_employee_id' => null, 'active_mode' => 'employee']);
        $this->actingAs($u);

        $this->assertSame('customer', app(ModeService::class)->effectiveMode($u));
        $this->assertSame(100000.0, priceForMode(100000));
    }

    // ── Mode awal setelah login ───────────────────────────────────────

    public function test_login_with_two_profiles_resets_to_customer_until_the_user_chooses(): void
    {
        $u = $this->employee(['active_mode' => 'employee']);
        $this->withAffiliate($u);

        $mode = app(ModeService::class)->settleLoginMode($u);

        $this->assertSame('choose', $mode);
        $this->assertSame('customer', $u->fresh()->active_mode);                // diskon tidak terbawa
    }

    public function test_login_with_one_profile_enters_that_mode(): void
    {
        $u = $this->employee(['active_mode' => 'customer']);

        $this->assertSame('employee', app(ModeService::class)->settleLoginMode($u));
        $this->assertSame('employee', $u->fresh()->active_mode);
    }

    // ── Password karyawan ─────────────────────────────────────────────

    public function test_a_password_the_employee_set_themselves_is_not_overwritten_by_erp_login(): void
    {
        $u = $this->employee(['must_change_password' => false]);

        app(ErpService::class)->autoProvisionEmployee(
            ['employee_id' => '26149', 'email' => 't@raylife.id', 'name' => 'Taufan'], 'rpr149-default', '10.0.0.1'
        );

        $u->refresh();
        $this->assertTrue(Hash::check('rahasia-baru', $u->password));          // tetap password buatan sendiri
        $this->assertFalse((bool) $u->must_change_password);                    // tidak diminta ganti lagi
    }

    public function test_the_default_password_is_still_synced_until_the_employee_changes_it(): void
    {
        $u = $this->employee(['must_change_password' => true, 'password' => Hash::make('lama')]);

        app(ErpService::class)->autoProvisionEmployee(
            ['employee_id' => '26149', 'email' => 't@raylife.id', 'name' => 'Taufan'], 'rpr149-default', '10.0.0.1'
        );

        $u->refresh();
        $this->assertTrue(Hash::check('rpr149-default', $u->password));
        $this->assertTrue((bool) $u->must_change_password);
    }

    public function test_nik_plus_the_new_password_logs_in_without_calling_erp(): void
    {
        Http::fake(['erp.test/*' => Http::response(['success' => false], 401)]);
        $u = $this->employee(['must_change_password' => false]);

        $this->post('/login', ['login' => '26149', 'password' => 'rahasia-baru'])
            ->assertRedirect();

        $this->assertAuthenticatedAs($u);
        Http::assertNothingSent();
    }

    public function test_a_wrong_password_with_nik_is_rejected(): void
    {
        Http::fake(['erp.test/*' => Http::response(['success' => false], 401)]);
        $this->employee();

        $this->post('/login', ['login' => '26149', 'password' => 'salah'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }
    // ── Dashboard karyawan: Content Creator ───────────────────────────

    private function creatorTables(): void
    {
        Schema::create('content_creators', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('instagram_username')->nullable();
            $t->string('tiktok_username')->nullable();
            $t->string('status')->default('active');
            $t->timestamp('joined_at')->nullable();
            $t->timestamps();
        });
        Schema::create('content_creator_posts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('content_creator_id');
            $t->string('platform');
            $t->string('video_url', 500);
            $t->string('caption', 500)->nullable();
            $t->timestamps();
        });
    }

    public function test_an_employee_in_employee_mode_can_post_a_content_link_but_only_https(): void
    {
        $this->creatorTables();
        $u = $this->employee();
        \App\Models\ContentCreator\ContentCreator::create(['user_id' => $u->id, 'tiktok_username' => 'taufan', 'status' => 'active', 'joined_at' => now()]);

        $this->actingAs($u)->post(route('employee.content-creator.posts.store'), ['platform' => 'tiktok', 'video_url' => 'https://tiktok.com/@a/video/1'])
            ->assertSessionHasNoErrors();
        $this->assertSame(1, \App\Models\ContentCreator\ContentPost::count());

        $this->actingAs($u)->post(route('employee.content-creator.posts.store'), ['platform' => 'tiktok', 'video_url' => 'ftp://x.test/a'])
            ->assertSessionHasErrors('video_url');
    }

    public function test_a_deactivated_creator_cannot_post(): void
    {
        $this->creatorTables();
        $u = $this->employee();
        \App\Models\ContentCreator\ContentCreator::create(['user_id' => $u->id, 'tiktok_username' => 'taufan', 'status' => 'inactive', 'joined_at' => now()]);

        $this->actingAs($u)->post(route('employee.content-creator.posts.store'), ['platform' => 'tiktok', 'video_url' => 'https://tiktok.com/@a/video/1'])
            ->assertForbidden();
        $this->assertSame(0, \App\Models\ContentCreator\ContentPost::count());
    }

    public function test_the_employee_area_is_closed_when_the_user_switched_to_another_mode(): void
    {
        $this->creatorTables();
        $u = $this->employee(['active_mode' => 'affiliate']);
        $this->withAffiliate($u);

        $this->actingAs($u)->get(route('employee.content-creator.dashboard'))
            ->assertRedirect(route('mode.switcher'));
    }

    public function test_the_name_link_goes_to_the_dashboard_of_the_active_affiliate_mode_not_to_the_profile(): void
    {
        $u = $this->employee();
        $this->withAffiliate($u);
        $svc = app(ModeService::class);

        $this->assertSame(route('profile.index'), $svc->accountUrl($u->fresh()));        // mode karyawan: profil

        $u->update(['active_mode' => 'affiliate']);
        $this->assertSame('/affiliate', $svc->accountUrl($u->fresh()));              // mode affiliate: dashboard

        $u->update(['active_mode' => 'customer']);
        $this->assertSame(route('profile.index'), $svc->accountUrl($u->fresh()));
    }

    public function test_the_mode_switcher_page_opens_instead_of_failing(): void
    {
        // Kerangka toko membaca keranjang dan kategori untuk menu
        Schema::create('carts', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('session_id')->nullable(); $t->timestamps();
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('cart_id'); $t->unsignedBigInteger('product_id')->nullable(); $t->integer('quantity')->default(1); $t->boolean('is_selected')->default(true); $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->nullable(); $t->string('slug')->nullable(); $t->string('status')->default('active'); $t->integer('sort_order')->default(0); $t->timestamps();
        });
        $u = $this->employee(['active_mode' => 'affiliate']);
        $this->withAffiliate($u);

        $this->actingAs($u)->get(route('mode.switcher'))
            ->assertOk()
            ->assertSee('Mode Aktif');
    }
}
