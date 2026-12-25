<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('user_addresses', 'province_code')) {
                $table->string('province_code', 50)->nullable()->change();
            }
            if (Schema::hasColumn('user_addresses', 'city_code')) {
                $table->string('city_code', 50)->nullable()->change();
            }
            if (Schema::hasColumn('user_addresses', 'district_code')) {
                $table->string('district_code', 50)->nullable()->change();
            }
            if (Schema::hasColumn('user_addresses', 'village_code')) {
                $table->string('village_code', 50)->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('user_addresses', 'province_code')) {
                $table->string('province_code', 50)->nullable(false)->change();
            }
            if (Schema::hasColumn('user_addresses', 'city_code')) {
                $table->string('city_code', 50)->nullable(false)->change();
            }
            if (Schema::hasColumn('user_addresses', 'district_code')) {
                $table->string('district_code', 50)->nullable(false)->change();
            }
            if (Schema::hasColumn('user_addresses', 'village_code')) {
                $table->string('village_code', 50)->nullable(false)->change();
            }
        });
    }
};
