<?php

namespace App\Http\Controllers\Front;

use App\Models\Ecommerce\Product;
use App\Models\Content\Slider;

class LandingController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $sliders = Slider::active()->get();

        $featuredProducts = Product::published()
            ->with('category')
            ->orderBy('created_at', 'DESC')
            ->take(6)
            ->get();

        return view('home.index', compact('sliders', 'featuredProducts'));
    }
}