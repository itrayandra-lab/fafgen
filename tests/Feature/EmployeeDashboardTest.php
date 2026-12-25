<?php

namespace Tests\Feature;

use App\Models\ContentCreator\ContentCreator;
use App\Models\ContentCreator\ContentPrizeAnnouncement;
use App\Models\ContentCreator\ContentSampleRequest;
use App\Models\Ecommerce\Product;
use App\Models\User\EmployeeProfile;
use App\Models\User\User;
use App\Notifications\AdminUpdate;
use App\Notifications\UserNotice;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->string('active_mode')->nullable();
            $t->string('erp_employee_id')->nullable();
            $t->boolean('must_change_password')->default(false);
            $t->timestamps();
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
        foreach (['affiliates', 'distributors', 'dropshippers'] as $tbl) {
            Schema::create($tbl, function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        }
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('department')->nullable();
            $t->string('employee_status')->default('active'); $t->integer('employee_rate')->default(60); $t->integer('monthly_quota')->nullable(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id')->nullable(); $t->string('mode_used')->nullable(); $t->string('status')->default('pending_payment'); $t->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->string('group')->nullable(); $t->string('description')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->nullable(); $t->decimal('price', 12, 2)->default(0); $t->integer('stock')->default(0);
            $t->string('status')->default('active'); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('content_creators', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('instagram_username')->nullable(); $t->string('tiktok_username')->nullable();
            $t->string('status')->default('active'); $t->timestamp('joined_at')->nullable(); $t->timestamps();
        });
        Schema::create('content_creator_posts', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('content_creator_id'); $t->string('platform'); $t->string('video_url', 500); $t->string('caption', 500)->nullable(); $t->timestamps();
        });
        Schema::create('content_creator_sample_requests', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('content_creator_id'); $t->unsignedBigInteger('product_id'); $t->integer('quantity')->default(1);
            $t->text('notes')->nullable(); $t->string('status')->default('pending'); $t->text('admin_notes')->nullable();
            $t->unsignedBigInteger('reviewed_by')->nullable(); $t->timestamp('reviewed_at')->nullable(); $t->boolean('stock_reserved')->default(false); $t->timestamps();
        });
        Schema::create('content_creator_prize_announcements', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('content_creator_id'); $t->string('period_type'); $t->integer('period_year'); $t->integer('period_month')->nullable();
            $t->string('prize_description'); $t->unsignedBigInteger('announced_by')->nullable(); $t->timestamp('announced_at')->nullable(); $t->timestamps();
        });
    }

    private function employee(): array
    {
        $u = User::unguarded(fn () => User::create([
            'name' => 'Bu Sari', 'username' => 'sari', 'email' => 's@raylife.id', 'role' => 'employee',
            'erp_employee_id' => '26149', 'password' => Hash::make('x'), 'active_mode' => 'employee',
        ]));
        EmployeeProfile::unguarded(fn () => EmployeeProfile::create(['user_id' => $u->id, 'employee_rate' => 60]));
        $c = ContentCreator::create(['user_id' => $u->id, 'tiktok_username' => 'sari.beauty', 'status' => 'active', 'joined_at' => now()]);

        return [$u, $c];
    }

    private function admin(): User
    {
        return User::unguarded(fn () => User::create(['name' => 'Admin', 'username' => 'adm', 'email' => 'a@a.id', 'role' => 'admin', 'password' => Hash::make('x')]));
    }

    private function makeAffiliate(User $u): void
    {
        \Illuminate\Support\Facades\DB::table('affiliates')->insert(['user_id' => $u->id, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
    }

    public function test_the_dashboard_menu_stays_in_employee_mode_even_for_someone_who_is_also_an_affiliate(): void
    {
        [$u] = $this->employee();
        $this->makeAffiliate($u);

        $html = $this->actingAs($u)->get(route('employee.content-creator.dashboard'))->assertOk()->getContent();

        $this->assertStringNotContainsString(route('affiliate.dashboard'), $html);   // dulu tombol Dashboard melempar ke affiliate
        // Di mode karyawan tombol pertama adalah "Kembali" ke toko, bukan "Dashboard"
        $this->assertStringContainsString('href="' . route('shop.index') . '" class="topnav-link" title="Kembali"', $html);
        $this->assertStringNotContainsString('aria-label="Dashboard"', $html);
        $this->assertStringNotContainsString('onclick="shareLink()"', $html);         // tombol bagikan link affiliate
    }

    public function test_partner_areas_are_closed_in_employee_mode_and_open_after_switching(): void
    {
        [$u] = $this->employee();
        $this->makeAffiliate($u);

        foreach (['affiliate.dashboard', 'affiliate.report', 'affiliate.linktree', 'affiliate.sample-request'] as $name) {
            $this->actingAs($u)->get(route($name))->assertRedirect(route('mode.switcher'));
        }

        $u->update(['active_mode' => 'affiliate']);
        $this->assertSame('affiliate.dashboard', app(\App\Services\ModeService::class)->dashboardRouteName($u->fresh()));
        $this->actingAs($u->fresh())->get(route('employee.content-creator.dashboard'))->assertRedirect(route('mode.switcher'));
        // Penjaga mode meloloskan: tidak dilempar ke switcher (isi dashboard-nya butuh tabel yang tidak ada di tes ini)
        $res = $this->actingAs($u->fresh())->get(route('affiliate.dashboard'));
        $this->assertNotSame(route('mode.switcher'), $res->headers->get('Location'));
    }

    public function test_someone_who_is_not_an_affiliate_gets_forbidden_not_a_misleading_switch_prompt(): void
    {
        [$u] = $this->employee();

        $this->actingAs($u)->get(route('affiliate.dashboard'))->assertForbidden();
        $this->actingAs($u)->get(route('distributor.dashboard'))->assertForbidden();
    }

    public function test_the_dashboard_route_follows_the_active_mode(): void
    {
        [$u] = $this->employee();
        $svc = app(\App\Services\ModeService::class);

        $this->assertSame('employee.content-creator.dashboard', $svc->dashboardRouteName($u));

        $u->update(['active_mode' => 'customer']);
        $this->assertSame('shop.index', $svc->dashboardRouteName($u->fresh()));
    }

    public function test_the_dashboard_renders_in_plain_words_with_quota_notices_and_own_prizes(): void
    {
        [$u, $c] = $this->employee();
        UserNotice::send($u, 'Pengajuan sampel disetujui', 'Sampel Serum A sedang disiapkan.', 'success');
        ContentPrizeAnnouncement::create(['content_creator_id' => $c->id, 'period_type' => 'monthly', 'period_year' => 2026, 'period_month' => 10,
            'prize_description' => 'Voucher belanja Rp500.000', 'announced_at' => now()]);

        $this->actingAs($u)->get(route('employee.content-creator.dashboard'))
            ->assertOk()
            ->assertSee('3 dari 3 transaksi')
            ->assertSee('Kabar untukmu')
            ->assertSee('Sampel Serum A sedang disiapkan.')
            ->assertSee('Hadiah yang kamu menangkan')
            ->assertSee('Voucher belanja Rp500.000')
            ->assertSee('https://tiktok.com/@sari.beauty', false)    // username diubah jadi link yang benar
            ->assertSee('emp-dash-v1');
    }

    public function test_posting_content_notifies_admins_without_needing_approval(): void
    {
        [$u] = $this->employee();
        $admin = $this->admin();

        $this->actingAs($u)->post(route('employee.content-creator.posts.store'), ['platform' => 'tiktok', 'video_url' => 'https://tiktok.com/@a/video/1'])
            ->assertSessionHasNoErrors();

        $n = $admin->fresh()->notifications()->first();
        $this->assertSame('konten', $n->data['category']);
        $this->assertStringContainsString('Bu Sari', $n->data['message']);
    }

    public function test_a_sample_request_notifies_admins_and_approval_notifies_the_employee_and_takes_stock(): void
    {
        [$u, $c] = $this->employee();
        $admin = $this->admin();
        $p = Product::unguarded(fn () => Product::create(['name' => 'Serum A', 'slug' => 'serum-a', 'price' => 100000, 'stock' => 4]));

        $this->actingAs($u)->post(route('employee.content-creator.sample-requests.store'), ['product_id' => $p->id])
            ->assertSessionHasNoErrors();
        $this->assertSame('sampel', $admin->fresh()->notifications()->first()->data['category']);

        $sample = ContentSampleRequest::first();
        $this->assertSame(1, $sample->quantity);
        $this->actingAs($admin)->post(route('admin.content-creators.sample-requests.approve', $sample))->assertSessionHas('success');

        $this->assertSame(3, $p->fresh()->stock);                                    // stok dikurangi 1 saat disetujui
        $this->assertSame('Pengajuan sampel disetujui', $u->fresh()->notifications()->first()->data['title']);

        $this->actingAs($admin)->post(route('admin.content-creators.sample-requests.reject', $sample->fresh()));
        $this->assertSame(4, $p->fresh()->stock);                                    // ditolak: stok kembali
        $this->actingAs($admin)->post(route('admin.content-creators.sample-requests.ship', $sample->fresh()))->assertSessionHas('error');
    }

    public function test_a_sample_is_always_one_piece_and_a_product_cannot_be_requested_twice(): void
    {
        [$u, $c] = $this->employee();
        $p = Product::unguarded(fn () => Product::create(['name' => 'Serum A', 'slug' => 'serum-a', 'price' => 100000, 'stock' => 9]));
        $route = route('employee.content-creator.sample-requests.store');

        // Jumlah yang dikirim dari luar form diabaikan: tetap 1
        $this->actingAs($u)->post($route, ['product_id' => $p->id, 'quantity' => 5])->assertSessionHas('success');
        $this->assertSame(1, ContentSampleRequest::first()->quantity);

        // Produk yang sama tidak bisa diajukan lagi selama yang pertama belum ditolak
        $this->actingAs($u)->post($route, ['product_id' => $p->id])->assertSessionHas('error');
        $this->assertSame(1, ContentSampleRequest::count());

        // Setelah ditolak, boleh mengajukan lagi
        ContentSampleRequest::first()->update(['status' => 'rejected']);
        $this->actingAs($u)->post($route, ['product_id' => $p->id])->assertSessionHas('success');
        $this->assertSame(2, ContentSampleRequest::count());
    }

    public function test_sample_approval_is_refused_when_stock_is_short_and_a_finished_one_cannot_be_redone(): void
    {
        [$u, $c] = $this->employee();
        $admin = $this->admin();
        $p = Product::unguarded(fn () => Product::create(['name' => 'Serum A', 'slug' => 'serum-a', 'price' => 100000, 'stock' => 1]));
        $s = ContentSampleRequest::create(['content_creator_id' => $c->id, 'product_id' => $p->id, 'quantity' => 3, 'status' => 'pending']);

        $this->actingAs($admin)->post(route('admin.content-creators.sample-requests.approve', $s))->assertSessionHas('error');
        $this->assertSame('pending', $s->fresh()->status);
        $this->assertSame(1, $p->fresh()->stock);

        $s->update(['status' => 'shipped']);
        $this->actingAs($admin)->post(route('admin.content-creators.sample-requests.reject', $s))->assertSessionHas('error');
        $this->assertSame('shipped', $s->fresh()->status);
    }

    public function test_prizes_cannot_be_announced_twice_for_a_period_or_to_a_deactivated_creator(): void
    {
        [$u, $c] = $this->employee();
        $admin = $this->admin();
        $data = ['content_creator_id' => $c->id, 'period_type' => 'monthly', 'period_year' => 2026, 'period_month' => 10, 'prize_description' => 'Voucher'];

        $this->actingAs($admin)->post(route('admin.content-creators.prizes.store'), $data)->assertSessionHas('success');
        $this->assertSame('🏆 Selamat! Kamu pemenang hadiah Oktober 2026', $u->fresh()->notifications()->first()->data['title']);

        $this->actingAs($admin)->post(route('admin.content-creators.prizes.store'), $data)->assertSessionHas('error');
        $this->assertSame(1, ContentPrizeAnnouncement::count());

        $c->update(['status' => 'inactive']);
        $this->actingAs($admin)->post(route('admin.content-creators.prizes.store'), ['period_month' => 11] + $data)->assertSessionHas('error');
        $this->assertSame(1, ContentPrizeAnnouncement::count());
    }
}
