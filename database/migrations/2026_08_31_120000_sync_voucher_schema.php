<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sync voucher & voucher_usages schema dengan form + controller logic.
     *
     * Akar bug (Fix #16):
     * - vouchers.min_purchase NOT NULL di DB tapi Form admin & Controller 'nullable'
     *   → submit kosong → MySQL tolak INSERT NULL.
     * - vouchers.usage_limit_per_user NOT NULL DEFAULT 1 tapi Form admin & Controller
     *   'nullable' → bug yang sama akan muncul kalau field dikosongkan.
     *
     * Kolom-kolom lain (name, description, max_discount, usage_limit, usage_count,
     * valid_from, valid_until) sudah ada di DB dari ALTER manual sebelumnya,
     * sehingga tidak perlu ditambah ulang di sini.
     *
     * Catatan: doctrine/dbal TIDAK terinstall di project ini (Laravel 12),
     * sehingga pakai raw ALTER untuk ubah nullability.
     */
    public function up(): void
    {
        // Sebelum ALTER, isi data NULL-existing agar MySQL tidak protes di NOT NULL→NULL.
        // min_purchase sudah DEFAULT 0 di data existing, tapi kita paksa update NULL→0
        // supaya ALTER berjalan mulus (MySQL 'safe' mode).
        DB::statement('UPDATE vouchers SET min_purchase = 0 WHERE min_purchase IS NULL');
        DB::statement('ALTER TABLE vouchers MODIFY min_purchase INT UNSIGNED NULL DEFAULT NULL');

        DB::statement('UPDATE vouchers SET usage_limit_per_user = NULL WHERE usage_limit_per_user IS NULL');
        DB::statement('ALTER TABLE vouchers MODIFY usage_limit_per_user INT UNSIGNED NULL DEFAULT NULL');
    }

    public function down(): void
    {
        // Kembalikan ke NOT NULL dengan DEFAULT untuk menjaga konsistensi data.
        DB::statement('UPDATE vouchers SET min_purchase = 0 WHERE min_purchase IS NULL');
        DB::statement('ALTER TABLE vouchers MODIFY min_purchase INT UNSIGNED NOT NULL DEFAULT 0');

        DB::statement('UPDATE vouchers SET usage_limit_per_user = 1 WHERE usage_limit_per_user IS NULL');
        DB::statement('ALTER TABLE vouchers MODIFY usage_limit_per_user INT UNSIGNED NOT NULL DEFAULT 1');
    }
};
