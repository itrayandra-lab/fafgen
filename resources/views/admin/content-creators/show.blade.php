@extends('admin.layouts.app')
@section('title', 'Detail Content Creator')
@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="panel p-5">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <a href="{{ route('admin.content-creators.index') }}" style="font-size:13px;color:#6b7280;text-decoration:none;font-weight:500;">← Kembali ke Daftar</a>
                <h5 class="font-bold text-lg mt-1" style="color:#17140f;">{{ $contentCreator->user->name ?? '-' }}</h5>
                <p class="text-sm text-gray-500 mt-1">{{ $contentCreator->user->email ?? '-' }}</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                @if($contentCreator->instagram_username)
                <a href="{{ $contentCreator->instagramUrl() }}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:600;background:#fdf4ff;color:#a21caf;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#f5e6ff'" onmouseout="this.style.background='#fdf4ff'">📷 Instagram</a>
                @endif
                @if($contentCreator->tiktok_username)
                <a href="{{ $contentCreator->tiktokUrl() }}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:600;background:#f0fdfa;color:#0f766e;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='#e0f9f7'" onmouseout="this.style.background='#f0fdfa'">🎵 TikTok</a>
                @endif
                <a href="{{ route('admin.users.show', $contentCreator->user) }}" class="btn btn-outline-primary" style="border-radius:8px;font-size:12px;">👤 Lihat Profil</a>
                <form action="{{ route('admin.content-creators.toggle', $contentCreator) }}" method="POST" onsubmit="return confirm('Ubah status creator ini?')">
                    @csrf
                    <button type="submit" class="btn {{ $contentCreator->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}" style="border-radius:8px;">
                        {{ $contentCreator->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;padding:12px 16px;border-radius:10px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px;">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Content Posts --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;">
            <span style="font-weight:600;font-size:14px;color:#17140f;">📹 Konten ({{ $contentCreator->posts->count() }})</span>
        </div>
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Platform</th>
                        <th style="padding:12px 16px;">Link</th>
                        <th style="padding:12px 16px;">Caption</th>
                        <th style="padding:12px 16px;">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contentCreator->posts as $post)
                    <tr>
                        <td style="padding:12px 16px;">
                            <span style="display:inline-flex;align-items:center;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;background:#f3f4f6;color:#374151;">
                                {{ ucfirst($post->platform) }}
                            </span>
                        </td>
                        <td style="padding:12px 16px;"><a href="{{ $post->video_url }}" target="_blank" rel="noopener" style="color:#765717;font-size:12px;">{{ Str::limit($post->video_url, 50) }}</a></td>
                        <td style="padding:12px 16px;font-size:12px;color:#6b7280;">{{ $post->caption ?? '-' }}</td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">{{ $post->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:24px 16px;color:#9ca3af;font-size:13px;">Belum ada konten.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sample Requests --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;">
            <span style="font-weight:600;font-size:14px;color:#17140f;">🎁 Klaim Hadiah Bulanan ({{ $contentCreator->sampleRequests->count() }})</span>
        </div>
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Produk</th>
                        <th style="padding:12px 16px;">Qty</th>
                        <th style="padding:12px 16px;">Catatan</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Catatan Admin</th>
                        <th style="padding:12px 16px;">Tanggal</th>
                        <th style="padding:12px 16px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contentCreator->sampleRequests as $req)
                    <tr>
                        <td style="padding:12px 16px;">{{ $req->product->name ?? '-' }}</td>
                        <td style="padding:12px 16px;text-align:center;">{{ $req->quantity }}</td>
                        <td style="padding:12px 16px;"><span title="{{ $req->notes }}">{{ Str::limit($req->notes, 40) ?: '-' }}</span></td>
                        <td style="padding:12px 16px;">
                            @if($req->status === 'pending')
                                <span class="badge bg-warning/20 text-warning rounded-full px-3 py-1 text-xs font-semibold">Menunggu</span>
                            @elseif($req->status === 'approved')
                                <span class="badge bg-success/20 text-success rounded-full px-3 py-1 text-xs font-semibold">Disetujui</span>
                            @elseif($req->status === 'rejected')
                                <span class="badge bg-danger/20 text-danger rounded-full px-3 py-1 text-xs font-semibold">Ditolak</span>
                            @elseif($req->status === 'shipped')
                                <span class="badge bg-info/20 text-info rounded-full px-3 py-1 text-xs font-semibold">Shipped</span>
                            @endif
                        </td>
                        <td style="padding:12px 16px;font-size:12px;color:#6b7280;">{{ $req->admin_notes ?? '-' }}</td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">{{ $req->created_at->format('d M Y') }}</td>
                        <td style="padding:12px 16px;">
                            @if($req->status === 'pending')
                            <div class="flex items-center gap-2 justify-center">
                                <form action="{{ route('admin.content-creators.sample-requests.approve', $req) }}" method="POST" onsubmit="return confirm('Setujui pengajuan sampel ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-full px-3 py-1 text-xs font-semibold">✅ Approve</button>
                                </form>
                                <form action="{{ route('admin.content-creators.sample-requests.reject', $req) }}" method="POST" onsubmit="return confirm('Tolak pengajuan sampel ini?')" class="flex items-center gap-1">
                                    @csrf
                                    <input type="text" name="admin_notes" placeholder="Catatan..." class="form-input text-xs w-24 py-1 px-2 rounded-md border-gray-300">
                                    <button type="submit" class="btn btn-sm btn-danger rounded-full px-3 py-1 text-xs font-semibold">❌ Reject</button>
                                </form>
                            </div>
                            @elseif($req->status === 'approved')
                            <div class="flex items-center justify-center">
                                <form action="{{ route('admin.content-creators.sample-requests.ship', $req) }}" method="POST" onsubmit="return confirm('Tandai sampel ini sudah dikirim?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-info rounded-full px-3 py-1 text-xs font-semibold">🚚 Tandai Dikirim</button>
                                </form>
                            </div>
                            @else
                            <span class="text-xs text-gray-400" style="display:block;text-align:center;">
                                @if($req->reviewed_at) Reviewed {{ $req->reviewed_at->format('d/m/Y') }} @endif
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;padding:24px 16px;color:#9ca3af;font-size:13px;">Belum ada klaim hadiah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
