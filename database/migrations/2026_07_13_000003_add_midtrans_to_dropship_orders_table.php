<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dropship_orders', function (Blueprint $table) {
            // Midtrans Payment Fields
            $table->string('snap_token')->nullable()->after('external_order_id');
            $table->string('payment_url')->nullable()->after('snap_token');
            $table->timestamp('payment_expired_at')->nullable()->after('payment_url');
            $table->string('payment_type')->nullable()->after('payment_expired_at');
            $table->string('payment_external_id')->nullable()->after('payment_type');
        });
    }

    public function down(): void
    {
        Schema::table('dropship_orders', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'payment_url', 'payment_expired_at', 'payment_type', 'payment_external_id']);
        });
    }
};
