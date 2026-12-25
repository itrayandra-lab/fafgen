<a class="ar-card" href="{{ route('articles.show', $a->slug) }}" data-cat="{{ $a->category ?: 'Artikel' }}">
  <div class="ar-pic">@if($a->image_url)<img src="{{ $a->image_url }}" alt="" loading="lazy">@endif</div>
  <span>{{ $a->category ?: 'Artikel' }} · {{ max(1, (int) ceil(str_word_count($a->body) / 180)) }} menit</span>
  <h3>{{ $a->title }}</h3>
  <p>{{ $a->excerpt }}</p>
</a>
