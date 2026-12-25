<?php

namespace Tests\Feature;

use App\Models\User\User;
use App\Services\PhoneVerificationService;
use App\Services\WhatsAppService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhoneVerificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.waha' => ['url' => 'https://waha.test', 'key' => 'rahasia', 'session' => 'default']]);
        Cache::flush();

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('phone')->nullable();
            $t->string('phone_verified_number')->nullable();
            $t->timestamp('phone_verified_at')->nullable();
            $t->timestamps();
        });
    }

    private function user(?string $phone = null): User
    {
        return User::unguarded(fn () => User::create(['name' => 'Sari', 'email' => 'sari@test.id', 'phone' => $phone]));
    }

    public function test_phone_numbers_are_normalised_and_fake_numbers_rejected(): void
    {
        $this->assertSame('6281234567890', WhatsAppService::normalize('0812-3456-7890'));
        $this->assertSame('6281234567890', WhatsAppService::normalize('+62 812 3456 7890'));
        $this->assertSame('6281234567890', WhatsAppService::normalize('81234567890'));
        $this->assertNull(WhatsAppService::normalize('12345'));
        $this->assertNull(WhatsAppService::normalize('0211234567'));   // telepon rumah
        $this->assertNull(WhatsAppService::normalize(null));
    }

    public function test_the_code_is_sent_through_waha_and_the_right_code_verifies(): void
    {
        $sentCode = null;
        Http::fake(function ($request) use (&$sentCode) {
            $this->assertSame('rahasia', $request->header('X-Api-Key')[0]);
            $this->assertSame('6281234567890@c.us', $request['chatId']);
            preg_match('/\*(\d{6})\*/', $request['text'], $m);
            $sentCode = $m[1];
            return Http::response(['id' => 'x'], 201);
        });
        $user = $this->user('0812-3456-7890');

        $this->assertFalse(PhoneVerificationService::isVerified($user));
        $this->assertTrue(PhoneVerificationService::send($user, '081234567890')['ok']);
        $this->assertTrue(PhoneVerificationService::verify($user, $sentCode)['ok']);

        $this->assertTrue(PhoneVerificationService::isVerified($user->fresh()));
    }

    public function test_a_wrong_code_fails_and_too_many_wrong_tries_burn_the_code(): void
    {
        Http::fake(['*' => Http::response([], 201)]);
        $user = $this->user('081234567890');
        PhoneVerificationService::send($user, '081234567890');

        for ($i = 0; $i < 5; $i++) {
            $this->assertFalse(PhoneVerificationService::verify($user, '000000')['ok']);
        }
        $this->assertStringContainsString('Terlalu banyak', PhoneVerificationService::verify($user, '000000')['message']);
        $this->assertFalse(PhoneVerificationService::isVerified($user->fresh()));
    }

    public function test_changing_the_number_afterwards_removes_verification(): void
    {
        Http::fake(['*' => Http::response([], 201)]);
        $user = $this->user('081234567890');
        $user->forceFill(['phone_verified_number' => '6281234567890', 'phone_verified_at' => now()])->save();
        $this->assertTrue(PhoneVerificationService::isVerified($user->fresh()));

        $user->forceFill(['phone' => '081299998888'])->save();
        $this->assertFalse(PhoneVerificationService::isVerified($user->fresh()));
    }

    public function test_requests_are_rate_limited_and_invalid_numbers_never_hit_waha(): void
    {
        Http::fake(['*' => Http::response([], 201)]);
        $user = $this->user('081234567890');

        $this->assertFalse(PhoneVerificationService::send($user, '12345')['ok']);
        Http::assertNothingSent();

        $this->assertTrue(PhoneVerificationService::send($user, '081234567890')['ok']);
        $this->assertFalse(PhoneVerificationService::send($user, '081234567890')['ok']);   // jeda 60 detik
        Http::assertSentCount(1);
    }

    public function test_a_waha_outage_reports_failure_without_leaking_a_code(): void
    {
        Http::fake(['*' => Http::response([], 500)]);
        $user = $this->user('081234567890');

        $this->assertFalse(PhoneVerificationService::send($user, '081234567890')['ok']);
        $this->assertFalse(PhoneVerificationService::verify($user, '123456')['ok']);
    }
}
