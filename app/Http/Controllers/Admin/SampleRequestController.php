<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SampleRequest;
use App\Services\InsufficientStockException;
use App\Services\StockService;
use Illuminate\Http\Request;

/** Pengajuan sampel dari affiliate/distributor. (Sampel karyawan ada di ContentCreatorController.) */
class SampleRequestController extends Controller
{
    public function index()
    {
        $requests = SampleRequest::with(['affiliate.user', 'product'])->latest()->paginate(20);
        $counts = [
            'pending'  => SampleRequest::where('status', 'pending')->count(),
            'approved' => SampleRequest::where('status', 'approved')->count(),
            'rejected' => SampleRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.sample-requests.index', compact('requests', 'counts'));
    }

    /** Menyetujui memesan stok produk; kalau stok kurang, tidak jadi disetujui. */
    public function approve(SampleRequest $sampleRequest)
    {
        if ($sampleRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        try {
            StockService::reserveForSample($sampleRequest);
        } catch (InsufficientStockException $e) {
            return back()->with('error', 'Tidak bisa disetujui. ' . $e->getMessage());
        }

        $sampleRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Sampel produk disetujui dan stok dikurangi.');
    }

    /** Menolak (juga yang sudah disetujui): stok yang dipesan dikembalikan. */
    public function reject(Request $request, SampleRequest $sampleRequest)
    {
        if ($sampleRequest->status === 'rejected') {
            return back()->with('error', 'Pengajuan ini sudah ditolak.');
        }

        StockService::releaseForSample($sampleRequest);

        $sampleRequest->update([
            'status'      => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Permintaan sampel ditolak.');
    }
}
