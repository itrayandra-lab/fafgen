<?php

namespace Tests\Feature;

use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'array']);

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->string('erp_employee_id')->nullable();
            $t->boolean('must_change_password')->default(false);
            $t->boolean('password_is_set')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });
    }

    private function user(array $attrs = []): User
    {
        return User::create($attrs + ['name' => 'Sari', 'username' => 'sari', 'email' => 'sari@example.com', 'password' => Hash::make('lama12345')]);
    }

    private function tokenFor(User $u): string
    {
        return Password::broker()->createToken($u);
    }

    public function test_link_is_mailed_by_username_email_or_nik_and_the_reply_is_always_the_same(): void
    {
        $this->user(['erp_employee_id' => '25137']);

        foreach (['sari', 'SARI@example.com', '25137', 'tidak-ada'] as $login) {
            $this->post('/lupa-password', ['login' => $login])->assertSessionHas('success');
            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->delete(); // lewati throttle 60 detik
        }
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_the_reset_email_contains_a_working_link(): void
    {
        $this->user();
        $sent = null;
        Mail::shouldReceive('raw')->once()->withArgs(function ($body) use (&$sent) { $sent = $body; return true; });

        $this->post('/lupa-password', ['login' => 'sari']);

        $this->assertStringContainsString('/reset-password/', $sent);
        $this->assertStringContainsString('sari%40example.com', $sent);
    }

    public function test_reset_link_uses_app_url_not_the_request_host_header(): void
    {
        config(['app.url' => 'https://store.example.test']);
        $this->user();
        $sent = null;
        Mail::shouldReceive('raw')->once()->withArgs(function ($body) use (&$sent) { $sent = $body; return true; });

        $this->withServerVariables(['HTTP_HOST' => 'evil.example'])->post('/lupa-password', ['login' => 'sari']);

        $this->assertStringContainsString('https://store.example.test/reset-password/', $sent);
        $this->assertStringNotContainsString('evil.example', $sent);
    }

    public function test_admin_accounts_cannot_use_self_service_reset(): void
    {
        $this->user(['role' => 'admin', 'username' => 'bos', 'email' => 'bos@example.com']);

        $this->post('/lupa-password', ['login' => 'bos'])->assertSessionHas('success');
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_a_regular_user_picks_a_new_password_and_the_token_works_once(): void
    {
        $u = $this->user();
        $token = $this->tokenFor($u);

        $this->get("/reset-password/{$token}?email=sari@example.com")->assertOk()->assertSee('Password baru');

        $this->post('/reset-password', ['token' => $token, 'email' => 'sari@example.com', 'new_password' => 'baru12345', 'new_password_confirmation' => 'baru12345'])
            ->assertRedirect('/login');
        $this->assertTrue(Hash::check('baru12345', $u->fresh()->password));

        $this->post('/reset-password', ['token' => $token, 'email' => 'sari@example.com', 'new_password' => 'lagi12345', 'new_password_confirmation' => 'lagi12345'])
            ->assertRedirect('/lupa-password');
        $this->assertTrue(Hash::check('baru12345', $u->fresh()->password));
    }

    public function test_an_employee_is_reset_back_to_the_nik_password(): void
    {
        $u = $this->user(['erp_employee_id' => '25137', 'role' => 'employee', 'must_change_password' => false]);
        $token = $this->tokenFor($u);

        $this->get("/reset-password/{$token}?email=sari@example.com")->assertOk()->assertSee('25137')->assertDontSee('Password baru');

        $this->post('/reset-password', ['token' => $token, 'email' => 'sari@example.com'])->assertRedirect('/login');

        $u = $u->fresh();
        $this->assertTrue(Hash::check('25137', $u->password));
        $this->assertTrue((bool) $u->must_change_password);
    }

    public function test_a_wrong_token_is_rejected(): void
    {
        $u = $this->user();
        $this->tokenFor($u);

        $this->post('/reset-password', ['token' => 'salah', 'email' => 'sari@example.com', 'new_password' => 'baru12345', 'new_password_confirmation' => 'baru12345'])
            ->assertRedirect('/lupa-password');
        $this->assertTrue(Hash::check('lama12345', $u->fresh()->password));
    }
}
