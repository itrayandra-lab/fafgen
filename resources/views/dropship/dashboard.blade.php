@extends('layouts.dashboard')
@section('title', 'Dashboard Dropshipper')
@section('content')

{{-- USER CARD --}}
<div class="user-card">
  <div class="avatar">{{ strtoupper(substr($dropshipper->store_name ?: auth()->user()->name, 0, 1)) }}</div>
  <div class="info">
    <div class="name">{{ $dropshipper->store_name ?: auth()->user()->name }}</div>
    <div class="email">{{ auth()->user()->email }}</div>
    <div class="badge dropship">
      Dropshipper — Diskon {{ $dropshipper->discount_percent }}%
    </div>
  </div>
</div>

{{-- STATUS BANNER --}}
@if($dropshipper->isPending)
<div style="background:linear-gradient(135deg,#fff7ed,#ffedd5);border:1.5px solid rgba(249,115,22,0.3);border-radius:14px;padding:14px 16px;margin-bottom:16px;display:flex;align-items:flex-start;gap:12px;">
  <span style="font-size:22px;flex:none;">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
  </span>
  <div style="flex:1">
    <div style="font-size:14px;font-weight:700;color:#9a3412;margin-bottom:4px;">Menunggu Approval Admin</div>
    <div style="font-size:13px;color:#9a3412;line-height:1.5;">Akun dropshippermu sedang dalam proses review. Tim FAFGEN akan mengaktifkan dalam 1×24 jam kerja.</div>
  </div>
</div>
@elseif($dropshipper->isActive)
<div style="background:linear-gradient(135deg,#f8f1de,#dcfce7);border:1.5px solid rgba(165,124,54,0.3);border-radius:14px;padding:14px 16px;margin-bottom:16px;display:flex;align-items:flex-start;gap:12px;">
  <span style="font-size:22px;flex:none;">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
  </span>
  <div style="flex:1">
    <div style="font-size:14px;font-weight:700;color:#166534;margin-bottom:4px;">Akun Aktif</div>
    <div style="font-size:13px;color:#166534;line-height:1.5;">Akun dropshippermu sudah aktif! Mulai promosikan produk dan pesan via sistem.</div>
  </div>
</div>
@endif

{{-- DISKON BANNER --}}
<div id="tour-tier" class="commission-banner" style="background: linear-gradient(135deg, #a57c36, #d9b56b);">
  <div class="label">Potongan Harga Dropshipper</div>
  <div class="amount">{{ $dropshipper->discount_percent }}% <small>Diskon</small></div>
  <div style="margin-top:-2px;font-size:11px;opacity:0.55;">*Harga khusus untuk semua produk FAFGEN</div>
  <div class="sub">
    Diskon otomatis berlaku di setiap checkout
  </div>
</div>

{{-- PLATFORM BADGES --}}
@if($dropshipper->platformsArray && count($dropshipper->platformsArray) > 0)
<div style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);border-radius:14px;padding:14px 18px;margin-bottom:16px;">
  <div style="font-size:12px;font-weight:700;color:#374151;margin-bottom:10px;">Platform Jualan</div>
  <div style="display:flex;flex-wrap:wrap;gap:8px;">
    @foreach($dropshipper->platformsArray as $platform)
      @php
        $platformLabels = [
          'tiktok' => 'TikTok Shop',
          'shopee' => 'Shopee',
          'instagram' => 'Instagram',
          'facebook' => 'Facebook',
          'lazada' => 'Lazada',
          'tokopedia' => 'Tokopedia',
          'whatsapp' => 'WhatsApp',
          'lainnya' => 'Lainnya',
        ];
        $platformIcons = [
          'tiktok' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>',
          'shopee' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="#EE4D2D"><path d="M9.09 2.98a.54.54 0 0 0-.19.07.6.6 0 0 0-.19.23.52.52 0 0 0 .04.34l2.24 4.98-2.4 5.38a.53.53 0 0 0 .18.64.51.51 0 0 0 .67.03l4.24-3.13 3.66 3.24a.52.52 0 0 0 .35.14.5.5 0 0 0 .32-.11.52.52 0 0 0 .15-.36.5.5 0 0 0-.04-.2.52.52 0 0 0-.13-.17L15.2 11.3l3.18-2.5a.53.53 0 0 0 .2-.28.55.55 0 0 0-.09-.33.51.51 0 0 0-.23-.19.52.52 0 0 0-.34.02l-5.36 2.8-2.13-4.74a.54.54 0 0 0-.34-.32z"/></svg>',
          'instagram' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="#E4405F"><rect x="2" y="2" width="20" height="20" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="18" cy="6" r="1.5"/></svg>',
          'facebook' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
          'whatsapp' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
          'lainnya' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>',
        ];
      @endphp
      <span style="display:inline-flex;align-items:center;gap:6px;background:#fff;border:1px solid #e5e7eb;border-radius:20px;padding:6px 12px;font-size:12px;font-weight:600;color:#374151;">
        {!! $platformIcons[$platform] ?? '' !!}
        {{ $platformLabels[$platform] ?? $platform }}
      </span>
    @endforeach
  </div>
</div>
@endif

{{-- STAT CARDS --}}
<div class="stats-grid">
  <div class="stat-card blue">
    <div class="icon">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
    </div>
    <div class="value">{{ number_format($stats['total_orders']) }}</div>
    <div class="label">Total Pesanan</div>
  </div>

  <div class="stat-card amber">
    <div class="icon">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
    </div>
    <div class="value">{{ number_format($stats['pending_orders']) }}</div>
    <div class="label">Menunggu Bayar</div>
  </div>

  <div class="stat-card green">
    <div class="icon">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
    <div class="value">{{ formatRupiah($stats['total_penjualan']) }}</div>
    <div class="label">Total Penjualan</div>
  </div>

  <div class="stat-card pink">
    <div class="icon">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
    </div>
    <div class="value">{{ number_format($stats['active_orders']) }}</div>
    <div class="label">Pesanan Aktif</div>
  </div>
</div>

{{-- CARA KERJA --}}
<details class="referral-card" id="tour-howto" style="margin-top:0;">
  <summary class="title" style="cursor:pointer;list-style:none;">Cara Kerja Dropship <span style="font-weight:400;opacity:.6;font-size:12px;">(ketuk untuk membuka)</span></summary>
  <div style="display:flex;flex-direction:column;gap:10px;margin-top:12px;">
    <div style="display:flex;align-items:flex-start;gap:10px;">
      <div style="width:28px;height:28px;background:#a57c36;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;">1</div>
      <div style="flex:1;font-size:13px;color:#374151;line-height:1.5;">Customer order di Toko Online kamu (TikTok, Shopee, dll) dengan harga normal</div>
    </div>
    <div style="display:flex;align-items:flex-start;gap:10px;">
      <div style="width:28px;height:28px;background:#a57c36;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;">2</div>
      <div style="flex:1;font-size:13px;color:#374151;line-height:1.5;">Customer transfer ke rekening kamu. Upload bukti transfer ke sistem kami.</div>
    </div>
    <div style="display:flex;align-items:flex-start;gap:10px;">
      <div style="width:28px;height:28px;background:#a57c36;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;">3</div>
      <div style="flex:1;font-size:13px;color:#374151;line-height:1.5;">Kamu bayar selisih harga ke FAFGEN sesuai harga dropshipper (harga setelah diskon {{ $dropshipper->discount_percent }}%).</div>
    </div>
    <div style="display:flex;align-items:flex-start;gap:10px;">
      <div style="width:28px;height:28px;background:#a57c36;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;">4</div>
      <div style="flex:1;font-size:13px;color:#374151;line-height:1.5;">FAFGEN kirim langsung ke alamat customer kamu tanpa label.</div>
    </div>
  </div>
</details>

{{-- QUICK ACTIONS --}}
<div class="quick-actions" id="tour-actions">
  <a href="{{ route('dropship.checkout.index') }}" class="quick-action">
    <div class="icon-wrap blue">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
    </div>
    <div class="label">Checkout Baru</div>
  </a>

  <a href="{{ route('dropship.orders.index') }}" class="quick-action">
    <div class="icon-wrap amber">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
    </div>
    <div class="label">Pesanan Saya</div>
  </a>

  <a href="{{ route('dropship.catalog') }}" class="quick-action">
    <div class="icon-wrap" style="background:#f3e8ff;color:#8a6620;">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    </div>
    <div class="label">Katalog</div>
  </a>

  <a href="{{ route('dropship.profile') }}" class="quick-action">
    <div class="icon-wrap" style="background:#f1f5f9;color:#64748b;">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </div>
    <div class="label">Profile</div>
  </a>
</div>

{{-- RECENT ORDERS --}}
<div class="section">
  <div class="section-header">
    <div class="section-title">📦 Pesanan Terakhir</div>
    <a href="{{ route('dropship.orders.index') }}" class="section-more">Lihat Semua →</a>
  </div>

  @if($recentOrders && $recentOrders->count() > 0)
    @foreach($recentOrders as $order)
    <a href="{{ route('dropship.orders.show', $order->order_number) }}" class="order-item" style="text-decoration:none;color:inherit;">
      <div class="order-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      </div>
      <div class="info">
        <div class="order-num">#{{ $order->order_number }}</div>
        <div class="order-date">{{ $order->created_at->format('d M Y') }}</div>
      </div>
      <div style="text-align:right;">
        <div class="amount">{{ formatRupiah($order->total) }}</div>
        <span class="status {{ $order->status }}">
          @if($order->status === 'delivered') Selesai
          @elseif($order->status === 'shipped') Dikirim
          @elseif($order->status === 'processing') Diproses
          @elseif($order->status === 'cancelled') Dibatalkan
          @elseif($order->status === 'pending_payment') Menunggu
          @else Pending
          @endif
        </span>
      </div>
    </a>
    @endforeach
  @else
    <div class="empty-state">
      <div class="icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      </div>
      <div class="title">Belum ada pesanan</div>
      <div class="desc">Pesanan akan muncul setelah kamu checkout dan customer bayar.</div>
    </div>
  @endif
</div>

{{-- SESSION FLASH --}}
@if(session('success'))
<script>addEventListener('DOMContentLoaded', () => showToast("{{ addslashes(session('success')) }}", 'success'))</script>
@endif
@if(session('error'))
<script>addEventListener('DOMContentLoaded', () => showToast("{{ addslashes(session('error')) }}", 'error'))</script>
@endif
@if(session('info'))
<script>addEventListener('DOMContentLoaded', () => showToast("{{ addslashes(session('info')) }}", ''))</script>
@endif

@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('drop-dash', [
  { popover: { title: 'Selamat datang, Dropshipper', description: 'Kami tunjukkan bagian-bagian utama dashboard Anda.' } },
  { element: '#tour-tier', popover: { title: 'Harga khusus', description: 'Potongan harga dropshipper berlaku otomatis untuk produk yang Anda pesan.', side: 'bottom' } },
  { element: '#tour-actions', popover: { title: 'Menu cepat', description: 'Buka Katalog untuk memilih produk, Checkout Baru untuk membuat pesanan, dan Pesanan Saya untuk memantaunya.', side: 'top' } },
  { element: '#tour-howto', popover: { title: 'Cara kerja dropship', description: 'Ketuk bagian ini untuk membaca alurnya langkah demi langkah.', side: 'top' } },
  { popover: { title: 'Siap mulai', description: 'Mulai dari Katalog. Butuh bantuan? Buka menu Panduan atau tanya Raybot.' } }
]);
</script>
@endpush
