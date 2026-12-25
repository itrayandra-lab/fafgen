<div class="dk-grid dk-3">
  @foreach([
    ['Ruang Cantik', 'Edukasi kecantikan dan perawatan kulit.'],
    ['Ruang Usaha', 'Kewirausahaan dan pengembangan bisnis.'],
    ['Ruang Belajar', 'Pendidikan, keterampilan, dan teknologi.'],
    ['Ruang Wellness', 'Kesehatan dan kualitas hidup.'],
    ['Ruang Relasi', 'Hubungan yang sehat dan saling mendukung.'],
    ['Ruang Hati', 'Pertumbuhan spiritual dan emosional.'],
  ] as [$name, $text])
  <article class="dk-card"><h3>{{ $name }}</h3><p>{{ $text }}</p></article>
  @endforeach
</div>
