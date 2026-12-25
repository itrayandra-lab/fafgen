@extends('admin.layouts.app')
@section('title', 'Content Creator')
@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="panel p-5">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h5 class="font-bold text-lg" style="color:#17140f;">🎬 Manajemen Content Creator</h5>
                <p class="text-sm text-gray-500 mt-1">Karyawan yang bergabung sebagai content creator, konten & klaim hadiah bulanan mereka.</p>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <a href="{{ route('admin.content-creators.prizes.index') }}" class="btn btn-warning" style="border-radius:8px;">🏆 Hadiah Bulanan/Tahunan</a>
                <form method="GET" style="display:flex;gap:8px;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/email..." class="form-input" style="padding:8px 12px;border-radius:8px;font-size:13px;">
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;">Cari</button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;padding:12px 16px;border-radius:10px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px;">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="panel bg-gradient-to-r from-rose-500 to-rose-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $stats['total'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Total Creator</div>
                </div>
                <div class="text-white text-4xl opacity-30">🎬</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-green-500 to-green-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $stats['active'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Aktif</div>
                </div>
                <div class="text-white text-4xl opacity-30">✅</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-blue-500 to-blue-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $stats['total_posts'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Total Konten</div>
                </div>
                <div class="text-white text-4xl opacity-30">📹</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-amber-500 to-amber-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $stats['pending_samples'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Klaim Hadiah Menunggu</div>
                </div>
                <div class="text-white text-4xl opacity-30">🎁</div>
            </div>
        </div>
    </div>

    {{-- Pending sample requests quick panel --}}
    @if($pendingSamples->isNotEmpty())
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;">
            <span style="font-weight:600;font-size:14px;color:#17140f;">🎁 Klaim Hadiah Menunggu Review</span>
        </div>
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Creator</th>
                        <th style="padding:12px 16px;">Produk</th>
                        <th style="padding:12px 16px;">Qty</th>
                        <th style="padding:12px 16px;">Catatan</th>
                        <th style="padding:12px 16px;">Tanggal</th>
                        <th style="padding:12px 16px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingSamples as $req)
                    <tr>
                        <td style="padding:12px 16px;">
                            <div style="font-weight:600;font-size:13px;">{{ $req->contentCreator->user->name ?? '-' }}</div>
                        </td>
                        <td style="padding:12px 16px;">{{ $req->product->name ?? '-' }}</td>
                        <td style="padding:12px 16px;text-align:center;">{{ $req->quantity }}</td>
                        <td style="padding:12px 16px;"><span title="{{ $req->notes }}">{{ Str::limit($req->notes, 40) ?: '-' }}</span></td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">{{ $req->created_at->format('d M Y') }}</td>
                        <td style="padding:12px 16px;">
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
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Creators Table --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;">
            <span style="font-weight:600;font-size:14px;color:#17140f;">Daftar Content Creator</span>
        </div>
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Creator</th>
                        <th style="padding:12px 16px;">Instagram</th>
                        <th style="padding:12px 16px;">TikTok</th>
                        <th style="padding:12px 16px;">Konten</th>
                        <th style="padding:12px 16px;">Hadiah Menunggu</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Gabung</th>
                        <th style="padding:12px 16px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($creators as $creator)
                    <tr>
                        <td style="padding:12px 16px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                @php $ccColors = ['#e11d48','#ec4899','#f59e0b','#a57c36','#a57c36','#a57c36']; @endphp
                                <div style="width:36px;height:36px;border-radius:50%;background:{{ $ccColors[$loop->index % count($ccColors)] }};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">
                                    {{ strtoupper(substr($creator->user->name ?? '-', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:13px;color:#17140f;">{{ $creator->user->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:#9ca3af;">{{ $creator->user->email ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="padding:12px 16px;font-size:12px;">
                            @if($creator->instagram_username)
                            <a href="{{ $creator->instagramUrl() }}" target="_blank" rel="noopener" style="color:#765717;text-decoration:none;font-weight:500;">📷 Instagram</a>
                            @else
                            <span style="color:#d1d5db;">-</span>
                            @endif
                        </td>
                        <td style="padding:12px 16px;font-size:12px;">
                            @if($creator->tiktok_username)
                            <a href="{{ $creator->tiktokUrl() }}" target="_blank" rel="noopener" style="color:#765717;text-decoration:none;font-weight:500;">🎵 TikTok</a>
                            @else
                            <span style="color:#d1d5db;">-</span>
                            @endif
                        </td>
                        <td style="padding:12px 16px;">
                            <span style="display:inline-flex;align-items:center;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;background:#f8f1de;color:#765717;">
                                {{ $creator->posts->count() }} video
                            </span>
                        </td>
                        <td style="padding:12px 16px;">
                            @php $pendingCount = $creator->sampleRequests->where('status', 'pending')->count(); @endphp
                            @if($pendingCount > 0)
                            <span style="display:inline-flex;align-items:center;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;background:#fef3c7;color:#d97706;">{{ $pendingCount }} pending</span>
                            @else
                            <span style="font-size:11px;color:#d1d5db;">-</span>
                            @endif
                        </td>
                        <td style="padding:12px 16px;">
                            <span style="font-size:11px;font-weight:600; {{ $creator->status === 'active' ? 'color:#a57c36;' : 'color:#ef4444;' }}">
                                ● {{ $creator->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">{{ $creator->joined_at?->format('d/m/Y') ?? '-' }}</td>
                        <td style="padding:12px 16px;text-align:center;">
                            <div style="display:flex;align-items:center;gap:8px;justify-content:center;">
                                <a href="{{ route('admin.content-creators.show', $creator) }}" class="btn btn-sm btn-outline-primary rounded-full px-3 py-1 text-xs font-semibold">Detail</a>
                                <form action="{{ route('admin.content-creators.toggle', $creator) }}" method="POST" onsubmit="return confirm('Ubah status creator ini?')">
                                    @csrf
                                    <label style="position:relative;display:inline-block;width:40px;height:22px;cursor:pointer;">
                                        <input type="checkbox" {{ $creator->status === 'active' ? 'checked' : '' }}
                                               onchange="this.form.submit()"
                                               style="opacity:0;width:0;height:0;position:absolute;">
                                        <span style="position:absolute;top:0;left:0;right:0;bottom:0;border-radius:12px;transition:all 0.3s;{{ $creator->status === 'active' ? 'background:#a57c36;' : 'background:#e5e7eb;' }}"></span>
                                        <span style="position:absolute;top:2px;{{ $creator->status === 'active' ? 'left:20px;' : 'left:2px;' }}width:18px;height:18px;border-radius:50%;background:#fff;transition:all 0.3s;box-shadow:0 1px 3px rgba(0,0,0,0.2);"></span>
                                    </label>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:40px 16px;">
                            <div style="font-size:36px;margin-bottom:8px;">🎬</div>
                            <div style="font-size:14px;font-weight:600;color:#17140f;">Belum ada content creator</div>
                            <div style="font-size:12px;color:#9ca3af;margin-top:4px;">Content creator akan muncul saat karyawan bergabung lewat menu cepat profil.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $creators->links() }}
        </div>
    </div>
</div>
@endsection
