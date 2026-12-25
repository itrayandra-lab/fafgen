<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('referral_code', 20)->unique();
            $table->string('channel', 50)->default('raylife');
            $table->string('status', 20)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('referral_code');
            $table->index('channel');
            $table->index('status');
        });

        // Affiliate sekarang milik distributor — tambah kolom distributor_id
        Schema::table('affiliates', function (Blueprint $table) {
            $table->foreignId('distributor_id')
                ->nullable()
                ->after('parent_id')
                ->constrained('distributors')
                ->nullOnDelete();
            // distributor_id bisa null untuk affiliate yang dibuat sebelum migrasi ini
            // atau affiliate yang tidak punya distributor (fallback ke default distributor)
        });
    }

    public function down(): void
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->dropForeign(['distributor_id']);
            $table->dropColumn('distributor_id');
        });

        Schema::dropIfExists('distributors');
    }
};
