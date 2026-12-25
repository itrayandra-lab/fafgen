@extends('admin.layouts.app')
@section('title', 'Distributor')
@section('content')

{{-- STATS --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(139,92,246,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">🏆</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['total'] }}</div>
                <div class="text-xs text-gray-500">Total Distributors</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">💰</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['total_revenue']) }}</div>
                <div class="text-xs text-gray-500">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">📦</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ number_format($stats['total_orders']) }}</div>
                <div class="text-xs text-gray-500">Total Orders</div>
            </div>
        </div>
    </div>
</div>

{{-- Top Distributors --}}
<div class="panel p-5 mb-6">
    <h5 class="font-semibold text-base mb-4 dark:text-white-light">🏆 Top 5 Distributors — Revenue Tertinggi</h5>
    <div class="space-y-3">
        @forelse($topByRevenue as $i => $dist)
        <div class="flex items-center gap-3 p-2 rounded-lg {{ $i === 0 ? 'bg-yellow-50 dark:bg-yellow-900/10' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold flex-shrink-0"
                 style="{{ $i === 0 ? 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;' : ($i === 1 ? 'background:linear-gradient(135deg,#9ca3af,#d1d5db);color:#fff;' : ($i === 2 ? 'background:linear-gradient(135deg,#cd7f32,#daa06d);color:#fff;' : 'background:#f3f4f6;color:#6b7280;')) }}">
                {{ $i + 1 }}
            </div>
            <div class="flex-1 min-w-0">
                <a href="{{ route('admin.distributors.show', $dist) }}" class="text-sm font-semibold text-primary hover:underline truncate block">{{ $dist->user->name }}</a>
            </div>
            <div class="text-sm font-bold dark:text-white-light text-right">{{ formatRupiah($dist->revenue ?? 0) }}</div>
        </div>
        @empty
        <p class="text-center text-gray-400 py-4">{{ __('messages.no_distributors') }}</p>
        @endforelse
    </div>
</div>

{{-- DISTRIBUTOR LIST --}}
<div class="panel">
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <h5 class="font-semibold text-lg dark:text-white-light">Daftar Distributors</h5>
        <a href="{{ route('admin.distributors.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Tambah Distributor
        </a>
    </div>

    {{-- Search --}}
    <form method="GET" class="flex gap-3 mb-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-input w-auto" placeholder="Cari nama/email...">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
    </form>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table-hover">
            <thead>
                <tr>
                    <th>Distributor</th>
                    <th>Referral Code</th>
                    <th>Affiliates</th>
                    <th>Orders</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributors as $dist)
                <tr>
                    <td>
                        <div class="font-semibold">{{ $dist->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $dist->user->email }}</div>
                    </td>
                    <td>
                        <span x-data="{ copied: false }" class="inline-flex items-center gap-1 cursor-pointer group"
                              @click="navigator.clipboard.writeText('{{ $dist->referral_code }}'); copied = true; setTimeout(() => copied = false, 2000)">
                            <code class="text-xs px-2 py-1 rounded group-hover:bg-primary/10 transition-colors" style="background:#f3f4f6;">{{ $dist->referral_code }}</code>
                            <span x-show="!copied" class="text-gray-400 group-hover:text-primary transition-colors">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><rect x="9" y="9" width="13" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M5 15H4C2.9 15 2 14.1 2 13V4C2 2.9 2.9 2 4 2H13C14.1 2 15 2.9 15 4V5" stroke="currentColor" stroke-width="1.5"/></svg>
                            </span>
                            <span x-show="copied" x-cloak class="text-green-500 text-[10px] font-medium">✓ Copied</span>
                        </span>
                    </td>
                    <td>{{ $dist->children_count ?? 0 }}</td>
                    <td>{{ $dist->orders_count }}</td>
                    <td>
                        @php
                            $statusBadge = [
                                'active' => 'background:rgba(165,124,54,0.1);color:#765717;',
                                'suspended' => 'background:rgba(245,158,11,0.1);color:#d97706;',
                                'inactive' => 'background:rgba(239,68,68,0.1);color:#dc2626;',
                            ];
                        @endphp
                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $statusBadge[$dist->status] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                            {{ statusLabel($dist->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.distributors.show', $dist) }}" class="btn btn-sm btn-outline-info" title="Detail">👁</a>
                            <a href="{{ route('admin.distributors.edit', $dist) }}" class="btn btn-sm btn-outline-primary" title="Edit">✏️</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-400">{{ __('messages.no_distributors') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $distributors->links() }}</div>
</div>
@endsection
