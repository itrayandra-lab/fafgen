<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product;
use App\Models\SampleRequest;
use App\Services\AffiliateTierService;
use App\Services\DashboardData;
use Illuminate\Http\Request;

/**
 * Dashboard affiliate FAFGEN: komisi periode ini, level, link, dan riwayat komisi.
 *
 * routes: /affiliate (GET)
 */
class AffiliateDashboardController extends Controller
{
    public function index(DashboardData $dashboard, AffiliateTierService $tiers)
    {
        $user = auth()->user();
        $affiliate = $user->affiliate;

        if (!$affiliate) {
            abort(403, 'Anda bukan member affiliate FAFGEN.');
        }

        // Distributor punya dashboard sendiri. Data distributor yang belum lengkap diperbaiki otomatis (bukan 403).
        if ($affiliate->tier === 'distributor') {
            if (!$user->distributor && $affiliate->status === 'active') {
                $tiers->ensureDistributorRecord($affiliate);
            }

            return redirect()->route('distributor.dashboard');
        }

        return view('affiliate.dashboard', [
            'affiliate' => $affiliate,
            'data' => $dashboard->affiliate($affiliate),
            'products' => $dashboard->productsForLinks(),
            'links' => $dashboard->links($affiliate->referral_code),
        ]);
    }

    /**
     * Form + history permintaan sampel produk.
     */
    public function showSampleRequest()
    {
        $user = auth()->user();
        $affiliate = $user->affiliate;
        if (!$affiliate) abort(403);

        $products = Product::published()->orderBy('name')->get();
        $myRequests = SampleRequest::where('affiliate_id', $affiliate->id)
            ->with('product')
            ->latest()
            ->get();

        return view('sample-request.index', [
            'products'   => $products,
            'myRequests' => $myRequests,
            'affiliate'  => $affiliate,
        ]);
    }

    /**
     * Submit permintaan sampel.
     */
    public function submitSampleRequest(Request $request)
    {
        $user = auth()->user();
        $affiliate = $user->affiliate;
        if (!$affiliate) abort(403);

        $request->validate([
            'product_id'        => 'required|exists:products,id',
            'quantity'         => 'required|integer|min:1|max:1',
            'reason'           => 'required|string|max:500',
            'shipping_address' => 'required|string|max:500',
        ]);

        $existingRequest = SampleRequest::where('affiliate_id', $affiliate->id)
            ->where('product_id', $request->product_id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Hanya 1 permintaan per produk yang diizinkan.');
        }

        SampleRequest::create([
            'affiliate_id'     => $affiliate->id,
            'product_id'       => $request->product_id,
            'quantity'         => $request->quantity,
            'reason'           => $request->reason,
            'shipping_address' => $request->shipping_address,
            'status'           => 'pending',
        ]);

        \App\Notifications\AdminUpdate::send(
            'sampel',
            'Pengajuan sampel dari mitra',
            $user->name . ' mengajukan sampel ' . (\App\Models\Ecommerce\Product::find($request->product_id)?->name ?? 'produk') . '.',
            route('admin.sample-requests.index')
        );

        return back()->with('success', 'Permintaan sampel berhasil diajukan!');
    }
}
