<?php

namespace App\Services;

use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Voucher;
use App\Models\Ecommerce\VoucherUsage;
use App\Notifications\AdminUpdate;
use Illuminate\Support\Facades\DB;

/**
 * Satu tempat untuk perubahan keadaan pesanan yang menyentuh uang dan barang:
 * dibayar, gagal/batal/kedaluwarsa, dan dilepas (stok + voucher kembali).
 * Dipakai oleh notifikasi Midtrans, pengecekan status saat pelanggan kembali, dan pembatalan manual,
 * supaya semuanya berperilaku sama dan aman bila terpanggil berulang.
 */
class OrderLifecycle
{
    /**
     * Pesanan tidak jadi: kembalikan stok dan jatah voucher. Aman dipanggil berulang.
     */
    public static function release(Order $order): void
    {
        StockService::releaseForOrder($order);
        self::releaseVouchers($order);
    }

    private static function releaseVouchers(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $usages = VoucherUsage::where('order_id', $order->id)->lockForUpdate()->get();
            foreach ($usages as $usage) {
                Voucher::where('id', $usage->voucher_id)->where('usage_count', '>', 0)->decrement('usage_count');
                $usage->delete();
            }
        });
    }

    /**
     * Pembayaran lunas. Aman bila notifikasi datang berulang atau terlambat (setelah pesanan sempat dibatalkan):
     * stok dipesan lagi; kalau sudah tidak cukup, uang tetap tercatat masuk dan admin diberi tahu untuk menangani.
     */
    public static function markPaid(Order $order): void
    {
        if ($order->payment_status === 'paid') {
            return;
        }

        $stockOk = StockService::ensureReservedOnPayment($order);

        $data = [
            'payment_status' => 'paid',
            'status'         => 'processing',   // lunas = langsung diproses (tahap "dikonfirmasi" ditiadakan)
            'paid_at'        => now(),
        ];
        if ($order->status === 'cancelled') {   // pembayaran terlambat: pesanan hidup lagi
            $data['cancelled_at'] = null;
            $data['cancellation_reason'] = null;
        }
        $order->update($data);

        if (!$stockOk) {
            AdminUpdate::send(
                'pembayaran',
                'Pembayaran masuk, tapi stok tidak cukup',
                "Pesanan {$order->order_number} sudah dibayar, namun stok produknya sudah habis. Tambah stok lalu proses pesanan, atau refund pelanggan.",
                route('admin.orders.show', $order)
            );
        }

        app(MidtransService::class)->calculateCommission($order);
        app(PosService::class)->updateTransactionStatus($order, 'paid');
    }

    /**
     * Pembayaran gagal, dibatalkan, atau kedaluwarsa.
     * Pesanan yang sebelumnya sudah lunas lalu dibatalkan memicu hitung ulang komisi affiliate.
     */
    public static function markFailed(Order $order): void
    {
        $wasPaid = $order->payment_status === 'paid';

        $order->update([
            'payment_status' => 'failed',
            'status'         => 'cancelled',
            'cancelled_at'   => now(),
        ]);

        self::release($order);
        app(PosService::class)->updateTransactionStatus($order, 'cancelled');

        if ($wasPaid) {
            app(AffiliateCommissionService::class)->refreshForOrder($order->fresh());
        }
    }
}
