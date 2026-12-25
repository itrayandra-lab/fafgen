<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Atribusi penjualan lewat link (cookie 30 hari) dan pendaftaran tim lewat link undangan distributor. */
class ReferralAndInviteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('password')->nullable();
            $t->string('phone')->nullable();
            $t->string('role')->default('user');
            $t->string('active_mode')->nullable();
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
            $t->decimal('discount_percent', 5, 2)->default(0);
            $t->decimal('commission_rate', 5, 2)->default(0);
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->timestamps();
        });

        // Halaman apa pun di grup web melewati TrackReferral
        Route::middleware('web')->get('/_uji-referral', fn () => response('ok'));
    }

    private function user(string $name, ?string $email = null): User
    {
        return User::unguarded(fn () => User::create(['name' => $name, 'email' => $email ?? strtolower(str_replace(' ', '.', $name)) . '@example.test', 'username' => strtolower(str_replace(' ', '', $name))]));
    }

    /** Distributor dengan baris affiliate-nya, seperti hasil promote/dibuat admin. */
    private function distributor(string $name, string $code, bool $internal = false): array
    {
        $user = $this->user($internal ? 'RayLife' : $name, $internal ? 'raylife@raylife.id' : null);
        $d = Distributor::create(['user_id' => $user->id, 'referral_code' => $code, 'channel' => $internal ? 'raylife' : 'external', 'status' => 'active']);
        $a = Affiliate::create(['user_id' => $user->id, 'distributor_id' => $d->id, 'tier' => 'distributor', 'referral_code' => $code . '-A', 'status' => 'active']);

        return [$d, $a, $user];
    }

    private function affiliate(string $name, string $code, string $status = 'active'): Affiliate
    {
        return Affiliate::create(['user_id' => $this->user($name)->id, 'tier' => 'affiliate', 'agent_tier' => 'growth', 'referral_code' => $code, 'status' => $status]);
    }

    // ── Atribusi lewat link ──────────────────────────────────────────

    public function test_clicking_an_affiliate_link_remembers_the_referrer_in_session_and_a_30_day_cookie(): void
    {
        $a = $this->affiliate('Bu Sari', 'SARI-1');

        $this->get('/_uji-referral?ref=SARI-1')
            ->assertSessionHas('referral_affiliate_id', $a->id)
            ->assertSessionHas('referral_type', 'affiliate')
            ->assertCookie('ref', 'SARI-1');

        $cookie = collect($this->app['cookie']->getQueuedCookies())->firstWhere(fn ($c) => $c->getName() === 'ref');
        $this->assertNotNull($cookie);
        $this->assertEqualsWithDelta(time() + 30 * 86400, $cookie->getExpiresTime(), 120);
    }

    public function test_clicking_a_distributor_link_credits_the_distributors_own_affiliate_row(): void
    {
        [$d, $a] = $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        $this->get('/_uji-referral?ref=FAJAR-9U8M')
            ->assertSessionHas('referral_affiliate_id', $a->id)
            ->assertSessionHas('referral_type', 'distributor');
    }

    public function test_unknown_or_inactive_codes_are_ignored_and_leave_no_cookie(): void
    {
        $this->affiliate('Nonaktif', 'OFF-1', 'inactive');

        $this->get('/_uji-referral?ref=TIDAKADA')->assertSessionMissing('referral_affiliate_id')->assertCookieMissing('ref');
        $this->get('/_uji-referral?ref=OFF-1')->assertSessionMissing('referral_affiliate_id')->assertCookieMissing('ref');
        $this->get('/_uji-referral?ref=' . str_repeat('A', 80))->assertSessionMissing('referral_affiliate_id');
    }

    public function test_the_cookie_restores_the_referrer_when_the_shopper_returns_in_a_new_session(): void
    {
        $a = $this->affiliate('Bu Sari', 'SARI-1');

        // Pembeli kembali besok: tidak ada sesi lama, hanya cookie
        $this->withCookie('ref', 'SARI-1')->get('/_uji-referral')
            ->assertSessionHas('referral_affiliate_id', $a->id);
    }

    public function test_a_stale_cookie_for_a_deactivated_affiliate_is_dropped(): void
    {
        $this->affiliate('Sudah Nonaktif', 'OLD-1', 'inactive');

        $this->withCookie('ref', 'OLD-1')->get('/_uji-referral')
            ->assertSessionMissing('referral_affiliate_id')
            ->assertCookieExpired('ref');
    }

    public function test_the_last_link_clicked_wins(): void
    {
        $first = $this->affiliate('Pertama', 'AAA-1');
        $second = $this->affiliate('Kedua', 'BBB-2');

        $this->get('/_uji-referral?ref=AAA-1')->assertSessionHas('referral_affiliate_id', $first->id);
        $this->get('/_uji-referral?ref=BBB-2')->assertSessionHas('referral_affiliate_id', $second->id);
    }

    public function test_logged_in_shoppers_are_tracked_too_and_login_does_not_wipe_it(): void
    {
        $a = $this->affiliate('Bu Sari', 'SARI-1');
        $buyer = $this->user('Pembeli');

        $this->actingAs($buyer)->get('/_uji-referral?ref=SARI-1')->assertSessionHas('referral_affiliate_id', $a->id);
        $this->get('/_uji-referral')->assertSessionHas('referral_affiliate_id', $a->id); // masih ada di request berikutnya
    }

    // ── Link undangan tim distributor ────────────────────────────────

    public function test_the_invite_link_remembers_the_distributor_and_opens_the_register_page(): void
    {
        $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        $this->get('/invite/FAJAR-9U8M')
            ->assertRedirect(route('partner.affiliate.register', ['invite' => 'FAJAR-9U8M']))
            ->assertSessionHas('invite_code', 'FAJAR-9U8M')
            ->assertCookie('invite', 'FAJAR-9U8M');
    }

    public function test_invalid_unknown_and_internal_invite_codes_do_not_join_any_team(): void
    {
        $this->distributor('RayLife', 'RAYLIF-N6YB', true);
        $off = $this->distributor('Pak Mati', 'MATI-0000');
        Distributor::where('referral_code', 'MATI-0000')->update(['status' => 'inactive']);

        foreach (['RAYLIF-N6YB', 'MATI-0000', 'NGAWUR'] as $code) {
            $this->get('/invite/' . $code)
                ->assertRedirect(route('partner.affiliate.register'))
                ->assertSessionMissing('invite_code')
                ->assertCookieMissing('invite');
        }
    }

    private function registerPayload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Ibu Dewi', 'email' => 'dewi@example.test', 'phone' => '081234567890',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ];
    }

    public function test_registering_through_an_invite_puts_the_affiliate_in_that_distributors_team(): void
    {
        [$d, $distAffiliate] = $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        $this->withSession(['invite_code' => 'FAJAR-9U8M'])
            ->post(route('partner.affiliate.register.submit'), $this->registerPayload())
            ->assertRedirect(route('affiliate.dashboard'))
            ->assertSessionHas('success');

        $member = Affiliate::where('tier', 'affiliate')->first();
        $this->assertSame($d->id, $member->distributor_id);
        $this->assertSame($distAffiliate->id, $member->parent_id);   // dasar override distributor
        $this->assertSame('external', $member->channel);
        $this->assertSame('growth', $member->agent_tier);            // level awal
        $this->assertSame(10.0, (float) $member->commission_rate);
    }

    public function test_the_invite_survives_until_the_member_registers_days_later_through_the_cookie(): void
    {
        [$d, $distAffiliate] = $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        $this->withCookie('invite', 'FAJAR-9U8M')
            ->post(route('partner.affiliate.register.submit'), $this->registerPayload())
            ->assertSessionHas('success');

        $this->assertSame($distAffiliate->id, Affiliate::where('tier', 'affiliate')->first()->parent_id);
    }

    public function test_without_an_invite_the_affiliate_goes_under_the_internal_raylife_distributor(): void
    {
        [$raylife, $raylifeAffiliate] = $this->distributor('RayLife', 'RAYLIF-N6YB', true);

        $this->post(route('partner.affiliate.register.submit'), $this->registerPayload())->assertSessionHas('success');

        $member = Affiliate::where('tier', 'affiliate')->first();
        $this->assertSame($raylife->id, $member->distributor_id);
        $this->assertSame($raylifeAffiliate->id, $member->parent_id);
        $this->assertSame('raylife', $member->channel);
    }

    public function test_clicking_a_distributors_shopping_link_does_not_put_the_shopper_in_that_team(): void
    {
        [$raylife] = $this->distributor('RayLife', 'RAYLIF-N6YB', true);
        [$d] = $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        // Pembeli mengklik link BELANJA Pak Fajar, lalu belakangan mendaftar sebagai affiliate tanpa undangan
        $this->get('/_uji-referral?ref=FAJAR-9U8M')->assertSessionHas('referral_distributor_id', $d->id);
        $this->post(route('partner.affiliate.register.submit'), $this->registerPayload());

        $this->assertSame($raylife->id, Affiliate::where('tier', 'affiliate')->first()->distributor_id);
    }

    public function test_a_wrong_invite_code_typed_in_the_form_is_reported_instead_of_silently_ignored(): void
    {
        $this->distributor('RayLife', 'RAYLIF-N6YB', true);

        $this->post(route('partner.affiliate.register.submit'), $this->registerPayload(['invite' => 'SALAH-0000']))
            ->assertSessionHasErrors('invite');
        $this->post(route('partner.affiliate.register.submit'), $this->registerPayload(['invite' => 'RAYLIF-N6YB', 'email' => 'lain@example.test']))
            ->assertSessionHasErrors('invite'); // RayLife tidak punya kode undangan

        $this->assertSame(0, Affiliate::where('tier', 'affiliate')->count());
    }

    public function test_the_invite_is_used_up_after_registration(): void
    {
        $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        $this->withSession(['invite_code' => 'FAJAR-9U8M'])
            ->post(route('partner.affiliate.register.submit'), $this->registerPayload())
            ->assertSessionMissing('invite_code')
            ->assertCookieExpired('invite');
    }

    public function test_an_existing_account_can_join_with_one_click_under_the_invited_distributor(): void
    {
        [, $distAffiliate] = $this->distributor('Pak Fajar', 'FAJAR-9U8M');
        $user = $this->user('Pembeli Lama');

        $this->actingAs($user)->withSession(['invite_code' => 'FAJAR-9U8M'])
            ->post(route('partner.join-now'))
            ->assertRedirect(route('affiliate.dashboard'));

        $this->assertSame($distAffiliate->id, Affiliate::where('user_id', $user->id)->first()->parent_id);
    }

    public function test_the_register_page_shows_who_invited_the_visitor(): void
    {
        $this->distributor('Pak Fajar', 'FAJAR-9U8M');

        $this->withSession(['invite_code' => 'FAJAR-9U8M'])->get(route('partner.affiliate.register'))
            ->assertOk()
            ->assertSee('Pak Fajar');
        $this->flushSession(); // tanpa undangan di sesi
        $this->get(route('partner.affiliate.register'))->assertOk()->assertDontSee('Pak Fajar');
    }
}
