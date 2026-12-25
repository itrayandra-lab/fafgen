@extends('legal.layout')
@section('legal_title', 'Kebijakan Privasi')

@section('legal_body')
<p class="lg-lead">FAFGEN menghargai privasi Anda. Halaman ini menjelaskan data apa yang kami kumpulkan, untuk apa kami menggunakannya, dengan siapa data itu dibagikan, dan hak Anda atas data tersebut.</p>

<h2>1. Siapa kami</h2>
<p>FAFGEN adalah platform e-commerce skincare dan wellness<a href="{{ route('contact.index') }}">Kontak</a>.</p>

<h2>2. Data yang kami kumpulkan</h2>
<p><b>Semua pengguna</b></p>
<ul>
  <li>Akun: nama, email, nomor WhatsApp/telepon, dan kata sandi (disimpan dalam bentuk terenkripsi, bukan teks asli).</li>
  <li>Pesanan: alamat pengiriman, isi keranjang, riwayat pesanan, dan voucher yang dipakai.</li>
  <li>Percakapan dengan asisten Raybot: pesan yang Anda ketik.</li>
  <li>Data teknis: alamat IP, jenis perangkat dan peramban, serta cookie sesi dan cookie referral.</li>
</ul>
<p><b>Karyawan FAFGEN</b></p>
<ul>
  <li>NIK karyawan dan status kepegawaian, untuk memverifikasi akun dan memberikan diskon karyawan lewat sistem ERP perusahaan.</li>
</ul>
<p><b>Mitra (Affiliate, Distributor, Content Creator)</b></p>
<ul>
  <li>Affiliate: nama sesuai KTP, nomor KTP, foto KTP, foto selfie sambil memegang KTP, tempat dan tanggal lahir, jenis kelamin, alamat, data rekening bank atau e-wallet, NPWP (jika diisi), serta akun sosial media.</li>
@if(feature('dropship'))
  <li>Dropshipper: nama toko online, platform jualan, dan foto resi/struk pesanan.</li>
@endif
  <li>Content Creator: akun Instagram/TikTok dan tautan konten yang Anda kirim.</li>
</ul>

<h2>3. Untuk apa data digunakan</h2>
<ul>
  <li>Memproses pesanan, pembayaran, dan pengiriman.</li>
  <li>Memverifikasi identitas mitra, menghitung dan membayarkan komisi.</li>
  <li>Memberikan layanan pelanggan dan menjawab pertanyaan Anda.</li>
  <li>Menjaga keamanan akun serta mencegah penipuan dan penyalahgunaan.</li>
  <li>Meningkatkan layanan, dan memenuhi kewajiban hukum seperti pencatatan transaksi.</li>
</ul>

<h2>4. Dengan siapa data dibagikan</h2>
<p>Kami hanya membagikan data seperlunya kepada penyedia layanan yang membantu kami beroperasi:</p>
<ul>
  <li><b>Midtrans</b> untuk memproses pembayaran.</li>
  <li><b>RajaOngkir/Komerce</b> untuk mencari alamat tujuan dan menghitung ongkos kirim, serta <b>jasa kurir</b> untuk mengantar pesanan.</li>
  <li><b>Google</b>, jika Anda memilih masuk dengan akun Google.</li>
  <li><b>Penyedia kecerdasan buatan</b> (saat ini Groq dan DeepSeek) yang memproses pesan Anda ke Raybot untuk menyusun jawaban.</li>
  <li><b>Layanan pembaca dokumen otomatis</b> (saat ini Groq, dengan layanan otomatisasi FAFGEN sebagai cadangan) yang membaca foto KTP mitra untuk mengisi formulir secara otomatis.</li>
  <li><b>Sistem ERP FAFGEN</b> untuk memverifikasi karyawan.</li>
</ul>
<p>Kami tidak menjual data pribadi Anda kepada pihak mana pun. Data juga dapat diberikan kepada pihak berwenang bila diwajibkan oleh hukum.</p>
<p>Mohon tidak menuliskan data sensitif (misalnya nomor KTP atau kata sandi) di kolom chat Raybot.</p>

<h2>5. Keamanan data</h2>
<p>Kami menerapkan langkah keamanan yang wajar. Kata sandi disimpan dalam bentuk terenkripsi. Nomor KTP, NPWP, nomor rekening, dan nomor e-wallet mitra disimpan terenkripsi di basis data. Akses ke panel pengelolaan dibatasi untuk tim FAFGEN yang berwenang. Meski demikian, tidak ada sistem yang sepenuhnya bebas risiko, sehingga kami juga mengimbau Anda menjaga kerahasiaan kata sandi.</p>

<h2>6. Berapa lama data disimpan</h2>
<p>Data disimpan selama akun Anda aktif dan selama diperlukan untuk tujuan di atas, termasuk untuk memenuhi kewajiban hukum, pajak, dan penyelesaian sengketa.</p>

<h2>7. Hak Anda</h2>
<p>Sesuai peraturan pelindungan data pribadi yang berlaku di Indonesia, Anda dapat meminta untuk melihat, memperbaiki, atau menghapus data pribadi Anda, serta menarik persetujuan atas pemrosesan data. Anda dapat mengubah data profil dan alamat langsung dari halaman Profil. Untuk permintaan lain, hubungi kami lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>. Penghapusan tertentu dapat ditunda bila data masih dibutuhkan untuk kewajiban hukum atau transaksi yang sedang berjalan.</p>

<h2>8. Cookie</h2>
<p>Kami memakai cookie untuk menjaga Anda tetap masuk, menyimpan keranjang, mengingat bahasa pilihan, dan mencatat kode referral mitra selama kunjungan berlangsung agar komisi tercatat dengan benar. Anda dapat menghapus atau memblokir cookie lewat pengaturan peramban, namun beberapa fitur mungkin tidak berfungsi.</p>

<h2>9. Pengguna di bawah umur</h2>
<p>Layanan kami ditujukan bagi pengguna dewasa. Anak di bawah umur sebaiknya menggunakan layanan ini dengan pendampingan orang tua atau wali.</p>

<h2>10. Perubahan kebijakan</h2>
<p>Kebijakan ini dapat kami perbarui sewaktu-waktu. Versi terbaru selalu ditampilkan di halaman ini beserta tanggal pembaruannya.</p>
@endsection
