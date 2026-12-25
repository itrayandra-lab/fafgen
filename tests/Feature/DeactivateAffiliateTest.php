<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AffiliateController;
use App\Models\Affiliate\Affiliate;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeactivateAffiliateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('status')->default('active');
            $t->string('referral_code')->nullable();
            $t->string('ktp_number_hash')->nullable();
            $t->string('ktp_photo_path')->nullable();
            $t->string('selfie_photo_path')->nullable();
            $t->timestamps();
        });
        Schema::create('affiliate_commissions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('affiliate_id');
            $t->string('status')->default('pending');
            $t->timestamps();
        });
        Schema::create('blocked_identities', function (Blueprint $t) {
            $t->id();
            $t->string('ktp_number_hash')->unique();
            $t->string('reason')->nullable();
            $t->timestamps();
        });
    }

    private function aff(array $o = []): Affiliate
    {
        $u = User::unguarded(fn () => User::create(['name' => 'Bu Sari', 'email' => uniqid() . '@t.id']));

        return Affiliate::unguarded(fn () => Affiliate::create($o + ['user_id' => $u->id, 'referral_code' => uniqid()]));
    }

    private function destroy(Affiliate $a, string $name)
    {
        return app(AffiliateController::class)->destroy(new Request(['confirm_name' => $name]), $a);
    }

    public function test_deactivate_and_reactivate_keep_the_record(): void
    {
        $a = $this->aff();
        app(AffiliateController::class)->deactivate($a);
        $this->assertSame('inactive', $a->fresh()->status);
        app(AffiliateController::class)->reactivate($a);
        $this->assertSame('active', $a->fresh()->status);
    }

    public function test_an_active_account_cannot_be_deleted(): void
    {
        $a = $this->aff();
        $this->destroy($a, 'Bu Sari');
        $this->assertNotNull(Affiliate::find($a->id));
    }

    public function test_the_typed_name_must_match(): void
    {
        $a = $this->aff(['status' => 'inactive']);
        $this->destroy($a, 'orang lain');
        $this->assertNotNull(Affiliate::find($a->id));
    }

    public function test_unpaid_commissions_or_children_block_deletion(): void
    {
        $a = $this->aff(['status' => 'inactive']);
        DB::table('affiliate_commissions')->insert(['affiliate_id' => $a->id, 'status' => 'approved']);
        $this->destroy($a, 'Bu Sari');
        $this->assertNotNull(Affiliate::find($a->id));

        $b = $this->aff(['status' => 'inactive', 'tier' => 'distributor']);
        $this->aff(['parent_id' => $b->id]);
        $this->destroy($b, 'Bu Sari');
        $this->assertNotNull(Affiliate::find($b->id));
    }

    public function test_deleting_removes_files_and_blocks_the_ktp_from_reuse(): void
    {
        Storage::disk('local')->put('verification/ktp/a.jpg', 'x');
        Storage::disk('local')->put('verification/selfie/a.jpg', 'x');
        $a = $this->aff([
            'status' => 'inactive', 'ktp_number_hash' => 'hash123',
            'ktp_photo_path' => 'verification/ktp/a.jpg', 'selfie_photo_path' => 'verification/selfie/a.jpg',
        ]);

        $this->destroy($a, 'Bu Sari');

        $this->assertNull(Affiliate::find($a->id));
        Storage::disk('local')->assertMissing('verification/ktp/a.jpg');
        Storage::disk('local')->assertMissing('verification/selfie/a.jpg');
        $this->assertTrue(DB::table('blocked_identities')->where('ktp_number_hash', 'hash123')->exists());
    }
}
