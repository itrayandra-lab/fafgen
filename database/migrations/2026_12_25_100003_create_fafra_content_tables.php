<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fafra_articles', function (Blueprint $t) {
            $t->id();
            $t->string('title', 160);
            $t->string('slug', 190)->unique();
            $t->string('category', 60)->nullable();
            $t->string('excerpt', 300)->nullable();
            $t->text('body');
            $t->string('image')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });
        Schema::table('affiliates', fn (Blueprint $t) => $t->boolean('listed_in_finder')->default(false));
    }

    public function down(): void
    {
        Schema::table('affiliates', fn (Blueprint $t) => $t->dropColumn('listed_in_finder'));
        Schema::dropIfExists('fafra_articles');
    }
};
