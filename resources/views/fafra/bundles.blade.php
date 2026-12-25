@extends('layouts.store')
@section('title', 'Paket Hemat')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'Paket', 'title' => 'Paket hemat,', 'accent' => 'satu rutinitas penuh.', 'text' => 'Gabungan produk yang saling melengkapi, lebih praktis untuk dipakai maupun ditawarkan.', 'photo' => 'p-paket'])
<div class="pg-wrap">
  @if($products->isEmpty())
    <div class="pg-empty"><h2>Paket sedang disiapkan</h2><a class="btn-fa" href="{{ route('shop.catalog') }}">Lihat Semua Produk</a></div>
  @else
    <div class="pg-bar"><b>{{ $products->count() }} paket</b><a href="{{ route('shop.catalog') }}">Semua produk &rarr;</a></div>
    <div class="pk-grid">@foreach($products as $product)@include('fafra.product-card')@endforeach</div>
  @endif
</div>
</div>
@endsection
