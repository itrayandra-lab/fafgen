<?php

namespace Tests\Feature;

use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeLoginTemplatePasswordTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['erp' => ['enabled' => true, 'base_url' => 'https://erp.test', 'api_key' => 'k', 'employee_check_key' => 'ck', 'timeout' => 5]]);

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->string('phone')->nullable();
            $t->string('active_mode')->nullable();
            $t->string('erp_employee_id')->nullable();
            $t->boolean('must_change_password')->default(false);
            $t->boolean('password_is_set')->default(true);
            $t->string('last_login_ip')->nullable();
            $t->timestamp('last_erp_login')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('employee_profiles', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('department')->nullable();
            $t->string('employee_status')->default('active');
            $t->integer('employee_rate')->default(60);
            $t->integer('monthly_quota')->nullable();
            $t->timestamps();
        });

        // ERP selalu menjawab "benar" untuk password template NIK
        Http::fake(['erp.test/*' => Http::response(['success' => true, 'data' => ['employee_id' => '25137', 'name' => 'Budi', 'email' => null]])]);
    }

    private function employee(bool $mustChange, string $password): User
    {
        return User::create([
            'name' => 'Budi', 'username' => 'rpr25137', 'role' => 'employee', 'erp_employee_id' => '25137',
            'password' => Hash::make($password), 'must_change_password' => $mustChange,
        ]);
    }

    public function test_template_password_no_longer_works_after_the_employee_changed_their_password(): void
    {
        $this->employee(false, 'PasswordBaru123');

        $this->post('/login', ['login' => '25137', 'password' => '25137'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_the_new_password_still_works_after_changing_it(): void
    {
        $this->employee(false, 'PasswordBaru123');

        $this->post('/login', ['login' => '25137', 'password' => 'PasswordBaru123']);
        $this->assertAuthenticated();
    }

    public function test_template_password_still_works_before_the_first_change(): void
    {
        $this->employee(true, 'sesuatu-lain');

        $this->post('/login', ['login' => '25137', 'password' => '25137']);
        $this->assertAuthenticated();
    }
}
