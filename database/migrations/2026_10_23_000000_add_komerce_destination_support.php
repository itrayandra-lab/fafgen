<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pemetaan kelurahan lokal -> ID tujuan Komerce (hasil pencarian, disimpan permanen supaya
     * kuota API tidak terpakai ulang), dan ID tujuan gudang asal di site_identities.
     */
    public function up(): void
    {
        if (!Schema::hasTable('komerce_destinations')) {
            Schema::create('komerce_destinations', function (Blueprint $table) {
                $table->id();
                $table->string('village_code', 20)->unique();
                $table->unsignedBigInteger('komerce_id');
                $table->string('label')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('site_identities') && !Schema::hasColumn('site_identities', 'komerce_destination_id')) {
            Schema::table('site_identities', function (Blueprint $table) {
                $table->unsignedBigInteger('komerce_destination_id')->nullable()->after('city_name');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('komerce_destinations');

        if (Schema::hasColumn('site_identities', 'komerce_destination_id')) {
            Schema::table('site_identities', function (Blueprint $table) {
                $table->dropColumn('komerce_destination_id');
            });
        }
    }
};
