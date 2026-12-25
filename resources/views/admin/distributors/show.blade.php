@extends('admin.layouts.app')
@section('title', 'Detail Distributor — ' . $distributor->user->name)
@section('content')

{{-- Header --}}
<div class="panel p-5 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h5 class="font-semibold text-2xl dark:text-white-light">{{ $distributor->user->name }}</h5>
            <p class="text-sm text-gray-500 mt-1">{{ $distributor->user->email }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.distributors.edit', $distributor) }}" class="btn btn-primary">
                ✏️ Edit
            </a>
            <a href="{{ route('admin.distributors.index') }}" class="btn btn-outline-secondary">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="mb-4" style="max-width:420px;">
        @include('admin.partials.deactivate-delete', ['affiliate' => $distributor])
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded">
            <div class="text-xs text-gray-500 mb-1">Level</div>
            <div class="text-lg font-bold">🏆 Distributor</div>
        </div>
        <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded">
            <div class="text-xs text-gray-500 mb-1">Referral Code</div>
            <div class="text-lg font-bold font-mono text-primary">{{ $distributor->referral_code }}</div>
        </div>
        <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded">
            <div class="text-xs text-gray-500 mb-1">Status</div>
            <div class="text-lg font-bold">
                @if($distributor->status === 'active')
                    <span class="text-green-600">✓ Aktif</span>
                @else
                    <span class="text-red-600">✗ {{ statusLabel($distributor->status) }}</span>
                @endif
            </div>
        </div>
        <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded">
            <div class="text-xs text-gray-500 mb-1">Bergabung</div>
            <div class="text-lg font-bold">{{ $distributor->created_at->format('d M Y') }}</div>
        </div>
    </div>
</div>

{{-- Sales Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(139,92,246,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">👥</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $affiliates->count() }}</div>
                <div class="text-xs text-gray-500">Total Affiliates</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">💰</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($salesStats['total_sales']) }}</div>
                <div class="text-xs text-gray-500">Total Penjualan (All Time)</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">📦</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light">{{ $salesStats['total_orders'] }}</div>
                <div class="text-xs text-gray-500">Total Order</div>
            </div>
        </div>
    </div>
    <div class="panel p-5">
        <div class="flex items-center gap-3">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;font-size:22px;">💸</div>
            <div>
                <div class="text-2xl font-bold dark:text-white-light text-yellow-600">{{ formatRupiah($salesStats['projected_commission']) }}</div>
                <div class="text-xs text-gray-500">Komisi Periode Ini (Direct + Override)</div>
            </div>
        </div>
    </div>
</div>

{{-- Commission Breakdown Panel --}}
<div class="panel p-5 mb-6">
    <h6 class="font-semibold text-base mb-4 dark:text-white-light">💸 Rincian Komisi Distributor</h6>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        {{-- Direct Commission --}}
        <div class="p-4 rounded-lg border border-green-200 dark:border-green-800 bg-green-50/50 dark:bg-green-900/10">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Komisi Langsung</span>
                <span class="badge bg-green-100 text-green-700 text-xs">{{ $salesStats['direct_commission_rate'] }}%</span>
            </div>
            <div class="text-2xl font-bold text-green-600">{{ formatRupiah($salesStats['direct_commission']) }}</div>
            <div class="text-xs text-gray-400 mt-1">dari penjualan sendiri {{ formatRupiah($salesStats['own_sales_this_month']) }}</div>
            <div class="mt-2 text-xs text-green-600">
                ✅ Langsung — tanpa syarat minimum
            </div>
        </div>

        {{-- Override Commission --}}
        <div class="p-4 rounded-lg border border-purple-200 dark:border-purple-800 bg-purple-50/50 dark:bg-purple-900/10">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Override Bawahan</span>
                <span class="badge bg-purple-100 text-purple-700 text-xs">{{ count($salesStats['override_breakdown']) }} affiliate</span>
            </div>
            <div class="text-2xl font-bold text-purple-600">{{ formatRupiah($salesStats['override_total']) }}</div>
            @if(!empty($salesStats['override_breakdown']))
            <div class="mt-2 space-y-1 max-h-28 overflow-y-auto">
                @foreach($salesStats['override_breakdown'] as $item)
                <div class="flex justify-between text-xs text-gray-500">
                    <span>{{ $item['name'] }} <span class="text-gray-400">({{ $item['tier'] }})</span></span>
                    <span class="font-semibold text-purple-600">{{ formatRupiah($item['amount']) }}</span>
                </div>
                @endforeach
            </div>
            @else
            <div class="mt-2 text-xs text-gray-400">{{ __('messages.distributor_no_child_affiliates') }}</div>
            @endif
        </div>
    </div>
</div>

{{-- Progress Bar --}}
<div class="panel p-5 mb-6">
    <div class="flex items-center justify-between mb-3">
        <span class="text-sm font-semibold dark:text-white-light">📊 Total Proyeksi Komisi Periode Ini</span>
        <span class="text-lg font-bold text-yellow-600">{{ formatRupiah($salesStats['projected_commission']) }}</span>
    </div>
    <div class="grid grid-cols-3 gap-3 text-center">
        <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded">
            <div class="text-lg font-bold text-gray-700 dark:text-gray-200">{{ formatRupiah($salesStats['own_sales_this_month']) }}</div>
            <div class="text-xs text-gray-400">Penjualan Sendiri</div>
        </div>
        <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded">
            <div class="text-lg font-bold text-gray-700 dark:text-gray-200">{{ formatRupiah($salesStats['month_team_sales'] - $salesStats['own_sales_this_month']) }}</div>
            <div class="text-xs text-gray-400">Penjualan Tim</div>
        </div>
        <div class="p-3 bg-green-50 dark:bg-green-900/20 rounded border border-green-200">
            <div class="text-lg font-bold text-green-600">{{ formatRupiah($salesStats['projected_commission']) }}</div>
            <div class="text-xs text-gray-400">Total Komisi</div>
        </div>
    </div>
</div>

{{-- Info Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    {{-- Referral Info --}}
    <div class="panel p-5">
        <h6 class="font-semibold text-base mb-4 dark:text-white-light">🔗 Referral Info</h6>
        <div class="space-y-3 text-sm">
            <div>
                <div class="text-xs text-gray-500">Referral Code</div>
                <code class="px-3 py-2 bg-gray-100 dark:bg-gray-800 rounded block mt-1 font-mono">{{ $distributor->referral_code }}</code>
            </div>
            <div>
                <div class="text-xs text-gray-500">Referral Link</div>
                <code class="px-3 py-2 bg-gray-100 dark:bg-gray-800 rounded block mt-1 font-mono text-xs break-all">{{ $distributor->referral_link }}</code>
            </div>
        </div>
    </div>

    {{-- Commission Info --}}
    <div class="panel p-5">
        <h6 class="font-semibold text-base mb-4 dark:text-white-light">💸 Sistem Komisi</h6>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Diskon Belanja:</span>
                <span class="font-bold">{{ $distributor->discount_percent }}%</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Komisi:</span>
                <span class="font-bold">{{ $salesStats['direct_commission_rate'] }}% dari penjualan sendiri</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Override tim:</span>
                <span class="font-bold">sesuai level tiap affiliate bawahan</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Syarat minimum:</span>
                <span class="font-bold">Tidak ada</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Tutup Buku:</span>
                <span class="font-bold">Tanggal 25</span>
            </div>
        </div>
    </div>
</div>

{{-- Payout Info --}}
<div class="panel p-5 mb-6">
    <h6 class="font-semibold text-base mb-4 dark:text-white-light">🏦 Rekening untuk Transfer Komisi</h6>
    @if($distributor->has_payout_info)
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <div class="text-xs text-gray-500 mb-1">Bank</div>
            <div class="font-semibold">{{ $distributor->bank_name }} @if($distributor->bank_branch)<small class="text-gray-400 font-normal">— {{ $distributor->bank_branch }}</small>@endif</div>
        </div>
        <div>
            <div class="text-xs text-gray-500 mb-1">Nomor Rekening</div>
            <div class="font-semibold font-mono">{{ $distributor->bank_account }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-500 mb-1">Nama Pemilik</div>
            <div class="font-semibold">{{ $distributor->account_holder }}</div>
        </div>
    </div>
    @if($distributor->npwp)
    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <div class="text-xs text-gray-500 mb-1">NPWP</div>
            <div class="font-semibold font-mono">{{ $distributor->npwp }}</div>
        </div>
        @if($distributor->address)
        <div>
            <div class="text-xs text-gray-500 mb-1">Alamat</div>
            <div class="font-semibold">{{ $distributor->address }}@if($distributor->city), {{ $distributor->city }}@endif</div>
        </div>
        @endif
    </div>
    @endif
    @else
    <div class="text-center py-4">
        <span class="text-yellow-600 text-sm">⚠️ Info rekening belum diisi.</span>
        <a href="{{ route('admin.distributors.edit', $distributor) }}" class="btn btn-sm btn-outline-primary ml-3">Edit</a>
    </div>
    @endif
</div>

{{-- Affiliates under this distributor --}}
<div class="panel p-5 mb-6">
    <h6 class="font-semibold text-lg mb-4 dark:text-white-light">👥 Affiliates ({{ $affiliates->count() }})</h6>
    @if($affiliates->count() > 0)
        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Affiliate</th>
                        <th>Sub-Tier</th>
                        <th>Sales Periode Ini</th>
                        <th>Komisi</th>
                        <th>Status</th>
                        <th>Bergabung</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($affiliates as $aff)
                    @php
                        $affMonthOrders = \App\Models\Ecommerce\Order::where('affiliate_id', $aff->id)
                            ->where('payment_status', 'paid')
                            ->whereYear('paid_at', now()->year)
                            ->whereMonth('paid_at', now()->month)
                            ->with('items')->get();
                        $affMonthSales = 0;
                        foreach ($affMonthOrders as $o) {
                            foreach ($o->items as $i) {
                                $het = $i->product ? (float) $i->product->price : (float) $i->product_price;
                                $affMonthSales += $het * $i->quantity;
                            }
                        }
                    @endphp
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $aff->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $aff->user->email }}</div>
                        </td>
                        <td>
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full"
                                  style="background:rgba(165,124,54,0.1);color:#765717;">
                                {{ \App\Services\AffiliateRates::levelName($aff->agent_tier ?? \App\Services\AffiliateRates::lowestLevel()) }}
                            </span>
                        </td>
                        <td><strong>{{ formatRupiah($affMonthSales) }}</strong></td>
                        <td><strong>{{ \App\Services\AffiliateRates::affiliateRate($aff->agent_tier ?? \App\Services\AffiliateRates::lowestLevel()) }}%</strong></td>
                        <td>
                            @if($aff->status === 'active')
                                <span class="text-green-600 text-xs">✓ Aktif</span>
                            @else
                                <span class="text-red-600 text-xs">✗ {{ statusLabel($aff->status) }}</span>
                            @endif
                        </td>
                        <td class="text-sm text-gray-500">{{ $aff->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center py-8 text-gray-400">{{ __('messages.distributor_no_affiliates_under') }}</p>
    @endif
</div>

{{-- Recent Orders --}}
<div class="panel p-5">
    <h6 class="font-semibold text-lg mb-4 dark:text-white-light">📦 Recent Orders ({{ $orders->count() }})</h6>
    @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-primary hover:underline font-mono text-sm">
                                #{{ $order->order_number }}
                            </a>
                        </td>
                        <td>
                            <div class="font-semibold">{{ $order->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                        </td>
                        <td class="font-semibold">{{ formatRupiah($order->total) }}</td>
                        <td>
                            @php
                                $statusBadge = [
                                    'paid' => 'background:rgba(165,124,54,0.1);color:#765717;',
                                    'pending' => 'background:rgba(245,158,11,0.1);color:#d97706;',
                                    'failed' => 'background:rgba(239,68,68,0.1);color:#dc2626;',
                                    'cancelled' => 'background:rgba(107,114,128,0.1);color:#4b5563;',
                                ];
                            @endphp
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full" style="{{ $statusBadge[$order->payment_status] ?? 'background:#f3f4f6;color:#6b7280;' }}">
                                {{ statusLabel($order->payment_status) }}
                            </span>
                        </td>
                        <td class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center py-8 text-gray-400">{{ __('messages.distributor_no_orders_via_referral') }}</p>
    @endif
</div>

@endsection
