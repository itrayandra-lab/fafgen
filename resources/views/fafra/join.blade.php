@extends('layouts.store')
@section('title', 'Gabung Mitra')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'Gabung Mitra', 'title' => 'Usaha milikmu,', 'accent' => 'dimulai dari rumah.', 'text' => 'Daftar gratis, tanpa wajib beli. Komisi hanya dari produk yang benar-benar terjual, dan penghasilan tidak dijamin.', 'photo' => 'p-hero3'])
<div class="pg-wrap">
  <div class="pg-center"><a class="btn-fa" href="{{ route('partner.affiliate.register') }}">Daftar Sekarang</a> <a class="btn-fa ghost" href="{{ route('opportunity') }}">Lihat Jenjang</a></div>

  <h2 class="pg-h">Mulai dalam <i>tiga langkah.</i></h2>
  <ol class="pg-steps">
    <li><h3>Tautan pribadimu</h3><p>Begitu terdaftar, pelanggan bisa belanja lewat tautanmu kapan saja.</p></li>
    <li><h3>Bangun usahamu</h3><p>Atur sendiri waktunya. Daftar kontak dan tugas harian membantu kamu konsisten.</p></li>
    <li><h3>Jual dengan alat digital</h3><p>E-Katalog, buku kerja, dan panduan tersedia di akunmu.</p></li>
  </ol>

  <h2 class="pg-h">Yang kamu <i>dapatkan.</i></h2>
  <div class="pg-perks">
    <div><h3>Harga mitra</h3><p>Potongan {{ $tiers->min('discount') }}% sejak bergabung, naik sampai {{ $tiers->max('discount') }}% sesuai peringkat.</p></div>
    <div><h3>Komisi pelanggan</h3><p>Penjualan lewat tautanmu dibayar sebesar persen peringkatmu.</p></div>
    <div><h3>Poin &amp; hadiah</h3><p>Kumpulkan poin dari penjualan, tukarkan dengan hadiah yang tersedia.</p></div>
    <div><h3>Pembinaan</h3><p>Buku kerja 20 hari, catatan pembinaan, dan panduan dari sponsor.</p></div>
  </div>

  @if($packs->isNotEmpty())
  <h2 class="pg-h">Paket untuk <i>memulai.</i></h2>
  <p class="pg-sub">Pilihan saja, bukan syarat bergabung.</p>
  <div class="pk-grid">@foreach($packs as $product)@include('fafra.product-card')@endforeach</div>
  @endif

  <h2 class="pg-h">Sering <i>ditanyakan.</i></h2>
  <div class="pg-faq">
    <details open><summary>Apakah harus membeli saat mendaftar?</summary><p>Tidak. Pendaftaran gratis dan tidak ada paket wajib.</p></details>
    <details><summary>Apakah perlu sponsor?</summary><p>Tidak wajib. Kalau kamu mendaftar lewat tautan ajak seorang mitra, mitra itu tercatat sebagai pembinamu. Kamu juga bisa <a href="{{ route('finder') }}">mencari mitra di kotamu</a>.</p></details>
    <details><summary>Dari mana komisi berasal?</summary><p>Hanya dari penjualan produk. Mengajak orang saja tidak menghasilkan uang.</p></details>
    <details><summary>Kapan komisi dibayar?</summary><p>Dihitung per periode tanggal 26 sampai 25, disetujui admin, lalu ditransfer ke rekening yang sudah diverifikasi.</p></details>
    <details><summary>Apa yang perlu disiapkan untuk verifikasi?</summary><p>KTP, rekening, akun sosial media, dan nomor WhatsApp.</p></details>
  </div>
  <div class="pg-cta"><h2>Siap memulai?</h2><a class="btn-fa" href="{{ route('partner.affiliate.register') }}">Daftar Gratis</a></div>
</div>
</div>
@endsection
