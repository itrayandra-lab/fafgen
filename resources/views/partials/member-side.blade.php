@php
  $u = auth()->user();
  $mode = app(\App\Services\ModeService::class)->effectiveMode($u);
  $flow = [];
  if (in_array($mode, ['affiliate', 'distributor'], true) && $u->affiliate) {
      $home = $mode === 'distributor' ? 'distributor.dashboard' : 'affiliate.dashboard';
      $sample = $mode === 'distributor' ? 'distributor.sample-request' : 'affiliate.sample-request';
      $flow = \App\Services\Fafra\MemberFlow::steps($u->affiliate);
      $menu = [
          '' => [[$home, 'Beranda', 'ri-home-5-line']],
          'Mulai' => [['affiliate.verification', 'Verifikasi Akun', 'ri-shield-check-line'], ['fafra.training.workbook', 'Buku Kerja', 'ri-book-open-line']],
          'Kerja harian' => [['fafra.training.today', 'Tugas Hari Ini', 'ri-checkbox-circle-line'], ['fafra.training.prospects', 'Daftar Kontak', 'ri-contacts-book-line'], ['fafra.training.notes', 'Catatan', 'ri-sticky-note-line']],
          'Jualan' => [['affiliate.linktree', 'Halaman Tautanku', 'ri-links-line'], ['catalogue', 'E-Katalog', 'ri-book-2-line'], [$sample, 'Minta Sampel', 'ri-gift-line'], ['affiliate.report', 'Laporan', 'ri-bar-chart-2-line']],
          'Tim & hadiah' => [['fafra.rank', 'Peringkat & Tim', 'ri-team-line'], ['fafra.training.guide', 'Buku Panduan', 'ri-guide-line'], ['fafra.rewards', 'Hadiah Poin', 'ri-trophy-line']],
      ];
  } elseif ($mode === 'dropshipper') {
      $menu = [
          '' => [['dropship.dashboard', 'Beranda', 'ri-home-5-line']],
          'Jualan' => [['dropship.catalog', 'Katalog Dropship', 'ri-store-2-line'], ['dropship.cart.index', 'Keranjang', 'ri-shopping-cart-line'], ['dropship.orders.index', 'Pesanan Pelanggan', 'ri-truck-line'], ['catalogue', 'E-Katalog', 'ri-book-2-line']],
          'Akun dropship' => [['dropship.profile', 'Profil Pengirim', 'ri-user-settings-line']],
      ];
  } else {
      $menu = ['' => []];
      if ($mode === 'employee') {
          $menu['Karyawan'] = [['employee.content-creator.dashboard', 'Konten Kreator', 'ri-movie-line']];
      }
  }
  $menu['Akun'] = [['profile.index', 'Profil', 'ri-user-line'], ['profile.addresses', 'Alamat', 'ri-map-pin-line'], ['orders.index', 'Pesanan Saya', 'ri-file-list-3-line'], ['shop.index', 'Ke Toko', 'ri-store-line']];
  $done = count(array_filter($flow, fn ($step) => $step['done']));
  $next = collect($flow)->first(fn ($step) => ! $step['done']);
@endphp
<input type="checkbox" id="mmToggle" class="mm-toggle" aria-label="Buka menu">
<header class="mm-bar"><label for="mmToggle" class="mm-burger"><i class="ri-menu-line"></i></label>@include('fafra.logo', ['size' => 16, 'dark' => false])<a href="{{ route('shop.index') }}" aria-label="Ke toko"><i class="ri-store-line"></i></a></header>
<label for="mmToggle" class="mm-veil" aria-hidden="true"></label>
<aside class="mm-side">
  <a class="mm-brand" href="{{ route('shop.index') }}">@include('fafra.logo', ['size' => 19, 'dark' => false])<span>Business &amp; Personal Growth</span></a>
  <div class="mm-user">
    <i>{{ strtoupper(mb_substr($u->name, 0, 1)) }}</i>
    <div><b>{{ $u->name }}</b><span>@if($mode === 'affiliate' && $u->affiliate){{ \App\Models\Fafra\Tier::byLevel()->get($u->affiliate->rank_level)?->name ?? 'Mitra' }}@else{{ ucfirst($mode ?: 'Member') }}@endif</span></div>
  </div>
  @if($flow)
  <a class="mm-flow" href="{{ route($next['route'] ?? 'fafra.rank') }}">
    <span>Langkahmu <b>{{ $done }}/{{ count($flow) }}</b></span>
    <em><i style="width:{{ round($done / count($flow) * 100) }}%"></i></em>
    <small>{{ $next ? 'Berikutnya: '.$next['title'] : 'Semua langkah awal selesai' }}</small>
  </a>
  @endif
  <nav aria-label="Menu member">
    @foreach($menu as $group => $items)
      @if($items && $group)<h6>{{ $group }}</h6>@endif
      @foreach($items as [$route, $label, $icon])
        @if(Route::has($route))<a href="{{ route($route) }}" @class(['on' => request()->routeIs($route)])><i class="{{ $icon }}"></i>{{ $label }}</a>@endif
      @endforeach
    @endforeach
    <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><i class="ri-logout-box-line"></i>Keluar</button></form>
  </nav>
</aside>
