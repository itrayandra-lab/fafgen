@extends('admin.layouts.app')
@section('title', 'Kelola Dropshipper')
@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">📦</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['total'] }}</div>
                <div class="text-xs text-gray-500">Total Dropshipper</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">✅</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['active'] }}</div>
                <div class="text-xs text-gray-500">Aktif</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">⏳</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['pending'] }}</div>
                <div class="text-xs text-gray-500">Menunggu</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(139,92,246,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">💰</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['total_orders_value']) }}</div>
                <div class="text-xs text-gray-500">Total Penjualan</div>
            </div>
        </div>
    </div>
</div>

{{-- Member List --}}
<div class="panel">
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <h5 class="font-semibold text-lg dark:text-white-light">Daftar Dropshipper</h5>
    </div>

    {{-- Quick Filter Pills --}}
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.dropshippers.index') }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('status') ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ !request('status') ? 'background:linear-gradient(135deg,#a57c36,#6b8cff);' : 'background:#f3f4f6;' }}">
            📊 All ({{ $stats['total'] }})
        </a>
        <a href="{{ route('admin.dropshippers.index', ['status' => 'active']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('status') === 'active' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('status') === 'active' ? 'background:linear-gradient(135deg,#a57c36,#d9b56b);' : 'background:#f3f4f6;' }}">
            ✅ Aktif ({{ $stats['active'] }})
        </a>
        <a href="{{ route('admin.dropshippers.index', ['status' => 'pending']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('status') === 'pending' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('status') === 'pending' ? 'background:linear-gradient(135deg,#f59e0b,#fbbf24);' : 'background:#f3f4f6;' }}">
            ⏳ Pending ({{ $stats['pending'] }})
        </a>
        <a href="{{ route('admin.dropshippers.index', ['status' => 'suspended']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('status') === 'suspended' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('status') === 'suspended' ? 'background:linear-gradient(135deg,#ef4444,#f87171);' : 'background:#f3f4f6;' }}">
            🚫 Suspended ({{ $stats['suspended'] }})
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex gap-3 mb-5 flex-wrap">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif

        <input type="text" name="q" value="{{ request('q') }}" class="form-input w-auto" placeholder="Cari nama/email/toko...">
        <select name="platform" class="form-select w-auto">
            <option value="">Semua Platform</option>
            <option value="tiktok" {{ request('platform') === 'tiktok' ? 'selected' : '' }}>TikTok</option>
            <option value="shopee" {{ request('platform') === 'shopee' ? 'selected' : '' }}>Shopee</option>
            <option value="instagram" {{ request('platform') === 'instagram' ? 'selected' : '' }}>Instagram</option>
            <option value="lainnya" {{ request('platform') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
        <button type="submit" class="btn btn-outline-primary">Cari</button>
    </form>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table-hover">
            <thead>
                <tr>
                    <th>Dropshipper</th>
                    <th>Toko</th>
                    <th>Platform</th>
                    <th>Kode</th>
                    <th>Diskon</th>
                    <th>Orders</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dropshippers as $ds)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center font-bold text-primary text-xs">
                                {{ strtoupper(substr($ds->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-semibold">{{ $ds->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $ds->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-sm">{{ $ds->store_name ?? '-' }}</span>
                    </td>
                    <td>
                        @php
                            $platformIcons = [
                                'tiktok' => '🎵',
                                'shopee' => '🛒',
                                'instagram' => '📸',
                            ];
                        @endphp
                        <span class="text-sm capitalize">{{ $platformIcons[$ds->platform] ?? '' }} {{ $ds->platform ?? '-' }}</span>
                    </td>
                    <td>
                        <span x-data="{ copied: false }" class="inline-flex items-center gap-1 cursor-pointer group"
                              @click="navigator.clipboard.writeText('{{ $ds->dropshipper_code }}'); copied = true; setTimeout(() => copied = false, 2000)">
                            <code class="text-xs px-2 py-1 rounded" style="background:#f3f4f6;">{{ $ds->dropshipper_code }}</code>
                            <span x-show="!copied" class="text-gray-400 group-hover:text-primary transition-colors">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><rect x="9" y="9" width="13" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M5 15H4C2.9 15 2 14.1 2 13V4C2 2.9 2.9 2 4 2H13C14.1 2 15 2.9 15 4V5" stroke="currentColor" stroke-width="1.5"/></svg>
                            </span>
                            <span x-show="copied" x-cloak class="text-green-500 text-[10px] font-medium">✓</span>
                        </span>
                    </td>
                    <td>
                        <strong>{{ $ds->discount_percent }}%</strong>
                        <br><small class="text-xs text-gray-400">diskon</small>
                    </td>
                    <td>
                        {{ $ds->orders_count }}
                        <br><small class="text-xs text-gray-400">order</small>
                    </td>
                    <td>
                        @php
                            $statusBadge = [
                                'active' => 'background:linear-gradient(135deg,#a57c36,#d9b56b);color:#fff;',
                                'pending' => 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;',
                                'suspended' => 'background:linear-gradient(135deg,#ef4444,#f87171);color:#fff;',
                            ];
                        @endphp
                        <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $statusBadge[$ds->status] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                            {{ statusLabel($ds->status) }}
                        </span>
                    </td>
                    <td>
                        {{ $ds->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.dropshippers.show', $ds) }}" class="btn btn-sm btn-outline-primary" title="Detail">👁</a>
                            @if($ds->status === 'pending')
                            <form action="{{ route('admin.dropshippers.approve', $ds) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Approve">✓</button>
                            </form>
                            @endif
                            @if($ds->status === 'active')
                            <form action="{{ route('admin.dropshippers.suspend', $ds) }}" method="POST" class="inline" onsubmit="return confirm('Suspend dropshipper ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Suspend">🚫</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-8 text-gray-400">{{ __('messages.no_dropshippers') }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $dropshippers->withQueryString()->links() }}</div>
</div>
@endsection
