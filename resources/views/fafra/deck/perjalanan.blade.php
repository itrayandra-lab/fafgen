<ol class="dk-grid dk-5">
  @foreach([
    ['Kenali', 'Pelanggan & komunitas', 'Mengenal produk, komunitas, dan manfaatnya.'],
    ['Mulai', 'Mitra usaha', 'Mulai menjual dan membangun pelanggan.'],
    ['Kembangkan', 'Wirausaha', 'Mengasah kemampuan dan memperkuat usaha sendiri.'],
    ['Berkontribusi', 'Pemimpin', 'Berbagi pengalaman, membina, menumbuhkan komunitas.'],
    ['Berkreasi', 'Rekan kreator', 'Ikut mengembangkan usaha dan produk sesuai kualifikasi.'],
  ] as $i => [$name, $role, $text])
  <li class="dk-card"><b>{{ sprintf('%02d', $i + 1) }}</b><h3>{{ $name }}</h3><em>{{ $role }}</em><p>{{ $text }}</p></li>
  @endforeach
</ol>
<p class="dk-note">Kamu memilih peran sesuai minat dan kemampuan, tidak ada kewajiban naik jenjang.</p>
