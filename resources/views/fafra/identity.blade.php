@extends('layouts.store')
@section('title', 'Sistem Visual')
@section('content')
<div class="fx gl-page"><div class="wrap">
  <div class="gl-head"><span class="sec-tag">Sistem visual v1.0</span><h1>Noir Gold × Warm Editorial</h1></div>
  <h2>01 · Warna</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin-bottom:32px">
    @foreach(['Noir' => '#0B0908', 'Umber' => '#231C12', 'Champagne' => '#F0DCA8', 'Gold' => '#C9A45C', 'Deep Gold' => '#A57C36', 'Gold Ink' => '#765717', 'Warm Ivory' => '#FAF7F1', 'Stone' => '#EDE5D5', 'Charcoal' => '#2A2723'] as $name => $hex)
      <div class="gl" style="padding:10px"><div style="height:74px;border-radius:10px;background:{{ $hex }};border:1px solid rgba(0,0,0,.08)"></div><b style="display:block;margin-top:8px;font-size:13px">{{ $name }}</b><span style="font-size:12px;color:#655e50">{{ $hex }}</span></div>
    @endforeach
  </div>
  <h2>02 · Huruf</h2>
  <div class="cards light">
    <div><h3 style="font-size:60px">Aa</h3><p>Newsreader: judul dan pernyataan utama.</p></div>
    <div><p style="font:600 56px Inter,sans-serif;color:#17140f">Aa</p><p>Inter: isi, navigasi, tombol.</p></div>
    <div><h3 style="font-size:34px">H1 60/72</h3><h3 style="font-size:28px">H2 40/52</h3><h3 style="font-size:22px">H3 28/40</h3><p>Isi 16/26</p></div>
  </div>
  <h2>03 · Permukaan kaca</h2>
  <div class="cards light">
    <div style="background:#0b0908;color:#f7f1e3"><div class="gl-dark" style="height:90px;margin-bottom:10px"></div><h3>Kaca gelap</h3><p>rgba(255,255,255,.06) · blur 20px · radius 16px</p></div>
    <div><div class="gl" style="height:90px;margin-bottom:10px"></div><h3>Kaca terang</h3><p>rgba(255,255,255,.6) · garis rgba(0,0,0,.08)</p></div>
    <div><div class="gl-accent" style="height:90px;margin-bottom:10px"></div><h3>Kaca aksen</h3><p>rgba(212,167,104,.12) · garis .28</p></div>
  </div>
  <h2>04 · Komponen</h2>
  <div class="gl" style="padding:24px;display:flex;gap:14px;flex-wrap:wrap;align-items:center">
    <a class="btn-gold" href="#">Tombol utama &rarr;</a>
    <span style="background:#0b0908;border-radius:999px;display:inline-block"><a class="btn-line" href="#">Tombol kedua</a></span>
    <a class="btn-line dark-line" href="#">Tombol hantu</a>
    <span class="code">Label</span>
  </div>
</div></div>
@endsection
