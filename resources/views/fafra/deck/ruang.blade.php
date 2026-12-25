@php
  $ruang = [
    'kiri' => [
      ['hati', 'Ruang Hati', 'Pertumbuhan spiritual dan emosional.'],
      ['wellness', 'Ruang Wellness', 'Kesehatan dan kualitas hidup.'],
      ['belajar', 'Ruang Belajar', 'Pendidikan, keterampilan, dan teknologi.'],
    ],
    'kanan' => [
      ['cantik', 'Ruang Cantik', 'Edukasi kecantikan dan perawatan kulit.'],
      ['relasi', 'Ruang Harmoni', 'Hubungan yang sehat dan saling mendukung.'],
      ['usaha', 'Ruang Usaha', 'Kewirausahaan dan pengembangan bisnis.'],
    ],
  ];
@endphp
<div class="rg">
  <div class="rg-core" aria-hidden="true">
    <img src="{{ asset('img/fafgen/ruang-tengah.jpg') }}?v={{ filemtime(public_path('img/fafgen/ruang-tengah.jpg')) }}" alt="" loading="lazy">
    <div><img src="{{ asset('img/fafgen/mark.svg') }}" alt=""><b>FAFGEN</b><span>Business &amp; Personal Growth</span></div>
  </div>
  @foreach($ruang as $sisi => $daftar)
  <ul class="rg-col rg-{{ $sisi }}">
    @foreach($daftar as [$foto, $nama, $teks])
    <li><img src="{{ asset('img/fafgen/ruang-'.$foto.'.jpg') }}" alt="" loading="lazy"><div><h3>{{ $nama }}</h3><p>{{ $teks }}</p></div></li>
    @endforeach
  </ul>
  @endforeach
</div>
<p class="rg-motto">Kebutuhan berbeda, peluang yang terhubung, pertumbuhan yang berarti.</p>
