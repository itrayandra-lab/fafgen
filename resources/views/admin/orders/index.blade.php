@extends('admin.layouts.app')
@section('title', 'Pesanan')

@section('content')
<div>
    {{-- Breadcrumb --}}
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>{{ __('messages.orders') }}</span></li>
    </ul>

    {{-- ============================================ --}}
    {{-- STATUS TABS (Shopee-style) --}}
    {{-- ============================================ --}}
    <div class="panel mb-0 rounded-b-none p-0">
        {{-- Jenis pengiriman: dikirim lewat kurir dan ambil sendiri ditangani dengan cara berbeda --}}
        <div class="flex flex-wrap gap-2 px-5 pt-4">
            @foreach(['' => ['Semua pesanan', 'all'], 'kurir' => ['🚚 Dikirim lewat kurir', 'kurir'], 'ambil' => ['🏭 Ambil sendiri di pabrik', 'ambil']] as $val => [$lbl, $ck])
            <a href="{{ route('admin.orders.index', array_filter(['kirim' => $val, 'status' => request('status'), 'q' => request('q')])) }}"
               class="text-xs font-semibold px-3 py-1.5 rounded-full whitespace-nowrap"
               style="{{ ($kirim ?? '') === $val ? 'background:#a57c36;color:#fff;' : 'background:#f1f5f9;color:#475569;' }}">
                {{ $lbl }} <span style="opacity:.8;">({{ $kirimCounts[$ck] ?? 0 }})</span>
            </a>
            @endforeach
        </div>
        <div class="flex overflow-x-auto" style="border-bottom: 2px solid #f1f5f9;">
            @php
                $pickupView = ($kirim ?? '') === 'ambil';
                $tabs = [
                    'all' => ['label' => __('messages.admin_all'), 'icon' => '📋'],
                    'pending_payment' => ['label' => __('messages.status_unpaid'), 'icon' => '⏳'],
                    'processing' => ['label' => 'Sedang diproses', 'icon' => '📦'],
                    'shipped' => ['label' => $pickupView ? 'Siap diambil' : __('messages.admin_shipped'), 'icon' => '🚚'],
                    'delivered' => ['label' => $pickupView ? 'Sudah diambil' : __('messages.admin_delivered'), 'icon' => '✨'],
                    'cancelled' => ['label' => 'Dibatalkan', 'icon' => '❌'],
                ];
                $currentStatus = request('status', 'all');
            @endphp
            @foreach($tabs as $key => $tab)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $key !== 'all' ? $key : null, 'kirim' => $kirim ?? null])) }}"
               class="flex items-center gap-2 px-5 py-4 text-sm font-medium whitespace-nowrap transition-colors relative {{ $currentStatus === $key ? 'text-primary' : 'text-gray-500 hover:text-gray-700' }}"
               @if($currentStatus === $key) style="border-bottom: 2px solid #a57c36; margin-bottom: -2px;" @endif>
                <span>{{ $tab['label'] }}</span>
                @if(($statusCounts[$key] ?? 0) > 0)
                <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[10px] font-bold rounded-full {{ $currentStatus === $key ? 'text-white' : 'text-gray-600' }}"
                      style="{{ $currentStatus === $key ? 'background:#a57c36;' : 'background:#f1f5f9;' }}">
                    {{ $statusCounts[$key] ?? 0 }}
                </span>
                @endif
            </a>
            @endforeach
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- SEARCH BAR --}}
    {{-- ============================================ --}}
    <div class="panel rounded-t-none pt-5">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            @if($kirim ?? null)<input type="hidden" name="kirim" value="{{ $kirim }}">@endif
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M20 20L16.5 16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('messages.admin_search') }}..." class="form-input ltr:pl-10 rtl:pr-10 w-full">
            </div>
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="ltr:mr-1 rtl:ml-1"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M20 20L16.5 16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                {{ __('messages.admin_search') }}
            </button>
        </form>

        {{-- ============================================ --}}
        {{-- ORDERS LIST (card-style rows) --}}
        {{-- ============================================ --}}
        <div class="space-y-3">
            @forelse($orders as $order)
            <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-4 hover:shadow-sm transition-shadow">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    {{-- Left: Order info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-2">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-bold text-primary hover:underline">{{ $order->order_number }}</a>
                            <span class="text-[11px] text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-600 dark:text-gray-400">
                            {{-- Customer --}}
                            <span class="flex items-center gap-1">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/><path d="M5 20C5 17.24 7.24 15 10 15H14C16.76 15 19 17.24 19 20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                {{ $order->user?->name ?? 'Guest' }}
                            </span>
                            {{-- Products --}}
                            @if($order->relationLoaded('items') && $order->items->count() > 0)
                            <span class="flex items-center gap-1">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M3.5 9.5H20.5V19C20.5 20.1 19.6 21 18.5 21H5.5C4.4 21 3.5 20.1 3.5 19V9.5Z" stroke="currentColor" stroke-width="1.5"/><path d="M2 7C2 5.9 2.9 5 4 5H20C21.1 5 22 5.9 22 7V9.5H2V7Z" stroke="currentColor" stroke-width="1.5"/></svg>
                                {{ Str::limit($order->items->first()->product?->name ?? __('messages.th_product'), 25) }}
                                @if($order->items->count() > 1)
                                <span class="text-gray-400">dan {{ $order->items->count() - 1 }} {{ __('messages.th_product') }}</span>
                                @endif
                            </span>
                            @endif
                            {{-- Delivery Method --}}
                            @if($order->isPickup())
                            <span class="flex items-center gap-1 font-semibold" style="color:#2e7d32;">🏭 Ambil sendiri di pabrik</span>
                            @else
                            <span class="flex items-center gap-1 font-semibold" style="color:#765717;">🚚 Kurir {{ strtoupper($order->shipping_courier ?: '-') }}@if($order->shipping_awb) · resi ada @endif</span>
                            @endif
                            {{-- Referral --}}
                            @if($order->affiliate_id)
                            <span class="flex items-center gap-1">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <span class="text-primary font-medium">{{ $order->affiliate?->user?->name ?? $order->referral_code }}</span>
                            </span>
                            @endif
                        </div>
                    </div>

                    {{-- Right: Total + Status + Action --}}
                    <div class="flex items-center gap-4 sm:flex-shrink-0">
                        {{-- Total --}}
                        <div class="text-right">
                            <div class="text-sm font-bold dark:text-white-light">{{ formatRupiah($order->total) }}</div>
                        </div>

                        {{-- Status Badge --}}
                        @php
                            $statusStyles = [
                                'pending_payment' => 'background:rgba(245,158,11,0.1);color:#d97706;',
                                'confirmed' => 'background:rgba(6,182,212,0.1);color:#0891b2;',
                                'processing' => 'background:rgba(165,124,54,0.1);color:#765717;',
                                'shipped' => 'background:rgba(139,92,246,0.1);color:#8a6620;',
                                'delivered' => 'background:rgba(165,124,54,0.1);color:#765717;',
                                'cancelled' => 'background:rgba(239,68,68,0.1);color:#dc2626;',
                            ];
                            $badgeStyle = $statusStyles[$order->status] ?? 'background:#f3f4f6;color:#6b7280;';
                        @endphp
                        <span class="text-xs font-semibold px-3 py-1.5 rounded-full whitespace-nowrap" style="{{ $badgeStyle }}">
                            {{ $order->status_label }}
                        </span>

                        {{-- Aksi: membuka pesanan untuk diperiksa. Status tidak diubah dari daftar. --}}
                        @php
                            $todo = in_array($order->status, ['confirmed', 'processing'], true);
                            $actionLabel = $todo
                                ? ($order->isPickup() ? 'Siapkan pesanan' : ($order->shipping_awb ? 'Periksa pesanan' : 'Proses & isi resi'))
                                : ($order->status === 'shipped' ? ($order->isPickup() ? 'Lihat' : 'Lihat & lacak') : __('messages.admin_view'));
                        @endphp
                        <div class="flex gap-2">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm {{ $todo ? 'btn-primary' : 'btn-outline-primary' }}">{{ $actionLabel }}</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-16">
                <div class="text-4xl mb-3">📦</div>
                <p class="text-gray-400 text-sm">{{ __('messages.no_orders_found') }}</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-5">{{ $orders->links('vendor.pagination.tailwind') }}</div>
    </div>
</div>
@endsection
