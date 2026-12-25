<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique(); // jne, jnt, sicepat, pos, tiki, dll
            $table->string('name'); // Nama lengkap: JNE Reguler, J&T Express, dll
            $table->string('courier', 50); // kode kurir di RajaOngkir: jne, jnt, sicepat, pos, tiki
            $table->string('service', 50)->nullable(); // service code: reg, ok, kilat, dll
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_methods');
    }
};
