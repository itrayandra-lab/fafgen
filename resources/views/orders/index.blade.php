@extends('layouts.store')
@section('title', __('messages.my_order'))
@section('content')

<style>
.ol-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px}
.ol-tab{padding:9px 18px;border-radius:30px;border:1.5px solid #d9dde3;background:#fff;color:#17140f;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap}
.ol-tab:hover{border-color:#17140f;color:#17140f;text-decoration:none}
.ol-tab.on{background:#17140f;border-color:#17140f;color:#fff}
.ol-tab small{opacity:.7;margin-left:4px}
.ol-card{background:#fff;border:1px solid #e8eaed;border-radius:10px;margin-bottom:16px;overflow:hidden;transition:box-shadow .2s}
.ol-card:hover{box-shadow:0 6px 22px rgba(23,20,15,.10)}
.ol-top{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 20px;background:#fafbfc;border-bottom:1px solid #eef0f2;flex-wrap:wrap}
.ol-no{font-weight:700;color:#17140f;font-size:14px;text-decoration:none}
.ol-date{font-size:12px;color:#8a919a;margin-left:10px}
.ol-chip{display:inline-block;padding:5px 12px;border-radius:30px;font-size:12px;font-weight:700}
.ol-body{display:flex;gap:16px;align-items:center;padding:18px 20px}
.ol-thumb{flex:none;width:64px;height:64px;border-radius:8px;background:#f2f3f5;object-fit:cover}
.ol-info{flex:1;min-width:0}
.ol-name{font-size:14px;font-weight:600;color:#17140f;line-height:1.4;margin:0}
.ol-more{font-size:12px;color:#8a919a;margin-top:3px}
.ol-total{text-align:right;flex:none}
.ol-total small{display:block;font-size:11px;color:#8a919a}
.ol-total strong{font-size:17px;color:#17140f}
.ol-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 20px;border-top:1px solid #f0f1f3;flex-wrap:wrap}
.ol-note{font-size:13px;color:#555}
.ol-note.warn{color:#b26a00;font-weight:600}
.ol-actions{display:flex;gap:8px;flex-wrap:wrap}
.ol-btn{padding:9px 18px;border-radius:5px;font-size:13px;font-weight:700;text-decoration:none;border:2px solid #17140f;color:#17140f;background:#fff}
.ol-btn:hover{background:#17140f;color:#fff;text-decoration:none}
.ol-btn.main{background:#cfa95e;border-color:#cfa95e;color:#17140f}
.ol-btn.main:hover{background:#17140f;border-color:#17140f;color:#fff}
.ol-empty{text-align:center;padding:60px 20px;background:#fff;border:1px dashed #d9dde3;border-radius:10px}
.ol-empty .big{font-size:56px;line-height:1}
@media(max-width:600px){.ol-body{flex-wrap:wrap}.ol-total{text-align:left;width:100%}.ol-date{display:block;margin:2px 0 0}}
</style>

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
  @include('fafra.member-banner', ['photo' => 'paket', 'group' => 'Akun', 'first' => 'Pesanan', 'second' => 'Saya', 'intro' => 'Pantau pembayaran, pengiriman, dan nomor resi.'])
      <h4>{{ __('messages.my_order') }}</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
        <li class="active">{{ __('messages.order') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-60 padding-bottom-100">
    <div class="container">

      @php
        $chips = [
          'pending_payment' => ['#fff4e0', '#b26a00'],
          'confirmed'       => ['#e6f4ea', '#1e7e34'],
          'processing'      => ['#e8f0fe', '#1a56b0'],
          'shipped'         => ['#e8f0fe', '#1a56b0'],
          'delivered'       => ['#e6f4ea', '#1e7e34'],
          'cancelled'       => ['#fdecea', '#b3261e'],
          'expired'         => ['#eeeeee', '#666666'],
        ];
        $tabs = ['' => 'Semua', 'belum-bayar' => 'Belum dibayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'];
      @endphp

      <div class="ol-tabs">
        @foreach($tabs as $key => $label)
          <a href="{{ route('orders.index', $key ? ['status' => $key] : []) }}" class="ol-tab {{ ($filter ?? '') === $key ? 'on' : '' }}">
            {{ $label }}@if(($counts[$key] ?? 0) > 0)<small>({{ $counts[$key] }})</small>@endif
          </a>
        @endforeach
      </div>

      @forelse($orders as $order)
      @php
        $first = $order->items->first();
        $more = $order->items->count() - 1;
        [$bg, $fg] = $chips[$order->status] ?? ['#eeeeee', '#666666'];
        $unpaid = $order->status === 'pending_payment' && $order->payment_status !== 'paid';
      @endphp
      <div class="ol-card">
        <div class="ol-top">
          <div>
            <a href="{{ route('orders.show', $order->order_number) }}" class="ol-no">#{{ $order->order_number }}</a>
            <span class="ol-date">{{ $order->created_at->locale('id')->translatedFormat('j F Y, H.i') }}</span>
          </div>
          <span class="ol-chip" style="background:{{ $bg }};color:{{ $fg }};">{{ $order->status_label }}</span>
        </div>

        <div class="ol-body">
          <img class="ol-thumb" src="{{ $first?->product?->image_url ?? 'https://placehold.co/128x128/f2f3f5/9aa0a6?text=Produk' }}" alt="" loading="lazy">
          <div class="ol-info">
            <p class="ol-name">{{ $first?->product_name ?? 'Pesanan' }}</p>
            <div class="ol-more">
              {{ $first ? $first->quantity . ' barang' : '' }}@if($more > 0) · dan {{ $more }} produk lainnya @endif
            </div>
            @if($order->isPickup())<div class="ol-more">🏭 Ambil sendiri di pabrik</div>@endif
          </div>
          <div class="ol-total"><small>Total</small><strong>{{ formatRupiah($order->total) }}</strong></div>
        </div>

        <div class="ol-foot">
          <div class="ol-note {{ $unpaid ? 'warn' : '' }}">
            @if($unpaid)
              ⏰ Bayar dalam {{ $order->payment_expired_at ? $order->getPaymentRemainingFormatted() : '24 jam' }}, kalau tidak pesanan dibatalkan otomatis.
            @elseif($order->status === 'confirmed')
              Pembayaran diterima, pesananmu akan segera disiapkan.
            @elseif($order->status === 'processing')
              Pesananmu sedang disiapkan.
            @elseif($order->status === 'shipped')
              @if($order->isPickup()) ✅ Siap diambil di pabrik.
              @elseif($order->shipping_awb) 🚚 Resi: <strong>{{ $order->shipping_awb }}</strong>
              @else 🚚 Paket sedang dikirim. @endif
            @elseif($order->status === 'delivered')
              {{ $order->isPickup() ? 'Pesanan sudah diambil.' : 'Paket sudah sampai. Terima kasih sudah berbelanja!' }}
            @elseif($order->status === 'cancelled')
              Pesanan dibatalkan. Kamu bisa memesan lagi kapan saja.
            @endif
          </div>
          <div class="ol-actions">
            @if($unpaid)
              <a href="{{ route('payment.pay', $order->order_number) }}" class="ol-btn main">Bayar sekarang</a>
            @endif
            <a href="{{ route('orders.show', $order->order_number) }}" class="ol-btn">{{ $order->shipping_awb && $order->status === 'shipped' ? 'Lacak paket' : 'Lihat detail' }}</a>
          </div>
        </div>
      </div>
      @empty
      <div class="ol-empty">
        <div class="big">🛍️</div>
        <h4 style="color:#17140f;margin:14px 0 6px;">{{ ($filter ?? '') ? 'Tidak ada pesanan di bagian ini' : 'Kamu belum punya pesanan' }}</h4>
        <p style="color:#8a919a;margin-bottom:20px;">Yuk mulai belanja, pesananmu akan muncul di sini.</p>
        <a href="{{ route('catalog') }}" class="ol-btn main">Mulai belanja</a>
      </div>
      @endforelse

      {{ $orders->links() }}

      {{-- Ajakan Affiliate untuk yang belum bergabung (bukan admin) --}}
      @if(!auth()->user()->affiliate && !in_array(auth()->user()->role, ['admin', 'super_admin']))
      <div style="background:#f7f8fa;border:1px solid #e8eaed;border-radius:10px;padding:22px;margin-top:30px;text-align:center;">
        <h4 style="font-size:17px;font-weight:700;color:#17140f;margin:0 0 6px;">Mau dapat komisi dari belanja teman?</h4>
        <p style="font-size:13px;color:#666;margin:0 0 14px;">Gabung Affiliate FAFGEN gratis. Bagikan link-mu, dapat komisi dari setiap penjualan lewat link itu.</p>
        <form action="{{ route('partner.join-affiliate') }}" method="POST" style="display:inline">
          @csrf
          <button type="submit" class="ol-btn" style="cursor:pointer;">Gabung sekarang, gratis</button>
        </form>
      </div>
      @endif
    </div>
  </section>
</div>

@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('orders-list-v1', [
  { element: '.ol-tabs', popover: { title: 'Saring pesanan', description: 'Ketuk salah satu untuk melihat pesanan yang belum dibayar, diproses, dikirim, atau selesai. Angka kecil menunjukkan jumlahnya.', side: 'bottom' } },
  { element: '.ol-card', popover: { title: 'Kartu pesanan', description: 'Satu kartu satu pesanan: nomor, tanggal, barang, total, dan statusnya.', side: 'top' } },
  { element: '.ol-card .ol-btn', popover: { title: 'Bayar atau lacak', description: 'Pesanan belum dibayar punya tombol Bayar sekarang. Pesanan yang sudah dikirim punya tombol Lacak paket. Ketuk untuk melihat rinciannya.', side: 'top' } }
]);
</script>
@endpush
