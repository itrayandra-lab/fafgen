<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('shipping_street')->nullable()->after('shipping_village');
        });

        Schema::table('user_addresses', function (Blueprint $table) {
            $table->text('street')->nullable()->after('village');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('shipping_street');
        });

        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn('street');
        });
    }
};
