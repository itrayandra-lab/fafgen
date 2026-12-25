@extends('admin.layouts.app')
@section('title', 'Pesanan Dropship')
@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">📦</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['total'] }}</div>
                <div class="text-xs text-gray-500">Total Pesanan</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">⏳</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['pending_payment'] }}</div>
                <div class="text-xs text-gray-500">Menunggu Bayar</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">✅</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $stats['paid'] }}</div>
                <div class="text-xs text-gray-500">Sudah Bayar</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(139,92,246,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">💰</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['total_value']) }}</div>
                <div class="text-xs text-gray-500">Total Value</div>
            </div>
        </div>
    </div>
</div>

{{-- Order List --}}
<div class="panel">
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <h5 class="font-semibold text-lg dark:text-white-light">Pesanan Dropship</h5>
    </div>

    {{-- Quick Filter Pills --}}
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.dropship.orders.index') }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('status') && !request('payment_status') ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ !request('status') && !request('payment_status') ? 'background:linear-gradient(135deg,#a57c36,#6b8cff);' : 'background:#f3f4f6;' }}">
            📊 All ({{ $stats['total'] }})
        </a>
        <a href="{{ route('admin.dropship.orders.index', ['status' => 'pending_payment']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('status') === 'pending_payment' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('status') === 'pending_payment' ? 'background:linear-gradient(135deg,#f59e0b,#fbbf24);' : 'background:#f3f4f6;' }}">
            ⏳ Pending ({{ $stats['pending_payment'] }})
        </a>
        <a href="{{ route('admin.dropship.orders.index', ['payment_status' => 'paid']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('payment_status') === 'paid' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('payment_status') === 'paid' ? 'background:linear-gradient(135deg,#a57c36,#d9b56b);' : 'background:#f3f4f6;' }}">
            ✅ Paid ({{ $stats['paid'] }})
        </a>
        <a href="{{ route('admin.dropship.orders.index', ['status' => 'shipped']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('status') === 'shipped' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
           style="{{ request('status') === 'shipped' ? 'background:linear-gradient(135deg,#a57c36,#60a5fa);' : 'background:#f3f4f6;' }}">
            🚚 Shipped
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex gap-3 mb-5 flex-wrap">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        @if(request('payment_status'))<input type="hidden" name="payment_status" value="{{ request('payment_status') }}">@endif

        <input type="text" name="search" value="{{ request('search') }}" class="form-input w-auto" placeholder="No. Pesanan...">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
    </form>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table-hover">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Dropshipper</th>
                    <th>Platform</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="{{ in_array($order->status, ['pending_payment', 'payment_submitted']) ? 'bg-yellow-50 dark:bg-yellow-900/10' : '' }}">
                    <td>
                        <div class="font-semibold text-primary">{{ $order->order_number }}</div>
                        @if($order->platform_source)
                        <span class="text-xs capitalize text-gray-500">{{ $order->platform_source }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center font-bold text-primary text-xs">
                                {{ strtoupper(substr($order->dropshipper->user->name ?? 'N', 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-sm">{{ $order->dropshipper->store_name ?? ($order->dropshipper->user->name ?? '-') }}</div>
                                <div class="text-xs text-gray-500">{{ $order->dropshipper->dropshipper_code ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @php
                            $platformIcons = [
                                'tiktok' => '🎵 TikTok',
                                'shopee' => '🛒 Shopee',
                                'instagram' => '📸 Instagram',
                            ];
                        @endphp
                        <span class="text-sm">{{ $platformIcons[$order->platform_source] ?? ucfirst($order->platform_source ?? '-') }}</span>
                    </td>
                    <td>
                        <span class="text-sm">{{ $order->items_count ?? 0 }} item</span>
                        @if($order->has_resi)
                        <span class="ml-1" title="Ada resi">📎</span>
                        @endif
                    </td>
                    <td>
                        <strong class="text-success">{{ formatRupiah($order->total) }}</strong>
                        <div class="text-xs text-gray-400">
                            @if($order->discount_percent > 0)
                            Diskon {{ $order->discount_percent }}%
                            @endif
                        </div>
                    </td>
                    <td>
                        @php
                            $paymentBadge = [
                                'paid' => 'background:linear-gradient(135deg,#a57c36,#d9b56b);color:#fff;',
                                'confirmed' => 'background:linear-gradient(135deg,#a57c36,#60a5fa);color:#fff;',
                                'unpaid' => 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;',
                            ];
                        @endphp
                        <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $paymentBadge[$order->payment_status] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                            {{ statusLabel($order->payment_status) }}
                        </span>
                    </td>
                    <td>
                        @php
                            $statusBadge = [
                                'pending_payment' => 'background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;',
                                'payment_submitted' => 'background:linear-gradient(135deg,#a57c36,#a78bfa);color:#fff;',
                                'confirmed' => 'background:linear-gradient(135deg,#a57c36,#60a5fa);color:#fff;',
                                'processing' => 'background:linear-gradient(135deg,#ec4899,#f472b6);color:#fff;',
                                'shipped' => 'background:linear-gradient(135deg,#14b8a6,#2dd4bf);color:#fff;',
                                'delivered' => 'background:linear-gradient(135deg,#a57c36,#d9b56b);color:#fff;',
                                'cancelled' => 'background:linear-gradient(135deg,#ef4444,#f87171);color:#fff;',
                            ];
                        @endphp
                        <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $statusBadge[$order->status] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td>
                        <div class="text-sm">{{ $order->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                    </td>
                    <td>
                        <a href="{{ route('admin.dropship.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">👁</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-8 text-gray-400">{{ __('messages.dropship_no_orders') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->withQueryString()->links() }}</div>
</div>
@endsection
