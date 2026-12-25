<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Drop FK constraint referencing orders.id
        try {
            DB::statement('ALTER TABLE affiliate_commissions DROP FOREIGN KEY affiliate_commissions_order_id_foreign');
        } catch (\Exception $e) {
            // May not exist or have different name
        }

        // Step 2: Drop UNIQUE constraint on order_id (it conflicts with FK drop)
        try {
            DB::statement('ALTER TABLE affiliate_commissions DROP INDEX affiliate_commissions_order_id_unique');
        } catch (\Exception $e) {
            // May not exist
        }

        // Step 3: Add composite unique (order_id + commission_type) so we can have both direct + override per order
        try {
            DB::statement('ALTER TABLE affiliate_commissions ADD CONSTRAINT affiliate_commissions_order_type_unique UNIQUE (order_id, commission_type)');
        } catch (\Exception $e) {
            // May already exist
        }

        // Step 4: Re-add FK constraint (now uses composite index)
        try {
            DB::statement('ALTER TABLE affiliate_commissions ADD CONSTRAINT affiliate_commissions_order_id_foreign FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE');
        } catch (\Exception $e) {
            // May already exist
        }
    }

    public function down(): void
    {
        try { DB::statement('ALTER TABLE affiliate_commissions DROP FOREIGN KEY affiliate_commissions_order_id_foreign'); } catch (\Exception $e) {}
        try { DB::statement('ALTER TABLE affiliate_commissions DROP INDEX affiliate_commissions_order_type_unique'); } catch (\Exception $e) {}
        try { DB::statement('ALTER TABLE affiliate_commissions ADD UNIQUE (order_id)'); } catch (\Exception $e) {}
        try { DB::statement('ALTER TABLE affiliate_commissions ADD CONSTRAINT affiliate_commissions_order_id_foreign FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE'); } catch (\Exception $e) {}
    }
};