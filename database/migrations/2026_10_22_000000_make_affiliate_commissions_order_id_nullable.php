<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Komisi hasil penutupan bulanan tidak terikat satu pesanan (order_id = null).
     * Aman dijalankan ulang bila kolom sudah nullable.
     */
    public function up(): void
    {
        if (Schema::hasTable('affiliate_commissions')) {
            DB::statement('ALTER TABLE affiliate_commissions MODIFY order_id BIGINT UNSIGNED NULL');
        }
    }

    public function down(): void
    {
        // Sengaja kosong: mengembalikan NOT NULL akan gagal bila sudah ada baris dengan order_id null.
    }
};
