<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ContentCreator\ContentPost;
use App\Models\ContentCreator\ContentSampleRequest;
use App\Models\Ecommerce\Product;
use Illuminate\Http\Request;

class ContentCreatorController extends Controller
{
    /**
     * Sample requests still "in flight" (not rejected) are capped at this many
     * per creator — rejected ones free up a slot again.
     */
    const MAX_ACTIVE_SAMPLE_REQUESTS = 3;

    /**
     * Creator milik pengguna ini, hanya bila ia karyawan aktif dan creator-nya aktif.
     * Admin bisa menonaktifkan creator; sebelumnya status itu diabaikan sehingga tetap bisa unggah konten.
     */
    private function activeCreator()
    {
        $user = auth()->user();
        abort_unless($user->isActiveEmployee(), 403, 'Fitur ini khusus karyawan aktif.');

        $creator = $user->contentCreator;
        abort_if(!$creator, 403, 'Kamu belum bergabung sebagai Content Creator.');
        abort_if($creator->status !== 'active', 403, 'Akun Content Creator kamu sedang dinonaktifkan. Hubungi tim FAFGEN.');

        return $creator;
    }

    /**
     * Show the join form, or redirect to the dashboard if already joined.
     */
    public function join()
    {
        $user = auth()->user();
        abort_unless($user->isActiveEmployee(), 403, 'Fitur ini khusus karyawan aktif.');

        if ($user->contentCreator) {
            return redirect()->route('employee.content-creator.dashboard');
        }

        return view('employee.content-creator.join');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->isActiveEmployee(), 403, 'Fitur ini khusus karyawan aktif.');

        if ($user->contentCreator) {
            return redirect()->route('employee.content-creator.dashboard');
        }

        $request->validate([
            'instagram_username' => ['nullable', 'url:http,https', 'max:200', 'required_without:tiktok_username', $this->siteRule('instagram.com', 'Instagram')],
            'tiktok_username'    => ['nullable', 'url:http,https', 'max:200', 'required_without:instagram_username', $this->siteRule('tiktok.com', 'TikTok')],
        ], [
            'instagram_username.required_without' => 'Isi minimal salah satu link profil (Instagram atau TikTok).',
            'tiktok_username.required_without'    => 'Isi minimal salah satu link profil (Instagram atau TikTok).',
            'instagram_username.url' => 'Tempel link profil Instagram lengkap, diawali https://',
            'tiktok_username.url'    => 'Tempel link profil TikTok lengkap, diawali https://',
        ]);

        $creator = $user->contentCreator()->create([
            'instagram_username' => $request->instagram_username,
            'tiktok_username'    => $request->tiktok_username,
            'status'             => 'active',
            'joined_at'          => now(),
        ]);

        \App\Notifications\AdminUpdate::send(
            'karyawan',
            'Karyawan baru bergabung sebagai Content Creator',
            "{$user->name} bergabung (IG: " . ($creator->instagram_username ?: '-') . ', TikTok: ' . ($creator->tiktok_username ?: '-') . ').',
            route('admin.content-creators.show', $creator)
        );

        return redirect()->route('employee.content-creator.dashboard')
            ->with('success', 'Selamat bergabung jadi Content Creator FAFGEN!');
    }

    /** Link harus benar-benar milik situs itu (bukan sembarang alamat web). */
    private function siteRule(string $domain, string $label): \Closure
    {
        return function ($attribute, $value, $fail) use ($domain, $label) {
            $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
            if ($host !== $domain && !str_ends_with($host, '.' . $domain)) {
                $fail("Link ini bukan link {$label}. Contoh: https://{$domain}/nama_anda");
            }
        };
    }

    public function dashboard()
    {
        $creator = auth()->user()->contentCreator;

        if (!$creator) {
            return redirect()->route('employee.content-creator.join');
        }

        if ($creator->status !== 'active') {
            return redirect()->route('shop.index')
                ->with('error', 'Akun Content Creator kamu sedang dinonaktifkan. Hubungi tim FAFGEN kalau ini keliru.');
        }

        $creator->load(['posts', 'sampleRequests.product']);
        $products = Product::published()->orderBy('name')->get();

        $activeSampleCount = $creator->sampleRequests()->where('status', '!=', 'rejected')->count();

        $user = auth()->user();
        $limit = \App\Services\EmployeeQuota::limit();
        $used = \App\Services\EmployeeQuota::used($user);

        return view('employee.content-creator.dashboard', [
            'quota'             => ['limit' => $limit, 'used' => $used, 'left' => max(0, $limit - $used)],
            'notices'           => $user->notifications()->latest()->take(6)->get(),
            'unreadNotices'     => $user->unreadNotifications()->count(),
            'myPrizes'          => \App\Models\ContentCreator\ContentPrizeAnnouncement::where('content_creator_id', $creator->id)
                                    ->orderByDesc('period_year')->orderByDesc('period_month')->get(),
            'creator'           => $creator,
            'posts'             => $creator->posts,
            'requests'          => $creator->sampleRequests,
            'products'          => $products,
            'activeSampleCount' => $activeSampleCount,
            'maxSampleRequests' => self::MAX_ACTIVE_SAMPLE_REQUESTS,
        ]);
    }

    public function markNoticesRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back();
    }

    public function storePost(Request $request)
    {
        $creator = $this->activeCreator();

        $request->validate([
            'platform'  => 'required|in:instagram,tiktok,other',
            'video_url' => 'required|url:http,https|max:500',
            'caption'   => 'nullable|string|max:500',
        ]);

        $creator->posts()->create([
            'platform'  => $request->platform,
            'video_url' => $request->video_url,
            'caption'   => $request->caption,
        ]);

        // Tidak perlu persetujuan; admin hanya diberi tahu ada konten baru
        \App\Notifications\AdminUpdate::send(
            'konten',
            'Konten baru dari karyawan',
            auth()->user()->name . ' menambahkan link konten ' . ucfirst($request->platform) . '.',
            route('admin.content-creators.show', $creator)
        );

        return back()->with('success', 'Link konten berhasil disimpan!');
    }

    public function destroyPost(ContentPost $post)
    {
        $creator = $this->activeCreator();
        if ($post->content_creator_id !== $creator->id) abort(403);

        $post->delete();

        return back()->with('success', 'Link konten dihapus.');
    }

    public function storeSampleRequest(Request $request)
    {
        $creator = $this->activeCreator();

        $activeCount = $creator->sampleRequests()->where('status', '!=', 'rejected')->count();
        if ($activeCount >= self::MAX_ACTIVE_SAMPLE_REQUESTS) {
            return back()->with('error', 'Maksimal ' . self::MAX_ACTIVE_SAMPLE_REQUESTS . ' produk untuk pengajuan sampel.');
        }

        $request->validate([
            'product_id' => ['required', \Illuminate\Validation\Rule::exists('products', 'id')->where('status', 'active')],
            'notes'      => 'nullable|string|max:500',
        ]);

        // Satu sampel per produk: produk yang sama tidak bisa diajukan lagi selama pengajuan sebelumnya belum ditolak
        if ($creator->sampleRequests()->where('product_id', $request->product_id)->where('status', '!=', 'rejected')->exists()) {
            return back()->withInput()->with('error', 'Sampel produk ini sudah pernah diajukan. Maksimal 1 sampel per produk.');
        }

        $sample = $creator->sampleRequests()->create([
            'product_id' => $request->product_id,
            'quantity'   => 1,
            'notes'      => $request->notes,
            'status'     => 'pending',
        ]);

        \App\Notifications\AdminUpdate::send(
            'sampel',
            'Pengajuan sampel dari karyawan',
            auth()->user()->name . ' mengajukan sampel ' . (\App\Models\Ecommerce\Product::find($request->product_id)?->name ?? 'produk') . ' (1 pcs).',
            route('admin.content-creators.sample-requests.index')
        );

        return back()->with('success', 'Pengajuan sampel berhasil dikirim! Ditunggu review dari admin ya.');
    }

    public function destroySampleRequest(ContentSampleRequest $sampleRequest)
    {
        $creator = $this->activeCreator();
        if ($sampleRequest->content_creator_id !== $creator->id) abort(403);

        if ($sampleRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak bisa dibatalkan.');
        }

        $sampleRequest->delete();

        return back()->with('success', 'Pengajuan sampel dibatalkan.');
    }
}
