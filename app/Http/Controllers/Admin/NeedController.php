<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\Need;
use App\Models\Ecommerce\Category;
use Illuminate\Http\Request;

class NeedController extends Controller
{
    public function index()
    {
        $needs = Need::latest()->paginate(20);
        $categories = Category::where('status', 'published')->orderBy('name')->get();
        return view('admin.needs.index', compact('needs', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255|unique:needs,name',
            'brands'    => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        // Parse comma-separated brands into JSON
        if (!empty($data['brands'])) {
            $brands = array_filter(array_map('trim', explode(',', $data['brands'])));
            $data['brands'] = json_encode($brands);
        } else {
            $data['brands'] = null;
        }

        Need::create($data);
        return back()->with('success', 'Kebutuhan berhasil ditambahkan.');
    }

    public function update(Request $request, Need $need)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255|unique:needs,name,' . $need->id,
            'brands'    => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        if (!empty($data['brands'])) {
            $brands = array_filter(array_map('trim', explode(',', $data['brands'])));
            $data['brands'] = json_encode($brands);
        } else {
            $data['brands'] = null;
        }

        $need->update($data);
        return back()->with('success', 'Kebutuhan berhasil diperbarui.');
    }

    public function destroy(Need $need)
    {
        $need->delete();
        return back()->with('success', 'Kebutuhan berhasil dihapus.');
    }
}
