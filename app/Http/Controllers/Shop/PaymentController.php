<?php

namespace App\Http\Controllers\Shop;

use App\Models\Ecommerce\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends \App\Http\Controllers\Controller
{
    public function pay(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->first();

        if (!$order) {
            // Check if order exists but belongs to different user
            $orderExists = Order::where('order_number', $orderNumber)->exists();

            if ($orderExists) {
                abort(403, __('messages.payment_order_not_found'));
            }

            return redirect()->route('orders.index')
                ->with('error', __('messages.payment_order_not_found'));
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order->order_number)
                ->with('info', __('messages.payment_already_paid'));
        }

        if ($order->payment_status === 'failed' || $order->status === 'cancelled') {
            return redirect()->route('orders.show', $order->order_number)
                ->with('error', __('messages.payment_order_cancelled'));
        }

        // Generate snap token if not exists
        $midtrans = app(MidtransService::class);
        if (!$order->snap_token) {
            $snapToken = $midtrans->createSnapToken($order);
            $order->update(['snap_token' => $snapToken]);
        }

        return view('payment.pay', compact('order'));
    }

    public function callback(Request $request)
    {
        $serverKey = (string) config('midtrans.server_key');
        // With an empty key anyone could compute a valid signature and mark orders paid.
        abort_if($serverKey === '', 503, 'Payment not configured');
        $hashed = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if (!is_string($request->signature_key) || !hash_equals($hashed, $request->signature_key)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $request->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->transaction_status;
        $paymentType = $request->payment_type;
        $wasPaid = $order->payment_status === 'paid';

        $order->update([
            'payment_type' => $paymentType,
            'payment_external_id' => $request->transaction_id,
            'payment_callback_data' => json_encode($request->all()),
        ]);

        if (in_array($transactionStatus, ['capture', 'settlement'], true) && ($request->fraud_status ?? 'accept') === 'accept') {
            // Midtrans bisa mengirim notifikasi yang sama berulang (mis. capture lalu settlement untuk kartu).
            // Jika sudah lunas, jangan kurangi stok / hitung komisi / ubah paid_at lagi.
            if ($wasPaid) {
                return response()->json(['message' => 'OK']);
            }

            // Nominal yang dibayar harus sama dengan total pesanan; kalau beda, jangan dianggap lunas
            if ((int) round((float) $request->gross_amount) !== (int) round((float) $order->total)) {
                \Log::warning("Nominal pembayaran tidak sama untuk {$order->order_number}: dibayar {$request->gross_amount}, total {$order->total}");
                \App\Notifications\AdminUpdate::send(
                    'pembayaran',
                    'Nominal pembayaran tidak cocok',
                    "Pesanan {$order->order_number}: dibayar Rp " . number_format((float) $request->gross_amount, 0, ',', '.') . ', seharusnya Rp ' . number_format((float) $order->total, 0, ',', '.') . '. Periksa dulu sebelum diproses.',
                    route('admin.orders.show', $order)
                );

                return response()->json(['message' => 'OK']);
            }

            // Stok, status, komisi, dan POS diurus satu tempat (aman bila terlambat atau berulang)
            \App\Services\OrderLifecycle::markPaid($order);
        } elseif ($transactionStatus === 'pending') {
            // Keep as unpaid (waiting for payment) - jangan menurunkan pesanan yang sudah lunas
            if (!$wasPaid) {
                $order->update(['payment_status' => 'unpaid']);
            }
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            // 'deny' dan 'expire' tidak berlaku untuk pesanan yang sudah lunas (notifikasi terlambat/urutan terbalik)
            if ($wasPaid && $transactionStatus !== 'cancel') {
                \Log::info("Notifikasi {$transactionStatus} diabaikan untuk pesanan lunas {$order->order_number}");
                return response()->json(['message' => 'OK']);
            }

            \App\Services\OrderLifecycle::markFailed($order);
        } elseif ($transactionStatus === 'refund') {
            // Refund penuh dari Midtrans: pesanan tidak lagi dihitung sebagai penjualan affiliate
            if ($wasPaid) {
                $order->update(['payment_status' => 'refunded']);
                app(\App\Services\AffiliateCommissionService::class)->refreshForOrder($order->fresh());
            }
        } elseif ($transactionStatus === 'partial_refund') {
            // Refund sebagian belum mengurangi komisi otomatis; catat agar admin bisa menyesuaikan manual
            \Log::warning("Partial refund untuk order {$order->order_number}: komisi affiliate perlu ditinjau manual.");
        }

        return response()->json(['message' => 'OK']);
    }
}
