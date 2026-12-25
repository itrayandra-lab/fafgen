@extends('layouts.store')
@section('title', 'Cari Mitra')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'Cari Mitra', 'title' => 'Temukan mitra', 'accent' => 'di kotamu.', 'text' => 'Konsultasi soal produk dan belanja lewat mitra yang dekat denganmu.', 'photo' => 'p-komunitas'])
<div class="pg-wrap">
  <form method="GET" action="{{ route('finder') }}" class="fd-search">
    <input name="kota" value="{{ $city }}" placeholder="Ketik kota atau provinsi, contoh: Bandung" aria-label="Kota atau provinsi">
    <select name="provinsi" aria-label="Provinsi">
      <option value="">Semua provinsi</option>
      @foreach($regions as $region => $names)<optgroup label="{{ $region }}">@foreach($names as $name)<option @selected($province === $name)>{{ $name }}</option>@endforeach</optgroup>@endforeach
    </select>
    <button class="btn-fa">Cari Mitra</button>
  </form>

  <div class="pg-bar"><b>{{ $partners->count() }} mitra {{ $city || $province ? 'ditemukan' : 'terdaftar' }}</b>@if($city || $province)<a href="{{ route('finder') }}">Tampilkan semua →</a>@endif</div>

  @forelse($partners->groupBy('province') as $name => $group)
    <h2 class="fd-prov">{{ $name ?: 'Provinsi belum diisi' }} <small>{{ $group->count() }} mitra</small></h2>
    <div class="fd-grid">
      @foreach($group as $p)
      <article class="fd-card">
        <i>{{ mb_strtoupper(mb_substr($p->user?->name ?? 'M', 0, 1)) }}</i>
        <div><h3>{{ $p->user?->name }}</h3><span>{{ $tiers[$p->rank_level]->name ?? 'Mitra' }}</span><p>{{ $p->city }}</p></div>
        <a class="btn-fa" href="{{ route('referral.redirect', $p->referral_code) }}">Belanja lewat mitra ini</a>
      </article>
      @endforeach
    </div>
  @empty
    <div class="pg-empty"><h2>Belum ada mitra di sini</h2><p>Kamu bisa belanja langsung di katalog, atau jadi mitra pertama di daerahmu.</p><a class="btn-fa" href="{{ route('join') }}">Gabung Mitra</a></div>
  @endforelse

  <h2 class="pg-h">Jelajahi per <i>provinsi.</i></h2>
  <div class="fd-regions">
    @foreach($regions as $region => $names)
    <div><h3>{{ $region }}</h3>@foreach($names as $name)<a href="{{ route('finder', ['provinsi' => $name]) }}" @class(['on' => $province === $name, 'has' => isset($counts[$name])])>{{ $name }}<b>{{ $counts[$name] ?? 0 }}</b></a>@endforeach</div>
    @endforeach
  </div>

  <h2 class="pg-h">Cara <i>kerjanya.</i></h2>
  <ol class="pg-steps">
    <li><h3>Pilih mitra</h3><p>Cari berdasarkan kota atau provinsimu.</p></li>
    <li><h3>Belanja lewat tautannya</h3><p>Pembelian dalam 30 hari tercatat atas nama mitra tersebut.</p></li>
    <li><h3>Mau ikut tampil?</h3><p>Mitra aktif bisa menyalakan pilihan "tampil di Cari Mitra" dari akunnya. Nama dan kota saja yang ditampilkan.</p></li>
  </ol>
</div>
</div>
@endsection
