<?php

namespace App\Services;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Ecommerce\Order;
use App\Models\Dropship\DropshipOrder;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function createSnapToken(Order $order): string
    {
        return Snap::getSnapToken($this->snapParams($order));
    }

    /** Isi tagihan ke Midtrans: jumlah item selalu sama dengan total pesanan. */
    public function snapParams(Order $order): array
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id' => 'PROD-' . $item->product_id,
                'price' => (int) $item->product_price,
                'quantity' => $item->quantity,
                'name' => substr($item->product_name, 0, 50),
            ];
        }

        // Shipping cost as item
        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Ongkir ' . ($order->shipping_courier ?? '') . ' ' . ($order->shipping_service ?? ''),
            ];
        }

        // Voucher discount as negative item
        if ($order->voucher_discount > 0) {
            $items[] = [
                'id' => 'VOUCHER',
                'price' => (int) -$order->voucher_discount,
                'quantity' => 1,
                'name' => 'Diskon ' . ($order->voucher_code ?? 'Voucher'),
            ];
        }

        // Voucher ongkir juga mengurangi total; tanpa baris ini jumlah item tidak sama dengan gross_amount
        if ($order->shipping_voucher_discount > 0) {
            $items[] = [
                'id' => 'SHIPVOUCHER',
                'price' => (int) -$order->shipping_voucher_discount,
                'quantity' => 1,
                'name' => 'Voucher ongkir ' . ($order->shipping_voucher_code ?? ''),
            ];
        }

        // Selisih pembulatan (bila ada) dimasukkan agar jumlah item selalu sama dengan total yang ditagih
        $gross = (int) round((float) $order->total);
        $itemsSum = array_sum(array_map(fn ($i) => $i['price'] * $i['quantity'], $items));
        if ($itemsSum !== $gross) {
            $items[] = ['id' => 'ADJ', 'price' => $gross - $itemsSum, 'quantity' => 1, 'name' => 'Penyesuaian pembulatan'];
        }

        // Batas bayar Midtrans sama dengan batas bayar kita, supaya tidak ada pembayaran setelah pesanan dibatalkan
        $expiry = null;
        if ($order->payment_expired_at && now()->lt($order->payment_expired_at)) {
            $expiry = [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => max(1, (int) now()->diffInMinutes($order->payment_expired_at)),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $gross,
            ],
            'item_details' => $items,
            'customer_details' => array_filter([
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->phone ?? '',
                // Ambil sendiri tidak punya alamat; kirim blok alamat hanya untuk pesanan yang dikirim
                'shipping_address' => $order->isPickup() ? null : [
                    'first_name' => $order->recipient_name ?: $order->user->name,
                    'address' => $order->shipping_street ?: $order->shipping_address,
                    'city' => $order->shipping_city,
                    'postal_code' => $order->shipping_postal_code,
                    'country_code' => 'IDN',
                ],
            ]),
            'callbacks' => [
                'finish' => route('orders.success', $order->order_number),
            ],
        ];
        if ($expiry) {
            $params['expiry'] = $expiry;
        }

        return $params;
    }

    /**
     * Dipanggil setelah pembayaran berhasil: perbarui angka penjualan periode berjalan.
     * Komisi final dihitung saat tutup buku oleh AffiliateCommissionService.
     */
    public function calculateCommission(Order $order): void
    {
        if (!$order->affiliate_id) return;
        if ($order->payment_status !== 'paid') return;

        $affiliate = Affiliate::find($order->affiliate_id);
        if (!$affiliate) return;

        app(\App\Services\AffiliateCommissionService::class)->syncSnapshot($affiliate);
    }

    /**
     * Check status from Midtrans API and update order accordingly.
     * Useful when callback can't reach localhost (development).
     */
    public function checkAndUpdateStatus(Order $order): void
    {
        // Only check if payment is not yet confirmed
        if (in_array($order->payment_status, ['paid', 'refunded'])) {
            return;
        }

        try {
            $status = Transaction::status($order->order_number);

            $transactionStatus = $status->transaction_status ?? null;
            $paymentType = $status->payment_type ?? null;

            if (!$transactionStatus) {
                return;
            }

            $order->update([
                'payment_type' => $paymentType,
                'payment_external_id' => $status->transaction_id ?? null,
            ]);

            if (in_array($transactionStatus, ['capture', 'settlement'])) {
                OrderLifecycle::markPaid($order);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                // Dulu hanya mengubah status: stok dan voucher yang dipesan tidak pernah dikembalikan
                OrderLifecycle::markFailed($order);
            }
        } catch (\Exception $e) {
            // Silently fail — don't break the page if Midtrans API is unreachable
            \Illuminate\Support\Facades\Log::warning('Midtrans status check failed: ' . $e->getMessage());
        }
    }

    /**
     * Create Snap Token for Dropship Order
     */
    public function createSnapTokenForDropship(DropshipOrder $order): string
    {
        $items = [];

        $orderItems = $order->items ?? [];
        foreach ($orderItems as $item) {
            $items[] = [
                'id' => 'DS-' . ($item['product_id'] ?? uniqid()),
                'price' => (int) ($item['product_price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 1),
                'name' => substr($item['product_name'] ?? 'Product', 0, 50),
            ];
        }

        // Add shipping cost if any
        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'DS-SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => __('messages.midtrans_shipping_cost'),
            ];
        }

        if ($order->discount_percent > 0) {
            $discountAmount = $order->subtotal * $order->discount_percent / 100;
            $items[] = [
                'id' => 'DS-DISCOUNT',
                'price' => (int) -$discountAmount,
                'quantity' => 1,
                'name' => str_replace(':percent', $order->discount_percent, __('messages.midtrans_dropshipper_discount')),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->user->name ?? 'Dropshipper',
                'email' => $order->user->email ?? 'dropshipper@example.com',
                'phone' => $order->user->phone ?? '',
            ],
            'callbacks' => [
                'finish' => route('dropship.orders.show', $order->order_number),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Create Snap URL for Dropship Order
     */
    public function createSnapUrlForDropship(DropshipOrder $order): array
    {
        $items = [];

        $orderItems = $order->items ?? [];
        foreach ($orderItems as $item) {
            $items[] = [
                'id' => 'DS-' . ($item['product_id'] ?? uniqid()),
                'price' => (int) ($item['product_price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 1),
                'name' => substr($item['product_name'] ?? 'Product', 0, 50),
            ];
        }

        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'DS-SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => __('messages.midtrans_shipping_cost'),
            ];
        }

        if ($order->discount_percent > 0) {
            $discountAmount = $order->subtotal * $order->discount_percent / 100;
            $items[] = [
                'id' => 'DS-DISCOUNT',
                'price' => (int) -$discountAmount,
                'quantity' => 1,
                'name' => str_replace(':percent', $order->discount_percent, __('messages.midtrans_dropshipper_discount')),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->user->name ?? 'Dropshipper',
                'email' => $order->user->email ?? 'dropshipper@example.com',
                'phone' => $order->user->phone ?? '',
            ],
            'callbacks' => [
                'finish' => route('dropship.orders.show', $order->order_number),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return [
            'token' => $snapToken,
            'redirect_url' => config('midtrans.snap_redirect_url') . $snapToken,
        ];
    }

    /**
     * Check and update dropship order payment status from Midtrans
     */
    public function checkAndUpdateDropshipStatus(DropshipOrder $order): void
    {
        if (in_array($order->payment_status, ['paid', 'confirmed'])) {
            return;
        }

        try {
            $status = Transaction::status($order->order_number);

            $transactionStatus = $status->transaction_status ?? null;
            $paymentType = $status->payment_type ?? null;

            if (!$transactionStatus) {
                return;
            }

            $order->update([
                'payment_type' => $paymentType,
                'payment_external_id' => $status->transaction_id ?? null,
            ]);

            if (in_array($transactionStatus, ['capture', 'settlement'])) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => DropshipOrder::STATUS_CONFIRMED,
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->update([
                    'payment_status' => 'failed',
                    'status' => DropshipOrder::STATUS_CANCELLED,
                ]);
                \App\Services\StockService::releaseForDropship($order);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Midtrans dropship status check failed: ' . $e->getMessage());
        }
    }
}
