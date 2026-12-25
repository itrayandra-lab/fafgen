<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Order;
use App\Models\SiteSetting;
use App\Models\User\EmployeeProfile;
use App\Models\User\User;
use App\Services\EmployeeQuota;
use App\Services\ModeService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeQuotaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->string('active_mode')->nullable();
            $t->string('erp_employee_id')->nullable();
            $t->boolean('must_change_password')->default(false);
            $t->boolean('password_is_set')->default(true);
            $t->string('remember_token')->nullable();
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
        Schema::create('affiliates', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        Schema::create('distributors', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        Schema::create('dropshippers', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps(); });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('mode_used')->nullable();
            $t->string('status')->default('pending_payment');
            $t->boolean('stock_reserved')->default(false);
            $t->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->string('group')->nullable();
            $t->string('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    private function employee(): User
    {
        $u = User::unguarded(fn () => User::create([
            'name' => 'Bu Sari', 'username' => 'sari', 'email' => 's@raylife.id', 'role' => 'employee',
            'erp_employee_id' => '26149', 'password' => Hash::make('x'), 'active_mode' => 'employee',
        ]));
        EmployeeProfile::unguarded(fn () => EmployeeProfile::create(['user_id' => $u->id, 'employee_rate' => 60]));

        return $u;
    }

    private function order(User $u, string $mode = 'employee', string $status = 'pending_payment', $when = null): void
    {
        Order::unguarded(fn () => Order::create(['user_id' => $u->id, 'mode_used' => $mode, 'status' => $status, 'created_at' => $when ?? now()]));
    }

    public function test_the_default_limit_is_three_transactions(): void
    {
        $u = $this->employee();
        $this->assertSame(3, EmployeeQuota::limit());
        $this->assertSame(3, EmployeeQuota::remaining($u));
    }

    public function test_discount_stops_after_the_limit_and_price_goes_back_to_normal(): void
    {
        $u = $this->employee();
        $this->actingAs($u);
        $this->assertSame(60000.0, priceForMode(100000));

        $this->order($u);
        $this->order($u);
        $this->order($u);

        $this->assertSame(0, EmployeeQuota::remaining($u));
        $this->assertFalse(app(ModeService::class)->employeeDiscountApplies($u));
        $this->assertSame(100000.0, priceForMode(100000));       // jatah habis: harga normal, bukan error
    }

    public function test_cancelled_orders_other_modes_and_last_month_do_not_use_up_the_quota(): void
    {
        $u = $this->employee();
        $this->order($u, 'employee', 'cancelled');
        $this->order($u, 'customer');
        $this->order($u, 'employee', 'pending_payment', now()->startOfMonth()->subMonth()->addDays(2));

        $this->assertSame(0, EmployeeQuota::used($u));
    }

    public function test_admin_can_change_the_limit_without_touching_code(): void
    {
        $u = $this->employee();
        SiteSetting::create(['key' => EmployeeQuota::KEY, 'value' => '5', 'is_active' => true]);

        $this->assertSame(5, EmployeeQuota::limit());
        foreach (range(1, 4) as $_) { $this->order($u); }
        $this->assertSame(1, EmployeeQuota::remaining($u));
    }

    public function test_reset_password_sets_nik_and_asks_for_one_change_only(): void
    {
        $admin = User::unguarded(fn () => User::create(['name' => 'Admin', 'username' => 'adm', 'email' => 'a@a.id', 'role' => 'admin', 'password' => Hash::make('x')]));
        $u = $this->employee();
        $profile = $u->employeeProfile;

        $this->actingAs($admin)->post(route('admin.employees.reset-password', $profile))->assertSessionHas('success');

        $u->refresh();
        $this->assertTrue(Hash::check('26149', $u->password));
        $this->assertTrue((bool) $u->must_change_password);

        // setelah dia ganti sendiri, login berikutnya tidak diminta lagi
        $u->forceFill(['password' => Hash::make('baru-123'), 'must_change_password' => false])->save();
        $this->post('/login', ['login' => '26149', 'password' => 'baru-123']);
        $this->assertFalse((bool) $u->fresh()->must_change_password);
    }

    public function test_deactivated_employees_stay_in_the_list_so_they_can_be_reactivated(): void
    {
        $admin = User::unguarded(fn () => User::create(['name' => 'Admin', 'username' => 'adm', 'email' => 'a@a.id', 'role' => 'admin', 'password' => Hash::make('x')]));
        $u = $this->employee();

        $this->actingAs($admin)->post(route('admin.employees.toggle', $u->employeeProfile));
        $this->assertSame('user', $u->fresh()->role);

        $view = app(\App\Http\Controllers\Admin\EmployeeController::class)->index();
        $this->assertCount(1, $view->getData()['employees']);   // tetap ada di daftar walau role-nya sudah 'user'
    }
}
