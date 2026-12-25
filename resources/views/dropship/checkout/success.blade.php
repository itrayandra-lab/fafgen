@extends('layouts.store')

@section('title', 'Checkout Berhasil')
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>Checkout Berhasil</h4>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card shadow text-center">
            <div class="card-body p-5">
              <div class="mb-4">
                <i class="fa fa-check-circle text-success" style="font-size: 80px;"></i>
              </div>

              <h3 class="mb-3">Pesanan Berhasil Dibuat!</h3>
              <p class="text-muted">
                No. Pesanan: <strong>{{ $order->order_number }}</strong>
              </p>

              <hr class="my-4">

              <div class="alert alert-info">
                <h6><i class="fa fa-info-circle"></i> Informasi Pembayaran</h6>
                <p class="mb-2">
                  Transfer ke rekening berikut:<br>
                  <strong>
                    {{ config('dropship.payment_rekening.bank') }}<br>
                    {{ config('dropship.payment_rekening.account') }}<br>
                    a.n. {{ config('dropship.payment_rekening.name') }}
                  </strong>
                </p>
                <p class="mb-0">
                  <strong>Total: {{ formatRupiah($order->total) }}</strong>
                </p>
              </div>

              <p class="text-muted">
                Setelah transfer, mohon hubungi admin untuk konfirmasi pembayaran.
              </p>

              <hr class="my-4">

              <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('dropship.orders.show', $order->order_number) }}" class="btn btn-primary">
                  Lihat Detail Pesanan
                </a>
                <a href="{{ route('dropship.dashboard') }}" class="btn btn-outline-secondary">
                  Kembali ke Dashboard
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection
