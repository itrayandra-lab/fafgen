<?php

namespace App\Http\Controllers;

use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Product;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    private const TTL = 3600;

    private const PAGES = ['shop.catalog', 'guide.index', 'contact.index', 'legal.shipping', 'legal.returns', 'legal.privacy', 'legal.terms'];

    public function sitemap()
    {
        $xml = Cache::remember('seo:sitemap', self::TTL, function () {
            $urls = [['loc' => route('shop.index'), 'lastmod' => Product::published()->max('updated_at')]];

            foreach (self::PAGES as $name) {
                $urls[] = ['loc' => route($name), 'lastmod' => null];
            }

            foreach ($this->categories() as $category) {
                $urls[] = ['loc' => route('shop.catalog', ['kategori' => $category->slug]), 'lastmod' => $category->updated_at];
            }

            foreach (Product::published()->whereNotNull('slug')->orderBy('id')->get(['slug', 'updated_at']) as $product) {
                $urls[] = ['loc' => route('shop.product.show', $product->slug), 'lastmod' => $product->updated_at];
            }

            $body = '';
            foreach ($urls as $url) {
                $body .= '<url><loc>' . e($url['loc']) . '</loc>'
                    . ($url['lastmod'] ? '<lastmod>' . \Illuminate\Support\Carbon::parse($url['lastmod'])->toAtomString() . '</lastmod>' : '')
                    . "</url>\n";
            }

            return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" . $body . '</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8', 'Cache-Control' => 'public, max-age=' . self::TTL]);
    }

    public function llms()
    {
        $text = Cache::remember('seo:llms', self::TTL, function () {
            $lines = [
                '# FAFGEN',
                '',
                '> Toko online resmi FAFGEN yang menjual produk perawatan kulit, kosmetik, dari brand pilihan FAFGEN. Harga dalam Rupiah, pembayaran lewat Midtrans, dan pesanan dikirim dengan kurir ekspedisi.',
                '',
                '## Halaman utama',
                '- [Beranda toko](' . route('shop.index') . ')',
                '- [Katalog semua produk](' . route('shop.catalog') . ')',
                '- [Panduan belanja](' . route('guide.index') . ')',
                '- [Pengiriman dan pembayaran](' . route('legal.shipping') . ')',
                '- [Kebijakan pengembalian](' . route('legal.returns') . ')',
                '- [Kontak](' . route('contact.index') . ')',
                '',
                '## Brand',
            ];

            foreach ($this->categories() as $category) {
                $lines[] = '- [' . $category->name . '](' . route('shop.catalog', ['kategori' => $category->slug]) . '): ' . $category->products_count . ' produk';
            }

            $lines[] = '';
            $lines[] = '## Produk pilihan';

            $products = Product::published()->whereNotNull('slug')->with('category')
                ->orderByDesc('is_featured')->latest()->take(30)->get();

            foreach ($products as $product) {
                $lines[] = '- [' . $product->name . '](' . route('shop.product.show', $product->slug) . '): '
                    . formatRupiah($product->discount_price ?? $product->price)
                    . ($product->category ? ', ' . $product->category->name : '')
                    . ($product->stock > 0 ? '' : ', stok habis');
            }

            return implode("\n", $lines) . "\n";
        });

        return response($text, 200, ['Content-Type' => 'text/plain; charset=utf-8', 'Cache-Control' => 'public, max-age=' . self::TTL]);
    }

    private function categories()
    {
        return Category::where('status', 'active')
            ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('name')
            ->get()
            ->where('products_count', '>', 0);
    }
}
