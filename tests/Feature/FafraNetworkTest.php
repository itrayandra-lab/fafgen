<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Product;
use App\Models\Fafra\Tier;
use App\Models\User\User;
use App\Services\AffiliateCommissionService;
use App\Services\Fafra\MemberPrice;
use App\Services\Fafra\Plan;
use App\Support\CommissionPeriod;
use Database\Seeders\FafraRankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\Concerns\UsesMysql;
use Tests\TestCase;

class FafraNetworkTest extends TestCase
{
    use RefreshDatabase, UsesMysql;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-03-10 10:00:00');
        $this->seed(FafraRankSeeder::class);
        $this->product = Product::create(['name' => 'Toner', 'slug' => 'toner', 'category_id' => Category::create(['name' => 'Wajah', 'slug' => 'wajah'])->id, 'description' => 'Toner', 'price' => 100000, 'cost_price' => 40000, 'stock' => 100000, 'status' => 'active']);
    }

    private function person(): User
    {
        $key = Str::lower(Str::random(10));

        return User::create(['name' => 'Uji', 'username' => $key, 'email' => $key.'@example.test', 'password' => Str::random(20)]);
    }

    private function member(?Affiliate $sponsor = null): Affiliate
    {
        $user = $this->person();

        return Affiliate::create(['user_id' => $user->id, 'parent_id' => $sponsor?->id, 'tier' => 'affiliate',
            'referral_code' => Str::upper(Str::random(8)), 'status' => 'active']);
    }

    private function sale(Affiliate $seller, int $qty, ?int $buyerId = null, int $unit = 100000): void
    {
        $order = Order::create(['order_number' => 'T-'.Str::random(8), 'user_id' => $buyerId ?? $this->person()->id,
            'affiliate_id' => $seller->id, 'status' => 'processing', 'payment_status' => 'paid', 'paid_at' => now(),
            'subtotal' => $qty * $unit, 'total' => $qty * $unit, 'shipping_address' => 'Jl. Uji', 'phone' => '0812']);
        $order->items()->create(['product_id' => $this->product->id, 'product_name' => 'Toner', 'product_price' => $unit,
            'het_price' => 100000, 'quantity' => $qty, 'subtotal' => $qty * $unit]);
    }

    private function close(): void
    {
        app(AffiliateCommissionService::class)->closePeriod(CommissionPeriod::current());
    }

    public function test_group_sales_raise_the_rank_and_points_never_expire(): void
    {
        $leader = $this->member();
        $down = $this->member($leader);
        $this->sale($down, 30); // Rp3.000.000 = 3.000 TP

        $this->close();

        $this->assertSame(4, $leader->fresh()->rank_level); // Manager
        Carbon::setTestNow('2026-05-10 10:00:00');
        $this->close();
        $this->assertSame(4, $leader->fresh()->rank_level);
    }

    public function test_three_manager_legs_make_a_senior_manager(): void
    {
        $leader = $this->member();
        foreach (range(1, 3) as $i) {
            $this->sale($this->member($leader), 30);
        }

        $this->close();

        $this->assertSame(5, $leader->fresh()->rank_level);
    }

    public function test_member_price_follows_rank_and_link_sales_pay_that_rate(): void
    {
        $member = $this->member();
        $this->assertSame(90000.0, MemberPrice::for($member->user, $this->product, 100000));
        $this->assertSame(100000.0, MemberPrice::for($this->person(), $this->product, 100000));

        $this->sale($member, 2);                                  // lewat tautan: komisi 10%
        $this->sale($member, 1, $member->user_id, 90000);         // belanja sendiri: sudah dipotong di harga
        $this->close();

        $this->assertEquals(20000, AffiliateCommission::where('affiliate_id', $member->id)->sum('commission_amount'));
    }

    public function test_margin_bonus_unlocks_once_the_piece_target_is_reached(): void
    {
        $member = $this->member();
        $this->sale($member, 600, $member->user_id, 90000);
        $this->close();
        $this->assertSame(0, AffiliateCommission::count());

        Carbon::setTestNow('2026-04-10 10:00:00');
        $this->sale($member, 400, $member->user_id, 80000);
        $this->close();
        $this->close(); // aman diulang

        // 2% x margin: 600 x (90rb - 40rb) + 400 x (80rb - 40rb) = 46.000.000
        $this->assertEquals(920000, AffiliateCommission::sum('commission_amount'));
    }

    public function test_tiered_mode_pays_the_upline_the_rank_difference(): void
    {
        config(['fafra.plan.mode' => 'tiered']);
        $leader = $this->member();
        $down = $this->member($leader);
        $this->sale($this->member($leader), 30);
        $this->sale($down, 1, $down->user_id, 90000);

        $this->close();

        $override = AffiliateCommission::where('affiliate_id', $leader->id)->where('source_affiliate_id', $down->id)->first();
        $this->assertEquals(9000, $override->commission_amount); // (20% - 10%) x 90rb
    }

    public function test_a_partner_link_makes_the_owner_the_upline(): void
    {
        $sponsor = $this->member();

        $this->withSession(['referral_affiliate_id' => $sponsor->id, 'referral_code' => $sponsor->referral_code])
            ->post(route('partner.affiliate.register.submit'), ['name' => 'Dewi', 'email' => 'dewi@example.test',
                'password' => 'sandi-uji-123', 'password_confirmation' => 'sandi-uji-123', 'phone' => '081234567890']);

        $this->assertSame($sponsor->id, (int) User::where('email', 'dewi@example.test')->first()->affiliate->parent_id);
    }

    public function test_admin_saves_the_rank_table(): void
    {
        $admin = $this->person();
        $admin->forceFill(['role' => 'super_admin'])->save();
        $tiers = Tier::orderBy('level')->get()->keyBy('level')->map(fn ($t) => $t->only([
            'name', 'discount', 'group_rate', 'min_points', 'leg_level', 'leg_count', 'leg2_level', 'leg2_count']))->all();
        $tiers[9]['discount'] = 36;
        $plan = ['mode' => 'margin', 'bonus_personal_rate' => 2, 'bonus_personal_target' => 500,
            'bonus_group_rate' => 0, 'bonus_group_target' => 1000, 'tp_value' => 1000, 'points_per_unit' => 1, 'distributor_rate' => 0];

        $this->actingAs($admin)->get(route('admin.ranks.index'))->assertOk()->assertSee('Peringkat Mitra');
        $this->actingAs($admin)->put(route('admin.ranks.update'), compact('tiers', 'plan'))->assertSessionHasNoErrors();

        $this->assertSame(36, (int) Tier::where('level', 9)->value('discount'));
        $this->assertSame(500, Plan::int('bonus_personal_target'));
    }
}
