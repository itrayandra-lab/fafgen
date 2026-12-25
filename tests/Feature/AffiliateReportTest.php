<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AffiliateReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('active_mode')->nullable();
            $t->string('phone')->nullable();
            $t->timestamps();
        });
        Schema::create('dropshippers', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('status')->default('active');
            $t->timestamps();
        });
        Schema::create('distributors', function (Blueprint $t) {   // dibaca penjaga mode
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('status')->default('active');
            $t->string('referral_code')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliate_commissions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('affiliate_id');
            $t->unsignedBigInteger('order_id')->nullable();
            $t->unsignedBigInteger('source_affiliate_id')->nullable();
            $t->decimal('order_total', 15, 2)->default(0);
            $t->decimal('commission_percent', 5, 2)->default(0);
            $t->string('commission_type')->default('direct');
            $t->decimal('commission_amount', 15, 2)->default(0);
            $t->string('status')->default('pending');
            $t->string('period')->nullable();
            $t->text('note')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamp('void_at')->nullable();
            $t->timestamps();
        });
    }

    private function partner(): array
    {
        $u = User::unguarded(fn () => User::create(['name' => 'Bu Sari', 'email' => 's@t.id']));
        $a = Affiliate::unguarded(fn () => Affiliate::create(['user_id' => $u->id, 'referral_code' => 'SARI-1']));

        return [$u, $a];
    }

    private function row(Affiliate $a, array $o): void
    {
        AffiliateCommission::unguarded(fn () => AffiliateCommission::create($o + ['affiliate_id' => $a->id, 'period' => '2026-10']));
    }

    public function test_the_pdf_downloads_for_a_period(): void
    {
        [$u, $a] = $this->partner();
        $this->row($a, ['order_total' => 1_000_000, 'commission_amount' => 100_000]);

        $res = $this->actingAs($u)->post(route('affiliate.report.generate'), ['period' => '2026-10']);

        $res->assertOk();
        $this->assertStringContainsString('application/pdf', $res->headers->get('content-type'));
    }

    public function test_an_invalid_period_is_rejected(): void
    {
        [$u] = $this->partner();
        $this->actingAs($u)->post(route('affiliate.report.generate'), ['period' => 'abc'])->assertStatus(422);
    }

    public function test_sharing_redirects_to_whatsapp_with_a_signed_link_and_the_right_total(): void
    {
        [$u, $a] = $this->partner();
        $this->row($a, ['order_total' => 1_000_000, 'commission_amount' => 100_000]);
        $this->row($a, ['order_total' => 5_000_000, 'commission_amount' => 500_000, 'status' => 'void']);   // tidak dihitung
        $this->row($a, ['commission_type' => 'adjustment', 'commission_amount' => -20_000]);

        $res = $this->actingAs($u)->post(route('affiliate.report.share'), ['period' => '2026-10']);

        $location = $res->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/?text=', $location);
        $text = urldecode(substr($location, strlen('https://wa.me/?text=')));
        $this->assertStringContainsString('Rp 80.000', $text);       // 100.000 - 20.000, void tidak ikut
        $this->assertStringContainsString('signature=', $text);

        preg_match('#(http\S+)#', $text, $m);
        $this->get($m[1])->assertOk();                               // penerima tanpa login bisa membuka
        $this->get(route('affiliate.report.file', ['affiliate' => $a->id, 'period' => '2026-10']))->assertStatus(403);   // tanpa tanda tangan
    }
}
