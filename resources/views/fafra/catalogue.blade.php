@extends('layouts.store')
@section('title', 'E-Katalog')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'E-Katalog', 'title' => 'E-Katalog', 'accent' => 'FAFGEN.', 'text' => 'Seluruh produk dan harga dalam satu halaman. Bisa dicetak atau disimpan sebagai PDF untuk ditunjukkan ke pelanggan.', 'photo' => 'p-flatlay'])
<div class="pg-wrap">
  <div class="pg-bar">
    <nav class="pg-chips" aria-label="Kategori">@foreach($groups as $name => $items)<a href="#{{ \Illuminate\Support\Str::slug($name) }}">{{ $name }} <small>{{ $items->count() }}</small></a>@endforeach</nav>
    <button type="button" class="btn-fa" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>
  @forelse($groups as $name => $items)
    <section class="cat-block" id="{{ \Illuminate\Support\Str::slug($name) }}">
      <h2>{{ $name }}</h2>
      <div class="pk-grid">@foreach($items as $product)@include('fafra.product-card')@endforeach</div>
    </section>
  @empty
    <div class="pg-empty"><h2>Katalog belum berisi produk</h2></div>
  @endforelse
  <p class="pg-note">Harga dapat berubah sewaktu-waktu. Harga yang berlaku adalah yang tertera saat pembayaran.</p>
</div>
</div>
@endsection
