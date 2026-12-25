<?php

namespace App\Http\Controllers\Shop;

use App\Models\Ecommerce\Cart;
use App\Models\Ecommerce\CartItem;
use App\Models\Ecommerce\Product;
use Illuminate\Http\Request;

class CartController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $cartItems = $this->getCartItems();
        $subtotal = $this->getCartSubtotal($cartItems);

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product = Product::published()->findOrFail($request->product_id);
        $quantity = (int) $request->quantity;

        // Jumlah di keranjang (termasuk yang sudah ada) tidak boleh melebihi stok
        $already = auth()->check()
            ? (int) CartItem::whereHas('cart', fn ($q) => $q->where('user_id', auth()->id()))->where('product_id', $product->id)->value('quantity')
            : (int) (session('cart.product_' . $product->id . '.quantity') ?? 0);
        if ($product->stock < 1 || $already + $quantity > $product->stock) {
            $msg = $product->stock < 1
                ? "{$product->name} sedang habis."
                : "Stok {$product->name} tinggal {$product->stock}" . ($already ? " ($already sudah ada di keranjangmu)." : '.');
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        // Jumlah di keranjang (termasuk yang sudah ada) tidak boleh melebihi stok
        $already = auth()->check()
            ? (int) CartItem::whereHas('cart', fn ($q) => $q->where('user_id', auth()->id()))->where('product_id', $product->id)->value('quantity')
            : (int) (session('cart.product_' . $product->id . '.quantity') ?? 0);
        if ($product->stock < 1 || $already + $quantity > $product->stock) {
            $msg = $product->stock < 1
                ? "{$product->name} sedang habis."
                : "Stok {$product->name} tinggal {$product->stock}" . ($already ? " ($already sudah ada di keranjangmu)." : '.');
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        if (auth()->check()) {
            $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
            $item = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            if ($item) {
                $item->increment('quantity', $quantity);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            }
        } else {
            $cart = session()->get('cart', []);
            $key = 'product_' . $product->id;

            if (isset($cart[$key])) {
                $cart[$key]['quantity'] += $quantity;
            } else {
                $cart[$key] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ];
            }

            session()->put('cart', $cart);
        }

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.cart_product_added'),
                'count' => cartCount(),
            ]);
        }

        return back()->with('success', __('messages.cart_product_added_success'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
            if ($cart) {
                $item = CartItem::with('product')->where('cart_id', $cart->id)->where('id', $id)->first();
                if ($item && $item->product && (int) $request->quantity > $item->product->stock) {
                    $msg = "Stok {$item->product->name} tinggal {$item->product->stock}.";
                    if ($request->expectsJson()) {
                        return response()->json(['success' => false, 'message' => $msg], 422);
                    }
                    return back()->with('error', $msg);
                }
                CartItem::where('cart_id', $cart->id)->where('id', $id)
                    ->update(['quantity' => $request->quantity]);
            }
        } else {
            $cart = session()->get('cart', []);
            $key = 'product_' . $id;
            if (isset($cart[$key])) {
                $cart[$key]['quantity'] = $request->quantity;
                session()->put('cart', $cart);
            }
        }

        if ($request->expectsJson()) {
            $cartItems = $this->getCartItems();
            return response()->json([
                'success' => true,
                'subtotal' => formatRupiah($this->getCartSubtotal($cartItems)),
                'count' => cartCount(),
            ]);
        }

        return back()->with('success', __('messages.cart_updated'));
    }

    public function remove(int $id)
    {
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
            if ($cart) {
                CartItem::where('cart_id', $cart->id)->where('id', $id)->delete();
            }
        } else {
            $cart = session()->get('cart', []);
            $key = 'product_' . $id;
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return back()->with('success', __('messages.cart_product_removed'));
    }

    public function toggle(Request $request, int $id)
    {
        $request->validate(['is_selected' => 'required|boolean']);

        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
            if ($cart) {
                CartItem::where('cart_id', $cart->id)->where('id', $id)
                    ->update(['is_selected' => $request->is_selected]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function count()
    {
        return response()->json(['count' => cartCount()]);
    }

    private function getCartItems(): array
    {
        $user = auth()->user();
        $activeMode = $user ? app(\App\Services\ModeService::class)->effectiveMode($user) : 'customer';

        if ($user) {
            $cart = Cart::where('user_id', auth()->id())
                ->with(['items.product.category'])
                ->first();

            if (!$cart) return [];

            return $cart->items->map(function ($item) use ($activeMode, $user) {
                $product = $item->product;
                $itemPrice = $this->getModePrice($product, $activeMode, $user);

                return [
                    'id' => $item->id,
                    'product' => $product,
                    'quantity' => $item->quantity,
                    'is_selected' => $item->is_selected,
                    'unit_price' => $itemPrice,
                    'subtotal' => $itemPrice * $item->quantity,
                ];
            })->toArray();
        }

        $sessionCart = session()->get('cart', []);
        $items = [];

        foreach ($sessionCart as $key => $data) {
            $product = Product::with('category')->find($data['product_id']);
            if ($product) {
                // Guest user: retail price (discount_price if available)
                $price = $product->discount_price ?? $product->price;
                $items[] = [
                    'id' => $data['product_id'],
                    'product' => $product,
                    'quantity' => $data['quantity'],
                    'unit_price' => $price,
                    'subtotal' => $data['quantity'] * $price,
                ];
            }
        }

        return $items;
    }

    private function getModePrice($product, string $activeMode, $user = null): float
    {
        $hetPrice = (float) $product->price;

        // Dropshipper: 85% of HET (15% discount), hanya saat mode dropshipper
        if ($activeMode === 'dropshipper' && $user && $user->isDropshipper()) {
            return round($hetPrice * 0.85);
        }

        // Employee: HANYA saat mode karyawan dan jatah transaksi bulan ini masih ada (default 60% = diskon 40%)
        $isEmployee = $user && $activeMode === 'employee' && app(\App\Services\ModeService::class)->employeeDiscountApplies($user);
        if ($isEmployee) {
            $rate = $user->employeeProfile?->employee_rate ?? 60;
            return round($hetPrice * ($rate / 100));
        }

        // Customer: harga toko; mitra FAFGEN: harga peringkatnya
        return \App\Services\Fafra\MemberPrice::for($user, $product, (float) ($product->discount_price ?? $product->price));
    }

    private function getCartSubtotal(array $cartItems): float
    {
        return array_sum(array_column($cartItems, 'subtotal'));
    }
}
