<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('employee_profiles') && !Schema::hasColumn('employee_profiles', 'erp_employee_id')) {
            Schema::table('employee_profiles', function (Blueprint $table) {
                $table->string('erp_employee_id')->nullable()->after('user_id');
            });
        }
    }
    public function down(): void {
        if (Schema::hasColumn('employee_profiles', 'erp_employee_id')) {
            Schema::table('employee_profiles', function (Blueprint $table) {
                $table->dropColumn('erp_employee_id');
            });
        }
    }
};
