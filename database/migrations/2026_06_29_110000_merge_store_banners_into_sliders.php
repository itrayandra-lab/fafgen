<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            if (!Schema::hasColumn('sliders', 'link')) {
                $table->string('link')->nullable()->after('subtitle');
            }
        });

        Schema::dropIfExists('store_banners');
    }

    public function down(): void
    {
        Schema::create('store_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('link')->nullable();
            $table->string('image');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('position')->default(0);
            $table->timestamps();
        });

        Schema::table('sliders', function (Blueprint $table) {
            if (Schema::hasColumn('sliders', 'link')) {
                $table->dropColumn('link');
            }
        });
    }
};
