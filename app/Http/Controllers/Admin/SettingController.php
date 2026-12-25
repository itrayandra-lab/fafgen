<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\AffiliateSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->groupBy('group');

        // Get commission and tier settings
        $commissionSettings = AffiliateSettings::allByGroup(AffiliateSettings::GROUP_COMMISSION);
        $tierSettings = AffiliateSettings::allByGroup(AffiliateSettings::GROUP_TIER);

        // Get custom nav links JSON for storefront tab
        $customLinksSetting = SiteSetting::where('key', 'store_nav_custom_links')->first();
        $customLinksJson = $customLinksSetting && $customLinksSetting->value
            ? htmlspecialchars($customLinksSetting->value, ENT_QUOTES, 'UTF-8')
            : '[]';

        // Get nav visibility settings
        $navVisibilitySetting = SiteSetting::where('key', 'store_nav_visibility')->first();
        $navVisibilityJson = $navVisibilitySetting && $navVisibilitySetting->value
            ? htmlspecialchars($navVisibilitySetting->value, ENT_QUOTES, 'UTF-8')
            : '{}';

        return view('admin.settings.index', compact('settings', 'commissionSettings', 'tierSettings', 'customLinksJson', 'navVisibilityJson'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings'         => 'required|array',
            'settings.*.key'   => 'required|string',
            'settings.*.value' => 'nullable|string',
        ]);

        foreach ($request->input('settings') as $setting) {
            if (empty($setting['key'])) continue;
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value'     => $setting['value'] ?? '',
                    'group'     => $setting['group'] ?? 'general',
                    'is_active' => true,
                ]
            );
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Upload image for store settings (about images, logo, etc.)
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'key'   => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $key = $request->key;
        $allowedKeys = [
            'store_about_image_left',
            'store_about_image_right',
            'store_hero_image',
            'store_about_image_top',
            'store_logo_image',
        ];

        if (!in_array($key, $allowedKeys)) {
            return response()->json(['success' => false, 'error' => 'Key tidak valid.'], 400);
        }

        $file = $request->file('image');
        $path = $file->store('settings/store', 'public');

        // Delete old image if exists
        $oldSetting = SiteSetting::where('key', $key)->first();
        if ($oldSetting && $oldSetting->value) {
            Storage::disk('public')->delete($oldSetting->value);
        }

        // Update or create setting
        SiteSetting::updateOrCreate(
            ['key' => $key],
            [
                'value'       => $path,
                'group'       => 'storefront',
                'description' => $this->getSettingDescription($key),
                'is_active'   => true,
            ]
        );

        return response()->json([
            'success'  => true,
            'url'      => asset('storage/' . $path),
            'path'     => $path,
            'message'  => 'Gambar berhasil diupload.',
        ]);
    }

    /**
     * Delete a store image setting.
     */
    public function deleteImage(Request $request)
    {
        $request->validate(['key' => 'required|string']);

        $setting = SiteSetting::where('key', $request->key)->first();
        if ($setting && $setting->value) {
            Storage::disk('public')->delete($setting->value);
            $setting->update(['value' => '']);
        }

        return response()->json(['success' => true, 'message' => 'Gambar berhasil dihapus.']);
    }

    /**
     * Save custom nav links (JSON) via AJAX.
     */
    public function saveCustomLinks(Request $request)
    {
        $request->validate([
            'links' => 'nullable|array',
            'links.*.label' => 'required|string|max:50',
            'links.*.url'    => 'required|string|max:255',
            'links.*.position' => 'nullable|integer|min:1',
            'links.*.icon'    => 'nullable|string|max:20',
            'links.*.active'  => 'nullable|boolean',
            'links.*.children' => 'nullable|array',
            'links.*.children.*.label' => 'required|string|max:50',
            'links.*.children.*.url'    => 'required|string|max:255',
        ]);

        $links = $request->input('links', []);

        SiteSetting::updateOrCreate(
            ['key' => 'store_nav_custom_links'],
            [
                'value'       => json_encode($links),
                'group'       => 'storefront',
                'description' => 'Custom navigation links for store header',
                'is_active'   => true,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Custom links berhasil disimpan.',
            'count'   => count($links),
        ]);
    }

    /**
     * Save nav item visibility settings (JSON).
     */
    public function saveNavVisibility(Request $request)
    {
        $request->validate([
            'visibility' => 'nullable|array',
            'visibility.*' => 'nullable|boolean',
        ]);

        $visibility = $request->input('visibility', []);

        SiteSetting::updateOrCreate(
            ['key' => 'store_nav_visibility'],
            [
                'value'       => json_encode($visibility),
                'group'       => 'storefront',
                'description' => 'Header navigation item visibility settings',
                'is_active'   => true,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Navigasi berhasil disimpan.',
        ]);
    }

    /**
     * Toggle Midtrans payment gateway ON/OFF
     */
    public function toggleMidtrans(Request $request)
    {
        $setting = SiteSetting::updateOrCreate(
            ['key' => 'payment_midtrans_active'],
            [
                'value'       => $request->boolean('active') ? '1' : '0',
                'group'       => 'payment',
                'description' => 'Aktifkan / nonaktifkan Midtrans Payment Gateway',
                'is_active'   => true,
            ]
        );

        return response()->json([
            'success' => true,
            'active' => $setting->value === '1',
            'message' => $setting->value === '1' ? 'Midtrans diaktifkan!' : 'Midtrans dinonaktifkan!',
        ]);
    }

    private function getSettingDescription(string $key): string
    {
        return match ($key) {
            'store_about_image_left'   => 'Gambar About Section (kiri — teks di kanan)',
            'store_about_image_right' => 'Gambar About Section (kanan — teks di kiri)',
            'store_hero_image'        => 'Gambar Hero Homepage',
            'store_about_image_top'   => 'Gambar Banner Atas Homepage',
            'store_logo_image'        => 'Logo Toko (Gambar)',
            default                   => $key,
        };
    }
}
