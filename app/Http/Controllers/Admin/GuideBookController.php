<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fafra\GuideSection;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class GuideBookController extends Controller
{
    private const RULES = ['title' => 'required|string|max:160', 'body' => 'required|string|max:8000', 'sort' => 'required|integer|min:0'];

    public function index()
    {
        return view('admin.fafra.guide', ['sections' => GuideSection::orderBy('sort')->get(), 'dibales' => setting('dibales_url')]);
    }

    public function save(Request $request)
    {
        $data = $request->validate(['dibales_url' => 'nullable|url:https|max:255']);
        SiteSetting::updateOrCreate(['key' => 'dibales_url'], ['value' => (string) ($data['dibales_url'] ?? ''), 'group' => 'fafra', 'is_active' => true]);

        return back()->with('success', 'Pengaturan disimpan.');
    }

    public function store(Request $request)
    {
        GuideSection::create($request->validate(self::RULES));

        return back()->with('success', 'Bagian buku ditambahkan.');
    }

    public function update(Request $request, GuideSection $section)
    {
        $section->update($request->validate(self::RULES));

        return back()->with('success', 'Bagian buku disimpan.');
    }

    public function destroy(GuideSection $section)
    {
        $section->delete();

        return back()->with('success', 'Bagian buku dihapus.');
    }
}
