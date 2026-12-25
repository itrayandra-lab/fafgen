<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('reward_rules')) {
            Schema::create('reward_rules', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // e.g. Starter, Growth, Performance Achiever, Top Performance
                $table->decimal('threshold_amount', 14, 2); // min monthly sales to qualify
                $table->enum('reward_type', ['fixed', 'percentage'])->default('percentage');
                $table->decimal('fixed_value', 12, 2)->default(0);
                $table->decimal('reward_rate', 5, 2)->default(0); // percentage rate
                $table->decimal('max_value', 12, 2)->default(0); // max reward cap
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('reward_ledger')) {
            Schema::create('reward_ledger', function (Blueprint $table) {
                $table->id();
                $table->foreignId('affiliate_id')->constrained()->cascadeOnDelete();
                $table->string('period', 7); // YYYY-MM
                $table->decimal('sales_amount', 14, 2)->default(0);
                $table->foreignId('reward_rule_id')->nullable()->constrained('reward_rules')->nullOnDelete();
                $table->decimal('reward_value', 12, 2)->default(0);
                $table->enum('status', ['pending', 'approved', 'issued', 'void'])->default('pending');
                $table->timestamp('issued_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_ledger');
        Schema::dropIfExists('reward_rules');
    }
};
