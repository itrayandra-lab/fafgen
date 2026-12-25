<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $nullableFields = [
                'label', 'recipient_name', 'phone', 'address',
                'province_name', 'city_name',
                'district', 'district_name',
                'village', 'village_name',
                'postal_code', 'notes',
                'province_code', 'city_code', 'district_code', 'village_code',
            ];

            foreach ($nullableFields as $field) {
                if (Schema::hasColumn('user_addresses', $field)) {
                    DB::statement("ALTER TABLE user_addresses MODIFY COLUMN `$field` VARCHAR(255) NULL");
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            //
        });
    }
};
