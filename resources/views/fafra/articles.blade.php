@extends('layouts.store')
@section('title', 'Artikel')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'Artikel', 'title' => 'Cerita dan', 'accent' => 'panduan.', 'text' => 'Perawatan kulit, cara berjualan dengan jujur, dan membina tim.', 'photo' => 'p-cuci'])
<div class="pg-wrap">
  @if($categories->count() > 1)
  <div class="pg-bar"><nav class="pg-chips" aria-label="Kategori">
    <a href="{{ route('articles.index') }}" @class(['on' => ! $category])>Semua</a>
    @foreach($categories as $name)<a href="{{ route('articles.index', ['kategori' => $name]) }}" @class(['on' => $category === $name])>{{ $name }}</a>@endforeach
  </nav></div>
  @endif
  <div class="ar-grid">
    @forelse($articles as $a)@include('fafra.article-card')
    @empty<div class="pg-empty"><h2>Belum ada artikel</h2></div>@endforelse
  </div>
  <div class="ar-pages">{{ $articles->links() }}</div>
</div>
</div>
@endsection
