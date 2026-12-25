<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product;
use Illuminate\Support\Facades\Cache;

/**
 * Feed publik produk pilihan (produk berstatus aktif yang ditandai Featured oleh admin).
 * Dipakai landing Raylife agar nama, harga, foto, dan stok selalu sama dengan toko, tanpa input ganda.
 * Hanya data yang memang tampil di toko; tidak ada data pengguna.
 */
class CuratedFeedController extends Controller
{
    private const TTL_SECONDS = 300;

    public function index()
    {
        $payload = Cache::remember('curated-feed:v1', self::TTL_SECONDS, fn () => $this->build());

        return response()->json($payload)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Cache-Control', 'public, max-age=' . self::TTL_SECONDS);
    }

    private function build(): array
    {
        $products = Product::published()
            ->featured()
            ->where('stock', '>', 0)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        return [
            'updated_at' => now()->toIso8601String(),
            'catalog_url' => route('shop.catalog'),
            'products' => $products->map(function (Product $p) {
                $onSale = $p->discount_price !== null && (float) $p->discount_price < (float) $p->price;

                return [
                    'name'         => $p->name,
                    'slug'         => $p->slug,
                    'category'     => $p->category?->name,
                    'price'        => (int) round((float) ($onSale ? $p->discount_price : $p->price)),
                    'normal_price' => $onSale ? (int) round((float) $p->price) : null,
                    'image'        => $p->image_url,
                    'url'          => route('shop.product.show', $p->slug),
                    'needs'        => array_values((array) $p->needs),
                ];
            })->values()->all(),
        ];
    }
}
