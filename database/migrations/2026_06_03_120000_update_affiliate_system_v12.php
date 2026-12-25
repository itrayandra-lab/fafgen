<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Add employee role to users
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin','super_admin','content_manager','employee') DEFAULT 'user'");

        // Add commission_rate and agent_tier to affiliates
        Schema::table('affiliates', function (Blueprint $table) {
            if (!Schema::hasColumn('affiliates', 'commission_rate')) {
                $table->decimal('commission_rate', 5, 2)->default(10)->after('discount_percent');
            }
            if (!Schema::hasColumn('affiliates', 'agent_tier')) {
                $table->enum('agent_tier', ['basic', 'growth', 'champion'])->default('basic')->after('commission_rate')->nullable();
            }
            if (!Schema::hasColumn('affiliates', 'monthly_valid_sales')) {
                $table->decimal('monthly_valid_sales', 12, 2)->default(0)->after('agent_tier');
            }
        });

        // Update affiliate_commissions table
        // Drop unique constraint on order_id
        try {
            Schema::table('affiliate_commissions', function (Blueprint $table) {
                $table->dropUnique(['order_id']);
            });
        } catch (\Exception $e) {}

        Schema::table('affiliate_commissions', function (Blueprint $table) {
            if (!Schema::hasColumn('affiliate_commissions', 'commission_type')) {
                $table->enum('commission_type', ['direct', 'override'])->default('direct')->after('commission_percent');
            }
            if (!Schema::hasColumn('affiliate_commissions', 'void_at')) {
                $table->timestamp('void_at')->nullable()->after('paid_at');
            }
        });

        // Modify status to include void
        DB::statement("ALTER TABLE affiliate_commissions MODIFY COLUMN status ENUM('pending','approved','void','paid') DEFAULT 'pending'");

        // Add employee profile table
        Schema::create('employee_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('department')->nullable();
            $table->enum('employee_status', ['active', 'inactive'])->default('active');
            $table->decimal('employee_rate', 5, 2)->default(60); // 60% of HET
            $table->integer('monthly_quota')->default(3); // per SKU per month
            $table->timestamps();
        });

        // Add agent applications table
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

    public function down(): void
    {
        Schema::dropIfExists('agent_applications');
        Schema::dropIfExists('employee_profiles');
    }
};
