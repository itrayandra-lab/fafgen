<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('affiliates')->nullOnDelete();
            $table->enum('tier', ['distributor', 'agent', 'affiliate']);
            $table->string('referral_code', 20)->unique();
            $table->string('channel')->nullable(); // fajar, hengky, imelda, internal
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['tier', 'status']);
            $table->index('referral_code');
            $table->index('parent_id');
        });

        // Track which referral code was used on each order
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('affiliate_id')->nullable()->after('user_id')->constrained('affiliates')->nullOnDelete();
            $table->string('referral_code', 20)->nullable()->after('affiliate_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('affiliate_id');
            $table->dropColumn('referral_code');
        });
        Schema::dropIfExists('affiliates');
    }
};
