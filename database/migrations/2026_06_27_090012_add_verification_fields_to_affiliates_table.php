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
            // Verification status: pending (default) -> submitted -> verified / rejected
            $table->enum('verification_status', ['pending', 'submitted', 'verified', 'rejected'])
                  ->default('pending')
                  ->after('status');

            // Timestamps for verification flow
            $table->timestamp('verification_submitted_at')->nullable()->after('verification_status');
            $table->timestamp('verification_verified_at')->nullable()->after('verification_submitted_at');

            // Admin rejection reason
            $table->text('rejection_reason')->nullable()->after('verification_verified_at');

            // KTP (Kartu Tanda Penduduk) fields
            $table->string('ktp_number', 20)->nullable()->after('rejection_reason');
            $table->string('ktp_photo_path')->nullable()->after('ktp_number');
            $table->string('selfie_photo_path')->nullable()->after('ktp_photo_path');

            // KTP auto-fill fields (extracted from OCR or manual)
            $table->string('ktp_nama', 100)->nullable()->after('selfie_photo_path');
            $table->string('ktp_tempat_lahir', 50)->nullable()->after('ktp_nama');
            $table->date('ktp_tanggal_lahir')->nullable()->after('ktp_tempat_lahir');
            $table->enum('ktp_jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('ktp_tanggal_lahir');
            $table->text('ktp_alamat')->nullable()->after('ktp_jenis_kelamin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->dropColumn([
                'verification_status',
                'verification_submitted_at',
                'verification_verified_at',
                'rejection_reason',
                'ktp_number',
                'ktp_photo_path',
                'selfie_photo_path',
                'ktp_nama',
                'ktp_tempat_lahir',
                'ktp_tanggal_lahir',
                'ktp_jenis_kelamin',
                'ktp_alamat',
            ]);
        });
    }
};
