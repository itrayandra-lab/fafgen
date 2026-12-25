@extends('admin.layouts.app')
@section('title', 'Pengajuan Sampel Karyawan')
@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="panel p-5">
        <a href="{{ route('admin.content-creators.index') }}" style="font-size:13px;color:#6b7280;text-decoration:none;font-weight:500;">← Kembali ke Content Creator</a>
        <h5 class="font-bold text-lg mt-1" style="color:#17140f;">📦 Pengajuan Sampel Karyawan</h5>
        <p class="text-sm text-gray-500 mt-1">Semua pengajuan sampel produk dari seluruh content creator karyawan, untuk kebutuhan pembuatan video.</p>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;padding:12px 16px;border-radius:10px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px;">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="panel bg-gradient-to-r from-amber-500 to-amber-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $counts['pending'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Diajukan</div>
                </div>
                <div class="text-white text-4xl opacity-30">⏳</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-blue-500 to-blue-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $counts['approved'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Diproses</div>
                </div>
                <div class="text-white text-4xl opacity-30">🔄</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-green-500 to-green-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $counts['shipped'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Sudah Diambil</div>
                </div>
                <div class="text-white text-4xl opacity-30">✅</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-red-500 to-red-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $counts['rejected'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Ditolak</div>
                </div>
                <div class="text-white text-4xl opacity-30">❌</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="panel" style="border-radius:16px;">
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Creator</th>
                        <th style="padding:12px 16px;">Produk</th>
                        <th style="padding:12px 16px;">Qty</th>
                        <th style="padding:12px 16px;">Catatan</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Tanggal</th>
                        <th style="padding:12px 16px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td style="padding:12px 16px;">
                            <div style="font-weight:600;font-size:13px;">{{ $req->contentCreator->user->name ?? '-' }}</div>
                        </td>
                        <td style="padding:12px 16px;">{{ $req->product->name ?? '-' }}</td>
                        <td style="padding:12px 16px;text-align:center;">{{ $req->quantity }}</td>
                        <td style="padding:12px 16px;"><span title="{{ $req->notes }}">{{ Str::limit($req->notes, 40) ?: '-' }}</span></td>
                        <td style="padding:12px 16px;">
                            @if($req->status === 'pending')
                                <span class="badge bg-warning/20 text-warning rounded-full px-3 py-1 text-xs font-semibold">⏳ Diajukan</span>
                            @elseif($req->status === 'approved')
                                <span class="badge bg-info/20 text-info rounded-full px-3 py-1 text-xs font-semibold">🔄 Diproses</span>
                            @elseif($req->status === 'rejected')
                                <span class="badge bg-danger/20 text-danger rounded-full px-3 py-1 text-xs font-semibold">❌ Ditolak</span>
                            @elseif($req->status === 'shipped')
                                <span class="badge bg-success/20 text-success rounded-full px-3 py-1 text-xs font-semibold">✅ Sudah Diambil</span>
                            @endif
                        </td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">{{ $req->created_at->format('d M Y H:i') }}</td>
                        <td style="padding:12px 16px;">
                            @if($req->status === 'pending')
                            <div class="flex items-center gap-2 justify-center">
                                <form action="{{ route('admin.content-creators.sample-requests.approve', $req) }}" method="POST" onsubmit="return confirm('Proses pengajuan sampel ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-full px-3 py-1 text-xs font-semibold">✅ Proses</button>
                                </form>
                                <form action="{{ route('admin.content-creators.sample-requests.reject', $req) }}" method="POST" onsubmit="return confirm('Tolak pengajuan sampel ini?')" class="flex items-center gap-1">
                                    @csrf
                                    <input type="text" name="admin_notes" placeholder="Catatan..." class="form-input text-xs w-24 py-1 px-2 rounded-md border-gray-300">
                                    <button type="submit" class="btn btn-sm btn-danger rounded-full px-3 py-1 text-xs font-semibold">❌ Tolak</button>
                                </form>
                            </div>
                            @elseif($req->status === 'approved')
                            <div class="flex items-center justify-center">
                                <form action="{{ route('admin.content-creators.sample-requests.ship', $req) }}" method="POST" onsubmit="return confirm('Tandai sampel ini sudah diambil?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-info rounded-full px-3 py-1 text-xs font-semibold">✅ Tandai Diambil</button>
                                </form>
                            </div>
                            @else
                            <span class="text-xs text-gray-400" style="display:block;text-align:center;">
                                @if($req->reviewed_at) Diproses {{ $req->reviewed_at->format('d/m/Y') }} @endif
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-400 py-8">Belum ada pengajuan sampel.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
