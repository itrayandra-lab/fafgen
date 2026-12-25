<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::ordered()->get();
        return view('admin.shipping-methods.index', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:shipping_methods,code',
            'name' => 'required|string|max:100',
            'courier' => 'required|string|max:50',
            'service' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        ShippingMethod::create([
            'code' => $request->code,
            'name' => $request->name,
            'courier' => $request->courier,
            'service' => $request->service,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Metode pengiriman berhasil ditambahkan.');
    }

    public function update(Request $request, ShippingMethod $shippingMethod)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'courier' => 'required|string|max:50',
            'service' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $shippingMethod->update([
            'name' => $request->name,
            'courier' => $request->courier,
            'service' => $request->service,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Metode pengiriman berhasil diupdate.');
    }

    public function destroy(ShippingMethod $shippingMethod)
    {
        $shippingMethod->delete();
        return back()->with('success', 'Metode pengiriman berhasil dihapus.');
    }

    /**
     * Toggle active status via AJAX
     */
    public function toggle(Request $request, ShippingMethod $shippingMethod)
    {
        $shippingMethod->update(['is_active' => !$shippingMethod->is_active]);
        return response()->json([
            'success' => true,
            'is_active' => $shippingMethod->is_active,
        ]);
    }

    /**
     * Sync default courier methods from Komerce (seed data)
     */
    public function sync(Request $request)
    {
        $couriers = [
            ['code' => 'jne_reg', 'name' => 'JNE Reguler', 'courier' => 'jne', 'service' => 'REG', 'description' => 'Layanan reguler — estimasi 3-5 hari kerja', 'is_active' => true, 'sort_order' => 1],
            ['code' => 'jne_oke', 'name' => 'JNE OKE', 'courier' => 'jne', 'service' => 'OKE', 'description' => 'Layanan ekonomi — estimasi 5-7 hari kerja', 'is_active' => true, 'sort_order' => 2],
            ['code' => 'jne_yes', 'name' => 'JNE YES', 'courier' => 'jne', 'service' => 'YES', 'description' => 'Layanan express — estimasi 1-2 hari kerja', 'is_active' => true, 'sort_order' => 3],
            ['code' => 'jnt_reg', 'name' => "J&T Reguler", 'courier' => 'jnt', 'service' => 'REG', 'description' => "Layanan reguler J&T — estimasi 3-5 hari kerja", 'is_active' => true, 'sort_order' => 4],
            ['code' => 'jnt_yes', 'name' => "J&T YES", 'courier' => 'jnt', 'service' => 'YES', 'description' => "Layanan express J&T — estimasi 1-2 hari kerja", 'is_active' => true, 'sort_order' => 5],
            ['code' => 'sicepat_reg', 'name' => 'SiCepat Reguler', 'courier' => 'sicepat', 'service' => 'REG', 'description' => 'Layanan reguler SiCepat — estimasi 2-4 hari kerja', 'is_active' => true, 'sort_order' => 6],
            ['code' => 'sicepat_hds', 'name' => 'SiCepat HDS', 'courier' => 'sicepat', 'service' => 'HDS', 'description' => 'Hari Yang Sama — stesso hari (kota besar)', 'is_active' => true, 'sort_order' => 7],
            ['code' => 'sicepat_best', 'name' => 'SiCepat BEST', 'courier' => 'sicepat', 'service' => 'BEST', 'description' => 'Best express — estimasi 1 hari kerja', 'is_active' => true, 'sort_order' => 8],
            ['code' => 'pos_reg', 'name' => 'POS Reguler', 'courier' => 'pos', 'service' => 'REG', 'description' => 'Layanan reguler POS Indonesia — estimasi 4-7 hari kerja', 'is_active' => false, 'sort_order' => 9],
            ['code' => 'tiki_reg', 'name' => 'TIKI Reguler', 'courier' => 'tiki', 'service' => 'REG', 'description' => 'Layanan reguler TIKI — estimasi 3-5 hari kerja', 'is_active' => true, 'sort_order' => 10],
            ['code' => 'tiki_ons', 'name' => 'TIKI ONS', 'courier' => 'tiki', 'service' => 'ONS', 'description' => 'Over Night Service — estimasi 1 hari kerja', 'is_active' => true, 'sort_order' => 11],
            ['code' => 'ninja_reg', 'name' => 'Ninja Express', 'courier' => 'ninja', 'service' => 'NINJA', 'description' => 'Layanan ekspres Ninja — estimasi 1-2 hari kerja', 'is_active' => false, 'sort_order' => 12],
            ['code' => 'grab_reg', 'name' => 'Grab Express', 'courier' => 'grab', 'service' => 'INSTANT', 'description' => 'Layanan instant Grab — stesso hari (area Covered)', 'is_active' => false, 'sort_order' => 13],
            ['code' => 'gojek_reg', 'name' => 'Gojek Sameday', 'courier' => 'gojek', 'service' => 'INSTANT', 'description' => 'Layanan instant Gojek — stesso hari (area Covered)', 'is_active' => false, 'sort_order' => 14],
        ];

        $added = 0;
        $skipped = 0;

        foreach ($couriers as $c) {
            $exists = ShippingMethod::where('code', $c['code'])->exists();
            if ($exists) {
                $skipped++;
                continue;
            }
            ShippingMethod::create($c);
            $added++;
        }

        $total = ShippingMethod::count();
        $active = ShippingMethod::where('is_active', true)->count();

        return response()->json([
            'success' => true,
            'message' => "Ditambahkan: {$added} | Sudah ada: {$skipped} | Total aktif: {$active} dari {$total} metode",
            'added' => $added,
            'skipped' => $skipped,
            'total' => $total,
            'active' => $active,
        ]);
    }
}
