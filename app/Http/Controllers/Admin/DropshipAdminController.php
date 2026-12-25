<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dropship\DropshipOrder;
use App\Models\Dropship\Dropshipper;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DropshipAdminController extends Controller
{
    protected MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * List semua dropshipper
     */
    public function dropshippers(Request $request)
    {
        // Stats
        $stats = [
            'total' => Dropshipper::count(),
            'active' => Dropshipper::where('status', 'active')->count(),
            'pending' => Dropshipper::where('status', 'pending')->count(),
            'suspended' => Dropshipper::where('status', 'suspended')->count(),
            'total_orders_value' => DropshipOrder::whereIn('payment_status', ['paid', 'confirmed'])->sum('total'),
        ];

        $query = Dropshipper::with(['user', 'orders']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('q') && $request->q) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('email', 'like', '%' . $request->q . '%');
            })
            ->orWhere('store_name', 'like', '%' . $request->q . '%');
        }

        if ($request->has('platform') && $request->platform) {
            $query->where('platform', $request->platform);
        }

        $dropshippers = $query->withCount('orders')->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.dropshippers.index', compact('dropshippers', 'stats'));
    }

    /**
     * Detail dropshipper
     */
    public function showDropshipper(string $id)
    {
        $dropshipper = Dropshipper::with(['user', 'orders'])->findOrFail($id);

        return view('admin.dropshippers.show', compact('dropshipper'));
    }

    /**
     * Approve dropshipper
     */
    public function approveDropshipper(Request $request, string $id)
    {
        $dropshipper = Dropshipper::findOrFail($id);

        $dropshipper->update([
            'status' => Dropshipper::STATUS_ACTIVE,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->notes,
        ]);

        \App\Notifications\UserNotice::send($dropshipper->user, 'Akun Dropshipper disetujui', 'Selamat! Akun Dropshipper kamu sudah aktif. Switch ke mode Dropshipper untuk mulai belanja dengan harga khusus.', 'success');

        return redirect()->back()->with('success', __('messages.admin_dropshipper_approved'));
    }

    /**
     * Suspend dropshipper
     */
    public function suspendDropshipper(Request $request, string $id)
    {
        $dropshipper = Dropshipper::findOrFail($id);

        $dropshipper->update([
            'status' => Dropshipper::STATUS_SUSPENDED,
            'notes' => $request->notes ?? 'Disuspend oleh admin',
        ]);

        \App\Notifications\UserNotice::send($dropshipper->user, 'Akun Dropshipper disuspend', 'Akun Dropshipper kamu disuspend. Hubungi tim FAFGEN untuk informasi lebih lanjut.', 'error');

        return redirect()->back()->with('success', __('messages.admin_dropshipper_suspended'));
    }

    /**
     * ========================================
     * DROPSHIP ORDERS MANAGEMENT
     * ========================================
     */

    /**
     * List semua pesanan dropship
     */
    public function orders(Request $request)
    {
        // Stats
        $stats = [
            'total' => DropshipOrder::count(),
            'pending_payment' => DropshipOrder::where('status', 'pending_payment')->count(),
            'paid' => DropshipOrder::where('payment_status', 'paid')->orWhere('payment_status', 'confirmed')->count(),
            'shipped' => DropshipOrder::where('status', 'shipped')->count(),
            'total_value' => DropshipOrder::whereIn('payment_status', ['paid', 'confirmed'])->sum('total'),
        ];

        $query = DropshipOrder::with(['dropshipper.user', 'confirmedBy']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_status') && $request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->has('search') && $request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        // Default: show pending orders first
        $orders = $query->orderByRaw("FIELD(status, 'pending_payment', 'payment_submitted', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled')")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.dropship.orders.index', compact('orders', 'stats'));
    }

    /**
     * Detail pesanan dropship
     */
    public function showOrder(string $id)
    {
        $order = DropshipOrder::with(['dropshipper.user', 'confirmedBy'])->findOrFail($id);

        // Check payment status from Midtrans if still unpaid
        if ($order->payment_status === 'unpaid') {
            $this->midtrans->checkAndUpdateDropshipStatus($order);
            $order->refresh();
        }

        return view('admin.dropship.orders.show', compact('order'));
    }

    /**
     * Download resi dari dropshipper (resi TikTok/Shopee)
     */
    public function downloadResi(string $id)
    {
        $order = DropshipOrder::findOrFail($id);

        if (!$order->resi_path) {
            return back()->with('error', __('messages.admin_resi_not_found'));
        }

        $path = $order->resiFilePath();

        if (!$path) {
            return back()->with('error', __('messages.admin_resi_file_not_found'));
        }

        return response()->download($path, 'resi-' . $order->order_number . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }

    /**
     * Confirm payment (admin konfirmasi dropshipper sudah bayar)
     */
    public function confirmPayment(Request $request, string $id)
    {
        $order = DropshipOrder::findOrFail($id);

        if ($order->status === DropshipOrder::STATUS_CANCELLED || in_array($order->payment_status, ['paid', 'confirmed'], true)) {
            return back()->with('error', 'Pesanan ini sudah dibayar atau dibatalkan.');
        }

        $request->validate([
            'payment_amount' => 'nullable|numeric|min:0',
        ]);

        $order->update([
            'payment_status' => DropshipOrder::PAYMENT_CONFIRMED,
            'payment_confirmed_by' => auth()->id(),
            'payment_confirmed_at' => now(),
            'status' => DropshipOrder::STATUS_CONFIRMED,
            'payment_amount' => $request->payment_amount ?? $order->total,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', __('messages.admin_payment_confirmed'));
    }

    /**
     * Update shipping info & status shipped
     */
    public function updateShipping(Request $request, string $id)
    {
        $order = DropshipOrder::findOrFail($id);

        if (!in_array($order->status, [DropshipOrder::STATUS_CONFIRMED, DropshipOrder::STATUS_PROCESSING, DropshipOrder::STATUS_SHIPPED], true)) {
            return back()->with('error', 'Pesanan harus sudah dibayar sebelum dikirim.');
        }

        $request->validate([
            'shipping_courier' => 'required|string|max:50',
            'shipping_service' => 'nullable|string|max:50',
            'shipping_awb' => 'nullable|string|max:100',
        ]);

        $order->update([
            'shipping_courier' => $request->shipping_courier,
            'shipping_service' => $request->shipping_service,
            'shipping_awb' => $request->shipping_awb,
            'shipped_at' => now(),
            'status' => DropshipOrder::STATUS_SHIPPED,
            'admin_notes' => $request->admin_notes ? ($order->admin_notes . "\n" . $request->admin_notes) : $order->admin_notes,
        ]);

        return redirect()->back()->with('success', __('messages.admin_shipping_updated'));
    }

    /**
     * Mark as delivered
     */
    public function markDelivered(string $id)
    {
        $order = DropshipOrder::findOrFail($id);

        if ($order->status !== DropshipOrder::STATUS_SHIPPED) {
            return back()->with('error', 'Hanya pesanan yang sudah dikirim yang bisa ditandai selesai.');
        }

        $order->update([
            'status' => DropshipOrder::STATUS_DELIVERED,
        ]);

        return redirect()->back()->with('success', __('messages.admin_order_completed'));
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Request $request, string $id)
    {
        $order = DropshipOrder::findOrFail($id);

        if ($order->status !== DropshipOrder::STATUS_PENDING_PAYMENT && $order->status !== DropshipOrder::STATUS_PAYMENT_SUBMITTED) {
            return back()->with('error', 'Hanya pesanan yang belum dibayar yang bisa dibatalkan.');
        }

        $order->update([
            'status' => DropshipOrder::STATUS_CANCELLED,
            'admin_notes' => $request->notes ?? 'Dibatalkan oleh admin',
        ]);
        \App\Services\StockService::releaseForDropship($order);

        return redirect()->back()->with('success', __('messages.admin_order_cancelled'));
    }
}
