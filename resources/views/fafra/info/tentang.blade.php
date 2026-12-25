@extends('layouts.store')
@section('title', 'Tentang FAFGEN')
@section('content')
<div class="fx gl-page"><div class="wrap">
<div class="gl-head photo p-produk"><span class="sec-tag">Business &amp; Personal Growth</span><h1>Tentang FAFGEN</h1><p>Bertumbuh bersama, sejahtera dengan tujuan.</p></div>
<div class="pg-wrap info">
<div class="pg-bar"><nav class="pg-chips" aria-label="Halaman informasi"><a href="{{ route('info', 'tentang') }}" @class(['on' => request()->is('info/tentang')])>Tentang</a><a href="{{ route('info', 'faq') }}" @class(['on' => request()->is('info/faq')])>Pertanyaan Umum</a><a href="{{ route('info', 'kode-etik') }}" @class(['on' => request()->is('info/kode-etik')])>Kode Etik</a></nav></div>
<div class="dk-split"><img src="{{ asset('img/fafgen/peluang.jpg') }}" alt="" loading="lazy"><div><h2 class="pg-h">Apa itu <i>FAFGEN.</i></h2><p>FAFGEN adalah ekosistem kemitraan usaha yang menghubungkan brand berkualitas dengan orang yang ingin membangun penghasilan, mengasah kemampuan bisnis, dan meningkatkan kualitas hidup. Kami memulai dari kecantikan dan wellness.</p><p>Satu aturan kami pegang: penghasilan berasal dari produk yang benar-benar terjual. Kamu bisa mulai menjual tanpa membangun brand sendiri dan tanpa wajib membangun jaringan.</p></div></div>
<h2 class="pg-h">Enam ruang untuk <i>bertumbuh.</i></h2>
@include('fafra.deck.ruang')
<h2 class="pg-h">Tumbuh sesuai <i>langkahmu.</i></h2>
@include('fafra.deck.perjalanan')
<h2 class="pg-h">Brand yang <i>dikurasi.</i></h2>
@include('fafra.deck.brand')
<div class="dk-split flip"><img src="{{ asset('img/fafgen/sains.jpg') }}" alt="" loading="lazy"><div><h2 class="pg-h">Tidak mulai dari <i>nol.</i></h2><p>FAFGEN dikembangkan dengan kapabilitas dalam ekosistem RayCorp:</p><ul><li><b>Riset & formulasi</b> bersama LABCOS, Fakultas Farmasi Universitas Padjadjaran.</li><li><b>Manufaktur</b> oleh Lunaray dan Dian Indah Abadi.</li><li><b>Pengembangan brand</b> oleh Rayandra.</li><li><b>Pembelajaran</b> didukung RayAcademy.</li></ul></div></div>
<div class="dk-split"><img src="{{ asset('img/fafgen/potensi.jpg') }}" alt="" loading="lazy"><div><h2 class="pg-h">Ruang nyata untuk <i>bertemu.</i></h2><ul><li><b>PVJ, Community Space:</b> pembinaan, mentoring, dan pertemuan komunitas.</li><li><b>KBP, Business & Training Space:</b> pengenalan peluang usaha dan pelatihan.</li><li><b>Cosmetic Lab Experience:</b> mengenal bahan aktif dan formulasi secara langsung.</li></ul></div></div>
<h2 class="pg-h">Yang kami <i>pegang.</i></h2>
<ol class="pg-steps">
  <li><h3>Jujur soal produk</h3><p>Dijelaskan sesuai label, tanpa janji hasil instan atau klaim pengobatan.</p></li>
  <li><h3>Tanpa biaya daftar</h3><p>Menjadi mitra gratis dan tidak ada wajib belanja bulanan.</p></li>
  <li><h3>Amanah & transparan</h3><p>Hak, kewajiban, dan penghargaan dijelaskan terbuka.</p></li>
  <li><h3>Komisi dari penjualan</h3><p>Tidak ada uang dari sekadar merekrut orang.</p></li>
  <li><h3>Harga yang jelas</h3><p>Harga tampil di katalog, potongan peringkat dihitung di keranjang.</p></li>
  <li><h3>Data dijaga</h3><p>Data pelanggan dan tim tidak dibagikan sembarangan.</p></li>
  <li><h3>Pembinaan</h3><p>Pembina mendampingi rekan yang diajaknya, bukan hanya mendaftarkan.</p></li>
</ol>
<h2 class="pg-h">Cara kami <i>bekerja.</i></h2>
<ol class="pg-steps">
  <li><h3>Pelanggan</h3><p>Belanja di katalog atau lewat tautan seorang mitra.</p></li>
  <li><h3>Mitra</h3><p>Membagikan tautan, melayani pelanggan, dan membina tim.</p></li>
  <li><h3>FAFGEN</h3><p>Memproses pesanan, menghitung komisi tiap periode, dan mentransfernya setelah disetujui.</p></li>
</ol>
<div class="pg-cta"><h2>Masih ada pertanyaan?</h2><a class="btn-fa" href="{{ route('contact.index') }}">Hubungi Kami</a></div>
</div>
</div></div>
@endsection
