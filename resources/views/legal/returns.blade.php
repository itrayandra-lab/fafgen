@extends('legal.layout')
@section('legal_title', 'Pengembalian & Penukaran')

@section('legal_body')
<p class="lg-lead">Kami ingin Anda menerima produk dalam kondisi baik. Jika ada masalah dengan pesanan, berikut cara kami membantu.</p>

<h2>1. Saat paket diterima</h2>
<ul>
  <li>Periksa paket dan produk begitu diterima.</li>
  <li>Kami menyarankan Anda <b>merekam video saat membuka paket</b> (unboxing) sebagai bukti bila terjadi masalah.</li>
</ul>

<h2>2. Kapan Anda dapat mengajukan pengembalian atau penukaran</h2>
<p>Anda dapat mengajukan bantuan bila:</p>
<ul>
  <li>produk yang diterima rusak, bocor, atau cacat;</li>
  <li>produk tidak sesuai dengan yang dipesan;</li>
  <li>jumlah produk kurang dari pesanan.</li>
</ul>
<p>Mohon ajukan <b>sesegera mungkin setelah paket diterima</b> agar dapat kami periksa.</p>

<h2>3. Cara mengajukan</h2>
<ol>
  <li>Hubungi kami lewat halaman <a href="{{ route('contact.index') }}">Kontak</a> atau WhatsApp resmi FAFGEN.</li>
  <li>Sertakan <b>nomor pesanan</b>, penjelasan masalah, serta <b>foto dan video unboxing</b>.</li>
  <li>Tim kami akan memeriksa laporan Anda dan memberi tahu solusi yang dapat diberikan, yaitu penukaran produk atau pengembalian dana, sesuai hasil pemeriksaan.</li>
</ol>

<h2>4. Produk yang tidak dapat dikembalikan</h2>
<ul>
  <li>Produk skincare dan wellness yang <b>sudah dibuka atau dipakai</b> tidak dapat dikembalikan demi alasan kebersihan dan keamanan, kecuali produk tersebut cacat atau tidak sesuai saat diterima.</li>
  <li>Kerusakan akibat pemakaian atau penyimpanan yang tidak sesuai petunjuk.</li>
  <li>Perbedaan kecil pada warna atau tampilan akibat pencahayaan layar.</li>
</ul>

<h2>5. Pengembalian dana</h2>
<p>Bila pengembalian dana disetujui, dana dikembalikan melalui metode yang kami sepakati bersama setelah pengajuan Anda diperiksa dan disetujui. Lama proses dapat bergantung pada metode pembayaran dan pihak bank atau penyedia pembayaran.</p>

<h2>6. Pembatalan sebelum pembayaran</h2>
<p>Pesanan dengan status <b>Belum Bayar</b> dapat Anda batalkan sendiri di menu Pesanan Saya, tanpa biaya. Pesanan yang tidak dibayar dalam 24 jam akan dibatalkan otomatis.</p>

<h2>7. Pesanan dropshipper</h2>
<p>Pengajuan untuk pesanan dropshipper mengikuti langkah yang sama. Sertakan nomor pesanan FAFGEN dan bukti masalahnya.</p>

<div class="lg-note">Ketentuan ini berlaku untuk pembelian melalui FAFGEN. Bila Anda membeli produk FAFGEN melalui platform lain, ikuti kebijakan platform tersebut.</div>
@endsection
