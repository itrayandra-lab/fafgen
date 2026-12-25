@extends('admin.layouts.app')
@section('title', 'Program Affiliate')
@section('content')

@if(!request('agent_tier'))
{{-- ============================================ --}}
{{-- STATS CARDS - AFFILIATE FOCUS - Only show when viewing ALL affiliates --}}
{{-- ============================================ --}}
@if(\App\Services\Fafra\Plan::enabled())
@php
  $ranks = \App\Models\Fafra\Tier::byLevel();
  $counts = \App\Models\Affiliate\Affiliate::where('tier', 'affiliate')->selectRaw('rank_level, count(*) as total')->groupBy('rank_level')->pluck('total', 'rank_level');
@endphp
<div class="panel mb-6">
  <h5 class="font-semibold mb-3">Sebaran peringkat · {{ $stats['affiliators'] }} mitra</h5>
  <div class="ad-ranks">
    @foreach($ranks as $rank)<div><b>{{ $counts[$rank->level] ?? 0 }}</b><span>{{ $rank->code }} · {{ $rank->discount }}%</span><small>{{ $rank->name }}</small></div>@endforeach
  </div>
</div>
@else
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">🔗</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['affiliators'] }}</div>
                <div class="text-xs text-gray-500">Total Affiliate</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">🔵</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['basic'] }}</div>
                <div class="text-xs text-gray-500">Basic — Beginner</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">🟢</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['growth'] }}</div>
                <div class="text-xs text-gray-500">Growth</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">🏆</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['champion'] }}</div>
                <div class="text-xs text-gray-500">Champion</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(139,92,246,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">💸</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ \App\Services\AffiliateRates::format(min(array_column(\App\Services\AffiliateRates::tiers(), 'rate'))) }}–{{ \App\Services\AffiliateRates::format(max(array_column(\App\Services\AffiliateRates::tiers(), 'rate'))) }}%</div>
                <div class="text-xs text-gray-500">Tiered Commission</div>
                <div class="text-xs text-gray-400" style="font-size:10px;">Basic → Growth → Champion</div>
            </div>
        </div>
    </div>
</div>

@endif

{{-- Revenue & Orders Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">💰</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['total_revenue']) }}</div>
                <div class="text-xs text-gray-500">Total Revenue Affiliate</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">📦</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ number_format($stats['total_orders']) }}</div>
                <div class="text-xs text-gray-500">Total Order via Affiliate</div>
            </div>
        </div>
    </div>
</div>
@endif

@if(!request('agent_tier'))
{{-- ============================================ --}}
{{-- CHARTS & RANKINGS - Only show when viewing ALL affiliates --}}
{{-- ============================================ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Chart: Orders per Month --}}
    <div class="panel p-5">
        <h5 class="font-semibold text-base mb-4 dark:text-white-light">📊 Order Affiliate per Bulan</h5>
        <div style="display:flex;align-items:flex-end;gap:8px;height:160px;padding-top:10px;">
        @php 
            $ordersData = $ordersPerMonth->toArray();
            $maxOrders = max(1, !empty($ordersData) && !empty(array_column($ordersData, 'count'))
                ? max(array_column($ordersData, 'count'))
                : 1); 
        @endphp
            @foreach($ordersPerMonth as $month)
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
                <span style="font-size:11px;font-weight:600;color:#17140f;">{{ $month['count'] }}</span>
                <div style="width:100%;background:linear-gradient(180deg,#a57c36,#6b8cff);border-radius:6px 6px 0 0;min-height:4px;height:{{ ($month['count'] / $maxOrders) * 120 }}px;transition:height 0.3s;"></div>
                <span style="font-size:10px;color:#888;">{{ $month['month'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Chart: Revenue per Channel --}}
    <div class="panel p-5">
        <h5 class="font-semibold text-base mb-4 dark:text-white-light">📈 Revenue per Channel</h5>
        @if(!empty($revenueByChannel))
        @php 
            $maxRevenue = max(1, !empty($revenueByChannel) ? max($revenueByChannel) : 1); 
            $channelColors = ['internal' => '#a57c36', 'external' => '#ec4899', 'other' => '#6b7280']; 
        @endphp
        <div class="space-y-3">
            @foreach($revenueByChannel as $channel => $revenue)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium capitalize">{{ $channel }}</span>
                    <span class="text-gray-500">{{ formatRupiah($revenue) }}</span>
                </div>
                <div style="height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden;">
                    <div style="height:100%;width:{{ ($revenue / $maxRevenue) * 100 }}%;background:{{ $channelColors[$channel] ?? '#6b7280' }};border-radius:4px;transition:width 0.5s;"></div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-gray-400 py-8">{{ __('messages.no_revenue_data') }}</p>
        @endif
    </div>
</div>

{{-- Rankings --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Top by Revenue --}}
    <div class="panel p-5">
        <h5 class="font-semibold text-base mb-4 dark:text-white-light">🏆 Top 5 — Revenue Tertinggi</h5>
        <div class="space-y-3">
            @forelse($topByRevenue as $i => $aff)
            <div class="flex items-center gap-3 p-2 rounded-lg {{ $i === 0 ? 'bg-yellow-50 dark:bg-yellow-900/10' : '' }}">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold flex-shrink-0"
                     style="{{ $i === 0 ? 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;' : ($i === 1 ? 'background:linear-gradient(135deg,#9ca3af,#d1d5db);color:#fff;' : ($i === 2 ? 'background:linear-gradient(135deg,#cd7f32,#daa06d);color:#fff;' : 'background:#f3f4f6;color:#6b7280;')) }}">
                    {{ $i + 1 }}
                </div>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('admin.affiliates.show', $aff) }}" class="text-sm font-semibold text-primary hover:underline truncate block">{{ $aff->user->name }}</a>
                    @php
                        $tierStyles = ['distributor' => 'background:rgba(165,124,54,0.1);color:#a57c36;', 'affiliate' => 'background:rgba(165,124,54,0.1);color:#765717;'];
                    @endphp
                    <span class="inline-block text-[10px] font-semibold px-2 py-0.5 rounded-full mt-0.5" style="{{ $tierStyles[$aff->tier] ?? 'background:#f3f4f6;color:#6b7280;' }}">{{ $aff->tier_label }}</span>
                </div>
                <div class="text-sm font-bold dark:text-white-light text-right">{{ formatRupiah($aff->revenue ?? 0) }}</div>
            </div>
            @empty
            <p class="text-center text-gray-400 py-4">{{ __('messages.admin_no_data') }}</p>
            @endforelse
        </div>
    </div>

    {{-- Top by Orders --}}
    <div class="panel p-5">
        <h5 class="font-semibold text-base mb-4 dark:text-white-light">📦 Top 5 — Order Terbanyak</h5>
        <div class="space-y-3">
            @forelse($topByOrders as $i => $aff)
            <div class="flex items-center gap-3 p-2 rounded-lg {{ $i === 0 ? 'bg-blue-50 dark:bg-blue-900/10' : '' }}">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold flex-shrink-0"
                     style="{{ $i === 0 ? 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;' : ($i === 1 ? 'background:linear-gradient(135deg,#9ca3af,#d1d5db);color:#fff;' : ($i === 2 ? 'background:linear-gradient(135deg,#cd7f32,#daa06d);color:#fff;' : 'background:#f3f4f6;color:#6b7280;')) }}">
                    {{ $i + 1 }}
                </div>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('admin.affiliates.show', $aff) }}" class="text-sm font-semibold text-primary hover:underline truncate block">{{ $aff->user->name }}</a>
                    @php
                        $tierStyles = ['distributor' => 'background:rgba(165,124,54,0.1);color:#a57c36;', 'affiliate' => 'background:rgba(165,124,54,0.1);color:#765717;'];
                    @endphp
                    <span class="inline-block text-[10px] font-semibold px-2 py-0.5 rounded-full mt-0.5" style="{{ $tierStyles[$aff->tier] ?? 'background:#f3f4f6;color:#6b7280;' }}">{{ $aff->tier_label }}</span>
                </div>
                <div class="text-sm font-bold dark:text-white-light text-right">{{ $aff->paid_orders_count ?? 0 }} order</div>
            </div>
            @empty
            <p class="text-center text-gray-400 py-4">{{ __('messages.admin_no_data') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endif

{{-- ============================================ --}}
{{-- MEMBER LIST --}}
{{-- ============================================ --}}
<div class="panel">
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <h5 class="font-semibold text-lg dark:text-white-light">Daftar Affiliate</h5>
        <a href="{{ route('admin.affiliates.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Tambah Member
        </a>
    </div>

    @if(! \App\Services\Fafra\Plan::enabled())
    {{-- Filter cepat menurut level (ikut daftar level di Pengaturan Komisi) --}}
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.affiliates.index') }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('agent_tier') ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ !request('agent_tier') ? 'background:linear-gradient(135deg,#a57c36,#6b8cff);' : 'background:#f3f4f6;' }}">
            📊 Semua Affiliate ({{ $stats['affiliators'] }})
        </a>
        @foreach($levelStats as $lv)
        <a href="{{ route('admin.affiliates.index', ['agent_tier' => $lv['key']] + request()->except('agent_tier', 'page')) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('agent_tier') === $lv['key'] ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('agent_tier') === $lv['key'] ? 'background:linear-gradient(135deg,#6366f1,#818cf8);' : 'background:#f3f4f6;' }}">
            {{ $lv['name'] }} ({{ $lv['count'] }})
        </a>
        @endforeach
    </div>

    @endif

{{-- Filters --}}
    <form method="GET" class="flex gap-3 mb-5 flex-wrap">
        @if(request('tier'))<input type="hidden" name="tier" value="{{ request('tier') }}">@endif
        @if(request('agent_tier'))<input type="hidden" name="agent_tier" value="{{ request('agent_tier') }}">@endif
        
        {{-- Filter by Parent Distributor (Simplified - no channel filter) --}}
        <select name="parent_id" class="form-select w-auto">
            <option value="">Semua Parent Distributor</option>
            <optgroup label="🏢 Internal (FAFGEN)">
                @foreach($distributorsInternal as $dist)
                <option value="{{ $dist->id }}" {{ request('parent_id') == $dist->id ? 'selected' : '' }}>
                    {{ $dist->user->name }}
                </option>
                @endforeach
            </optgroup>
            <optgroup label="🌍 External (Partner)">
                @foreach($distributorsExternal as $dist)
                <option value="{{ $dist->id }}" {{ request('parent_id') == $dist->id ? 'selected' : '' }}>
                    {{ $dist->user->name }}
                </option>
                @endforeach
            </optgroup>
        </select>
        
        <input type="text" name="q" value="{{ request('q') }}" class="form-input w-auto" placeholder="Cari nama/email...">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
    </form>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table-hover">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Tier</th>
                    <th>Referral Code</th>
                    <th>Parent</th>
                    <th>Komisi</th>
                    <th>Orders</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($affiliates as $aff)
                <tr>
                    <td>
                        <div class="font-semibold">{{ $aff->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $aff->user->email }}</div>
                    </td>
                    <td>
                        @php
                            $tierBadgeStyles = [
                                'basic' => 'background:linear-gradient(135deg,#a57c36,#60a5fa);color:#fff;',
                                'growth' => 'background:linear-gradient(135deg,#a57c36,#d9b56b);color:#fff;',
                                'champion' => 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;',
                            ];
                        @endphp
                        @if($aff->tier === 'distributor')
                            <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full" style="background:linear-gradient(135deg,#f43f5e,#fb7185);color:#fff;">
                                🏆 Distributor
                            </span>
                            <br><small class="text-xs text-gray-500 mt-1">
                                {{ \App\Services\AffiliateRates::distributorDirect() }}% komisi langsung
                            </small>
                        @else
                            <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $tierBadgeStyles[$aff->agent_tier ?? 'basic'] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                                {{ \App\Services\Fafra\Plan::enabled() ? (\App\Models\Fafra\Tier::byLevel()[$aff->rank_level]->name ?? 'Mitra Baru') : \App\Services\AffiliateRates::levelName($aff->agent_tier ?? \App\Services\AffiliateRates::lowestLevel()) }}
                            </span>
                            <br><small class="text-xs text-gray-500 mt-1">
                                {{ $aff->commission_rate ?? 10 }}% komisi
                            </small>
                        @endif
                    </td>
                    <td>
                        <span x-data="{ copied: false }" class="inline-flex items-center gap-1 cursor-pointer group"
                              @click="navigator.clipboard.writeText('{{ $aff->referral_code }}'); copied = true; setTimeout(() => copied = false, 2000)">
                            <code class="text-xs px-2 py-1 rounded group-hover:bg-primary/10 transition-colors" style="background:#f3f4f6;">{{ $aff->referral_code }}</code>
                            <span x-show="!copied" class="text-gray-400 group-hover:text-primary transition-colors">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><rect x="9" y="9" width="13" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M5 15H4C2.9 15 2 14.1 2 13V4C2 2.9 2.9 2 4 2H13C14.1 2 15 2.9 15 4V5" stroke="currentColor" stroke-width="1.5"/></svg>
                            </span>
                            <span x-show="copied" x-cloak class="text-green-500 text-[10px] font-medium">✓ Copied</span>
                        </span>
                    </td>
                    <td>
                        @php
                            $parentDistributor = $aff->distributor;
                            $parentAffiliate = $aff->parent;
                        @endphp
                        @if($parentDistributor)
                            <span class="text-xs px-2 py-1 rounded" style="background:#f3f4f6;">
                                {{ $parentDistributor->user->name }}
                            </span>
                        @elseif($parentAffiliate)
                            <span class="text-xs px-2 py-1 rounded" style="background:#e0e7ff;color:#4338ca;">
                                {{ $parentAffiliate->user->name }}
                            </span>
                        @else
                            <span class="text-gray-400 italic text-xs">Mandiri</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $aff->getCurrentCommissionRate() }}%</strong>
                        <br><small class="text-xs text-gray-400">dari total penjualan tim</small>
                    </td>
                    <td>{{ $aff->orders_count }}</td>
                    <td>
                        @php
                            $statusBadge = [
                                'active' => 'background:rgba(165,124,54,0.1);color:#765717;',
                                'suspended' => 'background:rgba(245,158,11,0.1);color:#d97706;',
                                'inactive' => 'background:rgba(239,68,68,0.1);color:#dc2626;',
                            ];
                        @endphp
                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $statusBadge[$aff->status] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                            {{ statusLabel($aff->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.affiliates.show', $aff) }}" class="btn btn-sm btn-outline-info" title="Detail">👁</a>
                            <a href="{{ route('admin.affiliates.edit', $aff) }}" class="btn btn-sm btn-outline-primary" title="Edit">✏️</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-8 text-gray-400">{{ __('messages.no_affiliate_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $affiliates->links() }}</div>
</div>
@endsection
