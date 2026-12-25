@extends('layouts.dashboard')
@section('no_header_shop', '1')
@section('title', 'Dashboard Distributor')

@push('styles')
@include('partials.partner.styles')
@endpush

@section('content')
@php
  $rates = \App\Services\AffiliateRates::class;
  $fmt = fn ($v) => $rates::format((float) $v);
  $own = $data['own'];
  $closing = $data['closing_date']->locale('id')->translatedFormat('j F Y');
  $activeMembers = collect($data['members'])->where('active', true)->count();
@endphp

{{-- KARTU PENGGUNA --}}
<div class="user-card">
  <div class="avatar" style="background: linear-gradient(135deg, #a57c36, #cfa95e);">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
  <div class="info">
    <div class="name">{{ auth()->user()->name }}</div>
    <div class="email">{{ auth()->user()->email }}</div>
    <div class="badge distributor">
      @if($data['internal']) Distributor internal FAFGEN @elseif(\App\Services\Fafra\Plan::enabled()) Distributor · {{ \App\Models\Fafra\Tier::where('level', auth()->user()->affiliate?->rank_level)->value('name') }} @else Distributor · komisi {{ $fmt($data['direct_rate']) }}% + override tim @endif
    </div>
  </div>
</div>

@if($data['internal'])
<div class="dx-callout info" style="margin:0 0 14px;">
  Akun ini adalah <strong>distributor internal FAFGEN</strong>. Affiliate yang belum bergabung ke distributor mana pun otomatis masuk ke sini untuk pencatatan.
  Tidak ada payout komisi untuk akun internal.
</div>
@endif

@if(\App\Services\Fafra\Plan::enabled() && ! $data['internal'])
@include('fafra.commission', ['affiliate' => auth()->user()->affiliate])
@else
{{-- KOMISI PERIODE INI --}}
<div class="dx-hero" id="tour-komisi" style="background:linear-gradient(135deg,#231c12,#a57c36);">
  <div class="label">
    @if($data['internal']) Perkiraan (tidak dibayarkan) @else Estimasi komisi yang akan kamu terima @endif
    · periode {{ $data['period']->label() }}
  </div>
  <div class="amount">{{ formatRupiah($data['direct'] + $data['override_total']) }}</div>
  <div class="formula">
    = komisi penjualanmu {{ formatRupiah($data['direct']) }} + override dari timmu {{ formatRupiah($data['override_total']) }}
  </div>

  <div class="dx-split">
    <div>
      <small>Penjualanmu sendiri · {{ $fmt($data['direct_rate']) }}%</small>
      <b>{{ formatRupiah($own['total']) }}</b>
      <em>komisi {{ formatRupiah($data['direct']) }}</em>
    </div>
    <div>
      <small>Penjualan timmu · override</small>
      <b>{{ formatRupiah($data['team_sales']) }}</b>
      <em>override {{ formatRupiah($data['override_total']) }}</em>
    </div>
  </div>

  <div class="dx-note">
    Penjualanmu sendiri = penjualan lewat link belanjamu {{ formatRupiah($own['link']) }} + belanjamu sendiri {{ formatRupiah($own['own']) }} (cashback).
    Override = persen dari penjualan tiap anggota, mengikuti level anggota itu.<br>
    Ini perkiraan. Final dihitung saat tutup buku <strong>{{ $closing }}</strong>, lalu disetujui admin dan ditransfer.
    Pesanan yang dibatalkan atau dikembalikan mengurangi angka ini.
  </div>
</div>

{{-- TIM --}}
<div class="dx-card" id="tour-tim">
  <div class="dx-title">👥 Timmu ({{ count($data['members']) }} anggota{{ count($data['members']) > 0 ? ', ' . $activeMembers . ' aktif' : '' }})</div>
  <p class="dx-hint">
    Override yang kamu terima dari tiap anggota mengikuti level anggota itu di periode ini:
    @foreach($rates::tiers() as $lv){{ $lv['name'] }} {{ $fmt($lv['override']) }}%@if(!$loop->last), @endif @endforeach.
  </p>

  @forelse($data['members'] as $m)
  <div class="dx-row">
    <div>
      <div style="font-weight:700;">{{ $m['name'] }} @unless($m['active'])<span class="dx-badge failed">Nonaktif</span>@endunless</div>
      <div class="sub">Level {{ $m['level'] }} · penjualan {{ formatRupiah($m['sales']) }}</div>
    </div>
    <div style="text-align:right;">
      <div style="font-weight:800;color:var(--primary);">{{ formatRupiah($m['override']) }}</div>
      <div class="sub">override {{ $fmt($m['override_rate']) }}%</div>
    </div>
  </div>
  @empty
  <div class="dx-empty">
    Belum ada anggota di timmu.<br>
    @if(!empty($links['invite'])) Bagikan <strong>Link Undangan Tim</strong> di bawah ke orang yang ingin kamu ajak. @endif
  </div>
  @endforelse
</div>

@endif

{{-- LINK: belanja, produk, undangan tim --}}
@include('partials.partner.link-cards', ['links' => $links, 'products' => $products])

{{-- RIWAYAT KOMISI --}}
@include('partials.partner.history', ['history' => $data['history'], 'closing' => $closing])

{{-- MENU CEPAT --}}
<div class="quick-actions" id="tour-actions" style="grid-template-columns: repeat(4, 1fr);">
  <a href="{{ route('affiliate.report') }}" class="quick-action">
    <div class="icon-wrap blue"><i class="ri-file-chart-line"></i></div>
    <div class="label">Laporan</div>
  </a>
  <a href="{{ route('shop.catalog') }}" class="quick-action">
    <div class="icon-wrap" style="background:#dcfce7;color:#16a34a;"><i class="ri-store-2-line"></i></div>
    <div class="label">Belanja</div>
  </a>
  <a href="{{ route('orders.index') }}" class="quick-action">
    <div class="icon-wrap" style="background:#fef3c7;color:#f59e0b;"><i class="ri-shopping-bag-line"></i></div>
    <div class="label">Pesanan</div>
  </a>
  <a href="{{ route('distributor.sample-request') }}" class="quick-action">
    <div class="icon-wrap pink"><i class="ri-flask-line"></i></div>
    <div class="label">Minta Sampel</div>
  </a>
</div>

{{-- PESANAN TERBARU --}}
<div class="dx-card">
  <div class="dx-title">📦 Pesanan Terbaru Lewat Kodemu</div>
  @forelse(array_slice($data['orders'], 0, 5) as $order)
  <div class="dx-row">
    <div>
      <div style="font-weight:700;">#{{ $order['number'] }}</div>
      <div class="sub">{{ $order['date'] }} · {{ $order['own'] ? 'Belanja sendiri' : 'Pembeli: ' . \Illuminate\Support\Str::before($order['buyer'] ?? 'Pelanggan', ' ') }}</div>
    </div>
    <div style="text-align:right;">
      <div style="font-weight:700;">{{ formatRupiah($order['total']) }}</div>
      <span class="dx-badge {{ $order['payment_status'] === 'paid' ? 'paid' : ($order['payment_status'] === 'failed' ? 'failed' : 'pending') }}">
        {{ $order['payment_status'] === 'paid' ? 'Lunas' : ($order['payment_status'] === 'failed' ? 'Gagal' : 'Belum bayar') }}
      </span>
    </div>
  </div>
  @empty
  <div class="dx-empty">Belum ada pesanan lewat link belanjamu.</div>
  @endforelse
</div>

{{-- CARA KERJA --}}
<div class="dx-card">
  <details class="dx-how">
    <summary>❓ Cara kerja komisi distributor, singkatnya</summary>
    <ul>
      <li>Kamu mendapat <strong>{{ $fmt($data['direct_rate']) }}%</strong> dari penjualan lewat link belanjamu dan dari belanjamu sendiri, tanpa batas minimum.</li>
      <li>Dari tiap anggota timmu, kamu juga mendapat <strong>override</strong>: persen dari penjualan mereka, makin besar penjualan mereka makin kecil persen overridenya.</li>
      <li><strong>Link Belanja</strong> untuk pelanggan. <strong>Link Undangan Tim</strong> untuk calon anggota. Dua link ini berbeda, jangan tertukar.</li>
      <li>Anggota hanya bergabung lewat Link Undangan Tim. Tidak ada pendaftaran manual oleh distributor.</li>
      <li>Tiap tanggal 26 sistem menghitung komisi periode sebelumnya. Setelah disetujui admin, ditransfer ke rekeningmu.</li>
    </ul>
  </details>
</div>

@if(session('success'))<script>addEventListener('DOMContentLoaded', () => showToast({!! json_encode(session('success')) !!}, 'success'))</script>@endif
@if(session('error'))<script>addEventListener('DOMContentLoaded', () => showToast({!! json_encode(session('error')) !!}, 'error'))</script>@endif
@if(session('info'))<script>addEventListener('DOMContentLoaded', () => showToast({!! json_encode(session('info')) !!}, ''))</script>@endif
@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('dist-dash-v2', [
  { popover: { title: 'Selamat datang di dashboard Distributor', description: 'Kami tunjukkan bagian-bagian pentingnya. Anda bisa menutup tur kapan saja.' } },
  { element: '#tour-komisi', popover: { title: 'Komisi yang akan Anda terima', description: 'Terdiri dari komisi penjualan Anda sendiri dan override dari penjualan tim. Angka ini perkiraan sampai tutup buku tiap tanggal 26.', side: 'bottom' } },
  { element: '#tour-tim', popover: { title: 'Tim Anda', description: 'Daftar anggota, level tiap anggota, penjualannya, dan override yang Anda dapat dari mereka.', side: 'top' } },
  { element: '#tour-link', popover: { title: 'Link Belanja', description: 'Bagikan ke pelanggan. Bisa untuk semua produk atau satu produk saja, langsung lewat WhatsApp.', side: 'top' } },
  { element: '#tour-invite', popover: { title: 'Link Undangan Tim', description: 'Ini untuk mengajak orang menjadi affiliate di bawah Anda. Berbeda dari link belanja. Anggota baru hanya bisa masuk lewat link ini.', side: 'top' } },
  { element: '#tour-riwayat', popover: { title: 'Riwayat komisi', description: 'Hasil tutup buku tiap periode beserta statusnya.', side: 'top' } },
  { element: '#tour-actions', popover: { title: 'Menu cepat', description: 'Laporan, belanja, pesanan, dan permintaan sampel.', side: 'top' } },
  { popover: { title: 'Siap mulai', description: 'Butuh bantuan lagi? Buka menu Panduan di bagian atas, atau tanya Raybot.' } }
]);
</script>
@endpush
