<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class BrandController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $brands = Category::withCount('products')->latest()->get();
        return view('admin.product.brand', compact('brands'));
    }

    /**
     * AJAX: Create brand with optional image.
     * POST /admin/api/brands
     */
    public function apiStore(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255|unique:categories,name',
            'image' => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['status'] = 'active';

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('brands', 'public');
            Log::info('BRAND API STORE - image saved', ['path' => $imagePath]);
        }

        $data['image'] = $imagePath;

        $category = Category::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Brand berhasil ditambahkan.',
            'brand' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'image' => $category->image,
                'image_url' => $category->image_url,
                'products_count' => 0,
            ],
        ]);
    }

    /**
     * AJAX: Update brand image only.
     * POST /admin/api/brands/{id}/image
     */
    public function apiUpdateImage(Request $request, Category $brand)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        // Delete old image
        if ($brand->image) {
            Storage::disk('public')->delete($brand->image);
        }

        $imagePath = $request->file('image')->store('brands', 'public');
        $brand->update(['image' => $imagePath]);

        Log::info('BRAND API UPDATE IMAGE - saved', ['brand_id' => $brand->id, 'path' => $imagePath]);

        return response()->json([
            'success' => true,
            'message' => 'Logo berhasil diupload.',
            'brand' => [
                'id' => $brand->id,
                'name' => $brand->name,
                'image' => $brand->image,
                'image_url' => $brand->image_url,
                'products_count' => $brand->products_count,
            ],
        ]);
    }

    // ── Original non-AJAX methods (kept for compatibility) ──
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255|unique:categories,name',
            'image' => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['status'] = 'active';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        Category::create($data);
        return back()->with('success', 'Brand berhasil ditambahkan.');
    }

    public function update(Request $request, Category $brand)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255|unique:categories,name,' . $brand->id,
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        $brand->update($data);
        return back()->with('success', 'Brand berhasil diperbarui.');
    }
}
