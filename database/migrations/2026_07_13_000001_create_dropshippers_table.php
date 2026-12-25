<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('dropshippers')) return;

        Schema::create('dropshippers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('dropshipper_code')->unique()->comment('Kode unik dropshipper, misal: DS-XXXX');
            $table->string('store_name')->nullable()->comment('Nama toko dropshipper di TikTok/Shopee dll');
            $table->string('platform')->nullable()->comment('Platform: tiktok, shopee, dll');
            $table->decimal('discount_percent', 5, 2)->default(15.00)->comment('Diskon dari HET, default 15%');
            $table->enum('status', ['pending', 'active', 'suspended'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->comment('Admin yang approve');
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable()->comment('Catatan dari admin');
            $table->timestamps();

            $table->index('status');
            $table->index('dropshipper_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dropshippers');
    }
};
