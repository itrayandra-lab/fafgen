@extends('layouts.store')
@section('title', $brand['name'])
@section('content')
<div class="fx br-page" style="--brand:{{ $brand['color'] }}">
  <header class="br-hero">
    <div>
      <nav aria-label="Brand lain">@foreach(config('brands') as $key => $b)<a href="{{ route('brand.show', $key) }}" @class(['on' => $key === $slug])>{{ $b['name'] }}</a>@endforeach</nav>
      <span>{{ $brand['tag'] }}</span>
      <h1>{{ $brand['name'] }}</h1>
      <p>{{ $brand['text'] }}</p>
      @unless($brand['ready'])<p class="br-soon">Segera hadir di toko ini. Harga yang tampil masih rencana dan produk belum bisa dibeli.</p>@endunless
    </div>
    <img src="{{ asset('img/brand/'.$slug.'-wide.jpg') }}" alt="Produk {{ $brand['name'] }}">
  </header>
  <div class="wrap">
    @if($popular->isNotEmpty())
    <h2 class="pg-h">{{ $brand['ready'] ? 'Produk' : 'Sorotan' }} <i>{{ $brand['ready'] ? 'populer.' : 'utama.' }}</i></h2>
    <div class="br-grid">@foreach($popular as $product) @include('fafra.product-card', ['product' => $product]) @endforeach</div>
    @endif
    <h2 class="pg-h">Semua <i>produk.</i></h2>
    <div class="br-grid">
      @forelse($products as $product) @include('fafra.product-card', ['product' => $product]) @empty<p>Belum ada produk.</p>@endforelse
    </div>
  </div>
</div>
@endsection
