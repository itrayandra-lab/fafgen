@extends('legal.layout')
@section('legal_title', 'Pengiriman & Pembayaran')

@php
  try {
      $couriers = \Illuminate\Support\Facades\Cache::remember('footer_couriers', 3600, function () {
          $labels = ['jne' => 'JNE', 'jnt' => 'J&T', 'sicepat' => 'SiCepat', 'anteraja' => 'AnterAja', 'tiki' => 'TIKI', 'pos' => 'POS Indonesia', 'ninja' => 'Ninja Xpress', 'lion' => 'Lion Parcel', 'sap' => 'SAP', 'idx' => 'IDExpress'];
          return collect(\App\Models\ShippingMethod::activeCourierGroups())
              ->map(fn ($g) => $labels[strtolower($g['courier'])] ?? strtoupper($g['courier']))
              ->filter()->unique()->values()->all();
      });
  } catch (\Throwable $e) {
      $couriers = [];
  }
@endphp

@section('legal_body')
<p class="lg-lead">Informasi tentang cara membayar, cara pesanan dikirim, dan arti status pesanan Anda.</p>

<h2>1. Pembayaran</h2>
<ul>
  <li>Pembayaran diproses secara aman melalui <b>Midtrans</b>. Setelah Anda mengonfirmasi pesanan, Anda akan dibawa ke halaman pembayaran dan dapat memilih cara bayar yang tersedia di sana.</li>
  <li>Batas waktu pembayaran adalah <b>24 jam</b> sejak pesanan dibuat. Setelah itu pesanan dibatalkan otomatis dan Anda perlu memesan ulang.</li>
  <li>Kami tidak pernah meminta kata sandi, PIN, atau kode OTP Anda. Bayarlah hanya lewat halaman pembayaran resmi yang muncul setelah checkout.</li>
</ul>

<h2>2. Pengiriman</h2>
<ul>
  <li>Anda memilih jasa kirim saat checkout. @if(!empty($couriers))Kurir yang saat ini tersedia: <b>{{ implode(', ', $couriers) }}</b>.@endif</li>
  <li>Ongkos kirim dihitung otomatis dari alamat tujuan, sehingga alamat harus diisi lengkap (provinsi, kota, kecamatan, kelurahan, dan nama jalan beserta nomor).</li>
  <li>Setelah pesanan dikirim, <b>nomor resi</b> muncul di halaman detail pesanan (menu Pesanan Saya) beserta tombol untuk melacak paket.</li>
  <li>Estimasi waktu tiba ditentukan oleh kurir. Keterlambatan akibat cuaca, gangguan, atau hari libur di luar kendali kami.</li>
  <li>Promo gratis ongkir dan voucher ongkir berlaku sesuai syarat yang tertera pada promo atau voucher tersebut.</li>
  <li>Karyawan FAFGEN dapat memilih <b>ambil sendiri di pabrik</b> saat checkout, tanpa alamat dan tanpa ongkos kirim.</li>
</ul>

<h2>3. Arti status pesanan</h2>
<ul>
  <li><b>Belum Bayar</b>: menunggu pembayaran Anda.</li>
  <li><b>Diproses</b>: pembayaran diterima dan pesanan sedang disiapkan.</li>
  <li><b>Dikirim</b>: pesanan sudah diserahkan ke kurir.</li>
  <li><b>Selesai</b>: pesanan sudah diterima.</li>
  <li><b>Dibatalkan</b> atau <b>Kadaluarsa</b>: pesanan dibatalkan, atau pembayaran tidak diterima dalam 24 jam.</li>
</ul>

<h2>4. Pesanan dropshipper</h2>
<p>Pesanan dropshipper dibuat lewat checkout dropshipper dengan mengunggah foto resi/struk pesanan dari platform Anda, lalu dibayar melalui halaman pembayaran yang sama. Perkembangannya dapat dipantau di menu Pesanan pada dashboard dropshipper.</p>

<h2>5. Ada masalah dengan pengiriman?</h2>
<p>Jika paket belum tiba melewati perkiraan, atau status pesanan tidak sesuai, hubungi kami lewat halaman <a href="{{ route('contact.index') }}">Kontak</a> dengan menyertakan nomor pesanan. Untuk produk rusak atau tidak sesuai, lihat <a href="{{ route('legal.returns') }}">Pengembalian &amp; Penukaran</a>.</p>
@endsection
