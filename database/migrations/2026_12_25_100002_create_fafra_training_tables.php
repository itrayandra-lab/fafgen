<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pembinaan, buku kerja, dan hadiah poin mitra FAFGEN. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('phone', 30)->nullable();
            $t->string('note', 500)->nullable();
            $t->string('email', 120)->nullable();
            $t->string('social', 120)->nullable();
            $t->string('circle', 60)->nullable(); // dari mana kenalnya
            $t->string('status', 20)->default('new'); // new | contacted | follow_up | won | lost
            $t->date('follow_up_on')->nullable()->index();
            $t->timestamp('contacted_at')->nullable();
            $t->timestamps();
        });

        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->date('due_on')->index();
            $t->timestamp('done_at')->nullable();
            $t->timestamps();
        });

        Schema::create('notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('body');
            $t->timestamps();
        });

        Schema::create('guide_sections', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('body');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('workbook_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('key', 40);
            $t->text('value');
            $t->timestamps();
            $t->unique(['user_id', 'key']);
        });

        Schema::create('point_rewards', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->unsignedInteger('points');
            $t->unsignedInteger('stock')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('point_redemptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('point_reward_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('points');
            $t->string('status', 20)->default('pending'); // pending | sent | rejected
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['point_redemptions', 'point_rewards', 'workbook_entries', 'guide_sections', 'notes', 'tasks', 'prospects'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
