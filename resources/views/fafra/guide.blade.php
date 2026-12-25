@extends('layouts.store')
@section('title', 'Panduan')
@section('content')
<div class="pg">
@include('fafra.hero', ['crumb' => 'Panduan', 'title' => 'Belanja dan', 'accent' => 'jadi mitra.', 'text' => 'Enam langkah dari memilih produk sampai menerima komisi.', 'photo' => 'p-catat'])
<div class="pg-wrap">
  <ol class="pg-steps">
    <li><h3>Belanja</h3><p>Masuk akun, pilih produk, tambahkan ke keranjang, lalu Checkout. Isi alamat, pilih kurir, dan bayar dalam 24 jam.</p></li>
    <li><h3>Jadi mitra</h3><p>Daftar gratis lewat menu Gabung Mitra. Tautan belanja dan tautan ajak langsung aktif.</p></li>
    <li><h3>Verifikasi</h3><p>Lengkapi KTP, rekening, sosial media, dan nomor WhatsApp supaya komisi bisa ditransfer.</p></li>
    <li><h3>Jual</h3><p>Bagikan tautanmu. Belanja pelanggan dalam 30 hari tercatat atas namamu.</p></li>
    <li><h3>Bina tim</h3><p>Pakai Buku Kerja, Daftar Kontak, dan Tugas Hari Ini di halaman mitra.</p></li>
    <li><h3>Komisi</h3><p>Dihitung tiap periode 26 sampai 25, disetujui admin, lalu ditransfer.</p></li>
  </ol>
  <h2 class="pg-h">Peran di <i>FAFGEN.</i></h2>
  <div class="pg-faq">
    <details open><summary>Peringkat mitra</summary><p>{{ \App\Services\AffiliateRates::summary() }} <a href="{{ route('opportunity') }}">Lihat jenjang lengkap</a>.</p></details>
    <details><summary>Distributor</summary><p>Ditetapkan tim FAFGEN, tidak bisa didaftarkan sendiri.</p></details>
    <details><summary>Karyawan</summary><p>Masuk dengan NIK dan kata sandi awal dari perusahaan.</p></details>
  </div>
  <div class="pg-cta"><h2>Masih ada pertanyaan?</h2><a class="btn-fa" href="{{ route('contact.index') }}">Hubungi Kami</a></div>
</div>
</div>
@endsection
