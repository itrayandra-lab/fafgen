<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Category;
use App\Models\Ecommerce\Product;
use App\Models\Shop\Need;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends \App\Http\Controllers\Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withTrashed();

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('need')) {
            $query->whereJsonContains('needs', $request->need);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();
        $needs = Need::active()->orderBy('name')->get();

        return view('admin.product.index', compact('products', 'categories', 'needs'));
    }

    /**
     * Halaman isi berat semua produk sekaligus (gram, termasuk kemasan).
     * Berat dipakai menghitung ongkir, jadi nilai bawaan 200 g perlu diganti dengan berat asli.
     */
    public function weights()
    {
        $products = Product::with('category')->orderBy('name')->get();

        return view('admin.product.weights', compact('products'));
    }

    public function updateWeights(Request $request)
    {
        $data = $request->validate([
            'weights' => 'required|array',
            'weights.*' => 'required|integer|min:1|max:100000',
        ], [
            'weights.*.required' => 'Berat tidak boleh kosong.',
            'weights.*.integer' => 'Berat harus berupa angka bulat (gram).',
            'weights.*.min' => 'Berat minimal 1 gram.',
            'weights.*.max' => 'Berat maksimal 100.000 gram.',
        ]);

        $current = Product::whereIn('id', array_keys($data['weights']))->pluck('weight', 'id');

        $changed = 0;
        foreach ($data['weights'] as $id => $weight) {
            if ($current->has($id) && (int) $current[$id] !== (int) $weight) {
                Product::whereKey($id)->update(['weight' => (int) $weight]);
                $changed++;
            }
        }

        return redirect()->route('admin.products.weights')
            ->with('success', $changed > 0 ? "Berat {$changed} produk diperbarui." : 'Tidak ada perubahan berat.');
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        $needs = Need::active()->orderBy('name')->get();
        return view('admin.product.create', compact('categories', 'needs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'category_id'   => 'nullable|exists:categories,id',
            'brand'         => 'nullable|in:'.implode(',', array_keys(config('brands'))),
            'price'         => 'required|numeric|min:0',
            'discount_price'=> 'nullable|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'weight'        => 'required|integer|min:1', // Weight is now required for shipping calculation
            'lynk_id_link'  => 'nullable|url',
            'status'        => 'required|in:active,inactive,draft',
            'is_featured'   => 'boolean',
            'image'         => 'nullable|image|max:2048',
            'needs'         => 'nullable|array',
            'needs.*'       => 'string',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['cost_price'] = $data['cost_price'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 'active')->get();
        $needs = Need::active()->orderBy('name')->get();
        return view('admin.product.edit', compact('product', 'categories', 'needs'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'category_id'   => 'nullable|exists:categories,id',
            'brand'         => 'nullable|in:'.implode(',', array_keys(config('brands'))),
            'price'         => 'required|numeric|min:0',
            'discount_price'=> 'nullable|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'weight'        => 'required|integer|min:1', // Weight is now required for shipping calculation
            'lynk_id_link'  => 'nullable|url',
            'status'        => 'required|in:active,inactive,draft',
            'is_featured'   => 'boolean',
            'image'         => 'nullable|image|max:2048',
            'needs'         => 'nullable|array',
            'needs.*'       => 'string',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['cost_price'] = $data['cost_price'] ?? 0;

        if ($request->hasFile('image')) {
            if ($product->image && !str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function restore(int $id)
    {
        Product::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Produk berhasil dipulihkan.');
    }

    /**
     * Bulk activate selected products (via checkbox).
     * Excludes draft and testing products. Handles published/archived/inactive.
     */
    public function bulkActivate(Request $request)
    {
        $ids = $request->input('product_ids', []);

        if (empty($ids)) {
            return back()->with('error', 'Tidak ada produk yang dipilih.');
        }

        $products = Product::withTrashed()->whereIn('id', $ids)->get();

        // Restore trashed products (skip drafts and testing)
        $toRestore = $products->filter(
            fn($p) => $p->trashed() && $p->status !== 'draft' && !$this->isTestingProduct($p)
        );
        if ($toRestore->isNotEmpty()) {
            Product::onlyTrashed()->whereIn('id', $toRestore->pluck('id'))->update(['deleted_at' => null]);
        }

        // Normalize non-active, non-draft, non-testing products
        $toNormalize = $products->filter(
            fn($p) => !$p->trashed() && $p->status !== 'active' && $p->status !== 'draft' && !$this->isTestingProduct($p)
        );
        $updated = 0;
        if ($toNormalize->isNotEmpty()) {
            $updated = Product::whereIn('id', $toNormalize->pluck('id'))->update(['status' => 'active']);
        }

        return back()->with('success', "{$updated} produk berhasil diaktifkan.");
    }

    /**
     * Check if product name indicates a testing product.
     * Matches: "test", "testing", "uji", "percobaan" (case-insensitive).
     */
    private function isTestingProduct($product): bool
    {
        $name = strtolower($product->name ?? '');
        $keywords = ['test', 'testing', 'uji', 'percobaan'];
        foreach ($keywords as $keyword) {
            if (str_contains($name, $keyword)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Activate ALL non-draft, non-testing products (restore trashed + set active).
     * Handles all non-'active' statuses: published, archived, inactive.
     */
    public function activateAll()
    {
        $all = Product::withTrashed()->get();

        // Restore: trashed, not draft, not testing
        $toRestore = $all->filter(
            fn($p) => $p->trashed() && $p->status !== 'draft' && !$this->isTestingProduct($p)
        );

        // Normalize: not trashed, not 'active', not draft, not testing
        $toNormalize = $all->filter(
            fn($p) => !$p->trashed() && $p->status !== 'active' && $p->status !== 'draft' && !$this->isTestingProduct($p)
        );

        $restored = 0;
        if ($toRestore->isNotEmpty()) {
            $restored = Product::onlyTrashed()->whereIn('id', $toRestore->pluck('id'))->update(['deleted_at' => null]);
        }

        $updated = 0;
        if ($toNormalize->isNotEmpty()) {
            $updated = Product::whereIn('id', $toNormalize->pluck('id'))->update(['status' => 'active']);
        }

        $total = $restored + $updated;
        return back()->with('success', "Total {$total} produk berhasil diaktifkan ({$restored} dipulihkan dari trash, {$updated} status dinormalisasi ke active).");
    }
}
