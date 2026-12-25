<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product;
use Illuminate\Http\Request;

class PromoController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $promoProducts = Product::published()
            ->whereNotNull('discount_price')
            ->with('category')
            ->latest('updated_at')
            ->get();

        $availableProducts = Product::published()
            ->whereNull('discount_price')
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('admin.promo.index', compact('promoProducts', 'availableProducts'));
    }

    /**
     * Set promo price for a product
     */
    public function setPromo(Request $request)
    {
        $request->validate([
            'product_id'     => 'required|exists:products,id',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->discount_type === 'percent') {
            $discountPrice = round($product->price * (1 - $request->discount_value / 100));
        } else {
            $discountPrice = $product->price - $request->discount_value;
        }

        if ($discountPrice < 0) $discountPrice = 0;

        $product->update(['discount_price' => $discountPrice]);

        return back()->with('success', "Promo berhasil diset untuk '{$product->name}' → " . formatRupiah($discountPrice));
    }

    /**
     * Remove promo from a product
     */
    public function removePromo(Product $product)
    {
        $product->update(['discount_price' => null]);
        return back()->with('success', "Promo dihapus dari '{$product->name}'.");
    }

    /**
     * Bulk set promo
     */
    public function bulkSetPromo(Request $request)
    {
        $request->validate([
            'product_ids'    => 'required|array|min:1',
            'product_ids.*'  => 'exists:products,id',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:1',
        ]);

        $count = 0;
        foreach ($request->product_ids as $id) {
            $product = Product::find($id);
            if (!$product) continue;

            if ($request->discount_type === 'percent') {
                $discountPrice = round($product->price * (1 - $request->discount_value / 100));
            } else {
                $discountPrice = $product->price - $request->discount_value;
            }

            if ($discountPrice < 0) $discountPrice = 0;
            $product->update(['discount_price' => $discountPrice]);
            $count++;
        }

        return back()->with('success', "Promo berhasil diset untuk {$count} produk.");
    }

    /**
     * Remove all promos
     */
    public function clearAll()
    {
        $count = Product::whereNotNull('discount_price')->update(['discount_price' => null]);
        return back()->with('success', "Semua promo dihapus ({$count} produk).");
    }
}
