<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\Ecommerce\Product;
use App\Models\Fafra\Article;
use App\Models\Fafra\Tier;
use App\Services\Fafra\Plan;
use Illuminate\Http\Request;

class FafraPageController extends Controller
{
    public const INFO = ['tentang', 'kode-etik', 'faq'];

    public function opportunity()
    {
        return view('fafra.opportunity', ['tiers' => Tier::byLevel()]);
    }

    /** Provinsi per wilayah, untuk direktori Cari Mitra. */
    public const PROVINCES = [
        'Sumatra' => ['Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi', 'Bengkulu', 'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Lampung'],
        'Jawa' => ['Banten', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur'],
        'Bali & Nusa Tenggara' => ['Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur'],
        'Kalimantan' => ['Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara'],
        'Sulawesi' => ['Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara'],
        'Maluku & Papua' => ['Maluku', 'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan'],
    ];

    public function finder(Request $request)
    {
        $input = $request->validate(['kota' => 'nullable|string|max:80', 'provinsi' => 'nullable|string|max:80']);
        $city = trim((string) ($input['kota'] ?? ''));
        $province = trim((string) ($input['provinsi'] ?? ''));

        // Hanya mitra aktif yang menyetujui ditampilkan.
        $listed = Affiliate::active()->where('listed_in_finder', true);
        $counts = (clone $listed)->whereNotNull('province')->selectRaw('province, count(*) as total')->groupBy('province')->pluck('total', 'province');

        $partners = (clone $listed)
            ->when($city !== '', function ($query) use ($city) {
                $like = '%'.addcslashes($city, '%_\\').'%';
                $query->where(fn ($where) => $where->where('city', 'like', $like)->orWhere('province', 'like', $like));
            })
            ->when($province !== '', fn ($query) => $query->where('province', $province))
            ->with('user')->orderBy('province')->orderBy('city')->orderByDesc('rank_level')->take(120)->get();

        return view('fafra.finder', [
            'partners' => $partners, 'city' => $city, 'province' => $province, 'counts' => $counts,
            'regions' => self::PROVINCES, 'tiers' => Tier::byLevel(),
        ]);
    }

    public function info(string $page)
    {
        return view('fafra.info.'.$page);
    }

    public function articles(Request $request)
    {
        $category = $request->query('kategori');
        $category = is_string($category) ? $category : null;

        return view('fafra.articles', [
            'articles' => Article::published()->when($category, fn ($query) => $query->where('category', $category))->latest('published_at')->paginate(9)->withQueryString(),
            'categories' => Article::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'category' => $category,
        ]);
    }

    public function article(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        $related = Article::published()->whereKeyNot($article->getKey())
            ->orderByRaw('category = ? desc', [(string) $article->category])->latest('published_at')->take(3)->get();

        return view('fafra.article', ['article' => $article, 'related' => $related]);
    }

    /** Produk yang sedang berharga promo. */
    public function promo()
    {
        abort_unless(Plan::enabled(), 404);

        $products = Product::published()->whereNotNull('discount_price')->where('discount_price', '>', 0)
            ->whereColumn('discount_price', '<', 'price')->with('category')->orderBy('name')->get();

        return view('fafra.promo', ['products' => $products]);
    }

    public function bundles()
    {
        abort_unless(Plan::enabled(), 404);

        return view('fafra.bundles', ['products' => $this->bundleProducts()]);
    }

    public function catalogue()
    {
        abort_unless(Plan::enabled(), 404);

        $groups = Product::published()->with('category')->orderBy('name')->get()
            ->groupBy(fn (Product $product) => $product->category?->name ?? 'Lainnya')->sortKeys();

        return view('fafra.catalogue', ['groups' => $groups]);
    }

    public function join()
    {
        abort_unless(Plan::enabled(), 404);

        return view('fafra.join', ['tiers' => Tier::byLevel(), 'packs' => $this->bundleProducts()->take(3)]);
    }

    private function bundleProducts()
    {
        return Product::published()->whereHas('category', fn ($query) => $query->where('name', 'like', 'Paket%'))
            ->with('category')->orderBy('price')->get();
    }

    /** Halaman contoh sistem desain. */
    public function identity()
    {
        abort_unless(Plan::enabled(), 404);

        return view('fafra.identity');
    }
}
