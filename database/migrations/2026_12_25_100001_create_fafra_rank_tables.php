<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Peringkat mitra FAFGEN di atas tabel affiliate RayStore. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiers', function (Blueprint $t) {
            $t->id();
            $t->unsignedTinyInteger('level')->unique();
            $t->string('code', 5);
            $t->string('name', 40);
            $t->unsignedTinyInteger('discount');   // komisi = potongan harga mitra
            $t->unsignedTinyInteger('group_rate'); // dipakai skema berjenjang
            $t->unsignedInteger('min_points')->default(0);
            $t->unsignedTinyInteger('leg_level')->default(0);
            $t->unsignedTinyInteger('leg_count')->default(0);
            $t->unsignedTinyInteger('leg2_level')->default(0);
            $t->unsignedTinyInteger('leg2_count')->default(0);
            $t->timestamps();
        });

        Schema::table('affiliates', fn (Blueprint $t) => $t->unsignedTinyInteger('rank_level')->default(1));
        Schema::table('products', fn (Blueprint $t) => $t->decimal('cost_price', 14, 2)->default(0)); // harga pabrik
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('cost_price'));
        Schema::table('affiliates', fn (Blueprint $t) => $t->dropColumn('rank_level'));
        Schema::dropIfExists('tiers');
    }
};
