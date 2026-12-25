<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dropshippers', function (Blueprint $table) {
            // Ubah platform dari string ke JSON array untuk support multiple platforms
            $table->json('platforms')->nullable()->after('platform');
            $table->string('platform_other')->nullable()->after('platforms')->comment('Isi custom platform jika pilih "lainnya"');
        });
    }

    public function down(): void
    {
        Schema::table('dropshippers', function (Blueprint $table) {
            $table->dropColumn(['platforms', 'platform_other']);
        });
    }
};
