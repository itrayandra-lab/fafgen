<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\User\User;
use App\Notifications\AffiliateVerificationApproved;
use App\Notifications\AffiliateVerificationRejected;
use Illuminate\Http\Request;

class VerificationController extends \App\Http\Controllers\Controller
{
    // ─── List all pending verification requests ───
    public function index(Request $request)
    {
        // Only show affiliates (tier: basic, growth, champion), NOT distributors
        $query = Affiliate::with(['user', 'parent.user'])
            ->where('verification_status', '!=', Affiliate::VERIFICATION_VERIFIED)
            ->where('tier', '!=', 'distributor');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        // Search by name/email
        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        $affiliates = $query->latest('verification_submitted_at')->paginate(20)->withQueryString();

        $stats = [
            'pending'   => Affiliate::where('verification_status', Affiliate::VERIFICATION_PENDING)->where('tier', '!=', 'distributor')->count(),
            'submitted' => Affiliate::where('verification_status', Affiliate::VERIFICATION_SUBMITTED)->where('tier', '!=', 'distributor')->count(),
            'verified'  => Affiliate::where('verification_status', Affiliate::VERIFICATION_VERIFIED)->where('tier', '!=', 'distributor')->count(),
            'rejected'  => Affiliate::where('verification_status', Affiliate::VERIFICATION_REJECTED)->where('tier', '!=', 'distributor')->count(),
        ];

        return view('admin.verification.index', compact('affiliates', 'stats'));
    }

    // ─── Show verification detail ───
    public function show(Affiliate $affiliate)
    {
        $affiliate->load(['user', 'parent.user']);
        return view('admin.verification.show', compact('affiliate'));
    }

    // ─── Foto KTP / selfie: hanya admin (route berada di grup middleware 'admin'), tidak pernah publik ───
    public function photo(Affiliate $affiliate, string $type)
    {
        $path = $type === 'ktp' ? $affiliate->ktp_photo_path : ($type === 'selfie' ? $affiliate->selfie_photo_path : null);
        abort_unless($path && \Illuminate\Support\Facades\Storage::disk('local')->exists($path), 404);

        return \Illuminate\Support\Facades\Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    // ─── Approve verification ───
    public function approve(Request $request, Affiliate $affiliate)
    {
        if (!in_array($affiliate->verification_status, [Affiliate::VERIFICATION_SUBMITTED, Affiliate::VERIFICATION_REJECTED])) {
            return back()->with('error', 'Affiliate ini belum mengirim data verifikasi, jadi belum bisa di-approve.');
        }

        $affiliate->update([
            'verification_status'    => Affiliate::VERIFICATION_VERIFIED,
            'verification_verified_at' => now(),
            'rejection_reason'       => null,
        ]);

        // Send DB notification to affiliate user
        $affiliate->user->notify(new AffiliateVerificationApproved());

        return redirect()->route('admin.verification.index')
            ->with('success', "Affiliate {$affiliate->user->name} berhasil diverifikasi! Affiliate akan mendapat notifikasi dan bisa mulai promosikan produk. ✓");
    }

    // ─── Reject verification ───
    public function reject(Request $request, Affiliate $affiliate)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ], [], ['rejection_reason' => 'Alasan penolakan']);

        if (!in_array($affiliate->verification_status, [Affiliate::VERIFICATION_PENDING, Affiliate::VERIFICATION_SUBMITTED])) {
            return back()->with('error', 'Status tidak bisa di-reject.');
        }

        $affiliate->update([
            'verification_status' => Affiliate::VERIFICATION_REJECTED,
            'rejection_reason'   => $request->rejection_reason,
        ]);

        // Send DB notification to affiliate user
        $affiliate->user->notify(new AffiliateVerificationRejected($request->rejection_reason));

        return redirect()->route('admin.verification.index')
            ->with('success', "Verifikasi {$affiliate->user->name} ditolak. Affiliate akan diminta verifikasi ulang.");
    }

    // ─── Bulk approve ───
    public function bulkApprove(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'Pilih affiliate yang akan di-approve.');
        }

        $affiliates = Affiliate::whereIn('id', $ids)
            ->whereIn('verification_status', [Affiliate::VERIFICATION_SUBMITTED, Affiliate::VERIFICATION_REJECTED])
            ->with('user')
            ->get();

        $count = $affiliates->count();

        foreach ($affiliates as $affiliate) {
            $affiliate->update([
                'verification_status'    => Affiliate::VERIFICATION_VERIFIED,
                'verification_verified_at' => now(),
                'rejection_reason'       => null,
            ]);
            $affiliate->user->notify(new AffiliateVerificationApproved());
        }

        return back()->with('success', "{$count} affiliate berhasil diverifikasi! Mereka akan mendapat notifikasi dan bisa mulai promosikan produk.");
    }
}
