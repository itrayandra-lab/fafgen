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
            // ── A. Data Identitas ──
            $table->string('nickname', 50)->nullable()->after('ktp_alamat');
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('nickname');
            $table->date('birth_date')->nullable()->after('gender');

            // ── D. Profil Affiliate (Sosmed) ──
            $table->string('tiktok_username', 100)->nullable()->after('birth_date');
            $table->string('tiktok_url', 255)->nullable()->after('tiktok_username');
            $table->string('instagram_username', 100)->nullable()->after('tiktok_url');
            $table->string('instagram_url', 255)->nullable()->after('instagram_username');
            $table->string('youtube_url', 255)->nullable()->after('instagram_url');
            $table->string('facebook_url', 255)->nullable()->after('youtube_url');
            $table->string('threads_url', 255)->nullable()->after('facebook_url');

            // ── C. E-Wallet ──
            $table->string('dana_number', 20)->nullable()->after('threads_url');
            $table->string('ovo_number', 20)->nullable()->after('dana_number');
            $table->string('gopay_number', 20)->nullable()->after('ovo_number');

            // ── E. Pengalaman Affiliate ──
            $table->boolean('has_affiliate_experience')->default(false)->after('gopay_number');
            $table->json('previous_affiliate_platforms')->nullable()->after('has_affiliate_experience');
            // previous_affiliate_platforms: ['shopee', 'tiktok_shop', 'tokopedia', 'lazada', 'brand_lain']
            $table->string('other_brand_name', 100)->nullable()->after('previous_affiliate_platforms');

            // ── F. Komitmen ──
            $table->boolean('commit_no_spam')->default(false)->after('other_brand_name');
            $table->boolean('commit_no_false_claim')->default(false)->after('commit_no_spam');
            $table->boolean('commit_follow_rules')->default(false)->after('commit_no_false_claim');
            $table->boolean('commit_use_official_material')->default(false)->after('commit_follow_rules');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->dropColumn([
                'nickname', 'gender', 'birth_date',
                'tiktok_username', 'tiktok_url',
                'instagram_username', 'instagram_url',
                'youtube_url', 'facebook_url', 'threads_url',
                'dana_number', 'ovo_number', 'gopay_number',
                'has_affiliate_experience', 'previous_affiliate_platforms', 'other_brand_name',
                'commit_no_spam', 'commit_no_false_claim', 'commit_follow_rules', 'commit_use_official_material',
            ]);
        });
    }
};
