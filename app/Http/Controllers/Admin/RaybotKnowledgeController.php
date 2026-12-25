<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\RaybotKnowledge;
use Illuminate\Http\Request;

/** Admin mengedit apa yang diketahui Raybot tentang FAFGEN, tanpa deploy ulang. */
class RaybotKnowledgeController extends Controller
{
    public function index()
    {
        $custom = SiteSetting::get(RaybotKnowledge::SETTING_KEY);
        $usingCustom = filled($custom);
        $text = $usingCustom ? (string) $custom : RaybotKnowledge::defaultTemplate();
        $preview = RaybotKnowledge::render($text);

        return view('admin.raybot.index', compact('text', 'usingCustom', 'preview'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(['knowledge' => 'required|string|min:200|max:12000']);

        SiteSetting::updateOrCreate(
            ['key' => RaybotKnowledge::SETTING_KEY],
            ['value' => $data['knowledge'], 'group' => 'raybot', 'description' => 'Pengetahuan Raybot tentang FAFGEN', 'is_active' => true]
        );

        return back()->with('success', 'Pengetahuan Raybot disimpan. Berlaku langsung di percakapan berikutnya.');
    }

    public function reset()
    {
        SiteSetting::where('key', RaybotKnowledge::SETTING_KEY)->delete();

        return back()->with('success', 'Dikembalikan ke teks bawaan.');
    }
}
