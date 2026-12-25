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
        Schema::table('vouchers', function (Blueprint $table) {
            $table->enum('scope', ['product', 'shipping'])->default('product')->after('type');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_voucher_code')->nullable()->after('voucher_discount');
            $table->decimal('shipping_voucher_discount', 12, 2)->default(0)->after('shipping_voucher_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_voucher_code', 'shipping_voucher_discount']);
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('scope');
        });
    }
};
