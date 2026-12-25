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
        Schema::table('affiliates', function (Blueprint $table) {
            $table->string('bank_name', 100)->nullable()->after('notes');
            $table->string('bank_branch', 100)->nullable()->after('bank_name');
            $table->string('bank_account', 50)->nullable()->after('bank_branch');
            $table->string('account_holder', 100)->nullable()->after('bank_account');
            $table->string('npwp', 25)->nullable()->unique()->after('account_holder');
            $table->text('address')->nullable()->after('npwp');
            $table->string('province', 100)->nullable()->after('address');
            $table->string('city', 100)->nullable()->after('province');
            $table->string('postal_code', 10)->nullable()->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name', 'bank_branch', 'bank_account',
                'account_holder', 'npwp', 'address',
                'province', 'city', 'postal_code',
            ]);
        });
    }
};
