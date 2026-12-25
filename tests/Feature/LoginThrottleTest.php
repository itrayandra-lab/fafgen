<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('password')->nullable();
            $t->string('google_id')->nullable();
            $t->string('erp_employee_id')->nullable();
            $t->boolean('password_is_set')->default(true);
            $t->boolean('must_change_password')->default(false);
            $t->rememberToken();
            $t->timestamps();
        });
    }

    public function test_repeated_failed_logins_are_blocked_after_five_tries(): void
    {
        RateLimiter::clear('login:127.0.0.1|salah');
        RateLimiter::clear('login:127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'salah@example.com', 'password' => 'x'])
                ->assertSessionHasErrors('login');
        }

        $this->post('/login', ['login' => 'salah@example.com', 'password' => 'x'])->assertSessionHasErrors('login');

        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('login'));
        RateLimiter::clear('login:127.0.0.1|salah@example.com');
        RateLimiter::clear('login:127.0.0.1');
    }
}
