@extends('layouts.store')
@section('title', 'Pesananmu - FAFGEN')
@section('content')

@php
  $paid = $order->payment_status === 'paid';
  $cancelled = $order->status === 'cancelled';
  // Midtrans mengembalikan pembeli ke sini membawa status; kalau sudah bayar tapi server belum sempat mencatat, tunggu sebentar
  $hintPaid = !$paid && !$cancelled && in_array(request('transaction_status'), ['settlement', 'capture'], true);
  $deadline = $order->payment_expired_at ? $order->payment_expired_at->locale('id')->translatedFormat('l, j F Y \p\u\k\u\l H.i') . ' WIB' : null;
  $site = $order->isPickup() ? \App\Models\SiteIdentity::getDefault() : null;

  if ($paid) { $tone = ['#2e7d32', '#f8f1de', '#a5d6a7', '✓', 'Pembayaran berhasil']; }
  elseif ($cancelled) { $tone = ['#c62828', '#fff5f5', '#f5c2c2', '✕', 'Pesanan dibatalkan']; }
  elseif ($hintPaid) { $tone = ['#b26a00', '#fffaf0', '#ffe0b2', '…', 'Pembayaran sedang dikonfirmasi']; }
  else { $tone = ['#b26a00', '#fffaf0', '#ffe0b2', '!', 'Menunggu pembayaran']; }
@endphp

<style>
.os-status{display:flex;gap:18px;align-items:center;border:1px solid {{ $tone[2] }};background:{{ $tone[1] }};border-radius:6px;padding:22px 24px;margin-bottom:25px}
.os-status .badge-ic{flex:none;width:54px;height:54px;border-radius:50%;background:{{ $tone[0] }};color:#fff;font-size:26px;font-weight:700;display:flex;align-items:center;justify-content:center}
.os-status h2{margin:0 0 4px;font-size:21px;font-weight:700;color:#17140f}
.os-status p{margin:0;font-size:14px;line-height:1.6;color:#555}
.os-box{background:#fff;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:6px;padding:25px;margin-bottom:25px}
.os-box h5{margin:0 0 16px;padding-bottom:12px;border-bottom:2px solid #cfa95e;font-size:15px;font-weight:700;color:#17140f}
.os-line{display:flex;justify-content:space-between;gap:14px;padding:11px 0;border-bottom:1px solid #f0f0f0;font-size:14px;color:#444}
.os-line:last-child{border-bottom:0}
.os-line small{display:block;color:#888;font-size:12px;margin-top:2px}
.os-sum{display:flex;justify-content:space-between;padding:7px 0;font-size:14px;color:#555}
.os-sum.disc{color:#2e7d32}
.os-sum.total{border-top:2px solid #17140f;margin-top:8px;padding-top:14px;font-size:18px;font-weight:700;color:#17140f}
.os-steps{display:flex;gap:0;margin:0 0 6px}
.os-step{flex:1;text-align:center;position:relative;font-size:12px;color:#999}
.os-step .dot{width:26px;height:26px;border-radius:50%;margin:0 auto 6px;border:2px solid #d9d9d9;background:#fff;color:#fff;font-size:13px;line-height:22px;font-weight:700}
.os-step.done .dot{background:#2e7d32;border-color:#2e7d32}
.os-step.now .dot{border-color:#2e7d32;background:#fff;box-shadow:0 0 0 4px rgba(46,125,50,.15)}
.os-step.done,.os-step.now{color:#17140f;font-weight:600}
.os-step:not(:last-child)::after{content:"";position:absolute;top:12px;left:calc(50% + 16px);right:calc(-50% + 16px);height:2px;background:#d9d9d9}
.os-step.conn:not(:last-child)::after{background:#2e7d32}
.os-btn{display:block;width:100%;text-align:center;padding:13px 16px;border-radius:4px;font-size:14px;font-weight:700;text-decoration:none;margin-top:10px;letter-spacing:.3px}
.os-btn.main{background:#cfa95e;color:#17140f}
.os-btn.main:hover{background:#17140f;color:#fff}
.os-btn.alt{background:#fff;color:#17140f;border:2px solid #17140f}
.os-btn.alt:hover{background:#17140f;color:#fff}
@keyframes osspin{to{transform:rotate(360deg)}}
.os-spin{width:24px;height:24px;border:3px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:osspin 1s linear infinite}
@media(max-width:600px){.os-status{flex-direction:column;text-align:center}.os-step{font-size:11px}}
</style>

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>Pesananmu</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">Beranda</a></li>
        <li><a href="{{ route('orders.index') }}">Pesanan</a></li>
        <li class="active">{{ $order->order_number }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-60 padding-bottom-100">
    <div class="container">

      {{-- STATUS UTAMA --}}
      <div class="os-status" id="confirming">
        <div class="badge-ic">@if($hintPaid)<span class="os-spin"></span>@else{{ $tone[3] }}@endif</div>
        <div>
          <h2>
            @if($paid) Pembayaran berhasil, terima kasih!
            @elseif($cancelled) Pesanan ini dibatalkan
            @elseif($hintPaid) Pembayaranmu sedang dikonfirmasi
            @else Menunggu pembayaran @endif
          </h2>
          <p>
            @if($paid) Pesanan <strong>#{{ $order->order_number }}</strong> sudah kami terima dan akan segera disiapkan.
            @elseif($cancelled) {{ $order->cancellation_reason ?: 'Pesanan tidak jadi diproses.' }} Kamu bisa memesan lagi kapan saja.
            @elseif($hintPaid) Mohon tunggu sebentar dan jangan tutup halaman ini. Biasanya hanya beberapa detik.
            @else Pesanan <strong>#{{ $order->order_number }}</strong> sudah dibuat, tinggal dibayar.@if($deadline) Bayar sebelum <strong>{{ $deadline }}</strong>.@endif
            @endif
          </p>
        </div>
      </div>

      <div class="row">
        <div class="col-md-8">

          {{-- TAHAPAN --}}
          @if($paid)
          @php
            $pickup = $order->isPickup();
            $stage = match (true) { $order->status === 'delivered' => 3, $order->status === 'shipped' => 2, default => 0 };   // diproses = Dibayar selesai, Disiapkan sedang berjalan
            $labels = ['Dibayar', 'Disiapkan', $pickup ? 'Siap diambil' : 'Dikirim', $pickup ? 'Sudah diambil' : 'Sampai'];
          @endphp
          <div class="os-box" id="tour-tahap">
            <h5>Perkembangan pesanan</h5>
            <div class="os-steps">
              @foreach($labels as $i => $label)
              <div class="os-step {{ $i <= $stage ? 'done' : ($i === $stage + 1 ? 'now' : '') }} {{ $i < $stage ? 'conn' : '' }}">
                <div class="dot">{{ $i <= $stage ? '✓' : '' }}</div>{{ $label }}
              </div>
              @endforeach
            </div>
            <p style="margin:14px 0 0;font-size:13px;color:#777;line-height:1.6;">
              @if($pickup) Begitu berstatus <strong>Siap diambil</strong>, kamu bisa mengambil pesananmu di pabrik.
              @else Nomor resi dan perjalanan paket akan muncul di halaman detail pesanan setelah paket diserahkan ke kurir. @endif
            </p>
          </div>
          @endif

          {{-- BARANG --}}
          <div class="os-box" id="tour-barang">
            <h5>Barang yang dipesan</h5>
            @foreach($order->items as $item)
            <div class="os-line">
              <div>{{ $item->product_name }}<small>{{ $item->quantity }} × {{ formatRupiah($item->product_price) }}</small></div>
              <strong style="color:#17140f;">{{ formatRupiah($item->subtotal) }}</strong>
            </div>
            @endforeach
          </div>

          {{-- PENGIRIMAN --}}
          <div class="os-box" id="tour-kirim">
            @if($order->isPickup())
              <h5>Diambil sendiri di pabrik</h5>
              <p style="margin:0;font-size:14px;line-height:1.8;color:#555;">
                Pengambil: <strong>{{ $order->recipient_name ?: ($order->user->name ?? '') }}</strong> · {{ $order->phone }}<br>
                @if($site){{ $site->name }} — {{ $site->address }}{{ $site->city_name ? ', ' . $site->city_name : '' }}@endif
              </p>
            @else
              <h5>Dikirim ke</h5>
              <p style="margin:0;font-size:14px;line-height:1.8;color:#555;">
                <strong>{{ $order->recipient_name ?: ($order->user->name ?? '') }}</strong> · {{ $order->phone }}<br>
                @if($order->shipping_street){{ $order->shipping_street }}<br>@endif
                @if($order->shipping_village)Kel. {{ $order->shipping_village }}, @endif
                @if($order->shipping_district)Kec. {{ $order->shipping_district }}, @endif
                {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                @if($order->shipping_address)<br><span style="color:#999;">Patokan: {{ $order->shipping_address }}</span>@endif
              </p>
              @if($order->shipping_courier)
              <p style="margin:12px 0 0;font-size:13px;color:#777;">
                Kurir: <strong style="color:#17140f;">{{ strtoupper($order->shipping_courier) }} {{ $order->shipping_service }}</strong>@if($order->shipping_etd), estimasi {{ $order->shipping_etd }} hari @endif
              </p>
              @endif
            @endif
          </div>
        </div>

        <div class="col-md-4">
          {{-- RINGKASAN BAYAR --}}
          <div class="os-box" id="tour-bayar">
            <h5>Ringkasan pembayaran</h5>
            <div class="os-sum"><span>Subtotal</span><span>{{ formatRupiah($order->subtotal) }}</span></div>
            @if($order->voucher_discount > 0)
            <div class="os-sum disc"><span>Voucher {{ $order->voucher_code }}</span><span>-{{ formatRupiah($order->voucher_discount) }}</span></div>
            @endif
            <div class="os-sum"><span>{{ $order->isPickup() ? 'Ongkir (ambil sendiri)' : 'Ongkos kirim' }}</span><span>{{ $order->shipping_cost > 0 ? formatRupiah($order->shipping_cost) : 'Gratis' }}</span></div>
            @if($order->shipping_voucher_discount > 0)
            <div class="os-sum disc"><span>Voucher ongkir {{ $order->shipping_voucher_code }}</span><span>-{{ formatRupiah($order->shipping_voucher_discount) }}</span></div>
            @endif
            <div class="os-sum total"><span>Total</span><span>{{ formatRupiah($order->total) }}</span></div>

            @if(!$paid && !$cancelled && !$hintPaid)
              <a href="{{ route('payment.pay', $order->order_number) }}" class="os-btn main">BAYAR SEKARANG</a>
              <p style="margin:12px 0 0;font-size:12px;color:#888;line-height:1.6;">
                Pilih cara bayar: transfer bank, dompet digital (GoPay, OVO, DANA, ShopeePay), kartu, atau minimarket. Pesanan disiapkan setelah pembayaran kami terima.
              </p>
            @endif
            <a href="{{ route('orders.show', $order->order_number) }}" class="os-btn {{ $paid ? 'main' : 'alt' }}">LIHAT DETAIL PESANAN</a>
            <a href="{{ route('shop.catalog') }}" class="os-btn alt">LANJUT BELANJA</a>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>
@endsection

@push('scripts')
@if(!$paid && !$cancelled)
<script>
// Cek status ke server tiap 3 detik. Begitu lunas, halaman dimuat ulang otomatis.
(function () {
  var statusUrl = @json(route('orders.status', $order->order_number));
  var tries = 0, max = @json($hintPaid ? 14 : 6);
  function check() {
    fetch(statusUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d.paid || d.cancelled) { location.replace(@json(route('orders.success', $order->order_number))); return; }
        if (++tries < max) { setTimeout(check, 3000); return; }
        var p = document.querySelector('#confirming p');
        if (p && @json($hintPaid)) p.textContent = 'Pembayaranmu belum terbaca. Kalau sudah membayar, tunggu 1-2 menit lalu muat ulang halaman ini. Pesananmu aman.';
      })
      .catch(function () { if (++tries < max) setTimeout(check, 4000); });
  }
  setTimeout(check, 1500);
})();
</script>
@endif
@endpush

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('order-detail-v1', [
  { element: '#confirming', popover: { title: 'Status pesanan', description: 'Di sini terlihat apakah pesanan sudah dibayar, sedang disiapkan, atau sudah dikirim.', side: 'bottom' } },
  { element: '#tour-tahap', popover: { title: 'Perkembangan pesanan', description: 'Tahap yang sudah lewat bertanda centang. Berurutan dari dibayar sampai paket sampai.', side: 'top' } },
  { element: '#tour-barang', popover: { title: 'Barang yang dipesan', description: 'Daftar barang, jumlah, dan harganya.', side: 'top' } },
  { element: '#tour-kirim', popover: { title: 'Pengiriman dan lacak paket', description: 'Kalau paket sudah dikirim, nomor resi dan perjalanan paket muncul di sini. Perjalanan diperbarui otomatis.', side: 'top' } },
  { element: '#tour-bayar', popover: { title: 'Ringkasan pembayaran', description: 'Rincian subtotal, ongkos kirim, potongan voucher, dan total yang dibayar.', side: 'left' } }
]);
</script>
@endpush
