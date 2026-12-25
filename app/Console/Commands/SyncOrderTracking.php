<?php

namespace App\Console\Commands;

use App\Models\Ecommerce\Order;
use App\Services\Shipping\ShipmentTracker;
use Illuminate\Console\Command;

/** Cek paket yang sedang dikirim; yang sudah sampai ditandai Selesai otomatis. */
class SyncOrderTracking extends Command
{
    protected $signature = 'orders:sync-tracking';
    protected $description = 'Cek status pengiriman otomatis dan tandai pesanan yang sudah sampai';

    public function handle(ShipmentTracker $tracker): int
    {
        $orders = Order::where('status', 'shipped')
            ->whereNotNull('shipping_awb')
            ->where('shipped_at', '>=', now()->subDays(45))
            ->limit(150)
            ->get();

        $done = 0;
        foreach ($orders as $order) {
            $result = $tracker->syncOrder($order, true);
            if ($result['ok'] && $result['delivered']) {
                $done++;
                $this->line("✓ {$order->order_number} sudah sampai");
            }
            usleep(200000);   // jeda kecil agar tidak membebani API (kuota harian terbatas)
        }

        $this->info("{$orders->count()} paket dicek, {$done} ditandai selesai.");

        return self::SUCCESS;
    }
}
