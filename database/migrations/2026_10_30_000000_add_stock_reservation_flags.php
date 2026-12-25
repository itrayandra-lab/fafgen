<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penanda "stok untuk pesanan/sampel ini sedang dipesan". Dengannya stok dikurangi tepat sekali
     * dan dikembalikan tepat sekali, tidak lagi menambah stok untuk pesanan yang tidak pernah mengurangi.
     */
    public function up(): void
    {
        foreach (['orders', 'sample_requests', 'content_creator_sample_requests'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'stock_reserved')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->boolean('stock_reserved')->default(false);
                });
            }
        }

        // Pesanan lama: stok dikurangi saat pembayaran lunas. Yang lunas dan belum dibatalkan berarti stoknya sudah terpakai.
        if (Schema::hasTable('orders')) {
            DB::table('orders')->where('payment_status', 'paid')->where('status', '!=', 'cancelled')->update(['stock_reserved' => true]);
        }
    }

    public function down(): void
    {
        foreach (['orders', 'sample_requests', 'content_creator_sample_requests'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'stock_reserved')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('stock_reserved'));
            }
        }
    }
};
