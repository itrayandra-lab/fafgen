@extends('layouts.store')
@section('title', 'Pertanyaan Umum')
@section('content')
<div class="fx gl-page"><div class="wrap">
<div class="gl-head photo p-mitra"><span class="sec-tag">FAFGEN</span><h1>Pertanyaan Umum</h1><p>Jawaban singkat soal akun, belanja, dan komisi.</p></div>
<div class="pg-wrap info">
<div class="pg-bar"><nav class="pg-chips" aria-label="Halaman informasi"><a href="{{ route('info', 'tentang') }}" @class(['on' => request()->is('info/tentang')])>Tentang</a><a href="{{ route('info', 'faq') }}" @class(['on' => request()->is('info/faq')])>Pertanyaan Umum</a><a href="{{ route('info', 'kode-etik') }}" @class(['on' => request()->is('info/kode-etik')])>Kode Etik</a></nav></div>
<h2 class="pg-h">Akun <i>mitra.</i></h2>
<div class="pg-faq">
  <details open><summary>Apakah daftar berbayar?</summary><p>Tidak.</p></details>
  <details><summary>Wajib belanja tiap bulan?</summary><p>Tidak.</p></details>
  <details><summary>Apa saja yang diverifikasi?</summary><p>KTP, rekening, sosial media, dan nomor WhatsApp, supaya komisi bisa ditransfer.</p></details>
  <details><summary>Boleh punya lebih dari satu akun?</summary><p>Tidak. Akun ganda dan pindah sponsor tanpa izin dilarang oleh Kode Etik.</p></details>
</div>
<h2 class="pg-h">Belanja dan <i>pembayaran.</i></h2>
<div class="pg-faq">
  <details open><summary>Bagaimana cara membayar?</summary><p>Lewat Midtrans di halaman pembayaran.</p></details>
  <details><summary>Berapa lama batas pembayaran?</summary><p>24 jam setelah pesanan dibuat.</p></details>
  <details><summary>Bagaimana ongkos kirim dihitung?</summary><p>Berdasarkan alamat dan kurir yang dipilih saat checkout.</p></details>
  <details><summary>Di mana melihat status pesanan?</summary><p>Di menu pesanan pada akunmu.</p></details>
</div>
<h2 class="pg-h">Komisi dan <i>peringkat.</i></h2>
<div class="pg-faq">
  <details open><summary>Apakah dapat uang dari merekrut?</summary><p>Tidak. Komisi hanya dari penjualan produk.</p></details>
  <details><summary>Kapan komisi cair?</summary><p>Setelah tutup buku (periode 26 sampai 25), disetujui admin, lalu ditransfer ke rekening yang sudah diverifikasi.</p></details>
  <details><summary>Berapa lama tautan mencatat pembelian?</summary><p>Belanja pelanggan dalam 30 hari tercatat atas nama pemilik tautan.</p></details>
  <details><summary>Apakah penghasilan dijamin?</summary><p>Tidak. Hasil tiap orang berbeda dan bergantung pada penjualannya.</p></details>
</div>

<div class="pg-cta"><h2>Masih ada pertanyaan?</h2><a class="btn-fa" href="{{ route('contact.index') }}">Hubungi Kami</a></div>
</div>
</div></div>
@endsection
