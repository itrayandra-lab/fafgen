<?php

namespace App\Http\Controllers\Shop;

use App\Services\RajaOngkirService;
use App\Services\Shipping\ShippingException;
use Illuminate\Http\Request;

/**
 * ShippingController — dropdown alamat (database lokal) dan hitung ongkir (RajaOngkir by Komerce).
 *
 * Hitung ongkir tidak menerima berat atau nama wilayah dari browser: berat dihitung dari keranjang
 * pengguna, nama wilayah diambil dari database lokal berdasarkan pilihan dropdown.
 */
class ShippingController extends \App\Http\Controllers\Controller
{
    /** GET /api/shipping/provinces */
    public function provinces(RajaOngkirService $rajaOngkir)
    {
        return response()->json($rajaOngkir->getProvinces());
    }

    /** GET /api/shipping/cities?province_id=<kode provinsi lokal> */
    public function cities(Request $request, RajaOngkirService $rajaOngkir)
    {
        $provinceCode = $request->get('province_id');
        if (!$provinceCode) {
            return response()->json([]);
        }

        return response()->json($rajaOngkir->getCities($provinceCode));
    }

    /** GET /api/shipping/districts?city_id=<kode kota lokal, mis. 3204> */
    public function districts(Request $request, RajaOngkirService $rajaOngkir)
    {
        $cityCode = $request->get('city_id');
        if (!$cityCode) {
            return response()->json([]);
        }

        return response()->json($rajaOngkir->getDistricts($cityCode));
    }

    /** GET /api/shipping/villages?district_id=<kode kecamatan lokal, mis. 320410> */
    public function villages(Request $request, RajaOngkirService $rajaOngkir)
    {
        $districtCode = $request->get('district_id');
        if (!$districtCode) {
            return response()->json([]);
        }

        return response()->json($rajaOngkir->getVillages($districtCode));
    }

    /**
     * POST /api/shipping/cost
     *
     * Body: courier (wajib), district (kode kecamatan lokal, wajib), village (ID lokal kelurahan, opsional).
     * Respons sukses: [{code, name, destination_id, costs: [{service, description, cost: [{value, etd, note}]}]}]
     * Respons gagal: {error, reason} dengan status 422 (data tidak valid) atau 503 (layanan ongkir bermasalah).
     */
    public function cost(Request $request, RajaOngkirService $rajaOngkir)
    {
        $validated = $request->validate([
            'courier' => 'required|string|max:20',
            'district' => 'nullable|string|max:20',
            'village' => 'nullable|string|max:20',
        ]);

        try {
            $weight = $rajaOngkir->selectedCartWeight(auth()->id());
            if ($weight < 1) {
                throw ShippingException::invalid('Keranjang kosong, tidak ada barang untuk dihitung ongkirnya.');
            }

            $destination = $rajaOngkir->destinationFromLocal($validated['village'] ?? null, $validated['district'] ?? null);

            return response()->json($rajaOngkir->quote($destination, $weight, $validated['courier']));
        } catch (ShippingException $e) {
            return response()->json(['error' => $e->getMessage(), 'reason' => $e->reason], $e->httpStatus());
        }
    }
}
