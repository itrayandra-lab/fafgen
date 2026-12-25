@extends('layouts.dashboard')
@section('no_header_shop', '1')
@section('title', 'Dashboard Affiliate')

@push('styles')
@include('partials.partner.styles')
@endpush

@section('content')
@php
  $rates = \App\Services\AffiliateRates::class;
  $fmt = fn ($v) => $rates::format((float) $v);
  $level = $data['level'];
  $sales = $data['sales'];
  $next = $data['next'];
  $closing = $data['closing_date']->locale('id')->translatedFormat('j F Y');
@endphp

@if(\App\Services\Fafra\Plan::enabled())
@include('fafra.affiliate-home')
@else
{{-- KARTU PENGGUNA --}}
<div class="user-card">
  <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
  <div class="info">
    <div class="name">{{ auth()->user()->name }}</div>
    <div class="email">{{ auth()->user()->email }}</div>
    <div class="badge affiliate" @if(\App\Services\Fafra\Plan::enabled()) style="display:none" @endif>Level {{ $level['name'] }} · komisi {{ $fmt($level['rate']) }}%@if($level['locked']) 🔒 @endif</div>
  </div>
</div>

{{-- STATUS VERIFIKASI --}}
@if($affiliate->is_verified)
<div style="display:flex;align-items:center;gap:10px;background:#f8f1de;border:1px solid #a7f3d0;border-radius:12px;padding:10px 14px;margin-bottom:14px;color:#065f46;font-size:13px;">
  <span style="font-size:18px;flex:none;">✅</span>
  <span><strong>Akun terverifikasi.</strong> Komisimu bisa dicairkan ke rekening yang kamu daftarkan.</span>
</div>
@elseif($affiliate->needs_verification)
  @if($affiliate->is_rejected)
  <div style="background:#f8f1de;border:1.5px solid rgba(239,68,68,0.3);border-radius:14px;padding:14px 16px;margin-bottom:14px;display:flex;align-items:flex-start;gap:12px;">
    <span style="font-size:22px;flex:none;">❌</span>
    <div style="flex:1">
      <div style="font-size:14px;font-weight:700;color:#991b1b;margin-bottom:4px;">Verifikasi belum diterima</div>
      <div style="font-size:13px;color:#991b1b;margin-bottom:8px;line-height:1.5;">{{ $affiliate->rejection_reason ?? 'Data verifikasi perlu diperbaiki. Silakan lengkapi lalu kirim ulang.' }}</div>
      <a href="{{ route('affiliate.verification') }}" style="display:inline-block;background:#ef4444;color:#fff;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">Perbaiki dan kirim ulang →</a>
    </div>
  </div>
  @else
  <div id="tour-verify" style="background:#fff7ed;border:1.5px solid rgba(249,115,22,0.3);border-radius:14px;padding:14px 16px;margin-bottom:14px;display:flex;align-items:flex-start;gap:12px;">
    <span style="font-size:22px;flex:none;">⚠️</span>
    <div style="flex:1">
      <div style="font-size:14px;font-weight:700;color:#9a3412;margin-bottom:4px;">Langkah penting: verifikasi akunmu</div>
      <div style="font-size:13px;color:#9a3412;margin-bottom:8px;line-height:1.5;">Isi data KTP dan rekening bank supaya komisimu bisa ditransfer. Cukup sekali, kira-kira 5 menit.</div>
      <a href="{{ route('affiliate.verification') }}" style="display:inline-block;background:#f97316;color:#fff;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">Verifikasi sekarang →</a>
    </div>
  </div>
  @endif
@elseif($affiliate->is_awaiting_review)
<div style="background:#f8f1de;border:1.5px solid rgba(165,124,54,0.3);border-radius:14px;padding:14px 16px;margin-bottom:14px;display:flex;align-items:flex-start;gap:12px;">
  <span style="font-size:22px;flex:none;">⏳</span>
  <div style="flex:1">
    <div style="font-size:14px;font-weight:700;color:#1d4ed8;margin-bottom:4px;">Sedang diperiksa admin</div>
    <div style="font-size:13px;color:#1d4ed8;line-height:1.5;">Datamu sudah terkirim. Admin akan memeriksanya dalam 1–3 hari kerja. Kamu tetap bisa membagikan link dan melihat penjualanmu.</div>
  </div>
</div>
@endif

{{-- KOMISI PERIODE INI: angka yang akan dibayar --}}
<div class="dx-hero" id="tour-komisi">
  <div class="label">Estimasi komisi yang akan kamu terima · periode {{ $data['period']->label() }}</div>
  <div class="amount">{{ formatRupiah($data['commission']) }}</div>
  <div class="formula">
    = {{ $fmt($level['rate']) }}% × total penjualan {{ formatRupiah($sales['total']) }}<br>
    (level {{ $level['name'] }}{{ $level['locked'] ? ', dikunci admin' : '' }})
  </div>

  <div class="dx-split">
    <div>
      <small>Penjualan lewat link-mu</small>
      <b>{{ formatRupiah($sales['link']) }}</b>
      <em>komisi {{ formatRupiah($data['commission_from_link']) }}</em>
    </div>
    <div>
      <small>Belanjamu sendiri (cashback)</small>
      <b>{{ formatRupiah($sales['own']) }}</b>
      <em>komisi {{ formatRupiah($data['commission_from_own']) }}</em>
    </div>
  </div>

  <div class="dx-note">
    Ini perkiraan. Angka finalnya dihitung saat tutup buku pada <strong>{{ $closing }}</strong>, lalu disetujui admin dan ditransfer.
    Pesanan yang dibatalkan atau dikembalikan akan mengurangi angka ini.
  </div>
</div>

{{-- LEVEL: seberapa dekat naik --}}
<div class="dx-card" id="tour-level">
  <div class="dx-title">🏅 Level dan Target Penjualan</div>
  <p class="dx-hint">
    Level ditentukan oleh <strong>total penjualan</strong> periode ini (penjualan lewat link + belanjamu sendiri), bukan oleh besar komisi.
    Makin besar total penjualan, makin besar persen komisinya.
  </p>

  <div class="dx-tiers">
    @foreach($data['tiers'] as $tier)
    <div class="dx-tier {{ $tier['reached'] ? 'reached' : '' }} {{ $tier['current'] ? 'current' : '' }}">
      <div class="n">{{ $tier['name'] }}</div>
      <div class="r">{{ $fmt($tier['rate']) }}%</div>
      <div class="m">{{ $tier['min_sales'] > 0 ? 'mulai Rp ' . $fmt($tier['min_sales']) : 'penjualan berapa pun' }}</div>
      @if($tier['current'])<span class="you">Levelmu</span>@endif
    </div>
    @endforeach
  </div>

  @if($level['locked'])
    <div class="dx-callout info">
      🔒 Levelmu <strong>dikunci oleh admin</strong> di {{ $level['name'] }} ({{ $fmt($level['rate']) }}%), jadi komisimu memakai persen ini berapa pun penjualanmu.
      @if($level['note'])<br>Catatan admin: {{ $level['note'] }}@endif
    </div>
  @elseif($next)
    <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-soft);margin-bottom:5px;">
      <span>Penjualan {{ formatRupiah($sales['total']) }}</span>
      <span>Target {{ $next['name'] }}: {{ formatRupiah($next['min_sales']) }}</span>
    </div>
    <div class="dx-bar"><i style="width:{{ $next['progress'] }}%"></i></div>
    <div class="dx-callout good">
      Tinggal <strong>{{ formatRupiah($next['remaining']) }}</strong> lagi untuk naik ke <strong>{{ $next['name'] }}</strong> ({{ $fmt($next['rate']) }}%).<br>
      Contoh: kalau total penjualanmu mencapai {{ formatRupiah($next['min_sales']) }}, komisi periode ini menjadi
      <strong>{{ formatRupiah($next['commission_at_limit']) }}</strong>
      (di level sekarang hanya {{ formatRupiah($next['commission_at_limit_now']) }}).
      Persen yang lebih tinggi berlaku untuk <strong>seluruh</strong> penjualan periode ini, bukan hanya sisanya.
    </div>
  @else
    <div class="dx-callout good">🎉 Kamu sudah di level tertinggi. Pertahankan penjualanmu supaya tetap di level ini di periode berikutnya.</div>
  @endif

  <div class="dx-note" style="opacity:1;color:var(--text-soft);">
    Periode penjualan: tanggal 26 sampai 25. Setiap periode baru, level dihitung ulang dari penjualanmu di periode itu.
  </div>
</div>

{{-- LINK UNTUK DIBAGIKAN --}}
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
  <a href="{{ route('affiliate.sample-request') }}" class="quick-action">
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
  <div class="dx-empty">Belum ada pesanan. Bagikan link belanja di atas, pesanan akan muncul di sini.</div>
  @endforelse
</div>

{{-- CARA KERJA --}}
<div class="dx-card">
  <details class="dx-how">
    <summary>❓ Cara kerja komisi, singkatnya</summary>
    <ul>
      <li>Setiap pesanan yang lunas lewat link-mu (dan belanjamu sendiri) masuk ke <strong>total penjualan</strong> periode itu.</li>
      <li>{{ $rates::summary() }}</li>
      <li>Tiap tanggal 26 sistem menghitung komisimu. Setelah disetujui admin, komisi ditransfer ke rekening yang sudah kamu verifikasi.</li>
      <li>Belanja sendiri juga mendapat komisi (cashback) dengan persen yang sama.</li>
      <li>Kalau pesanan dibatalkan atau dikembalikan, komisinya ikut dikurangi.</li>
      <li>Hanya admin yang bisa menaikkanmu menjadi Distributor, misalnya bila kamu punya komunitas untuk diajak menjadi affiliate.</li>
    </ul>
  </details>
</div>
@endif

@if(session('success'))<script>addEventListener('DOMContentLoaded', () => showToast({!! json_encode(session('success')) !!}, 'success'))</script>@endif
@if(session('error'))<script>addEventListener('DOMContentLoaded', () => showToast({!! json_encode(session('error')) !!}, 'error'))</script>@endif
@if(session('info'))<script>addEventListener('DOMContentLoaded', () => showToast({!! json_encode(session('info')) !!}, ''))</script>@endif
@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('aff-dash-v2', [
  { popover: { title: 'Selamat datang di dashboard Affiliate', description: 'Kami tunjukkan beberapa hal penting dalam 1 menit. Anda bisa menutup tur kapan saja.' } },
  { element: '#tour-verify', popover: { title: 'Langkah pertama: verifikasi', description: 'Isi data KTP dan rekening supaya komisi Anda bisa ditransfer. Cukup sekali.', side: 'bottom' } },
  { element: '#tour-komisi', popover: { title: 'Komisi yang akan Anda terima', description: 'Inilah angka yang akan dibayar: persen komisi dikali total penjualan periode ini. Dipisah antara penjualan lewat link Anda dan belanja Anda sendiri.', side: 'bottom' } },
  { element: '#tour-level', popover: { title: 'Level dan target', description: 'Level naik otomatis kalau total penjualan periode ini mencapai batasnya. Di sini terlihat berapa lagi yang dibutuhkan.', side: 'top' } },
  { element: '#tour-link', popover: { title: 'Link untuk dibagikan', description: 'Salin atau kirim langsung lewat WhatsApp. Bisa juga membuat link untuk satu produk saja.', side: 'top' } },
  { element: '#tour-riwayat', popover: { title: 'Riwayat komisi', description: 'Setelah tutup buku tiap tanggal 26, komisi per periode dan statusnya (menunggu, disetujui, sudah ditransfer) tampil di sini.', side: 'top' } },
  { element: '.mm-side', popover: { title: 'Menu kerjamu', description: 'Semua halaman mitra ada di sini, berurutan sesuai alur kerja.' } },
  { popover: { title: 'Siap mulai', description: 'Butuh bantuan lagi? Buka menu Panduan di bagian atas, atau tanya Raybot.' } }
]);
</script>
@endpush
