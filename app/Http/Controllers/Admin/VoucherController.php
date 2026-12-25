<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VoucherController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->paginate(15);
        return view('admin.promo.voucher', compact('vouchers'));
    }

    // Formulir tambah ada di halaman daftar; /create memakai halaman yang sama (daftar tetap tampil)
    public function create()
    {
        $vouchers = Voucher::latest()->paginate(15);

        return view('admin.promo.voucher', compact('vouchers'));
    }

    // Tidak ada halaman detail terpisah: voucher diubah lewat halaman edit
    public function show(Voucher $voucher)
    {
        return redirect()->route('admin.vouchers.edit', $voucher);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'                 => 'required|string|max:50|unique:vouchers,code',
            'name'                 => 'required|string|max:255',
            'description'          => 'nullable|string',
            'type'                 => 'required|in:percentage,fixed',
            'scope'                => 'required|in:product,shipping',
            'value'                => 'required|numeric|min:0',
            'min_purchase'         => 'nullable|numeric|min:0',
            'max_discount'         => 'nullable|numeric|min:0',
            'usage_limit'          => 'nullable|integer|min:0',
            'usage_limit_per_user' => 'nullable|integer|min:0',
            'is_active'            => 'boolean',
            'valid_from'           => 'nullable|date',
            'valid_until'          => 'nullable|date|after_or_equal:valid_from',
        ]);

        $data['code'] = Str::upper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        // Safety net: meskipun migration sudah nullable, isi NULL eksplisit
        // dari form kosong akan dikirim. Untuk min_purchase lebih baik default 0
        // (tanpa minimum) supaya konsistensi dengan logika checkout
        // ($voucher->min_purchase && $subtotal < $voucher->min_purchase).
        $data['min_purchase']        = $data['min_purchase']        ?? 0;
        $data['max_discount']        = $data['max_discount']        ?? null;
        $data['usage_limit']         = $data['usage_limit']         ?? null;
        $data['usage_limit_per_user']= $data['usage_limit_per_user']?? null;

        Voucher::create($data);

        return back()->with('success', __('messages.admin_voucher_added'));
    }

    public function edit(Voucher $voucher)
    {
        $vouchers = Voucher::latest()->paginate(15);
        return view('admin.promo.voucher', compact('vouchers', 'voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate([
            'code'                 => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
            'name'                 => 'required|string|max:255',
            'description'          => 'nullable|string',
            'type'                 => 'required|in:percentage,fixed',
            'scope'                => 'required|in:product,shipping',
            'value'                => 'required|numeric|min:0',
            'min_purchase'         => 'nullable|numeric|min:0',
            'max_discount'         => 'nullable|numeric|min:0',
            'usage_limit'          => 'nullable|integer|min:0',
            'usage_limit_per_user' => 'nullable|integer|min:0',
            'is_active'            => 'boolean',
            'valid_from'           => 'nullable|date',
            'valid_until'          => 'nullable|date|after_or_equal:valid_from',
        ]);

        $data['code'] = Str::upper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        // Safety net (lihat komentar di store()).
        $data['min_purchase']        = $data['min_purchase']        ?? 0;
        $data['max_discount']        = $data['max_discount']        ?? null;
        $data['usage_limit']         = $data['usage_limit']         ?? null;
        $data['usage_limit_per_user']= $data['usage_limit_per_user']?? null;

        $voucher->update($data);

        return redirect()->route('admin.vouchers.index')->with('success', __('messages.admin_voucher_updated'));
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', __('messages.admin_voucher_deleted'));
    }
}
