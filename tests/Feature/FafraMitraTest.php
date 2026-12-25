<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Fafra\PointRedemption;
use App\Models\Fafra\PointReward;
use App\Models\Fafra\Prospect;
use App\Models\Fafra\WorkbookEntry;
use App\Models\User\User;
use Database\Seeders\FafraRankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Concerns\UsesMysql;
use Tests\TestCase;

class FafraMitraTest extends TestCase
{
    use RefreshDatabase, UsesMysql;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FafraRankSeeder::class);
    }

    private function mitra(?User $sponsor = null): User
    {
        $key = Str::lower(Str::random(10));
        $user = User::create(['name' => 'Mitra '.$key, 'username' => $key, 'email' => $key.'@example.test', 'password' => Str::random(20), 'active_mode' => 'affiliate']);
        Affiliate::create(['user_id' => $user->id, 'parent_id' => $sponsor?->affiliate->id, 'tier' => 'affiliate',
            'referral_code' => Str::upper(Str::random(8)), 'status' => 'active']);

        return $user->fresh();
    }

    public function test_mitra_pages_open_and_outsiders_are_sent_to_register(): void
    {
        $mitra = $this->mitra();
        foreach (['rank', 'rewards', 'training.today', 'training.prospects', 'training.notes', 'training.guide', 'training.workbook'] as $page) {
            $this->actingAs($mitra)->get(route('fafra.'.$page))->assertOk();
        }

        $outsider = User::create(['name' => 'Umum', 'username' => 'umum1', 'email' => 'umum@example.test', 'password' => Str::random(20)]);
        $this->actingAs($outsider)->get(route('fafra.rank'))->assertRedirect(route('partner.affiliate.register'));
    }

    public function test_workbook_and_contacts_stay_private(): void
    {
        $leader = $this->mitra();
        $recruit = $this->mitra($leader);
        $this->actingAs($recruit)->post(route('fafra.training.prospects.store'), ['name' => 'Rahasia Prospek', 'circle' => 'Tetangga'])->assertSessionHasNoErrors();
        $this->actingAs($recruit)->put(route('fafra.training.workbook.save'), ['script_1' => 'Halo Rani', 'asing' => 'x'])->assertSessionHasNoErrors();

        $this->assertSame(1, WorkbookEntry::count());
        $this->actingAs($leader)->get(route('fafra.training.workbook'))->assertOk()
            ->assertSee($recruit->name)->assertDontSee('Rahasia Prospek')->assertDontSee('Halo Rani');
        $this->actingAs($leader)->delete(route('fafra.training.prospects.destroy', Prospect::first()))->assertNotFound();
    }

    public function test_points_cannot_be_overspent(): void
    {
        $mitra = $this->mitra();
        $reward = PointReward::create(['name' => 'Tumbler', 'points' => 5, 'stock' => 3]);

        $this->actingAs($mitra)->post(route('fafra.rewards.redeem', $reward))->assertSessionHas('error');
        $this->assertSame(0, PointRedemption::count());
    }

    public function test_public_pages_open_and_finder_shows_only_consenting_partners(): void
    {
        $shown = $this->mitra();
        $hidden = $this->mitra();
        $this->actingAs($shown)->put(route('fafra.listing'), ['city' => 'Bandung', 'listed' => 1]);
        $this->actingAs($hidden)->put(route('fafra.listing'), ['city' => 'Bandung']);
        auth()->logout();

        $this->get(route('finder', ['kota' => 'Bandung']))->assertOk()->assertSee($shown->name)->assertDontSee($hidden->name);
        foreach ([route('opportunity'), route('info', 'tentang'), route('info', 'kode-etik'), route('info', 'faq'), route('articles.index'), route('identity'), route('guide.index'), route('legal.terms')] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_only_published_articles_are_public(): void
    {
        $admin = $this->mitra();
        $admin->forceFill(['role' => 'super_admin'])->save();
        $this->actingAs($admin)->post(route('admin.articles.store'), ['title' => 'Draf Rahasia', 'body' => 'isi'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post(route('admin.articles.store'), ['title' => 'Sudah Terbit', 'body' => 'isi', 'publish' => 1])->assertSessionHasNoErrors();

        $this->get(route('articles.index'))->assertSee('Sudah Terbit')->assertDontSee('Draf Rahasia');
        $this->actingAs($admin)->get(route('admin.articles.index'))->assertOk();
    }

    public function test_new_public_pages_and_partner_home_render(): void
    {
        foreach (['promo', 'bundles', 'catalogue', 'join', 'contact.index', 'guide.index'] as $route) {
            $this->get(route($route))->assertOk();
        }

        $this->actingAs($this->mitra())->get(route('affiliate.dashboard'))
            ->assertOk()->assertSee('Alur mulaimu')->assertSee('Verifikasi sekarang')->assertSee('class="mm-side"', false);
    }
}
