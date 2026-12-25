@extends('layouts.store')
@section('title', 'Kode Etik Mitra')
@section('content')
<div class="fx gl-page"><div class="wrap">
<div class="gl-head photo p-produk2"><span class="sec-tag">FAFGEN</span><h1>Kode Etik Mitra</h1><p>Aturan yang menjaga pelanggan, mitra, dan nama FAFGEN.</p></div>
<div class="pg-wrap info">
<div class="pg-bar"><nav class="pg-chips" aria-label="Halaman informasi"><a href="{{ route('info', 'tentang') }}" @class(['on' => request()->is('info/tentang')])>Tentang</a><a href="{{ route('info', 'faq') }}" @class(['on' => request()->is('info/faq')])>Pertanyaan Umum</a><a href="{{ route('info', 'kode-etik') }}" @class(['on' => request()->is('info/kode-etik')])>Kode Etik</a></nav></div>
<h2 class="pg-h">Kewajiban <i>mitra.</i></h2>
<ol class="pg-steps">
  <li><h3>Jelaskan sesuai label</h3><p>Ikuti keterangan pada label dan notifikasi BPOM.</p></li>
  <li><h3>Sampaikan apa adanya</h3><p>Rencana pemasaran dijelaskan tanpa dilebih-lebihkan.</p></li>
  <li><h3>Jaga data pribadi</h3><p>Data pelanggan dan tim dipakai hanya untuk melayani mereka.</p></li>
  <li><h3>Bina yang diajak</h3><p>Dampingi anggota baru sampai bisa berjalan.</p></li>
  <li><h3>Layani dengan sopan</h3><p>Hormati jawaban tidak dan jangan mengganggu.</p></li>
  <li><h3>Jaga nama baik</h3><p>Jangan memakai foto atau testimoni orang lain sebagai milik sendiri.</p></li>
</ol>
<h2 class="pg-h">Yang <i>dilarang.</i></h2>
<ol class="pg-steps">
  <li><h3>Janji berlebihan</h3><p>Penghasilan, hasil instan, atau khasiat medis.</p></li>
  <li><h3>Memaksa</h3><p>Memaksa pembelian atau mendorong orang menimbun stok.</p></li>
  <li><h3>Biaya perekrutan</h3><p>Memungut uang untuk mengajak orang bergabung.</p></li>
  <li><h3>Akun ganda</h3><p>Membuat lebih dari satu akun atau memindahkan sponsor tanpa izin.</p></li>
</ol>
<div class="gl gl-prose"><h2>Bila dilanggar</h2><p>Pelanggaran dapat berakibat akun dinonaktifkan.</p></div>
<div class="pg-cta"><h2>Masih ada pertanyaan?</h2><a class="btn-fa" href="{{ route('contact.index') }}">Hubungi Kami</a></div>
</div>
</div></div>
@endsection
