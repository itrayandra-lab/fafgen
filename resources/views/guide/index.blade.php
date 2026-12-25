@extends('layouts.store')
@section('title', 'Panduan Penggunaan')

@push('styles')
<style>
.gd-page{background:#f6f7f9;padding:28px 0 90px;min-height:80vh;font-family:'Poppins','Inter',system-ui,sans-serif;color:#17140f}
.gd-wrap{max-width:780px;margin:0 auto;padding:0 16px}

.gd-hero{background:linear-gradient(160deg,#17140f,#1f2a38);border-radius:24px;padding:30px 26px;color:#fff;margin-bottom:22px}
.gd-hero h1{font-size:25px;font-weight:700;margin:0 0 8px;line-height:1.3;color:#fff}
.gd-hero p{font-size:15px;line-height:1.7;margin:0;color:rgba(255,255,255,.82)}
.gd-hero .gd-pill{display:inline-block;background:#cfa95e;color:#17140f;font-size:11px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;padding:4px 12px;border-radius:999px;margin-bottom:14px}

.gd-tour{display:inline-block;margin-top:16px;background:#cfa95e;color:#17140f;font-size:13.5px;font-weight:700;padding:10px 20px;border-radius:999px;text-decoration:none}
.gd-tour:hover{color:#17140f;opacity:.92}
.gd-pick-title{font-size:17px;font-weight:700;margin:0 0 4px}
.gd-pick-sub{font-size:14px;color:#6b7480;margin:0 0 14px}
.gd-pick{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:34px}
.gd-card{display:flex;flex-direction:column;gap:6px;background:#fff;border:1px solid #e8eaee;border-radius:18px;padding:18px 16px;text-decoration:none;color:#17140f;transition:border-color .18s,box-shadow .18s,transform .18s}
.gd-card:hover{border-color:#17140f;box-shadow:0 8px 20px rgba(23,20,15,.12);transform:translateY(-2px);color:#17140f}
.gd-card .ic{width:42px;height:42px;border-radius:12px;background:#cfa95e;display:flex;align-items:center;justify-content:center;font-size:21px;line-height:1}
.gd-card strong{font-size:15px;line-height:1.35}
.gd-card span.d{font-size:13px;color:#6b7480;line-height:1.5}

.gd-sec{scroll-margin-top:90px;margin-bottom:40px}
.gd-sec-head{display:flex;align-items:center;gap:12px;margin-bottom:6px}
.gd-sec-head .ic{width:44px;height:44px;border-radius:13px;background:#17140f;color:#cfa95e;display:flex;align-items:center;justify-content:center;font-size:21px;flex:none}
.gd-sec-head h2{font-size:21px;font-weight:700;margin:0;line-height:1.3;color:#17140f}
.gd-sec-intro{font-size:15px;line-height:1.7;color:#4a5563;margin:0 0 18px}

.gd-steps{list-style:none;margin:0;padding:0;counter-reset:step}
.gd-step{position:relative;display:flex;gap:14px;padding-bottom:20px}
.gd-step:not(:last-child)::before{content:'';position:absolute;left:19px;top:42px;bottom:2px;width:2px;background:#dfe3e8}
.gd-num{flex:none;width:40px;height:40px;border-radius:50%;background:#cfa95e;color:#17140f;font-weight:700;font-size:16px;display:flex;align-items:center;justify-content:center;border:2px solid #17140f;z-index:1}
.gd-body{flex:1;background:#fff;border:1px solid #e8eaee;border-radius:16px;padding:14px 16px}
.gd-body h3{font-size:16px;font-weight:700;margin:0 0 5px;line-height:1.4;color:#17140f}
.gd-body p{font-size:14.5px;line-height:1.75;margin:0;color:#4a5563}
.gd-body p + p{margin-top:8px}
.gd-body b{color:#17140f}
.gd-tip{margin-top:10px;background:#f8f1de;border-left:4px solid #cfa95e;border-radius:8px;padding:9px 12px;font-size:13.5px;line-height:1.65;color:#4a4a2a}

.gd-faq{margin-top:6px}
.gd-faq h4{font-size:15px;font-weight:700;margin:0 0 10px}
.gd-faq details{background:#fff;border:1px solid #e8eaee;border-radius:14px;margin-bottom:8px;overflow:hidden}
.gd-faq summary{cursor:pointer;list-style:none;padding:13px 16px;font-size:14.5px;font-weight:600;display:flex;justify-content:space-between;gap:10px;align-items:center}
.gd-faq summary::-webkit-details-marker{display:none}
.gd-faq summary::after{content:'+';font-size:20px;font-weight:700;color:#17140f;flex:none;line-height:1}
.gd-faq details[open] summary::after{content:'–'}
.gd-faq details p{margin:0;padding:0 16px 14px;font-size:14px;line-height:1.75;color:#4a5563}

.gd-gloss{background:#fff;border:1px solid #e8eaee;border-radius:18px;padding:18px 18px 6px;margin-bottom:40px}
.gd-gloss h3{font-size:17px;font-weight:700;margin:0 0 12px}
.gd-gloss dl{margin:0}
.gd-gloss dt{font-size:14.5px;font-weight:700;color:#17140f}
.gd-gloss dd{margin:2px 0 12px;font-size:14px;line-height:1.7;color:#4a5563}

.gd-help{background:#17140f;border-radius:22px;padding:24px 22px;color:#fff;text-align:center}
.gd-help h3{font-size:19px;font-weight:700;margin:0 0 6px;color:#fff}
.gd-help p{font-size:14.5px;line-height:1.7;margin:0 0 16px;color:rgba(255,255,255,.82)}
.gd-help .btns{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.gd-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 20px;border-radius:999px;font-size:14.5px;font-weight:600;text-decoration:none;border:none;cursor:pointer;font-family:inherit}
.gd-btn.y{background:#cfa95e;color:#17140f}
.gd-btn.o{background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.55)}
.gd-btn:hover{opacity:.92;color:inherit}
.gd-btn.o:hover{color:#fff}

.gd-top{display:inline-block;margin-top:2px;font-size:13px;color:#6b7480;text-decoration:none}
.gd-top:hover{color:#17140f}

@media(max-width:560px){
  .gd-hero{padding:24px 20px}
  .gd-hero h1{font-size:22px}
  .gd-pick{grid-template-columns:1fr}
  .gd-step{gap:11px}
  .gd-body{padding:13px 14px}
}
</style>
@endpush

@section('content')
@php
  $waLink = setting('store_header_wa_link');
@endphp
<section class="gd-page" id="atas">
  <div class="gd-wrap">

    <div class="gd-hero">
      <span class="gd-pill">Panduan</span>
      <h1>Cara Pakai FAFGEN</h1>
      <p>Langkah-langkahnya kami buat sederhana, satu per satu, supaya Bapak/Ibu mudah mengikuti. Pilih sesuai kebutuhan Anda di bawah ini.</p>
      <a class="gd-tour" href="{{ route('shop.index') }}?tur=1">Lihat tur singkat di beranda</a>
    </div>

    <h2 class="gd-pick-title">Anda ingin apa?</h2>
    <p class="gd-pick-sub">Ketuk salah satu, Anda akan langsung dibawa ke langkah-langkahnya.</p>
    <div class="gd-pick">
      <a class="gd-card" href="#belanja"><span class="ic">🛍</span><strong>Saya ingin belanja</strong><span class="d">Cara membeli, membayar, dan memantau pesanan.</span></a>
      <a class="gd-card" href="#karyawan"><span class="ic">🪪</span><strong>Saya karyawan FAFGEN</strong><span class="d">Masuk dengan NIK dan pakai diskon karyawan.</span></a>
      <a class="gd-card" href="#dropshipper"><span class="ic">📦</span><strong>Saya ingin jualan lagi (Dropshipper)</strong><span class="d">{{ feature('dropship') ? 'Beli dengan harga khusus untuk dijual ke pelanggan Anda.' : 'Segera hadir. Belum dibuka.' }}</span></a>
      <a class="gd-card" href="#affiliate"><span class="ic">💸</span><strong>Saya ingin dapat komisi (Affiliate)</strong><span class="d">Bagikan link, dapat komisi dari setiap penjualan.</span></a>
    </div>

    {{-- ═════════ BELANJA ═════════ --}}
    <div class="gd-sec" id="belanja">
      <div class="gd-sec-head"><span class="ic">🛍</span><h2>Cara Belanja</h2></div>
      <p class="gd-sec-intro">Cocok untuk semua pembeli. Dari memilih produk sampai barang sampai di rumah.</p>

      <ol class="gd-steps">
        <li class="gd-step"><span class="gd-num">1</span><div class="gd-body">
          <h3>Daftar atau masuk</h3>
          <p>Ketuk ikon <b>orang</b> di bagian atas halaman, lalu pilih <b>Daftar</b>. Isi email dan buat kata sandi (minimal 8 huruf/angka). Bisa juga memilih <b>Masuk dengan Google</b> kalau Anda punya akun Gmail.</p>
          <div class="gd-tip">Tulis kata sandi Anda di tempat yang aman supaya tidak lupa.</div>
        </div></li>
        <li class="gd-step"><span class="gd-num">2</span><div class="gd-body">
          <h3>Pilih produk</h3>
          <p>Ketuk menu <b>Koleksi</b> untuk melihat semua produk, atau ketuk ikon <b>kaca pembesar</b> untuk mencari nama produk. Ketuk gambar produk untuk melihat keterangan dan harganya.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">3</span><div class="gd-body">
          <h3>Masukkan ke keranjang</h3>
          <p>Ketuk tombol <b>keranjang</b> pada produk yang Anda mau. Setelah itu buka ikon <b>keranjang</b> di bagian atas. Beri <b>tanda centang</b> pada produk yang ingin dibeli sekarang, lalu lanjut ke <b>Checkout</b>.</p>
          <div class="gd-tip">Untuk memasukkan produk ke keranjang, Anda harus sudah masuk (login).</div>
        </div></li>
        <li class="gd-step"><span class="gd-num">4</span><div class="gd-body">
          <h3>Isi alamat dan pilih kurir</h3>
          <p>Pilih alamat yang sudah tersimpan, atau isi alamat baru dengan lengkap (provinsi, kota, kecamatan, kelurahan, dan nama jalan). Lalu pilih <b>jasa kirim</b>. Ongkos kirim akan dihitung otomatis.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">5</span><div class="gd-body">
          <h3>Pakai voucher (kalau punya)</h3>
          <p>Di halaman ringkasan, ketik <b>kode voucher</b> atau pilih dari daftar yang tersedia. Ada voucher untuk potongan harga produk dan voucher untuk potongan ongkir.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">6</span><div class="gd-body">
          <h3>Bayar</h3>
          <p>Periksa kembali pesanan Anda, lalu ketuk tombol konfirmasi. Anda akan dibawa ke halaman pembayaran. Pilih cara bayar yang tersedia di sana, lalu ikuti petunjuknya.</p>
          <div class="gd-tip"><b>Penting:</b> bayar dalam <b>24 jam</b>. Kalau lewat, pesanan dibatalkan otomatis dan Anda perlu memesan ulang.</div>
        </div></li>
        <li class="gd-step"><span class="gd-num">7</span><div class="gd-body">
          <h3>Pantau pesanan Anda</h3>
          <p>Buka <b>Profil</b>, lalu ketuk <b>Pesanan Saya</b>. Arti statusnya:</p>
          <p><b>Belum Bayar</b>: menunggu pembayaran.<br><b>Diproses</b>: pembayaran diterima, pesanan disiapkan.<br><b>Dikirim</b>: sedang di jalan, nomor resi akan muncul di halaman pesanan.<br><b>Selesai</b>: pesanan sudah diterima.</p>
        </div></li>
      </ol>

      <div class="gd-faq">
        <h4>Pertanyaan yang sering ditanyakan</h4>
        <details><summary>Bagaimana cara melihat nomor resi?</summary><p>Buka <b>Pesanan Saya</b>, ketuk pesanan Anda. Kalau sudah dikirim, akan ada kotak <b>Info Pelacakan</b> berisi nomor resi dan tombol untuk melacak paket.</p></details>
        <details><summary>Bisakah pesanan dibatalkan?</summary><p>Bisa, selama statusnya masih <b>Belum Bayar</b>. Buka detail pesanan, ketuk tombol batalkan, lalu tulis alasannya (minimal 5 huruf).</p></details>
        <details><summary>Saya lupa membayar, bagaimana?</summary><p>Pesanan yang belum dibayar dalam 24 jam dibatalkan otomatis. Silakan pesan ulang. Produk di keranjang tidak perlu dicari lagi.</p></details>
        <details><summary>Bagaimana mengganti kata sandi atau alamat?</summary><p>Buka <b>Profil</b>. Di sana ada bagian <b>Ganti Password</b> dan menu <b>Alamat Pengiriman</b>.</p></details>
      </div>
      <a class="gd-top" href="#atas">↑ Kembali ke atas</a>
    </div>

    {{-- ═════════ KARYAWAN ═════════ --}}
    <div class="gd-sec" id="karyawan">
      <div class="gd-sec-head"><span class="ic">🪪</span><h2>Untuk Karyawan FAFGEN</h2></div>
      <p class="gd-sec-intro">Karyawan mendapat <b>diskon 40% dari harga HET</b> dan bisa mengambil pesanan langsung di pabrik.</p>

      <ol class="gd-steps">
        <li class="gd-step"><span class="gd-num">1</span><div class="gd-body">
          <h3>Masuk dengan NIK</h3>
          <p>Ketuk ikon <b>orang</b>, lalu pilih <b>Masuk</b>. Di kolom pertama, isi <b>NIK karyawan</b> Anda (bukan email). Di kolom kedua, isi kata sandi awal sesuai informasi dari perusahaan (biasanya ID Karyawan).</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">2</span><div class="gd-body">
          <h3>Ganti kata sandi</h3>
          <p>Saat pertama masuk, Anda akan dibawa ke halaman <b>Profil</b> dengan pesan untuk mengganti kata sandi. Isi kata sandi baru yang mudah Anda ingat (minimal 8 huruf/angka), lalu ketuk <b>Simpan Password Baru</b>.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">3</span><div class="gd-body">
          <h3>Pastikan Mode Karyawan aktif</h3>
          <p>Kalau di bagian atas halaman ada pilihan <b>mode</b>, pilih <b>Karyawan</b>. Setelah itu harga di toko otomatis sudah dipotong diskon karyawan.</p>
          <div class="gd-tip">Kalau harga masih normal, cek dulu apakah Mode Karyawan sudah terpilih.</div>
        </div></li>
        <li class="gd-step"><span class="gd-num">4</span><div class="gd-body">
          <h3>Belanja seperti biasa</h3>
          <p>Ikuti langkah di bagian <a href="#belanja"><b>Cara Belanja</b></a>. Saat Checkout, akan ada pilihan <b>ambil sendiri di pabrik</b> sehingga tidak perlu isi alamat dan tidak ada ongkos kirim.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">5</span><div class="gd-body">
          <h3>Ingin jadi Content Creator? (pilihan)</h3>
          <p>Buka <b>Profil</b>, lalu pada <b>Menu Cepat</b> ketuk <b>Jadilah Content Creator</b>. Isi link profil Instagram atau TikTok Anda. Setelah itu Anda bisa menyimpan link konten video dan mengajukan sampel produk (maksimal 3).</p>
        </div></li>
      </ol>

      <div class="gd-faq">
        <h4>Pertanyaan yang sering ditanyakan</h4>
        <details><summary>Kenapa diskon karyawan tidak muncul?</summary><p>Pastikan Anda masuk memakai NIK dan <b>Mode Karyawan</b> sedang aktif. Kalau sudah dan tetap tidak muncul, hubungi tim lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>.</p></details>
        <details><summary>Saya tidak bisa masuk dengan NIK</summary><p>Periksa lagi NIK dan kata sandi awalnya. Kalau masih gagal, hubungi tim lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>.</p></details>
      </div>
      <a class="gd-top" href="#atas">↑ Kembali ke atas</a>
    </div>

    {{-- ═════════ DROPSHIPPER ═════════ --}}
    @if(!feature('dropship'))
    <div class="gd-sec" id="dropshipper">
      <div class="gd-sec-head"><span class="ic">📦</span><h2>Untuk Dropshipper</h2></div>
      <p class="gd-sec-intro"><b>Segera hadir.</b> Program Dropshipper belum dibuka, jadi belum ada pendaftaran. Kabar peluncurannya akan kami umumkan di sini. Sementara itu, kamu bisa belanja atau bergabung sebagai Affiliate.</p>
      <a href="#affiliate" class="gd-card" style="display:inline-block;"><strong>Lihat panduan Affiliate</strong></a>
    </div>
    @else
    <div class="gd-sec" id="dropshipper">
      <div class="gd-sec-head"><span class="ic">📦</span><h2>Untuk Dropshipper</h2></div>
      <p class="gd-sec-intro">Dropshipper membeli produk dengan <b>harga khusus (diskon 15%)</b> lalu menjualnya lagi ke pelanggan sendiri, misalnya lewat TikTok atau Shopee.</p>

      <ol class="gd-steps">
        <li class="gd-step"><span class="gd-num">1</span><div class="gd-body">
          <h3>Daftar jadi Dropshipper</h3>
          <p>Ketuk menu <b>Gabung Mitra</b> di bagian atas, pilih <b>Dropshipper</b>, lalu isi formulir pendaftaran. Bisa juga mendaftar dengan akun Google.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">2</span><div class="gd-body">
          <h3>Tunggu akun diaktifkan</h3>
          <p>Tim FAFGEN akan memeriksa dan mengaktifkan akun Anda, biasanya dalam <b>1x24 jam</b>. Setelah aktif, Anda bisa mulai memesan.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">3</span><div class="gd-body">
          <h3>Lihat katalog harga khusus</h3>
          <p>Masuk ke <b>Dashboard Dropshipper</b>, lalu buka <b>Katalog</b>. Harga yang tampil sudah harga dropshipper.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">4</span><div class="gd-body">
          <h3>Masukkan ke keranjang dan checkout</h3>
          <p>Pilih produk, masukkan ke keranjang, lalu lanjut ke <b>Checkout Dropshipper</b>. Di sana Anda memilih <b>platform asal pesanan</b> (misalnya TikTok atau Shopee) dan, kalau ada, mengisi <b>Order ID</b> dari platform tersebut. Kolom Order ID boleh dikosongkan.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">5</span><div class="gd-body">
          <h3>Unggah foto resi/struk</h3>
          <p>Di halaman checkout yang sama, Anda wajib mengunggah <b>foto resi atau struk</b> pesanan dari platform Anda (format JPG, PNG, atau WEBP, maksimal 2 MB).</p>
          <div class="gd-tip">Kolom unggah ini bertanda bintang (*), artinya wajib diisi sebelum pesanan bisa dibuat.</div>
        </div></li>
        <li class="gd-step"><span class="gd-num">6</span><div class="gd-body">
          <h3>Bayar dan pantau pesanan</h3>
          <p>Lakukan pembayaran di halaman yang muncul. Setelah itu, lihat perkembangan pesanan di menu <b>Pesanan</b> pada dashboard Anda.</p>
        </div></li>
      </ol>

      <div class="gd-faq">
        <h4>Pertanyaan yang sering ditanyakan</h4>
        <details><summary>Saya sudah punya akun belanja, apakah harus daftar ulang?</summary><p>Tidak perlu. Saat sudah masuk, pilih <b>Gabung Mitra</b> lalu <b>Dropshipper</b>, dan akun Anda akan ditingkatkan.</p></details>
        <details><summary>Kenapa saya belum bisa memesan?</summary><p>Akun dropshipper baru bisa dipakai memesan setelah diaktifkan tim FAFGEN (status aktif). Mohon tunggu hingga 1x24 jam.</p></details>
      </div>
      <a class="gd-top" href="#atas">↑ Kembali ke atas</a>
    </div>

    @endif
    {{-- ═════════ AFFILIATE ═════════ --}}
    <div class="gd-sec" id="affiliate">
      <div class="gd-sec-head"><span class="ic">💸</span><h2>Untuk Affiliate</h2></div>
      <p class="gd-sec-intro">Affiliate membagikan <b>link khusus</b>. Setiap ada pembeli yang belanja lewat link Anda, Anda mendapat komisi. Tidak perlu menyimpan stok.</p>

      <ol class="gd-steps">
        <li class="gd-step"><span class="gd-num">1</span><div class="gd-body">
          <h3>Daftar jadi Affiliate</h3>
          <p>Ketuk menu <b>Gabung Mitra</b> di bagian atas, pilih <b>Affiliate</b>, lalu isi formulir pendaftaran.</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">2</span><div class="gd-body">
          <h3>Lengkapi verifikasi akun</h3>
          <p>Ada 4 langkah singkat, dikerjakan berurutan. Datanya tersimpan otomatis, jadi boleh dilanjutkan di lain waktu. Foto KTP hanya bisa dilihat tim FAFGEN, Anda tidak bisa melihatnya lagi setelah diunggah (kalau salah, unggah ulang).</p>
          <p><b>1) Identitas:</b> foto KTP Anda. Datanya akan <b>terisi otomatis</b>, tinggal diperiksa dan dibetulkan kalau ada yang salah. Lalu foto selfie sambil memegang KTP.<br><b>2) Rekening:</b> nama bank, nomor rekening, dan nama pemilik rekening, untuk pembayaran komisi.<br><b>3) Sosial media:</b> isi minimal satu (TikTok, Instagram, YouTube, atau Facebook).<br><b>4) Syarat dan nomor WhatsApp:</b> masukkan nomor WhatsApp aktif lalu ketuk <b>Kirim kode</b>. Kode 6 digit akan masuk ke WhatsApp Anda, ketik kodenya untuk membuktikan nomor itu benar. Setelah itu baca dan centang persetujuan, lalu kirim.</p>
          <div class="gd-tip">Foto KTP dan selfie harus jelas, tidak buram, dan tidak terpotong. Pemeriksaan oleh tim FAFGEN memakan waktu <b>1–3 hari kerja</b>.</div>
        </div></li>
        <li class="gd-step"><span class="gd-num">3</span><div class="gd-body">
          <h3>Bagikan link Anda</h3>
          <p>Buka <b>Dashboard Affiliate</b>. Di sana ada <b>Link Belanja</b>: salin lalu bagikan lewat WhatsApp, TikTok, Instagram, atau media lain. Bisa untuk semua produk, atau pilih satu produk saja supaya pembeli langsung masuk ke produk itu. Pembeli yang membuka link Anda lalu berbelanja dalam <b>30 hari</b> tercatat sebagai penjualan Anda, selama ia tidak membuka link affiliate lain. Belanja sendiri lewat akun Anda juga dihitung dan mendapat komisi (cashback).</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">4</span><div class="gd-body">
          <h3>Pantau komisi</h3>
          <p>Penjualan dan komisi Anda tampil di dashboard. Komisi dihitung dari <b>total penjualan satu periode</b>, yaitu tanggal <b>26 sampai 25</b> bulan berikutnya, lalu dibukukan setelah periode berakhir. Pencairan diproses oleh tim FAFGEN setelah akun Anda terverifikasi.</p>
          <p><b>Level komisi</b> mengikuti total penjualan satu periode, dan persen itulah yang dibayarkan. {{ \App\Services\AffiliateRates::summary() }}</p>
        </div></li>
        <li class="gd-step"><span class="gd-num">5</span><div class="gd-body">
          <h3>Ajukan sampel produk (pilihan)</h3>
          <p>Di dashboard ada menu <b>Pengajuan Sampel</b>. Pilih produk, tulis alasan, dan isi alamat pengiriman. Satu produk hanya bisa satu pengajuan selama masih menunggu atau diproses.</p>
        </div></li>
      </ol>

      <div class="gd-faq">
        <h4>Pertanyaan yang sering ditanyakan</h4>
        <details><summary>Bagaimana cara bergabung ke tim seorang Distributor?</summary><p>Minta <b>Link Undangan Tim</b> dari Distributor itu, lalu daftar lewat link tersebut: kodenya terisi otomatis. Kalau hanya diberi kodenya, isi di kotak <b>Kode Undangan Tim</b> pada formulir daftar Affiliate. Tanpa link atau kode, Anda tetap bisa daftar dan otomatis masuk ke tim FAFGEN. Link belanja milik Distributor tidak memasukkan Anda ke timnya.</p></details>
        <details><summary>Bagaimana cara jadi Distributor?</summary><p>Distributor <b>tidak bisa didaftar atau dinaikkan sendiri</b>. Statusnya ditetapkan tim FAFGEN atas pertimbangan khusus, misalnya bagi yang memiliki komunitas. Kalau Anda tertarik, silakan hubungi tim lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>.</p></details>
        <details><summary>Kapan komisi saya cair?</summary><p>Periode komisi berjalan dari tanggal 26 sampai 25 bulan berikutnya. Komisi dibukukan setelah periode berakhir, lalu diproses oleh tim FAFGEN. Pastikan verifikasi KTP dan rekening Anda sudah selesai dan data rekening benar.</p></details>
        <details><summary>Verifikasi saya belum disetujui</summary><p>Pemeriksaan memakan waktu 1–3 hari kerja. Kalau lebih lama atau ditolak, periksa kembali kejelasan foto dan kebenaran data, atau hubungi tim lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>.</p></details>
      </div>
      <a class="gd-top" href="#atas">↑ Kembali ke atas</a>
    </div>

    {{-- ═════════ ISTILAH ═════════ --}}
    <div class="gd-gloss">
      <h3>Arti kata-kata yang sering muncul</h3>
      <dl>
        <dt>Checkout</dt><dd>Tahap akhir belanja: mengisi alamat, memilih kurir, lalu membayar.</dd>
        <dt>Resi</dt><dd>Nomor pengiriman paket, dipakai untuk melacak posisi barang.</dd>
        <dt>Voucher</dt><dd>Kode potongan harga atau potongan ongkos kirim.</dd>
        <dt>Dropshipper</dt><dd>Orang yang menjual produk FAFGEN ke pelanggannya dengan harga khusus. Programnya segera hadir.</dd>
        <dt>Affiliate</dt><dd>Orang yang membagikan link FAFGEN dan mendapat komisi dari penjualan lewat linknya.</dd>
        <dt>Komisi</dt><dd>Imbalan uang yang diterima Affiliate dari penjualan. Besarnya sama dengan persen level Anda di periode itu.</dd>
        <dt>Level</dt><dd>Tingkat komisi Affiliate. Naik atau turun mengikuti total penjualan satu periode (tanggal 26 sampai 25). Level inilah yang menentukan persen komisi yang dibayarkan.</dd>
        <dt>Link Belanja</dt><dd>Link untuk pembeli. Penjualan lewat link ini tercatat atas nama Anda.</dd>
        <dt>Link Undangan Tim</dt><dd>Khusus Distributor, untuk mengajak orang menjadi Affiliate di bawahnya. Berbeda dari Link Belanja.</dd>
        <dt>Override</dt><dd>Komisi tambahan Distributor dari penjualan anggota timnya.</dd>
        <dt>Mode</dt><dd>Pilihan peran saat memakai akun (misalnya Karyawan atau Affiliate). Harga yang tampil mengikuti mode yang aktif.</dd>
      </dl>
    </div>

    {{-- ═════════ BANTUAN ═════════ --}}
    <div class="gd-help">
      <h3>Masih bingung? Kami bantu.</h3>
      <p>Tanyakan langsung ke Raybot (asisten kami) atau hubungi tim FAFGEN.</p>
      <div class="btns">
        <button type="button" class="gd-btn y" onclick="if(window.rbToggle){window.rbToggle(true);}">💬 Tanya Raybot</button>
        @if($waLink)
        <a class="gd-btn o" href="{{ $waLink }}" target="_blank" rel="noopener">WhatsApp</a>
        @endif
        <a class="gd-btn o" href="{{ route('contact.index') }}">Hubungi Kami</a>
      </div>
    </div>

  </div>
</section>
@endsection
