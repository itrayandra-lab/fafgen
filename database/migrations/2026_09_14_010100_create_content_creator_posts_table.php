<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_creator_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_creator_id')->constrained()->cascadeOnDelete();
            $table->enum('platform', ['instagram', 'tiktok', 'other'])->default('instagram');
            $table->string('video_url');
            $table->text('caption')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_creator_posts');
    }
};
