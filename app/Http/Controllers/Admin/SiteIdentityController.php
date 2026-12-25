<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteIdentity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiteIdentityController extends Controller
{
    /**
     * Display a listing of site identities.
     */
    public function index()
    {
        $siteIdentities = SiteIdentity::orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();

        return view('admin.site-identities.index', compact('siteIdentities'));
    }

    /**
     * Show the form for creating a new site identity.
     */
    public function create()
    {
        return view('admin.site-identities.create');
    }

    /**
     * Store a newly created site identity.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'city_id' => 'required|string|max:20',
            'city_name' => 'required|string|max:100',
            'province_name' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'contact_person' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        // Handle is_default
        if (!empty($data['is_default'])) {
            // Unset other defaults
            SiteIdentity::where('is_default', true)->update(['is_default' => false]);
        }

        // Handle is_active (checkbox: if not checked, it's not in request)
        $data['is_default'] = !empty($data['is_default']);
        $data['is_active'] = !empty($data['is_active']);

        SiteIdentity::create($data);

        return redirect()->route('admin.site-identities.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified site identity.
     */
    public function edit(SiteIdentity $siteIdentity)
    {
        return view('admin.site-identities.edit', compact('siteIdentity'));
    }

    /**
     * Update the specified site identity.
     */
    public function update(Request $request, SiteIdentity $siteIdentity)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'city_id' => 'required|string|max:20',
            'city_name' => 'required|string|max:100',
            'province_name' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'contact_person' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        // Handle is_default
        if (!empty($data['is_default']) && !$siteIdentity->is_default) {
            // Unset other defaults
            SiteIdentity::where('is_default', true)->update(['is_default' => false]);
        }

        // Handle is_active (checkbox: if not checked, it's not in request)
        $data['is_default'] = !empty($data['is_default']);
        $data['is_active'] = !empty($data['is_active']);

        $siteIdentity->update($data);

        return redirect()->route('admin.site-identities.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Remove the specified site identity.
     */
    public function destroy(SiteIdentity $siteIdentity)
    {
        // Check if this is the only default
        if ($siteIdentity->is_default) {
            $otherDefault = SiteIdentity::where('id', '!=', $siteIdentity->id)
                ->where('is_active', true)
                ->first();

            if ($otherDefault) {
                $otherDefault->update(['is_default' => true]);
            }
        }

        $siteIdentity->delete();

        return redirect()->route('admin.site-identities.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }

    /**
     * Set a site identity as default via AJAX
     */
    public function setDefault(SiteIdentity $siteIdentity)
    {
        $siteIdentity->setAsDefault();

        return response()->json([
            'success' => true,
            'message' => 'Lokasi default berhasil diubah.'
        ]);
    }
}
