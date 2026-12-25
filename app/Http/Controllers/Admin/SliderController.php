<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Content\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SliderController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('position')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label'    => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link'     => 'nullable|string|max:500',
            'status'   => 'required|in:active,inactive',
            'position' => 'nullable|integer|min:0',
            'image'    => 'required|image|max:4096',
        ]);

        $path = $request->file('image')->store('sliders', 'public');

        Slider::create([
            'label'    => $data['label'],
            'subtitle' => $data['subtitle'] ?? null,
            'link'     => $data['link'] ?? null,
            'status'   => $data['status'],
            'position' => $data['position'] ?? 0,
            'image'    => $path,
        ]);

        return back()->with('success', 'Banner berhasil ditambahkan.');
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'label'    => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link'     => 'nullable|string|max:500',
            'status'   => 'required|in:active,inactive',
            'position' => 'nullable|integer|min:0',
            'image'    => 'nullable|image|max:4096',
        ]);

        $updateData = [
            'label'    => $data['label'],
            'subtitle' => $data['subtitle'] ?? null,
            'link'     => $data['link'] ?? null,
            'status'   => $data['status'],
            'position' => $data['position'] ?? $slider->position,
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            $updateData['image'] = $request->file('image')->store('sliders', 'public');
        }

        $slider->update($updateData);

        return back()->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        // Also clean up any media table entries
        Media::where('model_type', 'App\Models\Slider')
            ->where('model_id', $slider->id)
            ->delete();

        $slider->delete();

        return back()->with('success', 'Banner berhasil dihapus.');
    }
}
