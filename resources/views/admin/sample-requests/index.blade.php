@extends('admin.layouts.app')
@section('title', 'Pengajuan Sampel Mitra')

@section('content')
<div class="panel">
    <div class="flex items-center justify-between mb-5">
        <h5 class="font-semibold text-lg dark:text-white-light">📦 Pengajuan Sampel Mitra</h5>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="panel bg-gradient-to-r from-amber-500 to-amber-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $counts['pending'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Menunggu</div>
                </div>
                <div class="text-white text-4xl opacity-30">⏳</div>
            </div>
        </div>
        <div class="panel bg-gradient-to-r from-green-500 to-green-400 !border-none">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-white text-3xl font-bold">{{ $counts['approved'] }}</div>
                    <div class="text-white/80 text-sm mt-1">Disetujui</div>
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
    <div class="table-responsive">
        <table class="table-hover">
            <thead>
                <tr>
                    <th>Affiliate</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Alasan</th>
                    <th>Alamat Kirim</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>
                        <div class="font-semibold">{{ $req->affiliate?->user?->name ?? '-' }}</div>
                        <div class="text-xs text-gray-500">{{ ucfirst($req->affiliate?->tier ?? '') }}</div>
                    </td>
                    <td>{{ $req->product?->name ?? '-' }}</td>
                    <td class="text-center">{{ $req->quantity }}</td>
                    <td>
                        <span title="{{ $req->reason }}">{{ Str::limit($req->reason, 50) }}</span>
                    </td>
                    <td>
                        <span title="{{ $req->shipping_address }}">{{ Str::limit($req->shipping_address, 40) }}</span>
                    </td>
                    <td>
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
                    <td class="text-xs text-gray-500">{{ $req->created_at->format('d M Y H:i') }}</td>
                    <td>
                        @if($req->status === 'pending')
                        <div class="flex items-center gap-2 justify-center">
                            {{-- Approve --}}
                            <form action="{{ route('admin.sample-requests.approve', $req) }}" method="POST" onsubmit="return confirm('Setujui permintaan sampel ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success rounded-full px-3 py-1 text-xs font-semibold">
                                    ✅ Approve
                                </button>
                            </form>

                            {{-- Reject --}}
                            <form action="{{ route('admin.sample-requests.reject', $req) }}" method="POST" onsubmit="return confirm('Tolak permintaan sampel ini?')" class="flex items-center gap-1">
                                @csrf
                                <input type="text" name="admin_notes" placeholder="Catatan..." class="form-input text-xs w-24 py-1 px-2 rounded-md border-gray-300">
                                <button type="submit" class="btn btn-sm btn-danger rounded-full px-3 py-1 text-xs font-semibold">
                                    ❌ Reject
                                </button>
                            </form>
                        </div>
                        @else
                            <span class="text-xs text-gray-400">
                                @if($req->reviewed_at)
                                    Reviewed {{ $req->reviewed_at->format('d/m/Y') }}
                                @endif
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-gray-400 py-8">{{ __('messages.no_sample_requests') }} produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $requests->links() }}
    </div>
</div>
@endsection
