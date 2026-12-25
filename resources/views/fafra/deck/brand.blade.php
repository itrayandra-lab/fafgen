<div class="dk-grid dk-5">
  @foreach([
    ['Mirani', 'Perawatan kulit premium', true],
    ['Seyuné', 'Kecantikan Korea ultra premium', false],
    ['Makeen', 'Perawatan kulit terjangkau', false],
    ['Dermond', 'Perawatan pria', false],
    ['Phytosvarga', 'Wellness', false],
  ] as [$name, $text, $ready])
  <article class="dk-card {{ $ready ? 'on' : '' }}"><h3>{{ $name }}</h3><p>{{ $text }}</p><em>{{ $ready ? 'Sudah tersedia' : 'Direncanakan' }}</em></article>
  @endforeach
</div>
