<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'pos_transaction_id')) {
                $table->string('pos_transaction_id')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('orders', 'pos_transaction_code')) {
                $table->string('pos_transaction_code')->nullable()->after('pos_transaction_id');
            }
            if (!Schema::hasColumn('orders', 'sync_status')) {
                $table->enum('sync_status', ['pending', 'success', 'failed'])->default('pending')->after('pos_transaction_code');
            }
            if (!Schema::hasColumn('orders', 'sync_at')) {
                $table->timestamp('sync_at')->nullable()->after('sync_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pos_transaction_id', 'pos_transaction_code', 'sync_status', 'sync_at']);
        });
    }
};
