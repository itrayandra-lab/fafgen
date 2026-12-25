@extends('layouts.store')
@section('title', $article->title)
@section('content')
@php
  $blocks = preg_split('/\R{2,}/', trim($article->body));
  $heads = collect($blocks)->filter(fn ($b) => str_starts_with($b, '## '))->map(fn ($b) => substr($b, 3));
@endphp
<div class="pg">
<div class="pg-wrap ar-read">
  <div class="ar-head">
    <nav class="ph-crumb"><a href="{{ url('/store') }}">Beranda</a><span>/</span><a href="{{ route('articles.index') }}">Artikel</a></nav>
    <span class="ar-meta">{{ $article->category ?: 'Artikel' }} · {{ $article->published_at->locale('id')->translatedFormat('j F Y') }} · {{ max(1, (int) ceil(str_word_count($article->body) / 180)) }} menit baca</span>
    <h1>{{ $article->title }}</h1>
    @if($article->excerpt)<p>{{ $article->excerpt }}</p>@endif
  </div>
  @if($article->image_url)<img class="ar-cover" src="{{ $article->image_url }}" alt="">@endif
  <div class="ar-body">
    <aside>
      @if($heads->isNotEmpty())<b>Dalam artikel ini</b>@foreach($heads as $h)<a href="#{{ \Illuminate\Support\Str::slug($h) }}">{{ $h }}</a>@endforeach @endif
      <a class="btn-fa" href="https://wa.me/?text={{ urlencode($article->title.' '.route('articles.show', $article->slug)) }}" target="_blank" rel="noopener">Bagikan</a>
    </aside>
    <article>
      @foreach($blocks as $block)
        @if(str_starts_with($block, '## '))<h2 id="{{ \Illuminate\Support\Str::slug(substr($block, 3)) }}">{{ substr($block, 3) }}</h2>
        @elseif(str_starts_with($block, '- '))<ul>@foreach(preg_split('/\R/', $block) as $item)<li>{{ ltrim($item, '- ') }}</li>@endforeach</ul>
        @else<p>{!! nl2br(e($block)) !!}</p>
        @endif
      @endforeach
    </article>
  </div>
  @if($related->isNotEmpty())
  <h2 class="pg-h">Baca <i>juga.</i></h2>
  <div class="ar-grid">@foreach($related as $a)@include('fafra.article-card')@endforeach</div>
  @endif
</div>
</div>
@endsection
