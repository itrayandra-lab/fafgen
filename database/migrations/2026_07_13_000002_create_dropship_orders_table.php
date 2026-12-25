<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('dropship_orders')) return;

        Schema::create('dropship_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique()->comment('Format: DO-YYYYMMDD-XXXX');
            $table->foreignId('dropshipper_id')->constrained('dropshippers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->comment('User dropshipper');

            // Items - JSON format untuk fleksibilitas
            $table->json('items')->comment('JSON: [{product_id, product_name, product_price, quantity, subtotal}]');

            // Pricing
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // RESI DARI TIKTOK/SHOPEE - INI PENTING!
            $table->string('resi_path')->nullable()->comment('Path file upload resi dari platform lain');
            $table->string('resi_filename')->nullable()->comment('Nama file original');
            $table->string('platform_source')->nullable()->comment('Platform sumber: tiktok, shopee, dll');
            $table->string('external_order_id')->nullable()->comment('Order ID dari platform lain');

            // Payment Info
            $table->enum('payment_status', ['unpaid', 'paid', 'confirmed'])->default('unpaid');
            $table->string('payment_proof_path')->nullable()->comment('Bukti transfer ke RayLife (opsional)');
            $table->decimal('payment_amount', 12, 2)->nullable()->comment('Jumlah yang ditransfer');
            $table->foreignId('payment_confirmed_by')->nullable()->constrained('users')->nullOnDelete()->comment('Admin yang konfirmasi');
            $table->timestamp('payment_confirmed_at')->nullable();

            // Shipping Info (dari admin setelah baca resi)
            $table->string('shipping_courier')->nullable();
            $table->string('shipping_service')->nullable();
            $table->string('shipping_awb')->nullable()->comment('Resi pengiriman dari kurir');
            $table->timestamp('shipped_at')->nullable();

            // Order Status
            $table->enum('status', [
                'pending_payment',
                'payment_submitted',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending_payment');

            // Notes
            $table->text('admin_notes')->nullable()->comment('Catatan dari admin');
            $table->text('customer_notes')->nullable()->comment('Catatan dari dropshipper/customer');

            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('payment_status');
            $table->index('order_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dropship_orders');
    }
};
