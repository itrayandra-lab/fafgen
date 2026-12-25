@extends('admin.layouts.app')
@section('title', 'Detail Dropshipper — ' . ($dropshipper->user->name ?? 'N/A'))
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Profile Card --}}
    <div class="panel">
        <div class="text-center mb-4">
            <div class="w-20 h-20 mx-auto rounded-full bg-primary/10 flex items-center justify-center text-2xl font-bold text-primary">
                {{ strtoupper(substr($dropshipper->user->name ?? 'N', 0, 2)) }}
            </div>
            <h4 class="font-bold text-lg mt-3">{{ $dropshipper->user->name ?? '-' }}</h4>
            <p class="text-sm text-gray-500">{{ $dropshipper->user->email ?? '-' }}</p>
            <span class="badge mt-2" style="{{ $dropshipper->status === 'active' ? 'background:#a57c36;color:#fff;' : ($dropshipper->status === 'pending' ? 'background:#f59e0b;color:#fff;' : 'background:#ef4444;color:#fff;') }}">
                {{ statusLabel($dropshipper->status) }}
            </span>
        </div>

        <div class="border-t pt-4 space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Kode</span>
                <code class="font-bold">{{ $dropshipper->dropshipper_code }}</code>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Toko</span>
                <span>{{ $dropshipper->store_name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Platform</span>
                <span class="capitalize">{{ $dropshipper->platform ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Diskon</span>
                <strong>{{ $dropshipper->discount_percent }}%</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Bergabung</span>
                <span>{{ $dropshipper->created_at->format('d M Y') }}</span>
            </div>
            @if($dropshipper->approved_at)
            <div class="flex justify-between">
                <span class="text-gray-500">Diapprove</span>
                <span>{{ $dropshipper->approved_at->format('d M Y H:i') }}</span>
            </div>
            @endif
        </div>

        {{-- Actions --}}
        <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-800 rounded text-xs">
            @if($dropshipper->status === 'pending')
            <form action="{{ route('admin.dropshippers.approve', $dropshipper) }}" method="POST" class="mb-2">
                @csrf
                <button type="submit" class="btn btn-success w-full">✅ Setujui Dropshipper</button>
            </form>
            @endif

            @if($dropshipper->status === 'active')
            <form action="{{ route('admin.dropshippers.suspend', $dropshipper) }}" method="POST">
                @csrf
                <textarea name="notes" class="form-control mb-2" rows="2" placeholder="Alasan suspend..."></textarea>
                <button type="submit" class="btn btn-outline-danger w-full">🚫 Bekukan</button>
            </form>
            @endif
        </div>
    </div>

    {{-- Orders --}}
    <div class="lg:col-span-2 panel">
        <h5 class="font-semibold text-lg mb-4">Riwayat Pesanan ({{ $dropshipper->orders->count() }})</h5>

        @if($dropshipper->orders->isNotEmpty())
        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dropshipper->orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.dropship.orders.show', $order->id) }}" class="text-primary font-medium">{{ $order->order_number }}</a>
                            @if($order->platform_source)
                            <div class="text-xs text-gray-500 capitalize">{{ $order->platform_source }}</div>
                            @endif
                        </td>
                        <td>{{ $order->items_count ?? 0 }}</td>
                        <td><strong>{{ formatRupiah($order->total) }}</strong></td>
                        <td>
                            <span class="badge" style="{{ $order->status === 'delivered' ? 'bg-success' : ($order->status === 'cancelled' ? 'bg-danger' : 'bg-warning') }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-center text-gray-400 py-8">{{ __('messages.no_orders') }}.</p>
        @endif
    </div>
</div>
@endsection
