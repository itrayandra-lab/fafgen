@php
  $route = (string) Route::currentRouteName();
  $areas = [
    'admin.dashboard' => ['Ringkasan', 'mitra', 'Semua yang menunggu tindakanmu hari ini ada di sini.'],
    'admin.orders' => ['Pesanan', 'paket', 'Pantau pembayaran, pengiriman, dan nomor resi.'],
    'admin.products' => ['Produk & promo', 'produk', 'Harga, stok, foto, dan produk yang tampil di toko.'],
    'admin.categories' => ['Produk & promo', 'flatlay', 'Kelompokkan produk supaya mudah dicari.'],
    'admin.vouchers' => ['Produk & promo', 'produk2', 'Potongan harga dan voucher ongkir.'],
    'admin.promo' => ['Produk & promo', 'produk2', 'Atur promo yang sedang berjalan.'],
    'admin.affiliates' => ['Mitra bisnis', 'komunitas', 'Akun mitra, verifikasi, dan jaringannya.'],
    'admin.verification' => ['Mitra bisnis', 'catat', 'Periksa identitas dan rekening sebelum komisi dicairkan.'],
    'admin.distributors' => ['Mitra bisnis', 'mentor', 'Distributor dan tim di bawahnya.'],
    'admin.sample' => ['Mitra bisnis', 'paket', 'Pengajuan sampel dari mitra.'],
    'admin.dropship' => ['Dropshipper', 'paket', 'Akun dan pesanan dropshipper.'],
    'admin.employees' => ['Karyawan', 'mentor', 'Data karyawan dan batas belinya.'],
    'admin.content' => ['Karyawan', 'catat', 'Konten kreator, sampel, dan hadiahnya.'],
    'admin.payout' => ['Keuangan', 'catat', 'Tinjau, setujui, lalu transfer komisi.'],
    'admin.commission' => ['Keuangan', 'tangga', 'Aturan komisi yang berlaku.'],
    'admin.tiering' => ['Keuangan', 'tangga', 'Aturan peringkat dan level.'],
    'admin.ranks' => ['Keuangan', 'tangga', 'Syarat tiap peringkat mitra.'],
    'admin.rewards' => ['Keuangan', 'paket', 'Hadiah dan penukaran poin.'],
    'admin.articles' => ['Konten', 'cuci', 'Tulis dan terbitkan artikel edukasi.'],
    'admin.guide' => ['Konten', 'mentor', 'Panduan yang dibaca mitra.'],
    'admin.raybot' => ['Konten', 'sunscreen', 'Pengetahuan yang dipakai asisten menjawab.'],
  ];
  [$group, $photo, $intro] = collect($areas)->first(fn ($v, $k) => \Illuminate\Support\Str::startsWith($route, $k)) ?? ['Pengaturan', 'flatlay', 'Sesuaikan tampilan dan cara kerja toko.'];
@endphp
<header class="ad-hero" style="--photo:url('{{ asset('img/fafra/'.$photo.'.webp') }}')">
  <span>{{ $group }}</span>
  <h1>{{ trim($__env->yieldContent('title', 'Dashboard')) === 'Dashboard' ? 'Halo, '.\Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() : html_entity_decode(trim($__env->yieldContent('title'))) }}</h1>
  <p>{{ $intro }}</p>
</header>
