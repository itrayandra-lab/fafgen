<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('linktree_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique(); // same as referral_code
            $table->string('display_name');
            $table->string('tagline')->nullable();
            $table->string('avatar')->nullable(); // path to avatar image
            $table->string('template')->default('dark'); // dark, light, gradient
            $table->string('font')->default('default'); // default, poppins, playfair, roden
            $table->string('accent_color')->default('#c8956c');
            $table->string('bg_color')->default('#1a0a2e');
            $table->json('social_links')->nullable(); // {instagram, tiktok, youtube, whatsapp}
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('linktree_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('linktree_page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('url');
            $table->string('icon')->default('fa-link'); // font-awesome icon class
            $table->string('icon_color')->default('#c8956c');
            $table->string('type')->default('custom'); // product, custom, store
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_featured')->default(false);
            $table->integer('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('linktree_links');
        Schema::dropIfExists('linktree_pages');
    }
};
