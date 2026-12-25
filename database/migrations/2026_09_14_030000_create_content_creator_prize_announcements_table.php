<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin-curated "hadiah" spotlight (separate from sample requests).
     * Admin manually picks a monthly/yearly winner after reviewing real
     * TikTok/IG performance — this app has no way to track views/likes/comments.
     */
    public function up(): void
    {
        Schema::create('content_creator_prize_announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_creator_id')->constrained()->cascadeOnDelete();
            $table->enum('period_type', ['monthly', 'yearly']);
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month')->nullable();
            $table->string('prize_description');
            $table->foreignId('announced_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('announced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_creator_prize_announcements');
    }
};
