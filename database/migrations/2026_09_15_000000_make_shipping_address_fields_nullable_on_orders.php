<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Pickup orders (delivery_method = 'pickup') don't have a shipping address,
     * but these columns were NOT NULL in the actual database (out of sync with
     * the original migration's ->nullable() intent), causing insert failures.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE orders MODIFY shipping_address TEXT NULL');
        DB::statement('ALTER TABLE orders MODIFY shipping_city VARCHAR(255) NULL');
        DB::statement('ALTER TABLE orders MODIFY shipping_province VARCHAR(255) NULL');
        DB::statement('ALTER TABLE orders MODIFY shipping_postal_code VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE orders MODIFY shipping_address TEXT NOT NULL');
        DB::statement('ALTER TABLE orders MODIFY shipping_city VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE orders MODIFY shipping_province VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE orders MODIFY shipping_postal_code VARCHAR(255) NOT NULL');
    }
};
