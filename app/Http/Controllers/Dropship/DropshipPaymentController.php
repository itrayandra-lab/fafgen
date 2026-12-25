<?php

namespace App\Http\Controllers\Dropship;

use App\Http\Controllers\Controller;
use App\Models\Dropship\DropshipOrder;
use Illuminate\Http\Request;

class DropshipPaymentController extends Controller
{
    /**
     * Notifikasi pembayaran Midtrans. Hanya diterima bila tanda tangannya sah dan nominalnya cocok;
     * pesanan yang sudah dibayar/dibatalkan tidak diubah lagi oleh notifikasi yang datang terlambat atau palsu.
     */
    public function callback(Request $request)
    {
        $serverKey = (string) config('midtrans.server_key');
        // With an empty key anyone could compute a valid signature and mark orders paid.
        abort_if($serverKey === '', 503, 'Payment not configured');
        $expected = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if (!is_string($request->signature_key) || !hash_equals($expected, $request->signature_key)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = DropshipOrder::where('order_number', $request->order_id)->first();

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Nominal harus sama dengan total pesanan
        if ((int) round((float) $request->gross_amount) !== (int) round((float) $order->total)) {
            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        // Pesanan yang sudah final tidak diubah
        if (in_array($order->payment_status, ['paid', 'confirmed'], true) || $order->status === DropshipOrder::STATUS_CANCELLED) {
            return response()->json(['success' => true]);
        }

        $transactionStatus = $request->transaction_status;

        $order->update([
            'payment_type' => $request->payment_type,
            'payment_external_id' => $request->transaction_id ?? null,
        ]);

        if (in_array($transactionStatus, ['capture', 'settlement'], true)
            && ($request->fraud_status ?? 'accept') === 'accept') {
            $order->update([
                'payment_status' => 'paid',
                'status' => DropshipOrder::STATUS_CONFIRMED,
            ]);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
            $order->update([
                'payment_status' => 'failed',
                'status' => DropshipOrder::STATUS_CANCELLED,
            ]);
            \App\Services\StockService::releaseForDropship($order);
        }

        return response()->json(['success' => true]);
    }
}
