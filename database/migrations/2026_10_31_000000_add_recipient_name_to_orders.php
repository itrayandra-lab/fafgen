<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Nama penerima/pengambil. Sebelumnya hilang: pesanan untuk orang lain hanya berlabel nama akun pembeli. */
    public function up(): void
    {
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'recipient_name')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->string('recipient_name', 255)->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'recipient_name')) {
            Schema::table('orders', fn (Blueprint $t) => $t->dropColumn('recipient_name'));
        }
    }
};
