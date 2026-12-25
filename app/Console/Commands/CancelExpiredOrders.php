<?php

namespace App\Console\Commands;

use App\Models\Ecommerce\Order;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:cancel-expired';
    protected $description = 'Auto-cancel orders that have expired payment deadline';

    public function handle()
    {
        $expiredOrders = Order::where('status', 'pending_payment')
            ->where('payment_status', 'unpaid')
            ->where('payment_expired_at', '<=', now())
            ->get();

        if ($expiredOrders->isEmpty()) {
            $this->info('No expired orders found.');
            return 0;
        }

        foreach ($expiredOrders as $order) {
            // Kembalikan stok yang dipesan saat pesanan dibuat (sekali saja)
            \App\Services\OrderLifecycle::release($order);

            // Update order status ke cancelled
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
                'cancelled_at' => now(),
            ]);

            $this->line("✓ Order {$order->order_number} cancelled (expired)");
        }

        $this->info("{$expiredOrders->count()} order(s) cancelled successfully!");
        return 0;
    }
}
