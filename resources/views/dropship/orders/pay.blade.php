@extends('layouts.store')

@section('title', 'Pembayaran - ' . $order->order_number)
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>Pembayaran</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('dropship.dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('dropship.orders.show', $order->order_number) }}">{{ $order->order_number }}</a></li>
        <li class="active">Pembayaran</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow text-center">
            <div class="card-body p-5">
              <h4 class="mb-4">No. Pesanan: {{ $order->order_number }}</h4>

              <h3 class="text-success mb-4">{{ formatRupiah($order->total) }}</h3>

              <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                Klik tombol di bawah untuk memilih metode pembayaran
              </div>

              <!-- Midtrans Snap Container -->
              <div id="snap-container"></div>

              <!-- Fallback Button -->
              <a href="{{ route('dropship.orders.show', $order->order_number) }}" class="btn btn-outline-secondary mt-3">
                Kembali
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection

@push('scripts')
<!-- Midtrans Snap JS -->
<script src="{{ config('midtrans.snap_script_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get snap token from session flash or order
    const snapToken = '{{ $order->snap_token }}';

    if (!snapToken) {
        alert('Snap token tidak ditemukan. Silakan refresh halaman.');
        return;
    }

    // Midtrans Snap callback
    window.snap.pay(snapToken, {
        onSuccess: function(result) {
            // Payment success - redirect to order detail
            window.location.href = '{{ route("dropship.orders.show", $order->order_number) }}?payment=success';
        },
        onPending: function(result) {
            // Payment pending - show notification
            alert('Pembayaran sedang diproses. Mohon tunggu konfirmasi.');
            window.location.href = '{{ route("dropship.orders.show", $order->order_number) }}';
        },
        onError: function(result) {
            // Payment error
            alert('Terjadi kesalahan saat proses pembayaran. Silakan coba lagi.');
            console.error(result);
        },
        onClose: function() {
            // Popup closed without completing payment
            // User can try again
        }
    });
});
</script>
@endpush
