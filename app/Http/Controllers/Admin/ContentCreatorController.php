<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentCreator\ContentCreator;
use App\Models\ContentCreator\ContentPost;
use App\Models\ContentCreator\ContentPrizeAnnouncement;
use App\Models\ContentCreator\ContentSampleRequest;
use Illuminate\Http\Request;

class ContentCreatorController extends Controller
{
    public function index(Request $request)
    {
        $query = ContentCreator::with(['user', 'posts', 'sampleRequests']);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $creators = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total'            => ContentCreator::count(),
            'active'           => ContentCreator::where('status', 'active')->count(),
            'total_posts'      => \App\Models\ContentCreator\ContentPost::count(),
            'pending_samples'  => ContentSampleRequest::where('status', 'pending')->count(),
        ];

        $pendingSamples = ContentSampleRequest::with(['contentCreator.user', 'product'])
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.content-creators.index', compact('creators', 'stats', 'pendingSamples'));
    }

    /**
     * Flat list of every content creator's sample requests — mirrors the
     * affiliate "Sampel Produk" page so admin has one place to triage all of them.
     */
    public function sampleRequestsIndex()
    {
        $requests = ContentSampleRequest::with(['contentCreator.user', 'product'])
            ->latest()
            ->paginate(20);

        $counts = [
            'pending'  => ContentSampleRequest::where('status', 'pending')->count(),
            'approved' => ContentSampleRequest::where('status', 'approved')->count(),
            'rejected' => ContentSampleRequest::where('status', 'rejected')->count(),
            'shipped'  => ContentSampleRequest::where('status', 'shipped')->count(),
        ];

        return view('admin.content-creators.sample-requests', compact('requests', 'counts'));
    }

    public function show(ContentCreator $contentCreator)
    {
        $contentCreator->load(['user', 'posts', 'sampleRequests.product', 'sampleRequests.reviewer']);

        return view('admin.content-creators.show', compact('contentCreator'));
    }

    public function toggleStatus(ContentCreator $contentCreator)
    {
        $newStatus = $contentCreator->status === 'active' ? 'inactive' : 'active';
        $contentCreator->update(['status' => $newStatus]);

        \App\Notifications\UserNotice::send(
            $contentCreator->user,
            $newStatus === 'active' ? 'Content Creator kamu aktif kembali' : 'Content Creator kamu dinonaktifkan',
            $newStatus === 'active'
                ? 'Kamu bisa menambah link konten dan mengajukan sampel lagi.'
                : 'Sementara kamu tidak bisa menambah link konten atau mengajukan sampel. Hubungi tim FAFGEN kalau ada pertanyaan.',
            $newStatus === 'active' ? 'success' : 'error'
        );

        return back()->with('success', $newStatus === 'active' ? 'Content creator diaktifkan kembali.' : 'Content creator dinonaktifkan.');
    }

    /** Menyetujui memesan stok produk. Kalau stok kurang, tidak jadi disetujui. */
    public function approveSample(ContentSampleRequest $sampleRequest)
    {
        if ($sampleRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        try {
            \App\Services\StockService::reserveForSample($sampleRequest);
        } catch (\App\Services\InsufficientStockException $e) {
            return back()->with('error', 'Tidak bisa disetujui. ' . $e->getMessage());
        }

        $sampleRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        \App\Notifications\UserNotice::send(
            $sampleRequest->contentCreator?->user,
            'Pengajuan sampel disetujui',
            'Sampel ' . ($sampleRequest->product?->name ?? 'produk') . ' sedang disiapkan. Kamu akan diberi kabar kalau sudah bisa diambil.',
            'success'
        );

        return back()->with('success', 'Pengajuan sampel disetujui dan stok dikurangi.');
    }

    public function rejectSample(Request $request, ContentSampleRequest $sampleRequest)
    {
        if (!in_array($sampleRequest->status, ['pending', 'approved'], true)) {
            return back()->with('error', $sampleRequest->status === 'shipped'
                ? 'Sampel ini sudah diambil, tidak bisa ditolak lagi.'
                : 'Pengajuan ini sudah ditolak.');
        }

        \App\Services\StockService::releaseForSample($sampleRequest);

        $sampleRequest->update([
            'status'      => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        \App\Notifications\UserNotice::send(
            $sampleRequest->contentCreator?->user,
            'Pengajuan sampel belum bisa dipenuhi',
            'Sampel ' . ($sampleRequest->product?->name ?? 'produk') . ' belum bisa diberikan.'
                . ($request->filled('admin_notes') ? ' Catatan tim: ' . $request->input('admin_notes') : ''),
            'error'
        );

        return back()->with('success', 'Pengajuan sampel ditolak dan stok dikembalikan.');
    }

    public function shipSample(ContentSampleRequest $sampleRequest)
    {
        if ($sampleRequest->status !== 'approved') {
            return back()->with('error', 'Setujui pengajuannya dulu sebelum menandai sampel sudah diambil.');
        }

        \App\Notifications\UserNotice::send(
            $sampleRequest->contentCreator?->user,
            'Sampel sudah bisa diambil',
            'Sampel ' . ($sampleRequest->product?->name ?? 'produk') . ' sudah ditandai diambil/dikirim oleh tim.',
            'success'
        );

        $sampleRequest->update([
            'status'      => 'shipped',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => $sampleRequest->reviewed_at ?? now(),
        ]);

        return back()->with('success', 'Sampel ditandai sudah diambil.');
    }

    /**
     * Admin-curated monthly/yearly "hadiah" spotlight — manually picked after
     * reviewing real TikTok/IG performance, since we can't track views/likes here.
     */
    public function prizes()
    {
        $creators = ContentCreator::with('user')->orderBy('id')->get();

        $announcements = ContentPrizeAnnouncement::with(['contentCreator.user', 'announcer'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->get();

        return view('admin.content-creators.prizes', compact('creators', 'announcements'));
    }

    public function storePrize(Request $request)
    {
        $request->validate([
            'content_creator_id' => 'required|exists:content_creators,id',
            'period_type'        => 'required|in:monthly,yearly',
            'period_year'        => 'required|integer|min:2020|max:2100',
            'period_month'       => 'required_if:period_type,monthly|nullable|integer|min:1|max:12',
            'prize_description'  => 'required|string|max:255',
        ]);

        $winner = ContentCreator::with('user')->findOrFail($request->content_creator_id);
        if ($winner->status !== 'active') {
            return back()->withInput()->with('error', 'Creator ini sedang dinonaktifkan, tidak bisa dipilih sebagai pemenang.');
        }

        $duplicate = ContentPrizeAnnouncement::where('period_type', $request->period_type)
            ->where('period_year', $request->period_year)
            ->when($request->period_type === 'monthly', fn ($q) => $q->where('period_month', $request->period_month))
            ->exists();
        if ($duplicate) {
            return back()->withInput()->with('error', 'Pemenang untuk periode ini sudah diumumkan. Hapus pengumuman lama dulu kalau mau menggantinya.');
        }

        $announcement = ContentPrizeAnnouncement::create([
            'content_creator_id' => $request->content_creator_id,
            'period_type'        => $request->period_type,
            'period_year'        => $request->period_year,
            'period_month'       => $request->period_type === 'monthly' ? $request->period_month : null,
            'prize_description'  => $request->prize_description,
            'announced_by'       => auth()->id(),
            'announced_at'       => now(),
        ]);

        \App\Notifications\UserNotice::send(
            $winner->user,
            '🏆 Selamat! Kamu pemenang hadiah ' . $announcement->period_label,
            $request->prize_description,
            'success'
        );

        return back()->with('success', 'Pemenang hadiah berhasil diumumkan dan karyawannya sudah diberi kabar!');
    }

    public function destroyPrize(ContentPrizeAnnouncement $prize)
    {
        $prize->delete();

        return back()->with('success', 'Pengumuman hadiah dihapus.');
    }
}
