@extends('layouts.store')

@section('title', 'Detail Pesanan')
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>Detail Pesanan</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('dropship.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('dropship.orders.index') }}">{{ __('messages.orders') }}</a></li>
        <li class="active">{{ $order->order_number }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">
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
                    <p class="mb-1"><strong>{{ __('messages.th_order_number') }}</strong></p>
                  <p class="text-primary">{{ $order->order_number }}</p>
                </div>
                <div class="col-md-6">
                  <p class="mb-1"><strong>Tanggal</strong></p>
                  <p>{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-6">
                  <p class="mb-1"><strong>Status Pembayaran</strong></p>
                  <span class="badge bg-{{ $order->payment_status == 'confirmed' ? 'success' : ($order->payment_status == 'paid' ? 'info' : 'warning') }}">
                    {{ $order->payment_status_label }}
                  </span>
                </div>
                <div class="col-md-6">
                  <p class="mb-1"><strong>Status Pesanan</strong></p>
                  <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'secondary') }}">
                    {{ $order->status_label }}
                  </span>
                </div>
              </div>
              @if($order->platform_source)
              <div class="row mt-3">
                <div class="col-md-6">
                  <p class="mb-1"><strong>Platform Source</strong></p>
                  <p class="text-capitalize">{{ $order->platform_source }}</p>
                </div>
                @if($order->external_order_id)
                <div class="col-md-6">
                  <p class="mb-1"><strong>External Order ID</strong></p>
                  <p>{{ $order->external_order_id }}</p>
                </div>
                @endif
              </div>
              @endif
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
                    <th class="text-right">{{ __('messages.th_price') }}</th>
                    <th class="text-right">{{ __('messages.th_subtotal') }}</th>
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
                <tfoot>
                  <tr>
                    <td colspan="3" class="text-right"><strong>{{ __('messages.th_subtotal') }}</strong></td>
                    <td class="text-right">{{ formatRupiah($order->subtotal) }}</td>
                  </tr>
                  @if($order->shipping_cost > 0)
                  <tr>
                    <td colspan="3" class="text-right">Ongkos Kirim</td>
                    <td class="text-right">{{ formatRupiah($order->shipping_cost) }}</td>
                  </tr>
                  @endif
                  @if($order->discount_percent > 0)
                  <tr class="text-success">
                    <td colspan="3" class="text-right">Diskon ({{ $order->discount_percent }}%)</td>
                    <td class="text-right">-{{ formatRupiah($order->subtotal * $order->discount_percent / 100) }}</td>
                  </tr>
                  @endif
                  <tr>
                    <td colspan="3" class="text-right"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>{{ formatRupiah($order->total) }}</strong></td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>

          <!-- Shipping Info -->
          @if($order->shipping_courier)
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="mb-0">Informasi Pengiriman</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <p class="mb-1"><strong>Kurir</strong></p>
                  <p>{{ strtoupper($order->shipping_courier) }} {{ $order->shipping_service ?? '' }}</p>
                </div>
                @if($order->shipping_awb)
                <div class="col-md-6">
                    <p class="mb-1"><strong>{{ __('messages.th_resi') }}</strong></p>
                  <p>{{ $order->shipping_awb }}</p>
                </div>
                @endif
              </div>
              @if($order->shipped_at)
              <p class="mb-0 text-muted">
                Dikirim pada: {{ $order->shipped_at->format('d M Y H:i') }}
              </p>
              @endif
            </div>
          </div>
          @endif

          <!-- Resi -->
          @if($order->has_resi)
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="mb-0">Resi dari Platform</h5>
            </div>
            <div class="card-body">
              <div class="text-center">
                <img src="{{ $order->resi_url }}" alt="Resi" class="img-fluid" style="max-height: 400px;">
                <p class="text-muted mt-2">
                  <small>{{ $order->resi_filename }}</small>
                </p>
              </div>
            </div>
          </div>
          @endif

        </div>

        <div class="col-md-4">
          <!-- Quick Actions -->
          <div class="card">
            <div class="card-header">
              <h5 class="mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
              @if($order->payment_status === 'unpaid')
              <a href="{{ route('dropship.orders.pay', $order->order_number) }}" class="btn btn-success btn-block mb-2">
                <i class="fa fa-credit-card"></i> Bayar Sekarang
              </a>
              @else
              <div class="alert alert-success mb-2 text-center">
                <i class="fa fa-check-circle"></i> {{ __('messages.check_circle_success') }}
              </div>
              @endif
              <a href="{{ route('dropship.dashboard') }}" class="btn btn-outline-secondary btn-block mb-2">
                Kembali ke Dashboard
              </a>
              <a href="{{ route('dropship.orders.index') }}" class="btn btn-outline-primary btn-block mb-2">
                Lihat Semua Pesanan
              </a>
              <a href="{{ route('dropship.checkout.index') }}" class="btn btn-dark btn-block">
                Pesanan Baru
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection
