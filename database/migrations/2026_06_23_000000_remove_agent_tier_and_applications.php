<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Migrate any leftover 'agent' tier rows → 'affiliate'
        //    (agent_tier column keeps basic/growth/champion as-is)
        DB::table('affiliates')
            ->where('tier', 'agent')
            ->update(['tier' => 'affiliate']);

        // 2. Update affiliates.tier ENUM to remove 'agent' value
        DB::statement("ALTER TABLE affiliates MODIFY COLUMN tier ENUM('distributor','affiliate') NOT NULL");

        // 3. Drop agent_applications table if it still exists
        Schema::dropIfExists('agent_applications');
    }

    public function down(): void
    {
        // Restore 'agent' to ENUM (for rollback only)
        DB::statement("ALTER TABLE affiliates MODIFY COLUMN tier ENUM('distributor','agent','affiliate') NOT NULL");

        // Recreate agent_applications (minimal, for rollback)
        if (!Schema::hasTable('agent_applications')) {
            Schema::create('agent_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('whatsapp')->nullable();
                $table->string('domicili')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('bank_account')->nullable();
                $table->string('bank_holder')->nullable();
                $table->string('social_instagram')->nullable();
                $table->string('social_tiktok')->nullable();
                $table->boolean('agreement_accepted')->default(false);
                $table->enum('status', ['draft', 'submitted', 'pending_review', 'approved', 'rejected', 'suspended'])->default('submitted');
                $table->text('notes')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }
    }
};
