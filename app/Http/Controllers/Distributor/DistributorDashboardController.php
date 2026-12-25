<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Services\AffiliateTierService;
use App\Services\DashboardData;
use Illuminate\Http\Request;

/**
 * Dashboard distributor: komisi periode ini, tim, dan link (belanja, produk, undangan tim).
 * Anggota tim bergabung HANYA lewat link undangan; tidak ada lagi pembuatan akun manual.
 */
class DistributorDashboardController extends Controller
{
    public function index(DashboardData $dashboard, AffiliateTierService $tiers)
    {
        $user = auth()->user();
        $distributor = $this->distributorFor($user, $tiers);

        // Distributor harus punya record di distributors table
        if (!$distributor) {
            abort(403, 'Anda bukan distributor FAFGEN.');
        }

        return view('distributor.dashboard', [
            'distributor' => $distributor,
            'data' => $dashboard->distributor($distributor),
            'products' => $dashboard->productsForLinks(),
            'links' => $dashboard->links($distributor->referral_code, $distributor),
        ]);
    }

    /**
     * Distributor milik user ini. Akun yang tier-nya distributor tetapi datanya belum lengkap
     * (mis. diubah manual di database) diperbaiki otomatis, bukan ditolak dengan 403.
     */
    private function distributorFor($user, AffiliateTierService $tiers): ?Distributor
    {
        $distributor = $user->distributor;
        if ($distributor) {
            return $distributor;
        }

        $affiliate = $user->affiliate;
        if ($affiliate && $affiliate->tier === 'distributor' && $affiliate->status === 'active') {
            return $tiers->ensureDistributorRecord($affiliate);
        }

        return null;
    }

    /** ID baris affiliate milik distributor ini (kolom sample_requests.affiliate_id menunjuk ke tabel affiliates). */
    private function affiliateIdOf($user): ?int
    {
        return Affiliate::where('user_id', $user->id)->value('id');
    }

    /**
     * Form + history permintaan sampel produk.
     */
    public function showSampleRequest(AffiliateTierService $tiers)
    {
        $user = auth()->user();
        $distributor = $this->distributorFor($user, $tiers);
        if (!$distributor) abort(403);

        $products = \App\Models\Ecommerce\Product::published()->orderBy('name')->get();
        $myRequests = \App\Models\SampleRequest::where('affiliate_id', $this->affiliateIdOf($user))
            ->with('product')
            ->latest()
            ->get();

        return view('sample-request.index', [
            'products'  => $products,
            'myRequests' => $myRequests,
            'distributor' => $distributor,
        ]);
    }

    /**
     * Submit permintaan sampel.
     */
    public function submitSampleRequest(Request $request, AffiliateTierService $tiers)
    {
        $user = auth()->user();
        $distributor = $this->distributorFor($user, $tiers);
        if (!$distributor) abort(403);

        $request->validate([
            'product_id'        => 'required|exists:products,id',
            'quantity'         => 'required|integer|min:1|max:1',
            'reason'           => 'required|string|max:500',
            'shipping_address' => 'required|string|max:500',
        ]);

        \App\Models\SampleRequest::create([
            'user_id'          => $user->id,
            'affiliate_id'     => $this->affiliateIdOf($user),
            'product_id'       => $request->product_id,
            'quantity'         => $request->quantity,
            'reason'           => $request->reason,
            'shipping_address' => $request->shipping_address,
            'status'           => 'pending',
        ]);

        \App\Notifications\AdminUpdate::send(
            'sampel',
            'Pengajuan sampel dari mitra',
            $user->name . ' (distributor) mengajukan sampel ' . (\App\Models\Ecommerce\Product::find($request->product_id)?->name ?? 'produk') . '.',
            route('admin.sample-requests.index')
        );

        return back()->with('success', 'Permintaan sampel berhasil diajukan!');
    }
}
