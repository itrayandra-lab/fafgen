<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Affiliate\AffiliateTier;
use App\Services\AffiliateCommissionService;
use App\Services\AffiliateRates;
use App\Support\CommissionPeriod;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Level dan angka komisi yang dikelola admin: bawaan, level baru, validasi halaman pengaturan, dan dipakai tutup buku. */
class AffiliateRatesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        AffiliateRates::forget();
        Carbon::setTestNow(Carbon::create(2026, 10, 26, 8, 0, 0, config('app.timezone')));
    }

    protected function tearDown(): void
    {
        AffiliateRates::forget();
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createTierTables(array $tiers = null): void
    {
        Schema::create('affiliate_tiers', function (Blueprint $t) {
            $t->id();
            $t->string('key', 30)->unique();
            $t->string('name', 60);
            $t->decimal('min_sales', 14, 2)->default(0);
            $t->decimal('commission_rate', 5, 2);
            $t->decimal('override_rate', 5, 2)->default(0);
            $t->boolean('is_start')->default(false);
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->string('group')->nullable();
            $t->string('type')->nullable();
            $t->string('label')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        $tiers ??= [
            ['basic', 'Basic', 0, 7, 13, false],
            ['growth', 'Growth', 10_000_000, 10, 10, true],
            ['champion', 'Champion', 15_000_000, 15, 5, false],
        ];
        foreach ($tiers as $i => [$key, $name, $min, $rate, $override, $start]) {
            DB::table('affiliate_tiers')->insert([
                'key' => $key, 'name' => $name, 'min_sales' => $min, 'commission_rate' => $rate,
                'override_rate' => $override, 'is_start' => $start, 'sort_order' => $i + 1,
            ]);
        }
        AffiliateRates::forget();
    }

    // ── Pembacaan level ──────────────────────────────────────────────

    public function test_defaults_follow_the_raylife_rules_when_nothing_is_configured(): void
    {
        // Tidak ada tabel sama sekali: tidak boleh error, pakai aturan bawaan.
        $this->assertSame(['basic', 'growth', 'champion'], array_column(AffiliateRates::tiers(), 'key'));
        $this->assertSame([7.0, 10.0, 15.0], array_map(AffiliateRates::affiliateRate(...), ['basic', 'growth', 'champion']));
        $this->assertSame([13.0, 10.0, 5.0], array_map(AffiliateRates::overrideRate(...), ['basic', 'growth', 'champion']));
        $this->assertSame(20.0, AffiliateRates::distributorDirect());
        $this->assertSame('growth', AffiliateRates::startLevel());
        $this->assertSame('basic', AffiliateRates::lowestLevel());
        $this->assertSame(['basic', 'growth', 'growth', 'champion'], array_map(AffiliateRates::levelFor(...), [0, 10_000_000, 14_999_999, 15_000_000]));
    }

    public function test_next_tier_shows_what_is_left_to_reach(): void
    {
        $this->assertSame('growth', AffiliateRates::nextTier(3_000_000)['key']);
        $this->assertSame('champion', AffiliateRates::nextTier(10_000_000)['key']);
        $this->assertNull(AffiliateRates::nextTier(15_000_000)); // sudah di level tertinggi
        $this->assertNull(AffiliateRates::nextTier(99_000_000));
    }

    public function test_unknown_level_falls_back_to_the_start_level(): void
    {
        $this->assertSame(10.0, AffiliateRates::affiliateRate('platinum'));
        $this->assertSame(10.0, AffiliateRates::overrideRate('platinum'));
        $this->assertSame('Growth', AffiliateRates::levelName('platinum'));
        $this->assertFalse(AffiliateRates::exists('platinum'));
    }

    public function test_tiers_added_by_admin_are_used(): void
    {
        $this->createTierTables([
            ['basic', 'Basic', 0, 6, 14, false],
            ['growth', 'Growth', 8_000_000, 9, 10, true],
            ['champion', 'Champion', 20_000_000, 14, 5, false],
            ['platinum', 'Platinum', 50_000_000, 18, 3, false],
        ]);

        $this->assertSame(['basic', 'growth', 'champion', 'platinum'], array_column(AffiliateRates::tiers(), 'key'));
        $this->assertSame('growth', AffiliateRates::levelFor(8_000_000));
        $this->assertSame('champion', AffiliateRates::levelFor(49_999_999));
        $this->assertSame('platinum', AffiliateRates::levelFor(60_000_000));
        $this->assertSame(18.0, AffiliateRates::affiliateRate('platinum'));
        $this->assertSame(3.0, AffiliateRates::overrideRate('platinum'));
        $this->assertSame('platinum', AffiliateRates::nextTier(30_000_000)['key']);
    }

    public function test_the_start_level_and_the_distributor_rate_come_from_the_settings(): void
    {
        $this->createTierTables();
        DB::table('affiliate_tiers')->where('key', 'growth')->update(['is_start' => false]);
        DB::table('affiliate_tiers')->where('key', 'basic')->update(['is_start' => true]);
        DB::table('settings')->insert(['key' => 'commission_distributor_direct', 'value' => '22.5']);
        AffiliateRates::forget();

        $this->assertSame('basic', AffiliateRates::startLevel());
        $this->assertSame(22.5, AffiliateRates::distributorDirect());
    }

    public function test_a_broken_configuration_without_a_zero_level_falls_back_to_the_defaults(): void
    {
        $this->createTierTables([['hanya', 'Hanya', 5_000_000, 12, 12, true]]); // tidak ada level batas Rp 0

        $this->assertSame(['basic', 'growth', 'champion'], array_column(AffiliateRates::tiers(), 'key'));
        $this->assertSame('basic', AffiliateRates::levelFor(100)); // penjualan kecil tetap punya level
    }

    public function test_format_and_summary_follow_the_configured_levels(): void
    {
        $this->assertSame('7', AffiliateRates::format(7));
        $this->assertSame('7,5', AffiliateRates::format(7.5));
        $this->assertSame('10.000.000', AffiliateRates::format(10_000_000));
        $this->assertStringContainsString('Level awal Growth 10%', AffiliateRates::summary());
        $this->assertStringContainsString('di bawah Rp 10.000.000 = 7%', AffiliateRates::summary());
        $this->assertStringContainsString('mulai Rp 15.000.000 = 15%', AffiliateRates::summary());

        $this->createTierTables([
            ['basic', 'Basic', 0, 5, 12, false],
            ['pro', 'Pro', 3_000_000, 8, 8, true],
        ]);
        $this->assertStringContainsString('Level awal Pro 8%', AffiliateRates::summary());
        $this->assertStringContainsString('mulai Rp 3.000.000 = 8%', AffiliateRates::summary());
    }

    public function test_closing_uses_the_levels_configured_by_the_admin(): void
    {
        $this->createTierTables([
            ['basic', 'Basic', 0, 5, 13, false],
            ['growth', 'Growth', 4_000_000, 12, 10, true],
            ['champion', 'Champion', 15_000_000, 15, 5, false],
        ]);
        $this->createClosingTables();

        $productId = DB::table('products')->insertGetId(['price' => 100_000]);
        $a = Affiliate::create(['tier' => 'affiliate', 'status' => 'active']);
        $orderId = DB::table('orders')->insertGetId([
            'affiliate_id' => $a->id, 'payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => '2026-10-10 12:00:00',
        ]);
        DB::table('order_items')->insert(['order_id' => $orderId, 'product_id' => $productId, 'product_price' => 100_000, 'quantity' => 50]); // Rp 5 jt

        app(AffiliateCommissionService::class)->closePeriod(CommissionPeriod::endingIn(2026, 10));

        // Rp 5 jt >= batas Growth Rp 4 jt (bukan 10 jt) -> Growth 12% (bukan 10%)
        $row = AffiliateCommission::where('commission_type', 'direct')->first();
        $this->assertSame(12.0, (float) $row->commission_percent);
        $this->assertSame(600_000.0, (float) $row->commission_amount);
    }

    private function createClosingTables(): void
    {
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
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('agent_tier')->nullable();
            $t->string('status')->default('active');
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->string('locked_tier', 30)->nullable();
            $t->string('locked_tier_note')->nullable();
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
    }

    // ── Halaman pengaturan admin ─────────────────────────────────────

    private function payload(array $tiers, int|string $start = 0, float|string $distributor = 20): array
    {
        return ['distributor_rate' => $distributor, 'start_tier' => $start, 'tiers' => $tiers];
    }

    private function tierRow(string $key, string $name, $min, $rate, $override): array
    {
        return ['key' => $key, 'name' => $name, 'min_sales' => $min, 'commission_rate' => $rate, 'override_rate' => $override];
    }

    private function defaultRows(): array
    {
        return [
            0 => $this->tierRow('basic', 'Basic', 0, 7, 13),
            1 => $this->tierRow('growth', 'Growth', 10_000_000, 10, 10),
            2 => $this->tierRow('champion', 'Champion', 15_000_000, 15, 5),
        ];
    }

    private function save(array $payload): \Illuminate\Testing\TestResponse
    {
        $this->withoutMiddleware([\App\Http\Middleware\AdminMiddleware::class, \Illuminate\Auth\Middleware\Authenticate::class]);
        Schema::hasTable('affiliates') || $this->createClosingTables();

        return $this->post(route('admin.tiering-settings.update'), $payload);
    }

    public function test_admin_can_add_a_new_level_and_change_the_rates_without_touching_code(): void
    {
        $this->createTierTables();
        $rows = $this->defaultRows();
        $rows[1]['commission_rate'] = 11;
        $rows[3] = $this->tierRow('', 'Platinum Plus', 40_000_000, 18, 3);

        $this->save($this->payload($rows, 1, 21))->assertSessionHasNoErrors()->assertRedirect(route('admin.tiering-settings.index'));

        $this->assertSame(11.0, AffiliateRates::affiliateRate('growth'));
        $this->assertSame(21.0, AffiliateRates::distributorDirect());
        $this->assertSame('platinum_plus', AffiliateRates::levelFor(41_000_000)); // kunci dibuat dari nama
        $this->assertSame(18.0, AffiliateRates::affiliateRate('platinum_plus'));
        $this->assertSame('growth', AffiliateRates::startLevel());
        $this->assertSame(4, AffiliateTier::count());
    }

    public function test_existing_level_keys_are_kept_when_a_level_is_renamed(): void
    {
        $this->createTierTables();
        $rows = $this->defaultRows();
        $rows[2]['name'] = 'Juara';

        $this->save($this->payload($rows, 1))->assertSessionHasNoErrors();

        $this->assertSame('Juara', AffiliateRates::levelName('champion')); // 'champion' tetap kuncinya, hanya namanya berubah
        $this->assertSame(['basic', 'growth', 'champion'], AffiliateTier::orderBy('sort_order')->pluck('key')->all());
    }

    public function test_admin_can_remove_a_level_nobody_is_locked_on(): void
    {
        $this->createTierTables();
        $rows = $this->defaultRows();
        unset($rows[2]); // hapus Champion; nomor baris tidak lagi berurutan

        $this->save($this->payload($rows, 1))->assertSessionHasNoErrors();

        $this->assertSame(['basic', 'growth'], AffiliateRates::tiers() ? array_column(AffiliateRates::tiers(), 'key') : []);
        $this->assertSame('growth', AffiliateRates::levelFor(99_000_000)); // sekarang Growth level tertinggi
    }

    public function test_a_level_cannot_be_removed_while_it_is_locked_on_an_affiliate(): void
    {
        $this->createTierTables();
        $this->createClosingTables();
        Affiliate::create(['tier' => 'affiliate', 'status' => 'active', 'locked_tier' => 'champion']);
        $rows = $this->defaultRows();
        unset($rows[2]);

        $this->save($this->payload($rows, 1))->assertSessionHasErrors('tiers');

        $this->assertSame(3, AffiliateTier::count()); // tidak ada yang berubah
    }

    public function test_nonsense_settings_are_rejected_and_nothing_is_saved(): void
    {
        $this->createTierTables();
        $bad = [
            'rate di atas 100' => fn ($r) => array_replace_recursive($r, [1 => ['commission_rate' => 150]]),
            'rate negatif' => fn ($r) => array_replace_recursive($r, [1 => ['commission_rate' => -1]]),
            'override bukan angka' => fn ($r) => array_replace_recursive($r, [0 => ['override_rate' => 'banyak']]),
            'batas negatif' => fn ($r) => array_replace_recursive($r, [1 => ['min_sales' => -5]]),
            'nama kosong' => fn ($r) => array_replace_recursive($r, [1 => ['name' => '']]),
        ];

        foreach ($bad as $label => $mutate) {
            $this->save($this->payload($mutate($this->defaultRows()), 1))->assertSessionHasErrors();
            $this->assertSame(10.0, AffiliateRates::affiliateRate('growth'), $label);
        }
    }

    public function test_level_rules_that_would_break_the_system_are_rejected(): void
    {
        $this->createTierTables();
        $dupName = $this->defaultRows();
        $dupName[2]['name'] = 'growth'; // sama dengan level lain (tanpa peduli huruf besar/kecil)

        $dupLimit = $this->defaultRows();
        $dupLimit[2]['min_sales'] = 10_000_000;

        $noZero = $this->defaultRows();
        $noZero[0]['min_sales'] = 1_000_000;

        $this->save($this->payload($dupName, 1))->assertSessionHasErrors('tiers');
        $this->save($this->payload($dupLimit, 1))->assertSessionHasErrors('tiers');
        $this->save($this->payload($noZero, 1))->assertSessionHasErrors('tiers');
        $this->save($this->payload($this->defaultRows(), 9))->assertSessionHasErrors('start_tier'); // level awal tidak ada
        $this->save($this->payload([], 0))->assertSessionHasErrors('tiers');

        $this->assertSame(3, AffiliateTier::count());
        $this->assertSame(0.0, (float) AffiliateTier::where('key', 'basic')->value('min_sales'));
    }
}
