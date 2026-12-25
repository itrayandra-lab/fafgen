<?php

namespace App\Http\Controllers\Front;

use App\Models\LinktreeLink;
use App\Models\LinktreePage;
use App\Models\Ecommerce\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LinktreeEditorController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $affiliate = auth()->user()->affiliate;
        if (!$affiliate) abort(403);

        $page = LinktreePage::where('affiliate_id', $affiliate->id)->first();

        // Auto-create page if not exists
        if (!$page) {
            $page = LinktreePage::create([
                'affiliate_id' => $affiliate->id,
                'slug' => $affiliate->referral_code,
                'display_name' => $affiliate->user->name,
                'tagline' => $affiliate->tier_label,
                'template' => 'dark',
                'font' => 'default',
                'accent_color' => '#c8956c',
                'bg_color' => '#1a0a2e',
            ]);

            // Add default Raylife store link
            LinktreeLink::create([
                'linktree_page_id' => $page->id,
                'title' => 'Belanja di Toko FAFGEN',
                'subtitle' => 'Skincare & Wellness terkurasi',
                'url' => url('/store'),
                'icon' => 'fa-bag-shopping',
                'icon_color' => '#c8956c',
                'type' => 'store',
                'is_featured' => true,
                'position' => 0,
            ]);
        }

        $page->load('links');
        $products = Product::published()->orderBy('name')->get(['id', 'name', 'slug', 'price']);

        return view('linktree.editor', compact('page', 'products'));
    }

    public function updateSettings(Request $request)
    {
        $affiliate = auth()->user()->affiliate;
        $page = LinktreePage::where('affiliate_id', $affiliate->id)->firstOrFail();

        $data = $request->validate([
            'display_name' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:150',
            'template' => 'required|in:dark,light',
            'font' => 'required|in:default,poppins,playfair,inter',
            'accent_color' => 'required|string|max:7',
            'bg_color' => 'required|string|max:7',
            'social_instagram' => 'nullable|url|max:255',
            'social_tiktok' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_whatsapp' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $updateData = [
            'display_name' => $data['display_name'],
            'tagline' => $data['tagline'],
            'template' => $data['template'],
            'font' => $data['font'],
            'accent_color' => $data['accent_color'],
            'bg_color' => $data['bg_color'],
            'social_links' => [
                'instagram' => $data['social_instagram'] ?? null,
                'tiktok' => $data['social_tiktok'] ?? null,
                'youtube' => $data['social_youtube'] ?? null,
                'whatsapp' => $data['social_whatsapp'] ?? null,
            ],
        ];

        if ($request->hasFile('avatar')) {
            if ($page->avatar) Storage::disk('public')->delete($page->avatar);
            $updateData['avatar'] = $request->file('avatar')->store('linktree-avatars', 'public');
        }

        $page->update($updateData);

        return back()->with('success', 'Pengaturan linktree berhasil disimpan.');
    }

    public function addLink(Request $request)
    {
        $affiliate = auth()->user()->affiliate;
        $page = LinktreePage::where('affiliate_id', $affiliate->id)->firstOrFail();

        $data = $request->validate([
            'title' => 'required|string|max:100',
            'subtitle' => 'nullable|string|max:150',
            'url' => 'required|url|max:500',
            'icon' => 'nullable|string|max:50',
            'type' => 'required|in:product,custom,store',
            'product_id' => 'nullable|exists:products,id',
            'is_featured' => 'nullable|boolean',
        ]);

        // If product type, auto-set URL to product page
        if ($data['type'] === 'product' && !empty($data['product_id'])) {
            $product = Product::find($data['product_id']);
            if ($product) {
                $data['url'] = route('product.show', $product->slug);
                $data['title'] = $data['title'] ?: $product->name;
            }
        }

        $maxPos = $page->links()->max('position') ?? 0;

        LinktreeLink::create([
            'linktree_page_id' => $page->id,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'url' => $data['url'],
            'icon' => $data['icon'] ?? 'fa-link',
            'icon_color' => '#c8956c',
            'type' => $data['type'],
            'product_id' => $data['product_id'] ?? null,
            'is_featured' => $data['is_featured'] ?? false,
            'position' => $maxPos + 1,
        ]);

        return back()->with('success', 'Link berhasil ditambahkan.');
    }

    public function deleteLink(LinktreeLink $link)
    {
        $affiliate = auth()->user()->affiliate;
        $page = LinktreePage::where('affiliate_id', $affiliate->id)->firstOrFail();

        if ($link->linktree_page_id !== $page->id) abort(403);

        $link->delete();
        return back()->with('success', 'Link berhasil dihapus.');
    }

    public function toggleLink(LinktreeLink $link)
    {
        $affiliate = auth()->user()->affiliate;
        $page = LinktreePage::where('affiliate_id', $affiliate->id)->firstOrFail();

        if ($link->linktree_page_id !== $page->id) abort(403);

        $link->update(['is_active' => !$link->is_active]);
        return back()->with('success', 'Link ' . ($link->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }
}
