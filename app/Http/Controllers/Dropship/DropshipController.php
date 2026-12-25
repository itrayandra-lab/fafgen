<?php

namespace App\Http\Controllers\Dropship;

use App\Http\Controllers\Controller;
use App\Models\Dropship\DropshipOrder;
use App\Models\Dropship\Dropshipper;
use App\Models\Ecommerce\Cart;
use App\Models\Ecommerce\Product;
use App\Services\MidtransService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DropshipController extends Controller
{
    protected MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Get dropshipper for current user (may be pending or active)
     */
    protected function getDropshipper(bool $activeOnly = false): \App\Models\Dropship\Dropshipper
    {
        $query = Dropshipper::where('user_id', Auth::id());

        if ($activeOnly) {
            $query->active();
        }

        $dropshipper = $query->first();

        // Sudah mendaftar tapi belum disetujui/disuspend: arahkan ke dashboard dengan pesan yang tepat
        if (!$dropshipper && $activeOnly) {
            $existing = Dropshipper::where('user_id', Auth::id())->first();
            if ($existing) {
                $msg = $existing->status === Dropshipper::STATUS_SUSPENDED
                    ? 'Akun Dropshipper kamu sedang disuspend. Hubungi tim FAFGEN.'
                    : 'Akun Dropshipper kamu masih menunggu persetujuan admin.';
                throw new HttpResponseException(redirect()->route('dropship.dashboard')->with('info', $msg));
            }
        }

        if (!$dropshipper) {
            // abort(redirect(...)) salah sintaks — abort() butuh HTTP code/exception.
            // Pakai HttpResponseException agar Laravel otomatis return redirect-nya
            // tanpa ubah signature return type method (dipanggil 9x dengan return Dropshipper).
            throw new HttpResponseException(
                redirect()->route('home')->with('error', 'Akses ditolak. Anda bukan dropshipper.')
            );
        }

        return $dropshipper;
    }

    /**
     * Dashboard Dropshipper
     */
    public function dashboard(Request $request)
    {
        $dropshipper = $this->getDropshipper(false);

        // Stats
        $stats = [
            'total_orders' => $dropshipper->orders()->count(),
            'pending_orders' => $dropshipper->orders()->where('payment_status', 'unpaid')->count(),
            'total_penjualan' => $dropshipper->orders()
                ->whereIn('payment_status', ['paid', 'confirmed'])
                ->sum('total'),
            'active_orders' => $dropshipper->orders()
                ->whereNotIn('status', ['delivered', 'cancelled'])
                ->count(),
        ];

        // Recent orders
        $recentOrders = $dropshipper->orders()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dropship.dashboard', compact('dropshipper', 'stats', 'recentOrders'));
    }

    /**
     * Daftar Pesanan
     */
    public function orders(Request $request)
    {
        $dropshipper = $this->getDropshipper(true); // require active

        $query = $dropshipper->orders()->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->paginate(10);

        return view('dropship.orders.index', compact('dropshipper', 'orders'));
    }

    /**
     * Detail Pesanan
     */
    public function showOrder(Request $request, string $orderNumber)
    {
        $dropshipper = $this->getDropshipper(true); // require active

        $order = DropshipOrder::where('order_number', $orderNumber)
            ->where('dropshipper_id', $dropshipper->id)
            ->firstOrFail();

        // Check Midtrans status if payment is still unpaid
        if ($order->payment_status === 'unpaid') {
            $this->midtrans->checkAndUpdateDropshipStatus($order);
            $order->refresh();
        }

        return view('dropship.orders.show', compact('dropshipper', 'order'));
    }

    /**
     * Checkout - Pilih Produk
     */
    public function checkoutIndex(Request $request)
    {
        $dropshipper = $this->getDropshipper(true); // require active
        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        $cartItems = $cart?->items ?? collect();

        // Calculate totals with dropshipper discount
        $items = [];
        $subtotal = 0;

        foreach ($cartItems as $item) {
            $product = $item->product;
            $originalPrice = $product->discount_price ?? $product->price;
            $dropshipPrice = round($originalPrice * (1 - $dropshipper->discount_percent / 100));

            $itemSubtotal = $dropshipPrice * $item->quantity;
            $subtotal += $itemSubtotal;

            $items[] = [
                'cart_item_id' => $item->id,
                'product_id' => $product->id,
                'name' => $product->name,
                'image' => $product->image_url,
                'original_price' => $originalPrice,
                'dropship_price' => $dropshipPrice,
                'quantity' => $item->quantity,
                'subtotal' => $itemSubtotal,
            ];
        }

        $discountAmount = $cartItems->sum(function ($item) {
            $product = $item->product;
            $originalPrice = $product->discount_price ?? $product->price;
            return ($originalPrice * $item->quantity) - ($item->subtotal);
        });

        return view('dropship.checkout.index', compact(
            'dropshipper',
            'items',
            'subtotal',
            'discountAmount'
        ));
    }

    /**
     * Proses Checkout - Simpan Pesanan & Redirect ke Midtrans
     */
    public function checkoutStore(Request $request)
    {
        $dropshipper = $this->getDropshipper(true); // require active

        $request->validate([
            'resi' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'platform_source' => 'nullable|string|max:50',
            'external_order_id' => 'nullable|string|max:100',
        ]);

        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('dropship.cart.index')
                ->with('error', __('messages.dropship_cart_empty'));
        }

        // Build items array
        $items = [];
        $subtotal = 0;

        foreach ($cart->items as $item) {
            $product = $item->product;
            $originalPrice = $product->discount_price ?? $product->price;
            $dropshipPrice = round($originalPrice * (1 - $dropshipper->discount_percent / 100));
            $itemSubtotal = $dropshipPrice * $item->quantity;

            $items[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_price' => $dropshipPrice,
                'quantity' => $item->quantity,
                'subtotal' => $itemSubtotal,
            ];

            $subtotal += $itemSubtotal;
        }

        // Minimum order (config/dropship.php)
        $minOrder = (int) config('dropship.min_order', 0);
        if ($minOrder > 0 && $subtotal < $minOrder) {
            return back()->with('error', 'Minimum pesanan dropship Rp ' . number_format($minOrder, 0, ',', '.') . '.');
        }

        // Upload resi
        $resiPath = $request->file('resi')->store('dropship/resi', 'local');

        // Calculate total
        $shippingCost = 0;
        $total = $subtotal + $shippingCost;

        $order = DropshipOrder::create([
            'order_number' => DropshipOrder::generateOrderNumber(),
            'dropshipper_id' => $dropshipper->id,
            'user_id' => Auth::id(),
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'discount_percent' => $dropshipper->discount_percent,
            'total' => $total,
            'resi_path' => $resiPath,
            'resi_filename' => $request->file('resi')->getClientOriginalName(),
            'platform_source' => $request->platform_source,
            'external_order_id' => $request->external_order_id,
            'payment_status' => DropshipOrder::PAYMENT_UNPAID,
            'status' => DropshipOrder::STATUS_PENDING_PAYMENT,
        ]);

        // Pesan stok produk; kalau tidak cukup, pesanan dibatalkan dan keranjang dibiarkan utuh
        try {
            \App\Services\StockService::reserveForDropship($order);
        } catch (\App\Services\InsufficientStockException $e) {
            $order->delete();
            \Illuminate\Support\Facades\Storage::disk('local')->delete($resiPath);

            return redirect()->back()->with('error', $e->getMessage());
        }

        // Clear cart
        $cart->items()->delete();

        // Generate Midtrans snap token
        $snapToken = $this->midtrans->createSnapTokenForDropship($order);
        $order->update(['snap_token' => $snapToken]);

        // Return view with snap token for popup payment
        return redirect()->route('dropship.orders.show', $order->order_number)
            ->with('snap_token', $snapToken)
            ->with('success', __('messages.dropship_order_success'));
    }

    /**
     * Bayar dengan Midtrans Popup
     */
    public function payWithMidtrans(Request $request, string $orderNumber)
    {
        $dropshipper = $this->getDropshipper(true); // require active

        $order = DropshipOrder::where('order_number', $orderNumber)
            ->where('dropshipper_id', $dropshipper->id)
            ->firstOrFail();

        if ($order->payment_status !== 'unpaid') {
            return redirect()->route('dropship.orders.show', $order->order_number)
                ->with('error', __('messages.payment_already_paid'));
        }

        // Check and update status first
        $this->midtrans->checkAndUpdateDropshipStatus($order);
        $order->refresh();

        if ($order->payment_status !== 'unpaid') {
            return redirect()->route('dropship.orders.show', $order->order_number)
                ->with('error', __('messages.payment_already_paid'));
        }

        // Generate new snap token if needed
        if (!$order->snap_token) {
            $snapToken = $this->midtrans->createSnapTokenForDropship($order);
            $order->update(['snap_token' => $snapToken]);
        }

        return view('dropship.orders.pay', compact('dropshipper', 'order'));
    }

    /**
     * Checkout berhasil - halaman konfirmasi
     */
    public function checkoutSuccess(Request $request, string $orderNumber)
    {
        $dropshipper = $this->getDropshipper(true); // require active

        $order = DropshipOrder::where('order_number', $orderNumber)
            ->where('dropshipper_id', $dropshipper->id)
            ->firstOrFail();

        return view('dropship.checkout.success', compact('dropshipper', 'order'));
    }

    /**
     * Catalog Produk untuk Dropshipper (harga dropship tampil di katalog toko)
     */
    public function catalog()
    {
        $this->getDropshipper(true); // require active

        return redirect()->route('shop.catalog');
    }

    /**
     * Profile Dropshipper
     */
    public function profile()
    {
        $this->getDropshipper(true); // require active

        return redirect()->route('profile.index');
    }

    /**
     * Foto resi pesanan: hanya pemilik pesanan atau admin.
     */
    public function resi(string $orderNumber)
    {
        $order = DropshipOrder::where('order_number', $orderNumber)->with('dropshipper')->firstOrFail();

        abort_unless(Auth::user()->isAdmin() || $order->dropshipper?->user_id == Auth::id(), 403);

        $path = $order->resiFilePath();
        abort_unless($path, 404);

        return response()->file($path, ['Cache-Control' => 'private, max-age=0, no-store']);
    }
}
