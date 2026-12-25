<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tahap "dikonfirmasi" ditiadakan: pesanan yang lunas langsung berstatus "diproses".
 * Pesanan lama yang masih "confirmed" dipindahkan ke "processing" supaya seragam. Aman dijalankan berulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('orders')->where('status', 'confirmed')->update(['status' => 'processing']);
    }

    public function down(): void
    {
        // Tidak bisa dibedakan lagi dari pesanan yang memang berstatus diproses; dibiarkan.
    }
};
