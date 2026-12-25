<?php

namespace App\Console\Commands;

use App\Models\Dropship\DropshipOrder;
use App\Services\MidtransService;
use App\Services\StockService;
use Illuminate\Console\Command;

class CancelExpiredDropshipOrders extends Command
{
    protected $signature = 'dropship:cancel-expired {--hours=24 : Batas waktu bayar sejak pesanan dibuat}';
    protected $description = 'Batalkan pesanan dropship yang tidak dibayar sampai batas waktu dan kembalikan stoknya';

    public function handle(MidtransService $midtrans)
    {
        $limit = now()->subHours((int) $this->option('hours'));

        $orders = DropshipOrder::where('status', DropshipOrder::STATUS_PENDING_PAYMENT)
            ->where('payment_status', DropshipOrder::PAYMENT_UNPAID)
            ->where(function ($q) use ($limit) {
                $q->where('payment_expired_at', '<=', now())
                  ->orWhere(fn ($q2) => $q2->whereNull('payment_expired_at')->where('created_at', '<=', $limit));
            })
            ->get();

        $cancelled = 0;
        foreach ($orders as $order) {
            // Pastikan Midtrans belum menerima pembayarannya
            $midtrans->checkAndUpdateDropshipStatus($order);
            $order->refresh();

            if ($order->payment_status !== DropshipOrder::PAYMENT_UNPAID || $order->status !== DropshipOrder::STATUS_PENDING_PAYMENT) {
                continue;
            }

            $order->update(['status' => DropshipOrder::STATUS_CANCELLED, 'payment_status' => 'failed']);
            StockService::releaseForDropship($order);
            $cancelled++;
            $this->line("✓ {$order->order_number} dibatalkan (kedaluwarsa)");
        }

        $this->info("{$cancelled} pesanan dropship dibatalkan.");
        return 0;
    }
}
