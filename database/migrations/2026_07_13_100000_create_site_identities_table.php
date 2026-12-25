<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_identities', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Nama lokasi: "Gudang Utama Bandung"
            $table->string('city_id');                 // Raja Ongkir city ID
            $table->string('city_name');               // Nama kota
            $table->string('province_name')->nullable(); // Nama provinsi
            $table->text('address')->nullable();       // Alamat lengkap
            $table->string('phone')->nullable();       // No. Telepon
            $table->string('contact_person')->nullable(); // Nama kontak
            $table->boolean('is_default')->default(false); // Lokasi default untuk ongkir
            $table->boolean('is_active')->default(true);  // Aktif/nonaktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_identities');
    }
};
