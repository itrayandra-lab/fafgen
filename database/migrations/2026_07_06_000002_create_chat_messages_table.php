<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('chat_conversations')->cascadeOnDelete();
            $table->string('role'); // user, assistant
            $table->text('content');
            $table->string('intent')->nullable(); // skincare, wellness, affiliate, greeting, unclear
            $table->json('choices')->nullable(); // [{label, value}] — for multiple choice responses
            $table->boolean('has_custom_input')->default(false); // show "Other" input field
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
