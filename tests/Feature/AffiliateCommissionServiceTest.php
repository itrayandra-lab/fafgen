<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Ecommerce\Order;
use App\Services\AffiliateCommissionService;
use App\Support\CommissionPeriod;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Aturan uang affiliate: periode 26-25, level dari penjualan HET x qty, override distributor, tutup buku idempoten,
 * dan penyesuaian setelah komisi disetujui. SQLite in-memory dengan tabel minimal.
 */
class AffiliateCommissionServiceTest extends TestCase
{
    private const PERIOD_KEY = '2026-10'; // 26 Sep 2026 00:00 s/d 25 Okt 2026 23:59:59

    private int $productId;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Services\AffiliateRates::forget();

        // Periode 2026-10 sudah berakhir.
        Carbon::setTestNow(Carbon::create(2026, 10, 26, 8, 0, 0, config('app.timezone')));

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->decimal('price', 12, 2);
            $t->timestamps();
        });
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
            $t->integer('quantity');
            $t->decimal('het_price', 12, 2)->nullable();
            $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('agent_tier')->nullable();
            $t->string('status')->default('active');
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->string('locked_tier', 30)->nullable();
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

        $this->productId = DB::table('products')->insertGetId(['price' => 100_000]); // HET Rp 100.000
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function affiliate(string $tier = 'affiliate', ?int $parentId = null): Affiliate
    {
        return Affiliate::create(['tier' => $tier, 'parent_id' => $parentId, 'status' => 'active']);
    }

    /** Pesanan lunas bernilai $sales (HET x qty) pada $paidAt. */
    private function sale(Affiliate $a, int $sales, string $paidAt = '2026-10-10 12:00:00', array $overrides = []): int
    {
        $orderId = DB::table('orders')->insertGetId($overrides + [
            'affiliate_id' => $a->id,
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'paid_at' => Carbon::parse($paidAt, config('app.timezone')),
        ]);
        DB::table('order_items')->insert([
            'order_id' => $orderId, 'product_id' => $this->productId,
            'product_price' => 100_000, 'quantity' => intdiv($sales, 100_000),
        ]);

        return $orderId;
    }

    private function close(?int $only = null): array
    {
        return app(AffiliateCommissionService::class)->closePeriod(CommissionPeriod::endingIn(2026, 10), $only);
    }

    private function rows(?string $type = null)
    {
        return AffiliateCommission::where('period', self::PERIOD_KEY)
            ->when($type, fn ($q) => $q->where('commission_type', $type))
            ->orderBy('id')->get();
    }

    // ── Periode ──────────────────────────────────────────────────────

    public function test_period_runs_from_the_26th_to_the_25th(): void
    {
        $p = CommissionPeriod::endingIn(2026, 10);
        $this->assertSame('2026-09-26 00:00:00', $p->start->format('Y-m-d H:i:s'));
        $this->assertSame('2026-10-25 23:59:59', $p->end->format('Y-m-d H:i:s'));

        $this->assertSame('2026-10', CommissionPeriod::containing(Carbon::parse('2026-10-25 23:59:59'))->key());
        $this->assertSame('2026-11', CommissionPeriod::containing(Carbon::parse('2026-10-26 00:00:00'))->key());
        $this->assertSame('2026-01', CommissionPeriod::containing(Carbon::parse('2025-12-26 09:00:00'))->key());
        $this->assertSame('2025-12-26', CommissionPeriod::endingIn(2026, 1)->start->format('Y-m-d'));
        $this->assertSame('2026-02-26', CommissionPeriod::endingIn(2026, 3)->start->format('Y-m-d'));
    }

    public function test_last_ended_period_is_the_default_closing_target(): void
    {
        $this->assertSame('2026-10', CommissionPeriod::lastEnded(Carbon::parse('2026-10-26 00:00:01'))->key());
        $this->assertSame('2026-10', CommissionPeriod::lastEnded(Carbon::parse('2026-11-25 12:00:00'))->key());
        $this->assertSame('2026-11', CommissionPeriod::lastEnded(Carbon::parse('2026-11-26 00:00:01'))->key());
        $this->assertFalse(CommissionPeriod::endingIn(2026, 11)->isClosed());
        $this->assertTrue(CommissionPeriod::endingIn(2026, 10)->isClosed());
    }

    // ── Level dan komisi langsung ────────────────────────────────────

    public function test_tier_is_decided_by_period_sales_not_by_the_stored_tier(): void
    {
        $this->assertSame('basic', AffiliateCommissionService::tierFor(9_999_999));
        $this->assertSame('growth', AffiliateCommissionService::tierFor(10_000_000));
        $this->assertSame('growth', AffiliateCommissionService::tierFor(14_999_999));
        $this->assertSame('champion', AffiliateCommissionService::tierFor(15_000_000));

        $a = $this->affiliate();
        $a->update(['agent_tier' => 'champion']); // level tampilan tidak memengaruhi komisi
        $this->sale($a, 5_000_000);
        $this->close();

        $row = $this->rows('direct')->first();
        $this->assertSame(7.0, (float) $row->commission_percent);
        $this->assertSame(350_000.0, (float) $row->commission_amount);
    }

    public function test_direct_commission_rates_for_each_level_and_for_distributors(): void
    {
        $basic = $this->affiliate();
        $growth = $this->affiliate();
        $champion = $this->affiliate();
        $distributor = $this->affiliate('distributor');
        $this->sale($basic, 9_000_000);
        $this->sale($growth, 12_000_000);
        $this->sale($champion, 20_000_000);
        $this->sale($distributor, 1_000_000);

        $this->close();

        $amount = fn (Affiliate $a) => (float) $this->rows('direct')->firstWhere('affiliate_id', $a->id)->commission_amount;
        $this->assertSame(630_000.0, $amount($basic));        // 7%
        $this->assertSame(1_200_000.0, $amount($growth));     // 10%
        $this->assertSame(3_000_000.0, $amount($champion));   // 15%
        $this->assertSame(200_000.0, $amount($distributor));  // 20% tanpa ambang
    }

    // ── Override distributor ─────────────────────────────────────────

    public function test_distributor_override_depends_on_the_child_level(): void
    {
        $d = $this->affiliate('distributor');
        $basic = $this->affiliate('affiliate', $d->id);
        $growth = $this->affiliate('affiliate', $d->id);
        $champion = $this->affiliate('affiliate', $d->id);
        $this->sale($basic, 5_000_000);
        $this->sale($growth, 10_000_000);
        $this->sale($champion, 15_000_000);

        $this->close();

        $override = fn (Affiliate $child) => $this->rows('override')->first(fn ($r) => $r->affiliate_id === $d->id && (int) $r->source_affiliate_id === $child->id);
        $this->assertSame(650_000.0, (float) $override($basic)->commission_amount);     // 13%
        $this->assertSame(1_000_000.0, (float) $override($growth)->commission_amount);  // 10%
        $this->assertSame(750_000.0, (float) $override($champion)->commission_amount);  // 5%
    }

    public function test_no_override_when_the_child_has_no_parent_or_parent_is_not_a_distributor(): void
    {
        $orphan = $this->affiliate('affiliate', null); // mis. anggota yang ditambahkan lewat addMember tanpa parent_id
        $plainParent = $this->affiliate('affiliate');
        $child = $this->affiliate('affiliate', $plainParent->id);
        $this->sale($orphan, 5_000_000);
        $this->sale($child, 5_000_000);

        $this->close();

        $this->assertCount(0, $this->rows('override'));
    }

    public function test_distributor_children_do_not_generate_override(): void
    {
        $d = $this->affiliate('distributor');
        $childDistributor = $this->affiliate('distributor', $d->id);
        $this->sale($childDistributor, 5_000_000);

        $this->close();

        $this->assertCount(0, $this->rows('override'));
    }

    // ── Pesanan mana yang dihitung ───────────────────────────────────

    public function test_only_paid_non_cancelled_orders_inside_the_period_count(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 1_000_000, '2026-09-26 00:00:00');                       // batas awal: masuk
        $this->sale($a, 1_000_000, '2026-10-25 23:59:59');                       // batas akhir: masuk
        $this->sale($a, 5_000_000, '2026-09-25 23:59:59');                       // sebelum periode
        $this->sale($a, 5_000_000, '2026-10-26 00:00:00');                       // sesudah periode
        $this->sale($a, 5_000_000, '2026-10-10 10:00:00', ['status' => 'cancelled']);
        $this->sale($a, 5_000_000, '2026-10-10 10:00:00', ['status' => 'expired']);
        $this->sale($a, 5_000_000, '2026-10-10 10:00:00', ['payment_status' => 'unpaid']);
        $this->sale($a, 5_000_000, '2026-10-10 10:00:00', ['payment_status' => 'refunded']);
        $this->sale($a, 5_000_000, '2026-10-10 10:00:00', ['affiliate_id' => null]);

        $this->close();

        $row = $this->rows('direct')->first();
        $this->assertSame(2_000_000.0, (float) $row->order_total);
        $this->assertSame(7.0, (float) $row->commission_percent);
        $this->assertSame(140_000.0, (float) $row->commission_amount);
    }

    public function test_sales_base_is_the_current_list_price_not_the_discounted_price_paid(): void
    {
        $a = $this->affiliate();
        $orderId = $this->sale($a, 1_000_000);
        DB::table('order_items')->where('order_id', $orderId)->update(['product_price' => 50_000]); // pembeli bayar diskon 50%

        $this->close();

        // Dasar komisi tetap HET x qty (10 x Rp 100.000). Voucher/diskon tidak mengurangi komisi.
        $this->assertSame(1_000_000.0, (float) $this->rows('direct')->first()->order_total);
    }

    // ── Tutup buku: aman diulang ─────────────────────────────────────

    public function test_closing_twice_changes_nothing(): void
    {
        $d = $this->affiliate('distributor');
        $a = $this->affiliate('affiliate', $d->id);
        $this->sale($a, 12_000_000);

        $first = $this->close();
        $second = $this->close();

        $this->assertSame(2, $first['created']); // direct + override
        $this->assertSame(['created' => 0, 'updated' => 0, 'unchanged' => 2, 'voided' => 0, 'adjustments' => 0], $second);
        $this->assertCount(2, $this->rows());
    }

    public function test_pending_commission_follows_the_sales_until_it_is_approved(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 5_000_000);
        $this->close();
        $this->assertSame(350_000.0, (float) $this->rows('direct')->first()->commission_amount); // 7%

        $this->sale($a, 5_000_000); // penjualan menjadi 10 jt -> naik ke Growth 10% untuk SELURUH penjualan
        $result = $this->close();

        $this->assertSame(1, $result['updated']);
        $this->assertSame(1_000_000.0, (float) $this->rows('direct')->first()->commission_amount);
        $this->assertCount(1, $this->rows());
    }

    public function test_pending_commission_is_voided_when_all_sales_disappear(): void
    {
        $a = $this->affiliate();
        $orderId = $this->sale($a, 5_000_000);
        $this->close();

        DB::table('orders')->where('id', $orderId)->update(['status' => 'cancelled']);
        $result = $this->close();

        $this->assertSame(1, $result['voided']);
        $this->assertSame('void', AffiliateCommission::first()->status);
        $this->assertNotNull(AffiliateCommission::first()->void_at);
        $this->assertSame(0, AffiliateCommission::where('status', '!=', 'void')->count());
    }

    // ── Setelah disetujui: hanya penyesuaian ─────────────────────────

    public function test_cancellation_after_approval_creates_one_negative_adjustment_and_never_touches_the_approved_row(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 5_000_000);
        $cancelled = $this->sale($a, 5_000_000);
        $this->close();                                             // 10 jt -> 10% = 1.000.000
        $direct = $this->rows('direct')->first();
        $direct->update(['status' => 'approved']);
        $this->assertSame(1_000_000.0, (float) $direct->commission_amount);

        DB::table('orders')->where('id', $cancelled)->update(['status' => 'cancelled']);
        $first = $this->close();                                    // sisa 5 jt -> 7% = 350.000
        $second = $this->close();                                   // diulang: tidak boleh menambah baris

        $direct->refresh();
        $this->assertSame(1_000_000.0, (float) $direct->commission_amount);
        $this->assertSame('approved', $direct->status);
        $this->assertSame(1, $first['adjustments']);
        $this->assertCount(1, $this->rows('adjustment'));
        $this->assertSame(-650_000.0, (float) $this->rows('adjustment')->first()->commission_amount);
        $this->assertSame(1, $second['adjustments']);
        $this->assertCount(1, $this->rows('adjustment'));
    }

    public function test_settled_adjustment_stops_further_adjustments(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 5_000_000);
        $cancelled = $this->sale($a, 5_000_000);
        $this->close();
        $this->rows('direct')->first()->update(['status' => 'approved']);

        DB::table('orders')->where('id', $cancelled)->update(['status' => 'cancelled']);
        $this->close();
        $this->rows('adjustment')->first()->update(['status' => 'approved']); // admin menyetujui pemotongan

        $result = $this->close();

        $this->assertSame(0, $result['adjustments']);
        $this->assertCount(1, $this->rows('adjustment'));
        $net = $this->rows()->whereIn('status', ['approved', 'paid'])->sum('commission_amount');
        $this->assertSame(350_000.0, (float) $net); // total bersih = komisi yang seharusnya
    }

    public function test_approved_commission_for_a_distributor_override_is_adjusted_too(): void
    {
        $d = $this->affiliate('distributor');
        $a = $this->affiliate('affiliate', $d->id);
        $this->sale($a, 5_000_000);
        $cancelled = $this->sale($a, 5_000_000);
        $this->close();
        $this->rows()->each->update(['status' => 'approved']);

        DB::table('orders')->where('id', $cancelled)->update(['status' => 'cancelled']);
        $this->close();

        $adjustments = $this->rows('adjustment');
        $this->assertCount(2, $adjustments); // untuk affiliate (direct) dan distributor (override)
        $this->assertEqualsCanonicalizing([$a->id, $d->id], $adjustments->pluck('affiliate_id')->all());
    }

    // ── Pembatalan setelah periode ditutup ───────────────────────────

    public function test_refresh_for_order_recalculates_only_when_the_period_is_closed_and_has_commissions(): void
    {
        $a = $this->affiliate();
        $keep = $this->sale($a, 5_000_000);
        $gone = $this->sale($a, 5_000_000);
        $this->close();
        $this->assertSame(1_000_000.0, (float) $this->rows('direct')->first()->commission_amount);

        DB::table('orders')->where('id', $gone)->update(['status' => 'cancelled']);
        app(AffiliateCommissionService::class)->refreshForOrder(Order::find($gone));

        $this->assertSame(350_000.0, (float) $this->rows('direct')->first()->commission_amount);
        $this->assertNotNull($keep);
    }

    public function test_refresh_for_order_in_the_running_period_creates_no_commission_rows(): void
    {
        $a = $this->affiliate();
        $orderId = $this->sale($a, 5_000_000, '2026-10-30 10:00:00'); // periode berjalan (26 Okt - 25 Nov)

        app(AffiliateCommissionService::class)->refreshForOrder(Order::find($orderId));

        $this->assertSame(0, AffiliateCommission::count());
        $this->assertSame(5_000_000.0, (float) $a->fresh()->monthly_valid_sales); // hanya angka tampilan yang diperbarui
    }
    // ── Level yang dikunci admin, RayLife, dan HET beku ──────────────

    public function test_a_level_locked_by_admin_overrides_the_sales_based_level(): void
    {
        $a = $this->affiliate();
        $a->update(['locked_tier' => 'champion']);
        $this->sale($a, 2_000_000); // penjualan kecil: normalnya Basic 7%

        $this->close();

        $row = $this->rows('direct')->first();
        $this->assertSame(15.0, (float) $row->commission_percent);
        $this->assertSame(300_000.0, (float) $row->commission_amount);
    }

    public function test_a_lock_on_a_level_that_no_longer_exists_is_ignored(): void
    {
        $a = $this->affiliate();
        $a->update(['locked_tier' => 'platinum_hilang']);
        $this->sale($a, 2_000_000);

        $this->close();

        $this->assertSame(7.0, (float) $this->rows('direct')->first()->commission_percent); // kembali ke level dari penjualan
    }

    public function test_the_override_for_a_distributor_follows_the_locked_level_of_the_child(): void
    {
        $d = $this->affiliate('distributor');
        $child = $this->affiliate('affiliate', $d->id);
        $child->update(['locked_tier' => 'champion']);
        $this->sale($child, 2_000_000);

        $this->close();

        $override = $this->rows('override')->first();
        $this->assertSame(5.0, (float) $override->commission_percent); // override Champion, bukan Basic 13%
        $this->assertSame(100_000.0, (float) $override->commission_amount);
    }

    public function test_the_internal_raylife_distributor_gets_no_payout_at_all(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('email')->nullable();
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
        $userId = DB::table('users')->insertGetId(['name' => 'RayLife', 'email' => 'raylife@raylife.id']);
        DB::table('distributors')->insert(['user_id' => $userId, 'referral_code' => 'RAYLIF-AAAA', 'channel' => 'raylife', 'status' => 'active']);
        $raylife = Affiliate::create(['user_id' => $userId, 'tier' => 'distributor', 'status' => 'active']);
        $member = $this->affiliate('affiliate', $raylife->id); // affiliate tanpa distributor: masuk ke RayLife
        $this->sale($raylife, 5_000_000);                      // belanja RayLife sendiri
        $this->sale($member, 12_000_000);

        $this->close();

        $this->assertSame(0, AffiliateCommission::where('affiliate_id', $raylife->id)->count()); // tidak ada direct maupun override
        $this->assertSame(1, AffiliateCommission::where('affiliate_id', $member->id)->where('commission_type', 'direct')->count()); // anggotanya tetap dibayar
        $this->assertSame(0, $this->rows('override')->count());
    }

    public function test_commission_base_is_the_het_frozen_on_the_order_not_the_current_product_price(): void
    {
        $a = $this->affiliate();
        $orderId = $this->sale($a, 1_000_000); // 10 x Rp 100.000
        DB::table('order_items')->where('order_id', $orderId)->update(['het_price' => 100_000]);

        DB::table('products')->where('id', $this->productId)->update(['price' => 250_000]); // harga naik belakangan
        $this->close();

        $this->assertSame(1_000_000.0, (float) $this->rows('direct')->first()->order_total); // tetap HET saat order
    }

    public function test_old_order_items_without_a_frozen_het_fall_back_to_the_product_price(): void
    {
        $a = $this->affiliate();
        $this->sale($a, 1_000_000); // het_price NULL (baris lama)

        $this->close();

        $this->assertSame(1_000_000.0, (float) $this->rows('direct')->first()->order_total);
    }

    public function test_sales_breakdown_separates_own_purchases_from_sales_through_the_link(): void
    {
        $a = Affiliate::create(['user_id' => 77, 'tier' => 'affiliate', 'status' => 'active']);
        $own = $this->sale($a, 3_000_000);
        DB::table('orders')->where('id', $own)->update(['user_id' => 77]);   // dia belanja sendiri
        $link = $this->sale($a, 9_000_000);
        DB::table('orders')->where('id', $link)->update(['user_id' => 501]); // pembeli lain lewat link-nya
        $this->sale($a, 5_000_000, '2026-09-01 10:00:00');                   // di luar periode

        $b = app(AffiliateCommissionService::class)->salesBreakdown($a, CommissionPeriod::endingIn(2026, 10));

        $this->assertSame(['own' => 3_000_000.0, 'link' => 9_000_000.0, 'total' => 12_000_000.0], $b);
        // dan total itulah yang menentukan level (Growth 10%)
        $this->close();
        $this->assertSame(10.0, (float) $this->rows('direct')->first()->commission_percent);
    }
}
