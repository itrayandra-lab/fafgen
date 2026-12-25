<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu akun hanya boleh punya satu profil dropshipper: buang duplikat lama (sisakan yang terawal), lalu kunci.
        $dupes = DB::table('dropshippers')->select('user_id')->groupBy('user_id')->havingRaw('count(*) > 1')->pluck('user_id');
        foreach ($dupes as $uid) {
            $keep = DB::table('dropshippers')->where('user_id', $uid)->orderByRaw("status = 'active' desc")->orderBy('id')->value('id');
            $hasOrders = fn ($id) => DB::table('dropship_orders')->where('dropshipper_id', $id)->exists();
            foreach (DB::table('dropshippers')->where('user_id', $uid)->where('id', '!=', $keep)->pluck('id') as $id) {
                if (!$hasOrders($id)) {
                    DB::table('dropshippers')->where('id', $id)->delete();
                }
            }
        }

        Schema::table('dropshippers', function (Blueprint $table) {
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('dropshippers', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }
};
