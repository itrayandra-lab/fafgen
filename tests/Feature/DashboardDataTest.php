<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use App\Services\AffiliateCommissionService;
use App\Services\AffiliateRates;
use App\Services\DashboardData;
use App\Support\CommissionPeriod;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Angka dashboard harus SAMA dengan yang dibayar saat tutup buku: total penjualan -> level -> persen -> komisi.
 */
class DashboardDataTest extends TestCase
{
    private int $productId;

    protected function setUp(): void
    {
        parent::setUp();
        AffiliateRates::forget();
        // Periode berjalan: 26 Okt - 25 Nov 2026
        Carbon::setTestNow(Carbon::create(2026, 11, 3, 10, 0, 0, config('app.timezone')));

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('username')->nullable();
            $t->string('password')->nullable();
            $t->string('role')->default('user');
            $t->string('active_mode')->nullable();
            $t->timestamps();
        });
        Schema::create('dropshippers', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('status')->default('active');
            $t->timestamps();
        });
        Schema::create('distributors', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->unique();
            $t->string('referral_code')->unique();
            $t->string('channel')->default('raylife');
            $t->string('status')->default('active');
            $t->text('notes')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->unsignedBigInteger('distributor_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('agent_tier')->nullable();
            $t->string('referral_code')->nullable();
            $t->string('channel')->nullable();
            $t->string('status')->default('active');
            $t->string('verification_status')->default('pending');
            $t->decimal('commission_rate', 5, 2)->default(0);
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->string('locked_tier', 30)->nullable();
            $t->string('locked_tier_note')->nullable();
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('slug')->nullable();
            $t->decimal('price', 12, 2);
            $t->string('status')->default('active');
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->nullable();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('affiliate_id')->nullable();
            $t->string('payment_status')->default('unpaid');
            $t->string('status')->default('pending_payment');
            $t->decimal('total', 14, 2)->default(0);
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
        Schema::create('affiliate_commissions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('affiliate_id');
            $t->unsignedBigInteger('order_id')->nullable();
            $t->decimal('order_total', 14, 2)->default(0);
            $t->decimal('commission_percent', 6, 2)->default(0);
            $t->string('commission_type')->default('direct');
            $t->decimal('commission_amount', 14, 2)->default(0);
            $t->string('status')->default('pending');
            $t->dateTime('paid_at')->nullable();
            $t->dateTime('void_at')->nullable();
            $t->string('period', 7)->nullable();
            $t->unsignedBigInteger('source_affiliate_id')->default(0);
            $t->string('note')->nullable();
            $t->timestamps();
        });

        $this->productId = DB::table('products')->insertGetId(['name' => 'Krim Malam', 'slug' => 'krim-malam', 'price' => 100_000]);
    }

    protected function tearDown(): void
    {
        AffiliateRates::forget();
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function user(string $name): User
    {
        return User::unguarded(fn () => User::create(['name' => $name, 'email' => strtolower(str_replace(' ', '.', $name)) . '@example.test']));
    }

    private function affiliate(string $name = 'Bu Sari', array $attrs = []): Affiliate
    {
        return Affiliate::create($attrs + ['user_id' => $this->user($name)->id, 'tier' => 'affiliate', 'agent_tier' => 'growth', 'referral_code' => strtoupper(substr($name, 0, 3)) . '-1', 'status' => 'active']);
    }

    /** Pesanan lunas bernilai $sales (HET x qty) di periode berjalan; $buyerId = pembelinya. */
    private function sale(Affiliate $a, int $sales, ?int $buyerId = null, string $paidAt = '2026-11-01 12:00:00'): int
    {
        $orderId = DB::table('orders')->insertGetId([
            'order_number' => 'RL-' . strtoupper(substr(md5((string) microtime(true) . $sales), 0, 6)),
            'user_id' => $buyerId, 'affiliate_id' => $a->id, 'payment_status' => 'paid', 'status' => 'confirmed',
            'total' => $sales * 0.9, 'paid_at' => Carbon::parse($paidAt, config('app.timezone')), 'created_at' => $paidAt, 'updated_at' => $paidAt,
        ]);
        DB::table('order_items')->insert(['order_id' => $orderId, 'product_id' => $this->productId, 'product_price' => 90_000, 'het_price' => 100_000, 'quantity' => intdiv($sales, 100_000)]);

        return $orderId;
    }

    private function dashboard(): DashboardData
    {
        return app(DashboardData::class);
    }

    // ── Affiliate ────────────────────────────────────────────────────

    public function test_the_estimate_is_total_sales_times_the_level_rate_split_into_link_and_own_purchases(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 3_000_000, $a->user_id); // belanja sendiri
        $this->sale($a, 9_000_000, 900);          // pembeli lain lewat link

        $d = $this->dashboard()->affiliate($a);

        $this->assertSame(['own' => 3_000_000.0, 'link' => 9_000_000.0, 'total' => 12_000_000.0], $d['sales']);
        $this->assertSame('growth', $d['level']['key']);
        $this->assertSame(10.0, $d['level']['rate']);
        $this->assertSame(1_200_000.0, $d['commission']);
        $this->assertSame(900_000.0, $d['commission_from_link']);
        $this->assertSame(300_000.0, $d['commission_from_own']);
        $this->assertSame($d['commission'], $d['commission_from_link'] + $d['commission_from_own']); // tidak ada selisih
    }

    public function test_the_estimate_equals_what_the_closing_will_pay(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 5_000_000, $a->user_id);
        $this->sale($a, 8_000_000, 900); // total 13 jt -> Growth 10%

        $estimate = $this->dashboard()->affiliate($a)['commission'];

        // Periode berjalan belum bisa ditutup; pakai penutupan atas periode yang sama (rumusnya satu)
        app(AffiliateCommissionService::class)->closePeriod(CommissionPeriod::current());
        $paid = (float) AffiliateCommission::where('affiliate_id', $a->id)->where('commission_type', 'direct')->value('commission_amount');

        $this->assertSame(1_300_000.0, $estimate);
        $this->assertSame($paid, $estimate);
    }

    public function test_the_next_step_shows_how_much_is_left_with_a_worked_example(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 12_000_000, 900); // Growth, target berikutnya Champion Rp 15 jt

        $next = $this->dashboard()->affiliate($a)['next'];

        $this->assertSame('Champion', $next['name']);
        $this->assertSame(15.0, $next['rate']);
        $this->assertSame(3_000_000.0, $next['remaining']);
        $this->assertSame(40, $next['progress']);                       // (12 jt - 10 jt) / (15 jt - 10 jt)
        $this->assertSame(2_250_000.0, $next['commission_at_limit']);   // 15 jt x 15%
        $this->assertSame(1_500_000.0, $next['commission_at_limit_now']); // 15 jt x 10% bila tetap di level sekarang
    }

    public function test_the_top_level_has_no_next_step_and_a_locked_level_ignores_progress(): void
    {
        $top = $this->affiliate('Bu Juara');
        $this->sale($top, 16_000_000, 900);
        $this->assertNull($this->dashboard()->affiliate($top)['next']);
        $this->assertSame('champion', $this->dashboard()->affiliate($top)['level']['key']);

        $locked = $this->affiliate('Mitra Khusus', ['locked_tier' => 'champion', 'locked_tier_note' => 'Kerja sama Q4']);
        $this->sale($locked, 1_000_000, 901);
        $d = $this->dashboard()->affiliate($locked);
        $this->assertTrue($d['level']['locked']);
        $this->assertSame('champion', $d['level']['key']);
        $this->assertSame('Kerja sama Q4', $d['level']['note']);
        $this->assertNull($d['next']);
        $this->assertSame(150_000.0, $d['commission']); // Rp 1 jt x 15% walau penjualan kecil
    }

    public function test_a_new_affiliate_with_no_sales_sees_zero_and_a_clear_path_up(): void
    {
        $d = $this->dashboard()->affiliate($this->affiliate());

        $this->assertSame(0.0, $d['commission']);
        $this->assertSame('basic', $d['level']['key']); // tanpa penjualan, levelnya mengikuti penjualan (level awal hanya tampilan)
        $this->assertSame('Growth', $d['next']['name']);
        $this->assertSame(10_000_000.0, $d['next']['remaining']);
        $this->assertSame([], $d['history']);
        $this->assertCount(3, $d['tiers']);
        $this->assertSame('2026-11-26', $d['closing_date']->format('Y-m-d'));
    }

    public function test_the_tier_strip_marks_reached_and_current_levels(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 11_000_000, 900);

        $strip = collect($this->dashboard()->affiliate($a)['tiers'])->keyBy('key');

        $this->assertTrue($strip['basic']['reached']);
        $this->assertTrue($strip['growth']['reached']);
        $this->assertFalse($strip['champion']['reached']);
        $this->assertTrue($strip['growth']['current']);
        $this->assertFalse($strip['basic']['current']);
    }

    public function test_history_groups_closed_commissions_per_period_with_a_plain_status(): void
    {
        $a = $this->affiliate();
        $row = fn (string $period, string $type, float $amount, string $status) => AffiliateCommission::create([
            'affiliate_id' => $a->id, 'commission_type' => $type, 'commission_amount' => $amount, 'status' => $status, 'period' => $period,
        ]);
        $row('2026-10', 'direct', 1_000_000, 'approved');
        $row('2026-10', 'adjustment', -150_000, 'approved');      // penyesuaian ikut dijumlahkan
        $row('2026-09', 'direct', 700_000, 'paid');
        $row('2026-08', 'direct', 500_000, 'pending');
        $row('2026-07', 'direct', 999_000, 'void');               // dibatalkan: tidak tampil

        $history = $this->dashboard()->affiliate($a)['history'];

        $this->assertCount(3, $history);
        $this->assertSame(850_000.0, $history[0]['amount']);
        $this->assertSame('Disetujui, menunggu transfer', $history[0]['status_label']);
        $this->assertSame('paid', $history[1]['status']);
        $this->assertSame('Sudah ditransfer', $history[1]['status_label']);
        $this->assertSame('pending', $history[2]['status']);
        $this->assertSame('Menunggu persetujuan admin', $history[2]['status_label']);
        $this->assertSame('26 Sep – 25 Okt 2026', $history[0]['period']);
    }

    public function test_recent_orders_say_whether_it_was_a_purchase_by_the_affiliate_or_a_customer(): void
    {
        $a = $this->affiliate();
        $customer = $this->user('Ibu Rina Wati');
        $this->sale($a, 1_000_000, $a->user_id);
        $this->sale($a, 2_000_000, $customer->id);

        $orders = collect($this->dashboard()->affiliate($a)['orders']);

        $this->assertCount(2, $orders);
        $this->assertSame(1, $orders->where('own', true)->count());
        $this->assertSame('Ibu Rina Wati', $orders->firstWhere('own', false)['buyer']);
    }

    // ── Distributor ──────────────────────────────────────────────────

    private function distributor(string $name = 'Pak Fajar', string $code = 'FAJAR-9U8M', bool $internal = false): array
    {
        $user = $internal ? User::unguarded(fn () => User::create(['name' => 'RayLife', 'email' => 'raylife@raylife.id'])) : $this->user($name);
        $d = Distributor::create(['user_id' => $user->id, 'referral_code' => $code, 'channel' => $internal ? 'raylife' : 'external', 'status' => 'active']);
        $a = Affiliate::create(['user_id' => $user->id, 'distributor_id' => $d->id, 'tier' => 'distributor', 'referral_code' => $code, 'status' => 'active']);

        return [$d, $a, $user];
    }

    public function test_distributor_estimate_is_direct_commission_plus_override_per_member_level(): void
    {
        [$dist, $self] = $this->distributor();
        $basic = $this->affiliate('Anggota Satu', ['parent_id' => $self->id]);
        $growth = $this->affiliate('Anggota Dua', ['parent_id' => $self->id]);
        $champion = $this->affiliate('Anggota Tiga', ['parent_id' => $self->id]);
        $this->sale($self, 4_000_000, 900);          // penjualan sendiri lewat link
        $this->sale($self, 1_000_000, $self->user_id); // belanja sendiri
        $this->sale($basic, 5_000_000, 901);          // Basic: override 13%
        $this->sale($growth, 12_000_000, 902);        // Growth: override 10%
        $this->sale($champion, 20_000_000, 903);      // Champion: override 5%

        $d = $this->dashboard()->distributor($dist);

        $this->assertSame(5_000_000.0, $d['own']['total']);
        $this->assertSame(1_000_000.0, $d['direct']);                          // 20% x Rp 5 jt
        $this->assertSame(650_000.0 + 1_200_000.0 + 1_000_000.0, $d['override_total']);
        $this->assertSame(37_000_000.0, $d['team_sales']);
        $this->assertSame(1_000_000.0 + 2_850_000.0, $d['commission']);
        $this->assertSame(['Anggota Tiga', 'Anggota Dua', 'Anggota Satu'], array_column($d['members'], 'name')); // terbesar dulu
        $this->assertSame([5.0, 10.0, 13.0], array_column($d['members'], 'override_rate'));
        $this->assertFalse($d['internal']);
    }

    public function test_distributor_estimate_matches_the_closing(): void
    {
        [$dist, $self] = $this->distributor();
        $member = $this->affiliate('Anggota', ['parent_id' => $self->id]);
        $this->sale($self, 3_000_000, 900);
        $this->sale($member, 12_000_000, 901);

        $estimate = $this->dashboard()->distributor($dist)['commission'];

        app(AffiliateCommissionService::class)->closePeriod(CommissionPeriod::current());
        $paid = (float) AffiliateCommission::where('affiliate_id', $self->id)->sum('commission_amount');

        $this->assertSame(600_000.0 + 1_200_000.0, $estimate);
        $this->assertSame($paid, $estimate);
    }

    public function test_the_internal_raylife_distributor_shows_no_payout(): void
    {
        [$raylife, $self] = $this->distributor('RayLife', 'RAYLIF-N6YB', true);
        $member = $this->affiliate('Anggota RayLife', ['parent_id' => $self->id]);
        $this->sale($member, 12_000_000, 901);

        $d = $this->dashboard()->distributor($raylife);

        $this->assertTrue($d['internal']);
        $this->assertSame(0.0, $d['commission']);
        $this->assertSame(12_000_000.0, $d['team_sales']); // timnya tetap tercatat untuk pencatatan
        $this->assertNull($this->dashboard()->links($raylife->referral_code, $raylife)['invite']); // tanpa link undangan
    }

    // ── Link ─────────────────────────────────────────────────────────

    public function test_links_use_the_referral_code_and_only_distributors_get_an_invite_link(): void
    {
        [$dist] = $this->distributor();

        $forAffiliate = $this->dashboard()->links('SARI-1');
        $forDistributor = $this->dashboard()->links($dist->referral_code, $dist);

        $this->assertStringEndsWith('/ref/SARI-1', $forAffiliate['shop']);
        $this->assertNull($forAffiliate['invite']);
        $this->assertStringContainsString('__SLUG__', $forAffiliate['product_pattern']);
        $this->assertStringEndsWith('?ref=SARI-1', $forAffiliate['product_pattern']);
        $this->assertStringEndsWith('/invite/FAJAR-9U8M', $forDistributor['invite']);
        $this->assertNotSame($forDistributor['shop'], $forDistributor['invite']);
    }

    public function test_the_product_picker_lists_published_products_by_name(): void
    {
        DB::table('products')->insert(['name' => 'Aloe Gel', 'slug' => 'aloe-gel', 'price' => 50_000, 'status' => 'active']);
        DB::table('products')->insert(['name' => 'Disembunyikan', 'slug' => 'hidden', 'price' => 50_000, 'status' => 'draft']);

        $names = array_column($this->dashboard()->productsForLinks(), 'name');

        $this->assertSame(['Aloe Gel', 'Krim Malam'], $names);
    }
    // ── Halaman benar-benar tampil ───────────────────────────────────

    public function test_the_affiliate_dashboard_page_renders_the_real_numbers_in_plain_words(): void
    {
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
        $a = $this->affiliate('Bu Sari');
        $this->sale($a, 3_000_000, $a->user_id);
        $this->sale($a, 9_000_000, 900);

        $this->actingAs($a->user)->get(route('affiliate.dashboard'))
            ->assertOk()
            ->assertSee('Estimasi komisi yang akan kamu terima')
            ->assertSee('Rp 1.200.000')                       // 10% x Rp 12 jt
            ->assertSee('Penjualan lewat link-mu')
            ->assertSee('Belanjamu sendiri (cashback)')
            ->assertSee('Tinggal')                            // jarak ke level berikutnya
            ->assertSee('Riwayat Komisi')
            ->assertSee('Link Belanja')
            ->assertDontSee('Link Undangan Tim')              // hanya distributor
            ->assertSee('aff-dash-v2');                       // tur panduan dashboard
    }

    public function test_the_distributor_dashboard_page_shows_both_links_and_the_team(): void
    {
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
        [$dist, $self, $user] = $this->distributor();
        $member = $this->affiliate('Anggota Baru', ['parent_id' => $self->id]);
        $this->sale($member, 12_000_000, 901);

        $this->actingAs($user)->get(route('distributor.dashboard'))
            ->assertOk()
            ->assertSee('Link Belanja')
            ->assertSee('Link Undangan Tim')
            ->assertSee('/invite/FAJAR-9U8M', false)
            ->assertSee('Anggota Baru')
            ->assertSee('Rp 1.200.000')                       // override 10% dari Rp 12 jt
            ->assertDontSee('Tambah Affiliate Bawahan')       // fitur lama dihapus
            ->assertSee('dist-dash-v2');
    }

    public function test_an_account_marked_distributor_without_a_distributor_record_is_repaired_not_blocked(): void
    {
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
        $user = $this->user('Naik Manual');
        Affiliate::create(['user_id' => $user->id, 'tier' => 'distributor', 'referral_code' => 'NAIK-1', 'status' => 'active']);

        $this->actingAs($user)->get(route('distributor.dashboard'))->assertOk();   // sebelumnya: 403

        $this->assertSame(1, Distributor::where('user_id', $user->id)->count());
        $this->assertNotNull(Affiliate::where('user_id', $user->id)->value('distributor_id'));
        $this->actingAs($user)->get(route('affiliate.dashboard'))->assertRedirect(route('distributor.dashboard'));
    }
}