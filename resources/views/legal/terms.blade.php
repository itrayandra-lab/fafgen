@extends('legal.layout')
@section('legal_title', 'Syarat & Ketentuan')

@section('legal_body')
<p class="lg-lead">Dengan mengakses atau berbelanja di FAFGEN, Anda menyetujui syarat dan ketentuan berikut. Mohon dibaca dengan saksama.</p>

<h2>1. Akun</h2>
<ul>
  <li>Data yang Anda berikan saat mendaftar harus benar dan terbaru.</li>
  <li>Anda bertanggung jawab menjaga kerahasiaan kata sandi dan seluruh aktivitas di akun Anda.</li>
  <li>Satu akun dapat memiliki beberapa peran (misalnya pembeli, affiliate, atau karyawan). Harga yang tampil mengikuti mode yang sedang aktif.</li>
</ul>

<h2>2. Produk dan harga</h2>
<ul>
  <li>Harga ditampilkan dalam Rupiah dan dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya. Harga yang berlaku adalah harga saat pesanan dibuat.</li>
  <li>Ketersediaan produk dapat berubah. Kami berhak membatalkan pesanan bila produk tidak tersedia, dan dana akan dikembalikan sesuai ketentuan.</li>
  <li>Kami berupaya menampilkan keterangan produk seakurat mungkin, namun warna dan tampilan gambar dapat sedikit berbeda dengan produk asli.</li>
  <li>Harga khusus karyawan dan mitra hanya untuk akun yang berhak dan tidak boleh disalahgunakan.</li>
</ul>

<h2>3. Pemesanan dan pembayaran</h2>
<ul>
  <li>Pembayaran diproses melalui Midtrans. Pilihan cara bayar mengikuti yang tersedia di halaman pembayaran.</li>
  <li>Pesanan harus dibayar dalam <b>24 jam</b>. Pesanan yang belum dibayar setelah batas waktu tersebut dibatalkan otomatis.</li>
  <li>Voucher berlaku sesuai syarat yang tertera, misalnya minimal belanja, batas pemakaian, dan jenis voucher (potongan produk atau ongkir). Voucher tidak dapat diuangkan.</li>
  <li>Pesanan dianggap sah setelah pembayaran kami terima.</li>
</ul>

<h2>4. Pembatalan</h2>
<p>Pesanan dapat dibatalkan sendiri selama statusnya masih <b>Belum Bayar</b>, lewat halaman detail di menu Pesanan Saya (alasan pembatalan wajib diisi). Untuk pesanan yang sudah dibayar, silakan hubungi kami lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>.</p>

<h2>5. Pengiriman dan pengembalian</h2>
<p>Ketentuan pengiriman dan pembayaran dijelaskan di halaman <a href="{{ route('legal.shipping') }}">Pengiriman &amp; Pembayaran</a>. Ketentuan pengembalian dan penukaran dijelaskan di halaman <a href="{{ route('legal.returns') }}">Pengembalian &amp; Penukaran</a>.</p>

<h2>6. Program mitra</h2>
@if(\App\Services\Fafra\Plan::enabled())
<p><b>Mitra</b></p>
<ul>
  <li>Mitra berusia minimal 18 tahun, bertindak mandiri, dan bukan karyawan FAFGEN.</li>
  <li>Mitra wajib melengkapi verifikasi data (identitas, rekening, sosial media) sebelum komisi dapat dibayarkan.</li>
  <li>Mitra mengikuti <a href="{{ route('info', 'kode-etik') }}">Kode Etik Mitra</a>.</li>
  <li>Komisi dan harga mitra mengikuti peringkat yang tertera di halaman <a href="{{ route('opportunity') }}">Peluang &amp; Peringkat</a>. Periode komisi tanggal 26 sampai 25. Pesanan yang dibatalkan atau di-refund tidak dihitung; koreksi setelah komisi disetujui dicatat sebagai penyesuaian. Pajak dipotong sesuai ketentuan yang berlaku.</li>
  <li>Merekrut tidak menghasilkan komisi dan penghasilan tidak dijamin.</li>
</ul>
@else
<p><b>Affiliate</b></p>
<ul>
  <li>Affiliate wajib melengkapi verifikasi data (identitas, rekening, dan sosial media) sebelum dapat menerima pembayaran komisi.</li>
  <li>Affiliate berkomitmen tidak melakukan spam, tidak membuat klaim palsu tentang produk, mengikuti aturan program, memakai materi promosi resmi, dan memberikan data yang akurat.</li>
  <li>Besaran komisi mengikuti level ({{ collect(\App\Services\AffiliateRates::tiers())->pluck('name')->join(', ', ' atau ') }}) yang dihitung dari total penjualan satu periode; ketentuan angkanya tertera di halaman Panduan dan dapat diubah oleh FAFGEN. Periode komisi berjalan dari tanggal 26 sampai 25 bulan berikutnya. Pesanan yang dibatalkan atau di-refund tidak dihitung, dan koreksi setelah komisi disetujui atau dibayar dicatat sebagai penyesuaian pada pembayaran berikutnya. Pembayaran diproses oleh tim FAFGEN.</li>
</ul>
@endif
<p><b>Distributor</b></p>
<ul>
  <li>Status Distributor tidak dapat didaftarkan atau dinaikkan sendiri. Status ini ditetapkan oleh FAFGEN atas pertimbangan tertentu dan melalui persetujuan FAFGEN.</li>
</ul>
@if(feature('dropship'))
<p><b>Dropshipper</b></p>
<ul>
  <li>Akun dropshipper aktif setelah diperiksa dan disetujui tim FAFGEN.</li>
  <li>Dropshipper wajib mengunggah foto resi/struk saat checkout dan hanya memakai harga khusus untuk penjualan kembali yang sah.</li>
</ul>
@endif
<p>FAFGEN dapat memperbarui skema komisi, diskon, atau ketentuan program dengan pemberitahuan yang wajar, dan berhak menangguhkan atau menutup akun mitra yang melanggar ketentuan.</p>

<h2>7. Content Creator (karyawan)</h2>
<p>Tautan konten yang Anda kirim harus milik Anda atau Anda berhak membagikannya, tidak melanggar hukum, hak cipta, maupun hak pihak lain. FAFGEN dapat menonaktifkan akses bila ketentuan ini dilanggar. Pengajuan sampel dan pengumuman hadiah ditentukan oleh FAFGEN.</p>

<h2>8. Asisten Raybot</h2>
<p>Raybot adalah asisten berbasis kecerdasan buatan yang memberi informasi umum tentang produk dan program. Jawabannya bukan nasihat medis. Untuk masalah kulit atau kesehatan yang serius, konsultasikan dengan tenaga ahli. Informasi yang tidak pasti dapat dikonfirmasi lewat tim kami.</p>

<h2>9. Larangan</h2>
<ul>
  <li>Menggunakan layanan untuk penipuan, spam, atau tindakan melanggar hukum.</li>
  <li>Mencoba mengakses sistem atau akun pihak lain tanpa izin, atau mengganggu kinerja situs.</li>
  <li>Menyalahgunakan voucher, harga khusus, atau program mitra.</li>
</ul>

<h2>10. Hak kekayaan intelektual</h2>
<p>Nama, logo, konten, dan desain FAFGEN dilindungi hukum. Anda tidak diperkenankan menyalin atau memakainya untuk tujuan komersial tanpa izin tertulis, kecuali materi promosi resmi yang memang disediakan untuk mitra.</p>

<h2>11. Batasan tanggung jawab</h2>
<p>Sejauh diizinkan hukum, FAFGEN tidak bertanggung jawab atas kerugian tidak langsung, keterlambatan di luar kendali kami (misalnya gangguan jaringan atau ekspedisi), maupun penggunaan produk yang tidak sesuai petunjuk. Tidak ada ketentuan di sini yang menghilangkan hak Anda sebagai konsumen menurut peraturan yang berlaku.</p>

<h2>12. Perubahan dan hukum yang berlaku</h2>
<p>Ketentuan ini dapat kami perbarui sewaktu-waktu, dan versi terbaru ditampilkan di halaman ini. Ketentuan ini tunduk pada hukum Republik Indonesia. Perselisihan diupayakan diselesaikan secara musyawarah terlebih dahulu.</p>

<h2>13. Kontak</h2>
<p>Pertanyaan tentang ketentuan ini dapat disampaikan lewat halaman <a href="{{ route('contact.index') }}">Kontak</a>.</p>
@endsection
