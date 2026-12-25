<?php

namespace App\Http\Controllers\Shop;

use App\Models\Ecommerce\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class OrderController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $groups = [
            'belum-bayar' => ['pending_payment'],
            'diproses'    => ['confirmed', 'processing'],
            'dikirim'     => ['shipped'],
            'selesai'     => ['delivered'],
            'batal'       => ['cancelled', 'expired'],
        ];
        $filter = request('status');
        $filter = array_key_exists((string) $filter, $groups) ? $filter : '';

        $orders = Order::where('user_id', auth()->id())
            ->when($filter !== '', fn ($q) => $q->whereIn('status', $groups[$filter]))
            ->with('items.product')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // jumlah per tab (satu query)
        $byStatus = Order::where('user_id', auth()->id())->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
        $counts = ['' => $byStatus->sum()];
        foreach ($groups as $key => $statuses) {
            $counts[$key] = collect($statuses)->sum(fn ($s) => (int) ($byStatus[$s] ?? 0));
        }

        return view('orders.index', compact('orders', 'filter', 'counts'));
    }

    /** Status pembayaran (JSON). Menanyakan ke Midtrans bila belum lunas, dipakai halaman yang menunggu konfirmasi. */
    public function status(string $orderNumber, MidtransService $midtrans)
    {
        $order = Order::where('order_number', $orderNumber)->where('user_id', auth()->id())->firstOrFail();

        if (!in_array($order->payment_status, ['paid', 'refunded']) && $order->status !== 'cancelled' && $order->snap_token) {
            $midtrans->checkAndUpdateStatus($order);
            $order->refresh();
        }

        return response()->json([
            'paid' => $order->payment_status === 'paid',
            'cancelled' => $order->status === 'cancelled',
            'label' => $order->status_label,
        ]);
    }

    /** Perjalanan paket (JSON) untuk pemilik pesanan. Paket yang sudah sampai menandai pesanan Selesai otomatis. */
    public function track(string $orderNumber, \App\Services\Shipping\ShipmentTracker $tracker)
    {
        $order = Order::where('order_number', $orderNumber)->where('user_id', auth()->id())->firstOrFail();

        return response()->json($tracker->syncOrder($order));
    }

    public function show(string $orderNumber, MidtransService $midtrans)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items.product'])
            ->firstOrFail();

        // Auto-check if payment is expired
        $this->checkAndCancelExpiredOrder($order);
        $order->refresh();

        // Auto-check payment status from Midtrans if not yet paid
        if (!in_array($order->payment_status, ['paid', 'refunded']) && $order->snap_token) {
            $midtrans->checkAndUpdateStatus($order);
            $order->refresh();
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Order success / thank you page after checkout.
     */
    public function success(string $orderNumber, MidtransService $midtrans)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Auto-check if payment is expired
        $this->checkAndCancelExpiredOrder($order);
        $order->refresh();

        // Auto-check payment status from Midtrans if not yet paid
        if (!in_array($order->payment_status, ['paid', 'refunded']) && $order->snap_token) {
            $midtrans->checkAndUpdateStatus($order);
            $order->refresh();
        }

        // Eager load items
        $order->load('items');

        return view('orders.success', compact('order'));
    }

    /**
     * Cancel order with reason
     */
    public function cancel(string $orderNumber, Request $request)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Only allow cancelling pending payment orders
        if ($order->status !== 'pending_payment' || $order->payment_status !== 'unpaid') {
            return back()->with('error', __('messages.order_cannot_be_cancelled'));
        }

        $request->validate([
            'cancellation_reason' => 'required|string|min:5|max:500',
        ]);

        // Kembalikan stok yang dipesan saat pesanan dibuat (sekali saja)
        \App\Services\OrderLifecycle::release($order);

        // Cancel the order
        $order->update([
            'status' => 'cancelled',
            'payment_status' => 'failed',
            'cancelled_at' => now(),
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        \Log::info("Order {$order->order_number} cancelled by user: {$request->cancellation_reason}");

        return back()->with('success', __('messages.order_cancelled_success'));
    }

    /**
     * Check and cancel order if payment is expired
     */
    private function checkAndCancelExpiredOrder(Order $order): void
    {
        // Only check pending payment orders
        if ($order->status !== 'pending_payment' || $order->payment_status !== 'unpaid') {
            return;
        }

        // Check if payment deadline has passed
        if (!$order->payment_expired_at || now()->lt($order->payment_expired_at)) {
            return;
        }

        // Kembalikan stok yang dipesan saat pesanan dibuat (sekali saja)
        \App\Services\OrderLifecycle::release($order);

        // Cancel the order
        $order->update([
            'status' => 'cancelled',
            'payment_status' => 'failed',
            'cancelled_at' => now(),
            'cancellation_reason' => 'Pembayaran kadaluarsa (batas pembayaran 24 jam telah lewat)',
        ]);

        \Log::info("Order {$order->order_number} auto-cancelled due to expired payment deadline");
    }
}
