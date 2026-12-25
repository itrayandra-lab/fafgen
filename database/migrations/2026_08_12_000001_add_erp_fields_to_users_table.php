<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('erp_employee_id', 50)->unique()->nullable()->after('avatar_url');
            $table->string('last_login_ip', 45)->nullable()->after('erp_employee_id');
            $table->timestamp('last_erp_login')->nullable()->after('last_login_ip');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['erp_employee_id', 'last_login_ip', 'last_erp_login']);
        });
    }
};
