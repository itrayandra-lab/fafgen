<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Affiliate yang ditambahkan lewat "Tambah Anggota" distributor punya distributor_id tetapi parent_id kosong,
     * padahal override distributor dihitung lewat parent_id. Isi parent_id dengan baris affiliate milik distributornya.
     * Hanya mengisi yang kosong; tidak mengubah baris yang sudah punya parent_id.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            UPDATE affiliates a
            JOIN distributors d ON d.id = a.distributor_id
            JOIN affiliates p ON p.user_id = d.user_id AND p.tier = 'distributor'
            SET a.parent_id = p.id
            WHERE a.tier = 'affiliate' AND a.parent_id IS NULL AND a.id <> p.id
        SQL);
    }

    public function down(): void
    {
        // Tidak ada yang perlu dikembalikan: mengisi parent_id yang kosong aman dibiarkan.
    }
};
