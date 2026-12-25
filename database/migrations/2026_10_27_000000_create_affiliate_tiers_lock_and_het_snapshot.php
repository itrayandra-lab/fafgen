<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 1) affiliate_tiers: level affiliate (nama, batas penjualan per periode, persen komisi, persen override distributor)
     *    yang dikelola admin dari halaman Pengaturan Komisi, tanpa perlu mengubah kode.
     *    Diisi aturan RayLife: Basic 7% (mulai 0), Growth 10% (mulai Rp 10 jt, level awal pendaftar), Champion 15% (mulai Rp 15 jt);
     *    override distributor dari Basic/Growth/Champion = 13% / 10% / 5%.
     * 2) affiliates.locked_tier: level khusus yang dikunci admin untuk satu affiliate (mengabaikan penjualan sampai dilepas).
     * 3) order_items.het_price: harga HET produk saat pesanan dibuat. Dasar komisi = HET x qty harus tetap walau harga produk
     *    diubah belakangan; baris lama diisi dengan harga produk saat ini (sekali, lalu dibekukan).
     */
    public function up(): void
    {
        if (!Schema::hasTable('affiliate_tiers')) {
            Schema::create('affiliate_tiers', function (Blueprint $table) {
                $table->id();
                $table->string('key', 30)->unique();
                $table->string('name', 60);
                $table->decimal('min_sales', 14, 2)->default(0);
                $table->decimal('commission_rate', 5, 2);
                $table->decimal('override_rate', 5, 2)->default(0);
                $table->boolean('is_start')->default(false);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();
            });

            $now = now();
            DB::table('affiliate_tiers')->insert([
                ['key' => 'basic', 'name' => 'Basic', 'min_sales' => 0, 'commission_rate' => 7, 'override_rate' => 13, 'is_start' => false, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'growth', 'name' => 'Growth', 'min_sales' => 10_000_000, 'commission_rate' => 10, 'override_rate' => 10, 'is_start' => true, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'champion', 'name' => 'Champion', 'min_sales' => 15_000_000, 'commission_rate' => 15, 'override_rate' => 5, 'is_start' => false, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (!Schema::hasColumn('affiliates', 'locked_tier')) {
            Schema::table('affiliates', function (Blueprint $table) {
                $table->string('locked_tier', 30)->nullable();
                $table->string('locked_tier_note', 255)->nullable();
            });
        }

        if (!Schema::hasColumn('order_items', 'het_price')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->decimal('het_price', 12, 2)->nullable()->after('product_price');
            });

            DB::table('order_items')->whereNull('het_price')->update([
                'het_price' => DB::raw('(SELECT price FROM products WHERE products.id = order_items.product_id)'),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_tiers');

        if (Schema::hasColumn('affiliates', 'locked_tier')) {
            Schema::table('affiliates', function (Blueprint $table) {
                $table->dropColumn(['locked_tier', 'locked_tier_note']);
            });
        }
        if (Schema::hasColumn('order_items', 'het_price')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('het_price');
            });
        }
    }
};
