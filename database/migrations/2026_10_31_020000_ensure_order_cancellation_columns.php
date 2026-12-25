<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migrasi lama yang menambah kolom ini terhapus dari repo, sehingga database yang dibuat dari dump tidak punya.
     * Tanpa kolom ini pembatalan dan penandaan lunas gagal diam-diam. Aman dijalankan berulang.
     */
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders', 'cancelled_at')) {
                $t->timestamp('cancelled_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'cancellation_reason')) {
                $t->text('cancellation_reason')->nullable();
            }
        });
    }

    public function down(): void
    {
        // dibiarkan: kolom ini dipakai fitur pembatalan
    }
};
