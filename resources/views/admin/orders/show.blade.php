@extends('admin.layouts.app')
@section('title', __('messages.admin_order_detail'))

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
            <li class="before:content-['/'] ltr:before:mr-2"><a href="{{ route('admin.orders.index') }}" class="text-primary hover:underline">{{ __('messages.orders') }}</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>{{ $order->order_number }}</span></li>
    </ul>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">
            {{-- Items --}}
            <div class="panel">
                <h5 class="font-semibold text-lg dark:text-white-light mb-5">{{ __('messages.th_order') }} {{ __('messages.details') }}</h5>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('messages.th_product') }}</th>
                                <th class="text-center">{{ __('messages.th_quantity') }}</th>
                                <th class="text-right">{{ __('messages.th_price') }}</th>
                                <th class="text-right">{{ __('messages.th_subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-right">{{ formatRupiah($item->product_price) }}</td>
                                <td class="text-right font-semibold">{{ formatRupiah($item->subtotal) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right font-bold">{{ __('messages.th_total') }}</td>
                                <td class="text-right font-bold text-primary">{{ formatRupiah($order->total) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Shipping Info / Pickup Info --}}
            <div class="panel">
                <div class="flex items-center justify-between mb-5">
                    <h5 class="font-semibold text-lg dark:text-white-light">
                        @if($order->isPickup())
                            🏭 {{ __('messages.delivery_option_pickup') ?? 'Ambil di Pabrik' }}
                        @else
                            📦 {{ __('messages.shipping_info') }}
                        @endif
                    </h5>
                </div>

                @if($order->isPickup())
                <div class="bg-success/10 border border-success/20 rounded-lg p-4 text-sm text-success">
                    {{ __('messages.pickup_notice') ?? 'Pesanan tidak dikirim. Pelanggan mengambil sendiri di pabrik. Ongkos kirim Rp 0.' }}
                </div>
                @elseif($order->shipping_courier)
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-400 block">{{ __('messages.courier_name') }}</span>
                            <span class="font-semibold">{{ strtoupper($order->shipping_courier) }} {{ $order->shipping_service ?? '' }}</span>
                        </div>
                        @if($order->shipping_etd)
                        <div>
                            <span class="text-gray-400 block">{{ __('messages.shipping_etd') ?? 'Estimasi' }}</span>
                            <span class="font-semibold">{{ $order->shipping_etd }} {{ __('messages.shipping_days') ?? 'hari' }}</span>
                        </div>
                        @endif
                        @if($order->shipping_awb)
                        <div class="col-span-2">
                            <span class="text-gray-400 block">{{ __('messages.resi_awb') }}</span>
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-lg text-primary">{{ $order->shipping_awb }}</span>
                                @if($order->tracking_url)
                                <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    {{ __('messages.track_package') }}
                                </a>
                                @endif
                            </div>
                        </div>
                        @endif
                        @if($order->shipped_at)
                        <div class="col-span-2">
                            <span class="text-gray-400 block">{{ __('messages.shipped_at') ?? 'Dikirim Pada' }}</span>
                            <span>{{ $order->shipped_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                @if($order->shipping_awb && !$order->isPickup())
                    @include('partials.shipment-timeline', ['order' => $order, 'trackUrl' => route('admin.orders.track', $order)])
                @endif

                {{-- Form Update Shipping (muncul jika status = processing atau shipped, tidak relevan untuk pickup) --}}
                @if(!$order->isPickup() && (in_array($order->status, ['processing', 'shipped']) || ($order->payment_status === 'paid' && !in_array($order->status, ['delivered', 'cancelled']))))
                <form action="{{ route('admin.orders.updateShipping', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                        <p class="text-sm text-blue-700 dark:text-blue-300 mb-3 font-medium">📝 {{ __('messages.admin_resi_upload_hint') ?? 'Upload nomor resi dari kurir. Kurir & layanan sudah dipilih saat checkout.' }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                            <div>
                                <label class="block text-xs font-medium mb-1">{{ __('messages.courier_name') }}</label>
                                {{-- Pembeli memilih kurir saat checkout, tetapi yang dipakai admin bisa berbeda: pilih kurir yang sebenarnya --}}
                                @php
                                    $courierNames = ['jne' => 'JNE', 'jnt' => 'J&T Express', 'sicepat' => 'SiCepat', 'tiki' => 'TIKI', 'pos' => 'POS Indonesia', 'ninja' => 'Ninja Xpress', 'sap' => 'SAP Express', 'ide' => 'ID Express', 'lion' => 'Lion Parcel', 'wahana' => 'Wahana', 'sentral' => 'Sentral Cargo', 'rex' => 'REX'];
                                    $chosen = strtolower((string) $order->shipping_courier);
                                @endphp
                                <select name="shipping_courier" class="form-select text-sm" required>
                                    @if($chosen && !isset($courierNames[$chosen]))<option value="{{ $chosen }}" selected>{{ strtoupper($chosen) }} (pilihan pembeli)</option>@endif
                                    @foreach($courierNames as $code => $name)
                                    <option value="{{ $code }}" {{ $chosen === $code ? 'selected' : '' }}>{{ $name }}{{ $chosen === $code ? ' (pilihan pembeli)' : '' }}</option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="original_courier" value="{{ $chosen }}">
                                @if($order->shipping_service)<p class="text-xs text-gray-500 mt-1">Layanan pilihan pembeli: {{ $order->shipping_service }}</p>@endif
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium mb-1">{{ __('messages.resi_awb') }}</label>
                                <input type="text" name="shipping_awb" value="{{ old('shipping_awb', $order->shipping_awb) }}" class="form-input text-sm" placeholder="Contoh: JP1234567890" maxlength="100" autocomplete="off">
                                <p class="text-xs text-gray-500 mt-1">Format: huruf/angka, maks 100 karakter. Otomatis uppercase.</p>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-full">
                            <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ __('messages.admin_save') }} {{ __('messages.th_resi') }}
                        </button>
                    </div>
                </form>
                @elseif(!$order->isPickup() && !$order->shipping_awb)
                <div class="text-center py-4 text-gray-400">
                    <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <p class="text-sm">{{ __('messages.admin_resi_file_not_found') }}</p>
                </div>
                @endif
            </div>

            {{-- Shipping Address --}}
            @if($order->isPickup())
            <div class="panel" style="border:1px solid #a5d6a7;">
                <h5 class="font-semibold text-lg mb-3" style="color:#2e7d32;">🏭 Diambil sendiri di pabrik</h5>
                <p class="text-sm leading-relaxed">
                    Pengambil: <strong>{{ $order->recipient_name ?: ($order->user->name ?? '-') }}</strong><br>
                    HP: <strong>{{ $order->phone }}</strong>
                    @if($order->notes)<br><span class="text-gray-500">Catatan: {{ $order->notes }}</span>@endif
                </p>
                <p class="text-xs text-gray-500 mt-2">Alurnya: setelah dibayar, siapkan barangnya lalu ubah status ke <b>Siap diambil</b>. Setelah diambil, ubah ke <b>Sudah diambil</b>.</p>
            </div>
            @endif
            @unless($order->isPickup())
            <div class="panel">
                <h5 class="font-semibold text-lg dark:text-white-light mb-5">{{ __('messages.shipping_address') }}</h5>
                <p class="text-sm leading-relaxed">
                    <strong>{{ $order->recipient_name ?: ($order->user->name ?? '') }}</strong> · {{ $order->phone }}<br>
                    @if($order->shipping_street)
                    {{ $order->shipping_street }}<br>
                    @endif
                    @if($order->shipping_village)Kel. {{ $order->shipping_village }}, @endif
                    @if($order->shipping_district)Kec. {{ $order->shipping_district }}, @endif
                    {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                    @if($order->shipping_address)
                    <br><span class="text-gray-400">{{ $order->shipping_address }}</span>
                    @endif
                </p>
                @if($order->notes)
                <p class="text-sm text-gray-400 mt-3 italic">{{ __('messages.order_notes') ?? 'Catatan' }}: {{ $order->notes }}</p>
                @endif
            </div>
            @endunless
        </div>

        <div class="space-y-6">
            {{-- Status Update --}}
            <div class="panel">
                <h5 class="font-semibold text-lg dark:text-white-light mb-5">{{ __('messages.admin_shipping_updated') }}</h5>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">{{ __('messages.th_status') }}</label>
                        @if($order->status === 'cancelled')
                            <div class="text-sm text-gray-500">Pesanan ini sudah dibatalkan dan tidak bisa diubah lagi.</div>
                        @else
                        @if($order->payment_status !== 'paid')
                            <div class="text-sm mb-2" style="color:#b45309;">Belum dibayar. Hanya bisa dibatalkan sampai pembayaran masuk.</div>
                        @endif
                        <select name="status" class="form-select" onchange="this.dataset.cancel = (this.value === 'cancelled') ? '1' : ''">
                            @foreach($order->payment_status === 'paid'
                                ? ['processing' => 'Sedang diproses', 'shipped' => $order->isPickup() ? 'Siap diambil' : 'Sudah dikirim', 'delivered' => $order->isPickup() ? 'Sudah diambil' : 'Selesai (sudah diterima)', 'cancelled' => 'Batalkan pesanan']
                                : ['pending_payment' => 'Menunggu pembayaran', 'cancelled' => 'Batalkan pesanan'] as $val => $label)
                            <option value="{{ $val }}" {{ ($order->status === $val || ($val === 'processing' && $order->status === 'confirmed')) ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary w-full">{{ __('messages.admin_save_changes') }}</button>
                </form>
            </div>

            {{-- Order Info --}}
            <div class="panel">
                <h5 class="font-semibold text-lg dark:text-white-light mb-5">{{ __('messages.order_info') }}</h5>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.th_order_number') }}</span>
                        <span class="font-semibold">{{ $order->order_number }}</span>
                    </div>
<div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.admin_customers') ?? 'Pelanggan' }}</span>
                        <span>{{ $order->user?->name ?? 'Guest' }}</span>
                    </div>
<div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.th_date') ?? 'Tanggal' }}</span>
                        <span>{{ $order->created_at->format('d M Y H:i') }}</span>
                    </div>
@php
                        $statusBadge = [
                            'pending_payment' => 'badge-outline-warning',
                            'confirmed' => 'badge-outline-info',
                            'processing' => 'badge-outline-info',
                            'shipped' => 'badge-outline-primary',
                            'delivered' => 'badge-outline-success',
                            'cancelled' => 'badge-outline-danger',
                        ];
                    @endphp
                    <div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.status') }}</span>
                        <span class="badge {{ $statusBadge[$order->status] ?? 'badge-outline-secondary' }}">
                            {{ $order->status_label }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.th_total') }}</span>
                        <span class="font-bold text-primary">{{ formatRupiah($order->total) }}</span>
                    </div>
                </div>
            </div>

            {{-- Cancellation Info --}}
            @if($order->isCancelled())
            <div class="panel bg-danger/5 border border-danger/20">
                <h5 class="font-semibold text-lg dark:text-white-light mb-5">❌ {{ __('messages.order_cancelled_success') }}</h5>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">{{ __('messages.cancelled_at') ?? 'Dibatalkan Pada' }}</span>
                        <span>{{ $order->cancelled_at->format('d M Y H:i') }} WIB</span>
                    </div>
                    @if($order->cancellation_reason)
                    <div class="border-t pt-3 mt-3">
                        <span class="text-gray-400 block mb-2">{{ __('messages.cancellation_reason_label') }}</span>
                        <p class="text-sm leading-relaxed italic text-danger/80">{{ $order->cancellation_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Referral/Affiliate Info --}}
            @if($order->affiliate_id || $order->referral_code)
            <div class="panel">
                <h5 class="font-semibold text-lg dark:text-white-light mb-5">🔗 {{ __('messages.affiliate_info') ?? 'Info Referral & Komisi' }}</h5>
                <div class="space-y-3 text-sm">
                    @if($order->affiliate)
<div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.affiliate_link') ?? 'Dari Link' }}</span>
                        <a href="{{ route('admin.affiliates.show', $order->affiliate) }}" class="font-semibold text-primary hover:underline">{{ $order->affiliate->user->name }}</a>
                    </div>
<div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.affiliate_tier') ?? 'Tier' }}</span>
                        <span class="badge {{ $order->affiliate->tier === 'distributor' ? 'bg-primary' : ($order->affiliate->tier === 'agent' ? 'bg-info' : 'bg-success') }}">{{ $order->affiliate->tier_label }}</span>
                    </div>
<div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.affiliate_channel') ?? 'Channel' }}</span>
                        <span class="font-medium">{{ ucfirst($order->affiliate->channel ?? '-') }}</span>
                    </div>
                    @endif
<div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.affiliate_referral_code') ?? 'Kode Referral' }}</span>
                        <code class="bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded text-xs">{{ $order->referral_code }}</code>
                    </div>
                    @if(isset($commission) && $commission)
                    <div class="border-t pt-3 mt-3">
                        <div class="flex justify-between mb-1">
                            <span class="text-gray-400">{{ __('messages.affiliate_commission') ?? 'Komisi' }} ({{ $commission->commission_percent }}%)</span>
                            <span class="font-bold text-success">{{ $commission->commission_amount_formatted }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">{{ __('messages.affiliate_commission_status') ?? 'Status Komisi' }}</span>
                            <span class="badge {{ $commission->status === 'paid' ? 'bg-success' : ($commission->status === 'approved' ? 'bg-info' : 'bg-warning') }}">
                                {{ statusLabel($commission->status) }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary w-full text-center">← {{ __('messages.back') }}</a>
        </div>

    </div>
</div>
@endsection
