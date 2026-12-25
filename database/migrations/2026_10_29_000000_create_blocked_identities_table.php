<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** KTP milik affiliate yang dihapus permanen tidak bisa dipakai mendaftar lagi. */
    public function up(): void
    {
        if (Schema::hasTable('blocked_identities')) {
            return;
        }
        Schema::create('blocked_identities', function (Blueprint $table) {
            $table->id();
            $table->string('ktp_number_hash', 64)->unique();
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_identities');
    }
};
