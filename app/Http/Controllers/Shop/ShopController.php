<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Content\Slider;
use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Product;
use App\Models\Fafra\Article;
use App\Models\Fafra\Tier;
use App\Models\Shop\Need;
use App\Services\Fafra\Plan;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Needs-based category mapping.
     * Maps need labels to category slugs for filtering.
     */
    private array $needsMap = [
        'bayi' => ['babylatory'],
        'ibu-hamil' => ['mommylatory', 'beautylatory'],
        'anak' => ['sun-and-moon'],
        'laki-laki' => ['dermond'],
        'wanita' => ['adhwa', 'momalaya', 'eggshellent', 'cosmetory', 'creya', 'dermalink', 'sheluna', 'lueciellederm'],
    ];

    public function index()
    {
        $featuredProducts = Product::published()
            ->featured()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('status', 'active')
            ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->get();

        $sliders = Slider::active()->get();
        $storeBanners = $sliders->map(fn ($s) => (object) [
            'image_url' => $s->image_url,
            'link' => $s->link ?: route('shop.catalog'),
            'label' => $s->label ?? 'Banner',
        ]);

        if (Plan::enabled()) {
            $categories = $categories->where('products_count', '>', 0);
            $tiers = Tier::byLevel();

            $articles = Article::published()->latest('published_at')->take(3)->get();

            return view('fafra.home', compact('featuredProducts', 'categories', 'tiers', 'articles'));
        }

        return view('shop.index', compact(
            'featuredProducts',
            'categories',
            'storeBanners',
        ));
    }

    public function catalog(Request $request)
    {
        // Drop array-valued params (?sort[]=x) so the filters and the view only ever see strings.
        $request->query->replace(array_filter($request->query->all(), 'is_string'));

        $query = Product::published()->with('category');

        // Filter by category (brand)
        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        // Filter by needs (group of categories)
        if ($request->filled('needs')) {
            $needsKey = $request->needs;
            // Prioritize database needs, fallback to hardcoded map
            $need = Need::active()->where('slug', $needsKey)->first();
            if ($need && ! empty($need->brands)) {
                $query->whereHas('category', fn ($q) => $q->whereIn('slug', $need->brands));
            } elseif (isset($this->needsMap[$needsKey])) {
                $query->whereHas('category', fn ($q) => $q->whereIn('slug', $this->needsMap[$needsKey]));
            }
        }

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort
        match ($request->get('sort', 'terbaru')) {
            'harga_asc' => $query->orderByRaw('COALESCE(discount_price, price) ASC'),
            'harga_desc' => $query->orderByRaw('COALESCE(discount_price, price) DESC'),
            'nama_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('status', 'active')
            ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->get();

        $activeCategory = null;
        $activeNeeds = null;
        if ($request->filled('kategori')) {
            $activeCategory = Category::where('slug', $request->kategori)->first();
        }
        if ($request->filled('needs')) {
            $activeNeeds = $request->needs;
        }

        $needs = Need::active()->orderBy('name')->get();

        return view('shop.catalog', compact('products', 'categories', 'activeCategory', 'activeNeeds', 'needs'));
    }

    public function show(string $slug)
    {
        $product = Product::published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::published()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $view = Plan::enabled() ? 'fafra.product' : 'shop.show';

        return view($view, compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:2|max:100']);

        return redirect()->route('catalog', ['q' => $request->q]);
    }
}
