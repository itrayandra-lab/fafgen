<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product;
use Illuminate\View\View;

class BrandPageController extends Controller
{
    public function show(string $slug): View
    {
        $brand = config("brands.{$slug}");
        abort_if(! $brand, 404);

        $products = Product::published()->with('category')->where('brand', $slug)
            ->orderByDesc('is_featured')->orderBy('name')->get();

        return view('fafra.brand', [
            'slug' => $slug,
            'brand' => $brand,
            'popular' => $products->where('is_featured', true)->take(4),
            'products' => $products,
        ]);
    }
}
