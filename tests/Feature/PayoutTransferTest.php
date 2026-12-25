<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\User\User;
use App\Services\PayoutService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PayoutTransferTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('tier')->default('affiliate');
            $t->string('status')->default('active');
            $t->string('referral_code')->nullable();
            $t->string('verification_status')->default('pending');
            $t->string('bank_name')->nullable();
            $t->string('bank_account')->nullable();
            $t->string('account_holder')->nullable();
            $t->unsignedBigInteger('distributor_id')->nullable();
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

    private function aff(string $name, string $verified = 'verified'): Affiliate
    {
        $u = User::unguarded(fn () => User::create(['name' => $name, 'email' => uniqid() . '@t.id']));

        return Affiliate::unguarded(fn () => Affiliate::create([
            'user_id' => $u->id, 'referral_code' => uniqid(), 'verification_status' => $verified,
            'bank_name' => 'BCA', 'bank_account' => '123', 'account_holder' => $name,
        ]));
    }

    private function row(Affiliate $a, float $amount, string $status = 'pending', string $type = 'direct'): void
    {
        AffiliateCommission::unguarded(fn () => AffiliateCommission::create([
            'affiliate_id' => $a->id, 'commission_amount' => $amount, 'status' => $status, 'commission_type' => $type, 'period' => '2026-10',
        ]));
    }

    public function test_commissions_are_summed_per_person_with_negative_adjustments_netted(): void
    {
        $a = $this->aff('Sari');
        $this->row($a, 100_000);
        $this->row($a, 50_000);
        $this->row($a, -20_000, 'pending', 'adjustment');
        $this->row($a, 999_000, 'void');

        $r = PayoutService::transfers('2026-10')->first();

        $this->assertSame(130_000.0, $r['net']);
        $this->assertSame(130_000.0, $r['to_pay']);
        $this->assertSame('pending', $r['status']);
    }

    public function test_approve_then_pay_moves_every_row_and_unverified_cannot_be_approved(): void
    {
        $a = $this->aff('Sari');
        $this->row($a, 100_000);
        $this->row($a, 50_000);

        $this->assertSame(2, PayoutService::approve($a, '2026-10'));
        $this->assertSame('approved', PayoutService::transfers('2026-10')->first()['status']);
        $this->assertSame(2, PayoutService::markPaid($a, '2026-10'));
        $this->assertSame('paid', PayoutService::transfers('2026-10')->first()['status']);

        $b = $this->aff('Budi', 'pending');
        $this->row($b, 10_000);
        $this->expectException(\DomainException::class);
        PayoutService::approve($b, '2026-10');
    }

    public function test_a_zero_or_negative_total_is_never_marked_as_paid(): void
    {
        $a = $this->aff('Sari');
        $this->row($a, 10_000, 'approved');
        $this->row($a, -30_000, 'approved', 'adjustment');

        $this->assertTrue(PayoutService::transfers('2026-10')->first()['carry_over']);
        $this->expectException(\DomainException::class);
        PayoutService::markPaid($a, '2026-10');
    }
}
