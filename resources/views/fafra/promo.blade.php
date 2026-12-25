@extends('layouts.store')
@section('title', 'Promo')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'Promo', 'title' => 'Promo', 'accent' => 'bulan ini.', 'text' => 'Harga promo berlaku selama tertera. Potongan peringkat mitra tetap dihitung di keranjang.', 'photo' => 'p-sunscreen'])
<div class="pg-wrap">
  @if($products->isEmpty())
    <div class="pg-empty"><h2>Belum ada promo berjalan</h2><p>Produk berharga promo akan muncul di sini. Sementara itu, lihat paket hemat kami.</p><a class="btn-fa" href="{{ route('bundles') }}">Lihat Paket Hemat</a></div>
  @else
    <div class="pg-bar"><b>{{ $products->count() }} produk promo</b></div>
    <div class="pk-grid">@foreach($products as $product)@include('fafra.product-card')@endforeach</div>
  @endif
  <h2 class="pg-h">Cara pakai <i>promo.</i></h2>
  <ol class="pg-steps">
    <li><h3>Pilih produk</h3><p>Harga promo sudah tertera di kartu produk, harga normalnya dicoret.</p></li>
    <li><h3>Masukkan ke keranjang</h3><p>Tidak perlu kode. Potongan peringkat mitra tetap dihitung di keranjang.</p></li>
    <li><h3>Bayar dalam 24 jam</h3><p>Harga mengikuti yang berlaku saat pesanan dibuat.</p></li>
  </ol>
  <div class="pg-cta"><h2>Cari rutinitas lengkap?</h2><a class="btn-fa" href="{{ route('bundles') }}">Lihat Paket Hemat</a></div>
</div>
</div>
@endsection
