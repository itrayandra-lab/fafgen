<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Pesanan dropship juga memakai stok produk; penanda yang sama dengan pesanan toko. */
    public function up(): void
    {
        if (Schema::hasTable('dropship_orders') && !Schema::hasColumn('dropship_orders', 'stock_reserved')) {
            Schema::table('dropship_orders', function (Blueprint $t) {
                $t->boolean('stock_reserved')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('dropship_orders', 'stock_reserved')) {
            Schema::table('dropship_orders', fn (Blueprint $t) => $t->dropColumn('stock_reserved'));
        }
    }
};
