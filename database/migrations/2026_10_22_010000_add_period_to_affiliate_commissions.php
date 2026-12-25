<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Komisi tutup buku kini punya periode (kunci "YYYY-MM" menurut bulan berakhirnya periode 26-25),
     * sumber (affiliate bawahan untuk override), dan tipe "adjustment" untuk koreksi.
     * Aman dijalankan ulang.
     */
    public function up(): void
    {
        Schema::table('affiliate_commissions', function (Blueprint $table) {
            if (!Schema::hasColumn('affiliate_commissions', 'period')) {
                $table->string('period', 7)->nullable()->after('commission_type');
            }
            if (!Schema::hasColumn('affiliate_commissions', 'source_affiliate_id')) {
                $table->unsignedBigInteger('source_affiliate_id')->default(0)->after('period');
            }
            if (!Schema::hasColumn('affiliate_commissions', 'note')) {
                $table->string('note', 255)->nullable()->after('void_at');
            }
        });

        DB::statement("ALTER TABLE affiliate_commissions MODIFY commission_type ENUM('direct','override','adjustment') NOT NULL DEFAULT 'direct'");

        try {
            Schema::table('affiliate_commissions', function (Blueprint $table) {
                $table->index(['period', 'affiliate_id'], 'ac_period_affiliate_idx');
            });
        } catch (\Throwable $e) {
            // indeks sudah ada
        }

        // Baris lama hasil tutup buku (tanpa pesanan) diberi kunci periode sesuai bulan pembuatannya.
        DB::statement("UPDATE affiliate_commissions SET period = DATE_FORMAT(created_at, '%Y-%m') WHERE period IS NULL AND order_id IS NULL");
    }

    public function down(): void
    {
        // Sengaja kosong: kolom dan tipe baru dipakai data yang sudah ada.
    }
};
