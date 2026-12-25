<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * ============================================================
     * IMPORTANT: Role ENUM untuk RayLife
     *
     * Roles:
     * - super_admin: Admin utama
     * - admin: Admin biasa
     * - content_manager: Content manager (artikel dll)
     * - employee: Karyawan (dari ERP, dapat diskon)
     * - customer: Customer biasa (register via /daftar)
     *
     * NOTE: Distributor & Affiliate dikenal dari tabel affiliates/distributors
     *       BUKAN dari role di tabel users!
     * ============================================================
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'content_manager', 'super_admin', 'employee', 'customer') DEFAULT 'customer'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'content_manager', 'super_admin', 'employee', 'customer') DEFAULT 'user'");
    }
};
