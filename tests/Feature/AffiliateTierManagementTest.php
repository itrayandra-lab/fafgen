<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use App\Services\AffiliateRates;
use App\Services\AffiliateTierService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Kenaikan affiliate -> distributor dan penurunannya. Hanya admin yang bisa. */
class AffiliateTierManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        AffiliateRates::forget();

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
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
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->unsignedBigInteger('distributor_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('agent_tier')->nullable();
            $t->string('status')->default('active');
            $t->string('channel')->nullable();
            $t->text('notes')->nullable();
            $t->decimal('discount_percent', 5, 2)->default(0);
            $t->decimal('commission_rate', 5, 2)->default(0);
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->timestamps();
        });
    }

    /** Lewati login dan cek admin saja. withoutMiddleware() polos ikut mematikan route-model-binding. */
    private function withoutAdminAuth(): void
    {
        $this->withoutMiddleware([\App\Http\Middleware\AdminMiddleware::class, \Illuminate\Auth\Middleware\Authenticate::class]);
    }

    private function user(string $name = 'Budi Santoso', ?string $email = null): User
    {
        return User::unguarded(fn () => User::create(['name' => $name, 'email' => $email ?? strtolower(str_replace(' ', '.', $name)) . '@example.test']));
    }

    private function affiliateFor(User $u, array $attrs = []): Affiliate
    {
        return Affiliate::create($attrs + ['user_id' => $u->id, 'tier' => 'affiliate', 'agent_tier' => 'champion', 'status' => 'active', 'commission_rate' => 15]);
    }

    /** Distributor default FAFGEN (induk affiliate tanpa kode undangan). */
    private function raylifeDistributor(): array
    {
        $u = $this->user('RayLife', 'raylife@raylife.id');
        $d = Distributor::create(['user_id' => $u->id, 'referral_code' => 'RAYLIF-AAAA', 'channel' => 'raylife', 'status' => 'active']);
        $a = $this->affiliateFor($u, ['tier' => 'distributor', 'agent_tier' => null, 'distributor_id' => $d->id]);

        return [$d, $a];
    }

    // ── Naik ke distributor ──────────────────────────────────────────

    public function test_promotion_turns_the_existing_account_into_a_distributor(): void
    {
        [, $raylifeAffiliate] = $this->raylifeDistributor();
        $user = $this->user();
        $a = $this->affiliateFor($user, ['parent_id' => $raylifeAffiliate->id, 'channel' => 'raylife']);

        $distributor = app(AffiliateTierService::class)->promoteToDistributor($a);

        $a->refresh();
        $this->assertSame('distributor', $a->tier);
        $this->assertSame($distributor->id, $a->distributor_id);
        $this->assertNull($a->parent_id);            // distributor jenjang tertinggi
        $this->assertNull($a->agent_tier);           // tidak punya level penjualan
        $this->assertSame(20.0, (float) $a->discount_percent);
        $this->assertSame(20.0, (float) $a->commission_rate);
        $this->assertSame($user->id, $a->user_id);   // akun yang sama, bukan akun baru
        $this->assertSame('active', $distributor->status);
        $this->assertMatchesRegularExpression('/^[A-Z]{2,6}-[A-Z0-9]{4}$/', $distributor->referral_code);
        $this->assertSame(1, Distributor::where('user_id', $user->id)->count());
    }

    public function test_promotion_rate_follows_the_admin_setting(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->string('group')->nullable();
            $t->timestamps();
        });
        \Illuminate\Support\Facades\DB::table('settings')->insert(['key' => 'commission_distributor_direct', 'value' => 22, 'group' => 'commission']);
        AffiliateRates::forget();

        $a = $this->affiliateFor($this->user());
        app(AffiliateTierService::class)->promoteToDistributor($a);

        $this->assertSame(22.0, (float) $a->fresh()->commission_rate);
    }

    public function test_only_active_affiliates_can_be_promoted(): void
    {
        $service = app(AffiliateTierService::class);

        $inactive = $this->affiliateFor($this->user('Nonaktif Satu'), ['status' => 'inactive']);
        $already = $this->affiliateFor($this->user('Sudah Distributor'), ['tier' => 'distributor']);

        foreach ([$inactive, $already] as $a) {
            try {
                $service->promoteToDistributor($a);
                $this->fail('Seharusnya ditolak');
            } catch (\DomainException $e) {
                $this->assertNotSame('', $e->getMessage());
            }
        }
        $this->assertSame(0, Distributor::count());
        $this->assertSame('affiliate', $inactive->fresh()->tier);
    }

    public function test_promoting_again_after_demotion_reuses_the_old_invite_code(): void
    {
        $this->raylifeDistributor();
        $a = $this->affiliateFor($this->user());
        $service = app(AffiliateTierService::class);

        $first = $service->promoteToDistributor($a);
        $service->demoteToAffiliate($a->fresh());
        $second = $service->promoteToDistributor($a->fresh());

        $this->assertSame($first->id, $second->id);
        $this->assertSame($first->referral_code, $second->referral_code);
        $this->assertSame('active', $second->fresh()->status);
    }

    // ── Turun ke affiliate ───────────────────────────────────────────

    public function test_demotion_moves_the_distributor_under_raylife_and_deactivates_the_distributor_row(): void
    {
        [$raylife, $raylifeAffiliate] = $this->raylifeDistributor();
        $a = $this->affiliateFor($this->user(), ['tier' => 'distributor', 'agent_tier' => null]);
        $d = Distributor::create(['user_id' => $a->user_id, 'referral_code' => 'BUDI-ZZZZ', 'channel' => 'external', 'status' => 'active']);
        $a->update(['distributor_id' => $d->id]);

        app(AffiliateTierService::class)->demoteToAffiliate($a);

        $a->refresh();
        $this->assertSame('affiliate', $a->tier);
        $this->assertSame('growth', $a->agent_tier);
        $this->assertSame($raylifeAffiliate->id, $a->parent_id);
        $this->assertSame($raylife->id, $a->distributor_id);
        $this->assertSame(0.0, (float) $a->discount_percent);
        $this->assertSame(10.0, (float) $a->commission_rate);
        $this->assertSame('inactive', $d->fresh()->status);
    }

    public function test_demotion_is_refused_while_the_distributor_still_has_a_team(): void
    {
        $this->raylifeDistributor();
        $dist = $this->affiliateFor($this->user('Ketua Tim'), ['tier' => 'distributor', 'agent_tier' => null]);
        $this->affiliateFor($this->user('Anggota Satu'), ['parent_id' => $dist->id]);
        $this->affiliateFor($this->user('Anggota Dua'), ['parent_id' => $dist->id]);

        try {
            app(AffiliateTierService::class)->demoteToAffiliate($dist);
            $this->fail('Seharusnya ditolak');
        } catch (\DomainException $e) {
            $this->assertStringContainsString('2 affiliate bawahan', $e->getMessage());
        }
        $this->assertSame('distributor', $dist->fresh()->tier);
    }

    public function test_the_default_raylife_distributor_cannot_be_demoted(): void
    {
        [, $raylifeAffiliate] = $this->raylifeDistributor();

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('default FAFGEN');
        app(AffiliateTierService::class)->demoteToAffiliate($raylifeAffiliate);
    }

    public function test_an_affiliate_cannot_be_demoted(): void
    {
        $this->expectException(\DomainException::class);
        app(AffiliateTierService::class)->demoteToAffiliate($this->affiliateFor($this->user()));
    }

    // ── Hanya admin ──────────────────────────────────────────────────

    public function test_promote_and_demote_routes_are_admin_only(): void
    {
        foreach (['admin.affiliates.promote', 'admin.affiliates.demote'] as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, $name);
            $this->assertContains('admin', $route->gatherMiddleware(), "{$name} harus di belakang middleware admin");
            $this->assertContains('auth', $route->gatherMiddleware());
            $this->assertSame(['POST'], $route->methods()); // bukan GET: tidak bisa dipicu lewat link
        }
    }

    public function test_the_edit_form_can_no_longer_change_the_tier(): void
    {
        $this->withoutAdminAuth();
        $user = $this->user('Edit Orang', 'edit@example.test');
        $a = $this->affiliateFor($user, ['channel' => 'raylife']);

        $this->put(route('admin.affiliates.update', $a), [
            'name' => 'Edit Orang', 'email' => 'edit@example.test', 'tier' => 'distributor',
            'discount_percent' => 0, 'status' => 'active',
        ])->assertRedirect();

        $this->assertSame('affiliate', $a->fresh()->tier); // dikirim 'distributor' lewat form: diabaikan
        $this->assertSame(0, Distributor::count());
    }

    public function test_promote_action_reports_problems_instead_of_failing(): void
    {
        $this->withoutAdminAuth();
        $inactive = $this->affiliateFor($this->user('Tidak Aktif'), ['status' => 'inactive']);

        $this->from('/admin/affiliates')->post(route('admin.affiliates.promote', $inactive))
            ->assertRedirect('/admin/affiliates')
            ->assertSessionHas('error');

        $this->flushSession(); // flash 'error' dari request pertama jangan terbawa
        $ok = $this->affiliateFor($this->user('Boleh Naik'));
        $response = $this->post(route('admin.affiliates.promote', $ok));
        $this->assertNull(session('error'), 'Pesan error: ' . session('error'));
        $response->assertRedirect(route('admin.distributors.index'))->assertSessionHas('success');
        $this->assertSame('distributor', $ok->fresh()->tier);
    }
}
