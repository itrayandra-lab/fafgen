@extends('layouts.store')
@section('title', 'Beauty & Peluang Usaha')
@php
  $all = ['toner' => 84, 'sunscreen' => 70, 'wash' => 84, 'cream' => 44, 'milk' => 84];
  $slides = [
    ['kicker' => 'Beauty × Usaha × Pembinaan', 'title' => ['Rawat dirimu,', 'tumbuhkan usahamu.'], 'text' => 'Perawatan wajah Mirani untuk dipakai sendiri dan dikenalkan ke pelangganmu. Daftar mitra gratis, jual lewat tautan pribadimu.',
      'a' => ['Belanja Sekarang', route('shop.catalog')], 'b' => ['Jadi Mitra', route('partner.affiliate.register')], 'name' => 'hero-1', 'items' => $all,
      'tags' => []],
    ['kicker' => 'Luminous Series', 'title' => ['Rutinitas lengkap', 'untuk kulit bercahaya.'], 'text' => 'Milk cleanser, facial wash, essence toner, sunscreen, dan night cream dalam satu rangkaian.',
      'a' => ['Lihat Rangkaian', route('shop.catalog')], 'b' => ['Baca Panduan', route('articles.index')], 'name' => 'hero-2', 'items' => ['milk' => 86, 'wash' => 86, 'toner' => 86], 'tags' => []],
    ['kicker' => 'Peringkat Mitra', 'title' => ['Tumbuh bersama,', 'naik peringkat.'], 'text' => 'Enam peringkat dari Manager sampai Executive Director, dihitung dari penjualan pribadi dan tim.',
      'a' => ['Pelajari Peluang', route('opportunity')], 'b' => ['Cari Mitra', route('finder')], 'name' => 'hero-3', 'items' => ['sunscreen' => 74, 'cream' => 50, 'toner' => 86], 'tags' => []],
  ];
@endphp
@section('content')
<div class="bx">

<section class="frame hero" aria-roledescription="carousel">
  <div class="wrap">
    <div class="slides">
      @foreach($slides as $i => $s)
      <div class="slide {{ $i ? '' : 'on' }}">
        <div class="split">
          <div>
            <div class="lockup">@include('fafra.logo', ['size' => 20, 'dark' => false])<span>Business &amp;<br>Personal Growth</span></div>
            <span class="kicker">{{ $s['kicker'] }}</span>
            <{{ $i ? 'h2' : 'h1' }} class="h-xl">{{ $s['title'][0] }} <span class="foil">{{ $s['title'][1] }}</span></{{ $i ? 'h2' : 'h1' }}>
            <div class="rule"></div>
            <div class="copy"><p>{{ $s['text'] }}</p></div>
            <div class="pills"><a class="pill-a" href="{{ $s['a'][1] }}">{{ $s['a'][0] }}</a><a class="pill-b" href="{{ $s['b'][1] }}">{{ $s['b'][0] }}</a></div>
          </div>
          @include('fafra.scene', ['name' => $s['name'], 'items' => $s['items'], 'tags' => $s['tags']])
        </div>
      </div>
      @endforeach
    </div>
  </div>
  <div class="banner glass">
    <strong>Perawatan wajah Mirani · Dibina bersama FAFGEN</strong>
    <div class="nav"><button type="button" data-go="-1" aria-label="Sebelumnya">&#8249;</button>@foreach($slides as $i => $s)<i class="{{ $i ? '' : 'on' }}"></i>@endforeach<button type="button" data-go="1" aria-label="Berikutnya">&#8250;</button></div>
  </div>
</section>

<section class="frame blush"><div class="wrap"><div class="split flip">
  <div>
    <span class="kicker">Produk Kami · Mirani</span>
    <h2 class="h-l">Beauty for <span class="foil">Every Day.</span></h2>
    <p class="lead">Perawatan wajah untuk kebutuhan sehari-hari.</p>
    <div class="glass" style="padding:22px 24px"><div class="copy"><p>Rangkaian Luminous Series dari pembersih sampai krim malam, tersedia satuan maupun paket hemat.</p><p>Harga mitra otomatis terpotong di keranjang sesuai peringkatmu.</p></div></div>
    <div class="pills"><a class="pill-a" href="{{ route('shop.catalog') }}">Belanja Produk</a><a class="pill-b" href="{{ route('articles.index') }}">Tips Perawatan</a></div>
  </div>
  @include('fafra.scene', ['name' => 'produk2', 'items' => $all, 'side' => 'left'])
</div></div></section>

<section class="frame pearl"><div class="wrap"><div class="split">
  <div>
    <span class="kicker">Peluang Usaha</span>
    <h2 class="h-l">Jadi mitra, <span class="foil">mulai dari rumah.</span></h2>
    <p class="lead">Gratis, tanpa wajib beli.</p>
    <div class="copy"><p>Dapat tautan belanja pribadi dan tautan ajak begitu mendaftar. Komisi hanya dari produk yang benar-benar terjual, dan penghasilan tidak dijamin.</p></div>
    <div class="pills"><a class="pill-a" href="{{ route('partner.affiliate.register') }}">Daftar Mitra</a><a class="pill-b" href="{{ route('opportunity') }}">Rencana Lengkap</a></div>
  </div>
  @include('fafra.scene', ['name' => 'mitra', 'items' => ['cream' => 48, 'toner' => 86, 'sunscreen' => 72]])
</div></div></section>

<section class="frame career"><div class="wrap">
  <div class="career-head">
    <div>
      <span class="kicker">Jenjang Karier</span>
      <h2 class="h-l">Enam peringkat, <span class="foil">satu keluarga FAFGEN.</span></h2>
    </div>
    <div>
      <div class="copy"><p>Semua mulai sebagai Mitra Baru dengan komisi 10%, naik ke 14% lalu 17%. Setelah itu enam anak tangga ini terbuka, dihitung dari penjualan pribadi dan tim.</p></div>
      <div class="pills"><a class="pill-a" href="{{ route('opportunity') }}">Lihat Syarat Lengkap</a></div>
    </div>
  </div>
  <ol class="stairs">
    @foreach($tiers->filter->isRank()->values() as $i => $t)
    <li style="--step:{{ $i }}">
      <span class="pct">{{ $t->discount }}<small>%</small></span>
      <h3>{{ $t->name }}</h3>
      <p>{{ $t->requirement($tiers) }}</p>
      <b>{{ $t->code }}</b>
    </li>
    @endforeach
  </ol>
</div></section>

<section class="frame pearl"><div class="wrap center">
  <p class="sec-tag">Business &amp; Personal Growth</p>
  <h2 class="pg-h">Lebih dari sekadar <i>jualan.</i></h2>
  @include('fafra.deck.ruang')
  <p style="margin-top:24px"><a class="btn-fa" href="{{ route('info', 'tentang') }}">Kenali FAFGEN</a></p>
</div></section>

<section class="frame journey"><div class="wrap center">
  <span class="kicker">Perjalanan Mitra</span>
  <h2 class="h-l">A Journey of Growth. <span class="foil">Langkah demi langkah.</span></h2>
  <div class="rule"></div>
  <div class="steps">
    @foreach([['01', 'Daftar', 'Buat akun mitra dan lengkapi verifikasi.'], ['02', 'Kenali produk', 'Pakai sendiri supaya bisa bercerita dengan jujur.'], ['03', 'Jual & catat', 'Bagikan tautanmu dan isi daftar kontak.'], ['04', 'Bina tim', 'Dampingi rekrutmu dengan buku kerja dan tugas harian.']] as [$no, $t, $d])
    <div class="glass"><span class="foil">{{ $no }}</span><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
    @endforeach
  </div>
</div></section>

<section class="frame blush"><div class="wrap center">
  <span class="kicker">Pilihan Produk</span>
  <h2 class="h-l">Mulai dari yang <span class="foil">kamu butuhkan.</span></h2>
  <div class="grid">
    @foreach($featuredProducts as $p)
    <a class="card glass" href="{{ route('product.show', $p->slug) }}"><div class="pic"><img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy"></div><span>{{ $p->category?->name }}</span><h3>{{ $p->name }}</h3><b>{{ formatRupiah($p->effective_price) }}</b></a>
    @endforeach
  </div>
  <div class="pills"><a class="pill-b" href="{{ route('shop.catalog') }}">Semua Produk</a></div>
</div></section>

@if($articles->isNotEmpty())
<section class="frame pearl"><div class="wrap center">
  <span class="kicker">Edukasi</span>
  <h2 class="h-l">Cerita &amp; <span class="foil">Panduan Terbaru.</span></h2>
  <div class="news">
    @foreach($articles as $a)<a class="glass" href="{{ route('articles.show', $a->slug) }}">@if($a->image_url)<img src="{{ $a->image_url }}" alt="" loading="lazy">@endif<span>{{ $a->category ?: 'Artikel' }}</span><h3>{{ $a->title }}</h3><p>{{ $a->excerpt }}</p></a>@endforeach
  </div>
</div></section>
@endif

<section class="frame pearl connect"><div class="wrap"><div class="split">
  <div>
    <span class="kicker">Mari Terhubung</span>
    <h2 class="h-l">Mulai pelan-pelan, <span class="foil">mulai hari ini.</span></h2>
    <nav class="doors" aria-label="Terhubung dengan FAFGEN">
      @foreach([['Belanja', 'Produk perawatan Mirani', route('shop.catalog')], ['Jadi Mitra', 'Daftar gratis', route('partner.affiliate.register')], ['Cari Mitra', 'Temukan mitra di kotamu', route('finder')], ['Kontak', 'Hubungi tim FAFGEN', route('contact.index')]] as [$t, $d, $url])
      <a href="{{ $url }}"><b>{{ $t }}</b><span>{{ $d }}</span></a>
      @endforeach
    </nav>
  </div>
  @include('fafra.scene', ['name' => 'hero-3', 'items' => ['sunscreen' => 74, 'cream' => 50, 'toner' => 86]])
</div></div></section>
</div>
<script>
(function () {
  var hero = document.querySelector('.bx .hero');
  if (!hero) return;
  var slides = hero.querySelectorAll('.slide'), dots = hero.querySelectorAll('.nav i'), at = 0, timer;
  function show(n) {
    at = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) { s.classList.toggle('on', i === at); });
    dots.forEach(function (d, i) { d.classList.toggle('on', i === at); });
  }
  function play() {
    clearInterval(timer);
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(function () { show(at + 1); }, 7000);
  }
  hero.querySelectorAll('[data-go]').forEach(function (b) { b.addEventListener('click', function () { show(at + Number(b.dataset.go)); play(); }); });
  hero.addEventListener('mouseenter', function () { clearInterval(timer); });
  hero.addEventListener('mouseleave', play);
  play();
})();
</script>
@endsection
