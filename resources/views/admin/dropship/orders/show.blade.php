@extends('admin.layouts.app')

@section('title', 'Detail Pesanan Dropship')
@section('content')

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Detail Pesanan: {{ $order->order_number }}</h4>
        <a href="{{ route('admin.dropship.orders.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <!-- Order Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>No. Pesanan</strong></td>
                                    <td class="text-primary">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dropshipper</strong></td>
                                    <td>{{ $order->dropshipper->user->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Toko</strong></td>
                                    <td>{{ $order->dropshipper->store_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Platform</strong></td>
                                    <td class="text-capitalize">{{ $order->platform_source ?? '-' }}</td>
                                </tr>
                                @if($order->external_order_id)
                                <tr>
                                    <td><strong>External Order ID</strong></td>
                                    <td>{{ $order->external_order_id }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Tanggal</strong></td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Status Bayar</strong></td>
                                    <td>
                                        @if($order->payment_status == 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @elseif($order->payment_status == 'paid')
                                            <span class="badge bg-info">Paid</span>
                                        @else
                                            <span class="badge bg-warning">Unpaid</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status Pesanan</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'secondary') }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Subtotal</strong></td>
                                    <td>{{ formatRupiah($order->subtotal) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Ongkos Kirim</strong></td>
                                    <td>{{ formatRupiah($order->shipping_cost) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diskon</strong></td>
                                    <td>{{ $order->discount_percent }}%</td>
                                </tr>
                                <tr>
                                    <td><strong>TOTAL</strong></td>
                                    <td class="text-success"><strong>{{ formatRupiah($order->total) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Items ({{ $order->items_count }})</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Harga</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item['product_name'] ?? 'Unknown' }}</td>
                                <td class="text-center">{{ $item['quantity'] ?? 0 }}</td>
                                <td class="text-right">{{ formatRupiah($item['product_price'] ?? 0) }}</td>
                                <td class="text-right">{{ formatRupiah($item['subtotal'] ?? 0) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(in_array($order->status, ['confirmed', 'processing', 'shipped']))
                        <form method="POST" action="{{ route('admin.dropship.orders.updateShipping', $order->id) }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kurir *</label>
                                    <input type="text" name="shipping_courier" class="form-control" value="{{ $order->shipping_courier ?? 'jne' }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Service</label>
                                    <input type="text" name="shipping_service" class="form-control" value="{{ $order->shipping_service ?? '' }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">No. Resi AWB</label>
                                    <input type="text" name="shipping_awb" class="form-control" value="{{ $order->shipping_awb ?? '' }}">
                                </div>
                                <div class="col-md-2 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Update & Kirim
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan Admin</label>
                                <textarea name="admin_notes" class="form-control" rows="2">{{ $order->admin_notes ?? '' }}</textarea>
                            </div>
                        </form>
                    @else
                        @if($order->shipping_courier)
                            <p><strong>Kurir:</strong> {{ strtoupper($order->shipping_courier) }} {{ $order->shipping_service ?? '' }}</p>
                        @endif
                        @if($order->shipping_awb)
                            <p><strong>No. Resi:</strong> {{ $order->shipping_awb }}</p>
                        @endif
                        @if($order->shipped_at)
                            <p class="text-muted">Dikirim pada: {{ $order->shipped_at->format('d/m/Y H:i') }}</p>
                        @endif
                        <p class="text-muted">Form pengiriman akan muncul saat status "Dikonfirmasi"</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Resi from Dropshipper -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Resi dari TikTok/Shopee</h5>
                </div>
                <div class="card-body text-center">
                    @if($order->has_resi)
                        <img src="{{ $order->resi_url }}" alt="Resi" class="img-fluid mb-3" style="max-height: 400px;">
                        <p class="text-muted"><small>{{ $order->resi_filename }}</small></p>
                        <a href="{{ route('admin.dropship.orders.downloadResi', $order->id) }}" class="btn btn-primary">
                            <i class="fa fa-download"></i> Download Resi
                        </a>
                    @else
                        <p class="text-muted">{{ __('messages.no_resi') }}</p>
                    @endif
                </div>
            </div>

            <!-- Admin Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Aksi Admin</h5>
                </div>
                <div class="card-body">
                    @if($order->payment_status === 'paid' || $order->payment_status === 'confirmed')
                        <div class="alert alert-success mb-3">
                            <i class="fa fa-check-circle"></i>
                            <strong>Pembayaran Berhasil!</strong><br>
                            <small>
                                @if($order->payment_type)
                                    Via: {{ ucfirst($order->payment_type) }}
                                @endif
                                @if($order->payment_external_id)
                                    <br>Transaction ID: {{ $order->payment_external_id }}
                                @endif
                            </small>
                        </div>

                        @if($order->status === 'confirmed')
                        <form method="POST" action="{{ route('admin.dropship.orders.updateShipping', $order->id) }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <label class="form-label">Kurir</label>
                                    <input type="text" name="shipping_courier" class="form-control" value="{{ $order->shipping_courier ?? 'jne' }}">
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label class="form-label">Service</label>
                                    <input type="text" name="shipping_service" class="form-control" value="{{ $order->shipping_service ?? '' }}">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">No. Resi AWB</label>
                                    <input type="text" name="shipping_awb" class="form-control" value="{{ $order->shipping_awb ?? '' }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="fa fa-truck"></i> Update & Kirim
                            </button>
                        </form>
                        @endif
                    @else
                        <div class="alert alert-warning mb-3">
                            <i class="fa fa-clock"></i>
                            <strong>Menunggu Pembayaran</strong><br>
                            <small>Dropshipper akan membayar via Midtrans</small>
                        </div>
                        <p class="text-muted text-center">
                            <small>
                                Pembayaran akan otomatis terkonfirmasi<br>
                                setelah dropshipper menyelesaikan pembayaran.
                            </small>
                        </p>
                    @endif

                    @if($order->status == 'shipped')
                        <hr>
                        <form method="POST" action="{{ route('admin.dropship.orders.markDelivered', $order->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="fa fa-check-circle"></i> Tandai Selesai
                            </button>
                        </form>
                    @endif

                    @if(!in_array($order->status, ['delivered', 'cancelled']))
                        <hr>
                        <form method="POST" action="{{ route('admin.dropship.orders.cancel', $order->id) }}" onsubmit="return confirm(@js(__('messages.order_confirm_cancel')))">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.order_cancel_reason') }}</label>
                                <textarea name="notes" class="form-control" rows="2" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa fa-times"></i> Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
