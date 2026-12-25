<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Ecommerce\Order;
use Illuminate\Http\Request;

class OrderController extends \App\Http\Controllers\Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'affiliate.user', 'items.product'])->latest();

        // Jenis pengiriman: lewat kurir atau ambil sendiri di pabrik (alurnya berbeda, jadi bisa dipisah)
        $kirim = in_array($request->kirim, ['kurir', 'ambil'], true) ? $request->kirim : null;
        $scope = fn ($q) => $kirim === 'ambil'
            ? $q->where('delivery_method', 'pickup')
            : ($kirim === 'kurir' ? $q->where(fn ($w) => $w->where('delivery_method', '!=', 'pickup')->orWhereNull('delivery_method')) : $q);
        $scope($query);

        if ($request->filled('status')) {
            // "confirmed" adalah data lama; dihitung sebagai diproses
            $request->status === 'processing'
                ? $query->whereIn('status', ['processing', 'confirmed'])
                : $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        // Angka tab mengikuti jenis pengiriman yang dipilih
        $statusCounts = ['all' => $scope(Order::query())->count()];
        foreach (['pending_payment', 'processing', 'shipped', 'delivered', 'cancelled'] as $st) {
            $statusCounts[$st] = $scope($st === 'processing' ? Order::whereIn('status', ['processing', 'confirmed']) : Order::where('status', $st))->count();
        }

        $pickupCount = Order::where('delivery_method', 'pickup')->count();
        $kirimCounts = ['all' => Order::count(), 'ambil' => $pickupCount, 'kurir' => Order::count() - $pickupCount];

        return view('admin.orders.index', compact('orders', 'statusCounts', 'kirim', 'kirimCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'affiliate.user']);

        // Auto-check payment status from Midtrans if not yet paid
        if (!in_array($order->payment_status, ['paid', 'refunded']) && $order->snap_token) {
            app(\App\Services\MidtransService::class)->checkAndUpdateStatus($order);
            $order->refresh();
        }

        $commission = AffiliateCommission::where('order_id', $order->id)->first();

        return view('admin.orders.show', compact('order', 'commission'));
    }

    public function track(Order $order, \App\Services\Shipping\ShipmentTracker $tracker)
    {
        return response()->json($tracker->syncOrder($order));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending_payment,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $new = $request->status;

        if ($oldStatus === 'cancelled') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak bisa dibuka lagi. Minta pelanggan memesan ulang.');
        }
        if ($oldStatus === $new) {
            return back()->with('success', 'Status pesanan tidak berubah.');
        }
        // Belum dibayar: hanya boleh dibatalkan. Dikirim atau selesai tanpa pembayaran adalah kesalahan yang mahal.
        if ($order->payment_status !== 'paid' && $new !== 'cancelled') {
            return back()->with('error', 'Pesanan ini belum dibayar, jadi belum bisa diproses atau dikirim.');
        }
        // Dikirim butuh nomor resi (pesanan ambil di pabrik tidak memakai resi)
        if ($new === 'shipped' && !$order->isPickup() && !$order->shipping_awb) {
            return back()->with('error', 'Isi nomor resi dulu di bagian pengiriman, status otomatis menjadi Dikirim setelah resi disimpan.');
        }
        // Barang sudah jalan: tidak dibatalkan dari sini (selesaikan lewat pengembalian/refund)
        if ($new === 'cancelled' && in_array($oldStatus, ['shipped', 'delivered'], true)) {
            return back()->with('error', 'Pesanan sudah dikirim, tidak bisa dibatalkan dari sini. Tangani lewat pengembalian dan refund.');
        }

        $data = ['status' => $new];
        if ($new === 'shipped' && !$order->shipped_at) {
            $data['shipped_at'] = now();
        }
        if ($new === 'delivered') {
            $data['delivered_at'] = now();
        }
        if ($new === 'cancelled') {
            $data['cancelled_at'] = now();
            $data['cancellation_reason'] = $order->cancellation_reason ?: 'Dibatalkan oleh admin';
        }
        $order->update($data);

        // Pesanan dibatalkan: stok dan voucher kembali, penjualan affiliate berkurang. Jika periodenya sudah ditutup,
        // komisi dihitung ulang (pending diperbarui, yang sudah disetujui/dibayar jadi penyesuaian).
        if ($new === 'cancelled') {
            \App\Services\OrderLifecycle::release($order);
            app(\App\Services\AffiliateCommissionService::class)->refreshForOrder($order->fresh());
            app(\App\Services\PosService::class)->updateTransactionStatus($order, 'cancelled');

            if ($order->payment_status === 'paid') {
                return back()->with('success', 'Pesanan dibatalkan. Uang pelanggan sudah masuk, jadi jangan lupa refund lewat dashboard Midtrans.');
            }
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Update shipping information (courier, service, AWB)
     */
    public function updateShipping(Request $request, Order $order)
    {
        // Trim AWB sebelum validasi supaya regex tidak reject spasi pinggir.
        // (Laravel validasi jalan sebelum method body — jadi trim harus di sini.)
        if ($request->has('shipping_awb') && is_string($request->input('shipping_awb'))) {
            $request->merge(['shipping_awb' => trim($request->input('shipping_awb'))]);
        }

        // Validasi soft: Kurir & Service tidak required (hidden dari form, sudah fixed dari checkout).
        $request->validate([
            'shipping_courier' => ['sometimes', 'nullable', 'string', 'max:50', \Illuminate\Validation\Rule::in(array_merge(config('rajaongkir.supported_couriers', []), [strtolower((string) $order->shipping_courier)]))],
            'shipping_service' => 'sometimes|nullable|string|max:50',
            'shipping_awb'     => 'sometimes|nullable|string|max:100|regex:/^[A-Za-z0-9\-]+$/',
        ], [
            'shipping_awb.regex' => __('messages.admin_resi_format_invalid') ?? 'No. Resi hanya boleh huruf, angka, dan tanda strip (-).',
        ]);

        // Normalize AWB: uppercase (sudah di-trim di atas). Empty string → null.
        $awb = $request->shipping_awb !== null ? strtoupper($request->shipping_awb) : null;
        if ($awb === '') {
            $awb = null;
        }

        $data = [];

        // Kurir & Service hanya di-update kalau field dikirim (mereka sekarang hidden input
        // berisi nilai existing, jadi selalu terkirim dan nilainya tetap sama — idempotent).
        if ($request->filled('shipping_courier')) {
            $data['shipping_courier'] = strtolower($request->shipping_courier);
            // Kurir diganti dari pilihan pembeli: layanan lama (mis. REG) milik kurir lain, jadi dikosongkan
            if ($data['shipping_courier'] !== strtolower((string) $order->shipping_courier)) {
                $data['shipping_service'] = null;
                \Illuminate\Support\Facades\Cache::forget("track:{$order->id}:" . $order->shipping_awb);
            }
        }
        if ($request->filled('shipping_service')) {
            $data['shipping_service'] = $request->shipping_service;
        }

        if ($awb && ($order->payment_status !== 'paid' || $order->status === 'cancelled')) {
            return back()->with('error', 'Resi hanya bisa diisi untuk pesanan yang sudah dibayar dan belum dibatalkan.');
        }

        // If AWB is provided, set it and mark as shipped
        if ($awb) {
            $data['shipping_awb'] = $awb;

            // Auto-set status to shipped if not already
            if (!in_array($order->status, ['shipped', 'delivered'])) {
                $data['status'] = 'shipped';
                $data['shipped_at'] = now();
            }
        }

        $previousAwb = $order->shipping_awb;
        $order->update($data);

        // Flash message spesifik
        if ($awb && isset($data['status']) && $data['status'] === 'shipped') {
            $message = __('messages.admin_shipping_updated_with_shipped');
        } elseif ($awb) {
            $message = __('messages.admin_resi_updated') ?? 'No. Resi berhasil diperbarui.';
        } else {
            $message = __('messages.admin_shipping_updated');
        }

        // Resi baru: langsung diperiksa ke kurir supaya salah input ketahuan sekarang, bukan setelah pelanggan komplain
        $warning = null;
        if ($awb && $awb !== $previousAwb) {
            $check = app(\App\Services\Shipping\ShipmentTracker::class)->track($order->fresh(), true);
            if (!empty($check['invalid'])) {
                $warning = 'Resi tersimpan, tapi ' . lcfirst($check['message']);
            }
        }

        return back()->with('success', $message)->with($warning ? ['error' => $warning] : []);
    }
}
