<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * 1) users.password_is_set: false untuk akun yang masuk lewat Google dan belum membuat password sendiri.
     * 2) Semua akun yang password-nya masih placeholder lama ('$2y$12$GoogleLoginPlaceholder', tertulis di source dan
     *    karenanya bisa dipakai siapa pun untuk masuk ke akun itu) diganti password acak yang tidak diketahui siapa pun.
     *    Pemiliknya tetap bisa masuk lewat Google, atau membuat password baru dari halaman profil.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'password_is_set')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('password_is_set')->default(true)->after('password');
            });
        }

        $placeholder = '$2y$12$GoogleLoginPlaceholder';
        $rotated = 0;

        DB::table('users')->whereNotNull('password')->orderBy('id')->chunkById(200, function ($users) use ($placeholder, &$rotated) {
            foreach ($users as $user) {
                if (Hash::check($placeholder, $user->password)) {
                    DB::table('users')->where('id', $user->id)->update([
                        'password' => Hash::make(Str::random(64)),
                        'password_is_set' => false,
                    ]);
                    $rotated++;
                }
            }
        });

        \Illuminate\Support\Facades\Log::info("Rotasi password placeholder Google: {$rotated} akun");
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'password_is_set')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('password_is_set');
            });
        }
    }
};
