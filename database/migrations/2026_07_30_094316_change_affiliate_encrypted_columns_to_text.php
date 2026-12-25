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
        Schema::table('affiliates', function (Blueprint $table) {
            // Drop unique index on npwp first (TEXT can't have key without length)
            $table->dropUnique('affiliates_npwp_unique');

            // EncryptedString cast produces ~100-200 char base64 output.
            // Original VARCHAR limits are too small (20-50 chars).
            $table->text('ktp_number')->nullable()->change();
            $table->text('npwp')->nullable()->change();
            $table->text('bank_account')->nullable()->change();
            $table->text('dana_number')->nullable()->change();
            $table->text('ovo_number')->nullable()->change();
            $table->text('gopay_number')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->string('ktp_number', 20)->nullable()->change();
            $table->string('npwp', 25)->nullable()->unique()->change();
            $table->string('bank_account', 50)->nullable()->change();
            $table->string('dana_number', 20)->nullable()->change();
            $table->string('ovo_number', 20)->nullable()->change();
            $table->string('gopay_number', 20)->nullable()->change();
        });
    }
};
