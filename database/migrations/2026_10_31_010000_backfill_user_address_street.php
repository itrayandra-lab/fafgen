<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Form profil dulu menyimpan alamat jalan di kolom `address`, sedangkan checkout memakai `street` untuk jalan
     * dan `address` untuk patokan. Alamat lama dari profil dipindahkan ke `street` agar terisi benar saat checkout.
     */
    public function up(): void
    {
        if (!Schema::hasTable('user_addresses') || !Schema::hasColumn('user_addresses', 'street')) {
            return;
        }

        DB::table('user_addresses')
            ->where(fn ($q) => $q->whereNull('street')->orWhere('street', ''))
            ->whereNotNull('address')->where('address', '!=', '')
            ->update(['street' => DB::raw('address'), 'address' => null]);
    }

    public function down(): void
    {
        // data tidak dikembalikan: perubahan ini hanya merapikan kolom
    }
};
