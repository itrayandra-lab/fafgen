<div class="ph {{ $photo ?? 'p-fafra' }}">
  <div class="ph-in">
    <nav class="ph-crumb" aria-label="Lokasi halaman"><a href="{{ url('/store') }}">Beranda</a><span>/</span><b>{{ $crumb }}</b></nav>
    <h1>{{ $title }} @isset($accent)<i>{{ $accent }}</i>@endisset</h1>
    @isset($text)<p>{{ $text }}</p>@endisset
  </div>
</div>
