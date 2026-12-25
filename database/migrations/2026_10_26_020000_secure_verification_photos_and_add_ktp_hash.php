<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * 1) affiliates.ktp_number_hash: sidik jari NIK (HMAC) untuk mencegah satu KTP dipakai di dua akun.
     * 2) Foto KTP/selfie yang lama tersimpan di disk public (bisa dibuka lewat URL tanpa login) dipindah
     *    ke disk privat (storage/app/private). Nama file tidak berubah, jadi path di database tetap berlaku.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('affiliates', 'ktp_number_hash')) {
            Schema::table('affiliates', function (Blueprint $table) {
                $table->string('ktp_number_hash', 64)->nullable()->index();
            });
        }

        $moved = 0;
        $missing = 0;
        $hashed = 0;

        \App\Models\Affiliate\Affiliate::query()->orderBy('id')->chunkById(100, function ($affiliates) use (&$moved, &$missing, &$hashed) {
            foreach ($affiliates as $affiliate) {
                foreach (['ktp_photo_path', 'selfie_photo_path'] as $column) {
                    $path = $affiliate->{$column};
                    if (!$path) {
                        continue;
                    }

                    $public = Storage::disk('public');
                    $private = Storage::disk('local');

                    if ($public->exists($path)) {
                        $private->put($path, $public->get($path));
                        $public->delete($path);
                        $moved++;
                    } elseif (!$private->exists($path)) {
                        $missing++;
                    }
                }

                $nik = preg_replace('/\D+/', '', (string) $affiliate->ktp_number);
                if (strlen($nik) === 16) {
                    DB::table('affiliates')->where('id', $affiliate->id)->update([
                        'ktp_number_hash' => \App\Models\Affiliate\Affiliate::hashKtp($nik),
                    ]);
                    $hashed++;
                }
            }
        });

        Log::info("Foto verifikasi dipindah ke disk privat: {$moved} file; tidak ditemukan: {$missing}; NIK di-hash: {$hashed}");
    }

    public function down(): void
    {
        // Foto sengaja tidak dikembalikan ke disk public (itu yang diperbaiki). Hanya kolom hash yang dilepas.
        if (Schema::hasColumn('affiliates', 'ktp_number_hash')) {
            Schema::table('affiliates', function (Blueprint $table) {
                $table->dropColumn('ktp_number_hash');
            });
        }
    }
};
