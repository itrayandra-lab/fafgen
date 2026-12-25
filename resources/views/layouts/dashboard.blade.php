<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — FAFGEN</title>
<link rel="icon" type="image/svg" href="/admin-assets/images/favicon.svg"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="apple-touch-icon" href="/img/fafgen/icon-180.png"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
:root {
  --primary: #a57c36;
  --primary-dark: #765717;
  --primary-light: #f8f1de;
  --accent: #a57c36;
  --accent-light: #f8f1de;
  --bg: #f8fafc;
  --surface: #ffffff;
  --text: #0f172a;
  --text-soft: #64748b;
  --border: #e2e8f0;
  --shadow: 0 1px 3px rgba(0,0,0,0.06);
  --shadow-lg: 0 4px 20px rgba(0,0,0,0.08);
  --radius: 16px;
  --radius-sm: 10px;
  --nav-h: 60px;
}
html, body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); height: 100%; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
a { text-decoration: none; color: inherit; }
h1,h2,h3,h4,h5 { font-family: 'Space Grotesk', sans-serif; letter-spacing: -0.02em; }

/* TOP NAVBAR */
.topnav {
  position: fixed;
  top: 0; left: 0; right: 0;
  height: var(--nav-h);
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 16px;
  z-index: 1000;
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
}
.topnav-brand {
  display: flex;
  align-items: center;
  gap: 10px;
}
.topnav-brand .logo-icon {
  width: 36px; height: 36px;
  background: linear-gradient(135deg, var(--primary), #d9b56b);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  color: #fff;
  box-shadow: 0 2px 8px rgba(165,124,54,0.3);
}
.topnav-brand .logo-text {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 800;
  font-size: 18px;
  letter-spacing: -0.03em;
  color: var(--text);
}
.topnav-brand .logo-text span { color: var(--primary); }

/* NAV LINKS */
.topnav-links {
  display: flex;
  align-items: center;
  gap: 4px;
}
.topnav-link {
  padding: 6px 12px;
  font-size: 12px;
  font-weight: 500;
  color: var(--text-soft);
  border-radius: 8px;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 6px;
}
.topnav-link:hover {
  background: var(--bg);
  color: var(--text);
}
.topnav-link.active {
  background: var(--primary-light);
  color: var(--primary);
}

/* DROPDOWN */
.topnav-dropdown {
  position: relative;
}
.topnav-dropdown-menu {
  position: absolute;
  top: 100%;
  right: 0;
  margin-top: 8px;
  background: var(--surface);
  border-radius: 12px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.15);
  min-width: 180px;
  padding: 8px;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  transition: all 0.2s;
  z-index: 1001;
}
.topnav-dropdown:hover .topnav-dropdown-menu,
.topnav-dropdown-menu:hover {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
.topnav-dropdown-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  font-size: 13px;
  color: var(--text);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.15s;
}
.topnav-dropdown-item:hover {
  background: var(--bg);
}
.topnav-dropdown-item.danger {
  color: var(--accent);
}
.topnav-dropdown-item.danger:hover {
  background: var(--accent-light);
}
.topnav-dropdown-divider {
  height: 1px;
  background: var(--border);
  margin: 6px 0;
}

.topnav-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}
.topnav-btn {
  width: 40px; height: 40px;
  border: none;
  background: var(--bg);
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.2s;
  color: var(--text-soft);
}
.topnav-btn:hover { background: var(--border); }
.topnav-btn.active { background: var(--primary-light); color: var(--primary); }
.topnav-profile {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--primary), #a57c36);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  border: 2px solid var(--surface);
  box-shadow: var(--shadow);
  position: relative;
}
.topnav-profile:hover .topnav-dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

/* PAGE CONTENT */
.page-content {
  padding-top: calc(var(--nav-h) + 16px);
  padding-bottom: 40px;
  padding-left: 16px;
  padding-right: 16px;
  max-width: 600px;
  margin: 0 auto;
}

/* USER CARD */
.user-card {
  background: var(--surface);
  border-radius: var(--radius);
  padding: 20px;
  margin-bottom: 16px;
  box-shadow: var(--shadow);
  display: flex;
  align-items: center;
  gap: 14px;
}
.user-card .avatar {
  width: 56px; height: 56px;
  border-radius: 16px;
  background: linear-gradient(135deg, var(--primary), #a57c36);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 800;
  font-size: 22px;
  flex-shrink: 0;
}
.user-card .info { flex: 1; min-width: 0; }
.user-card .name {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 700;
  font-size: 17px;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.user-card .email {
  font-size: 12px;
  color: var(--text-soft);
  margin-top: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.user-card .badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  margin-top: 6px;
  white-space: nowrap;
}
.user-card .badge.distributor {
  background: linear-gradient(135deg, #a57c36, #cfa95e);
  color: #fff;
}
.user-card .badge.affiliate {
  background: linear-gradient(135deg, var(--primary), #d9b56b);
  color: #fff;
}

/* STAT CARDS */
.stats-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 16px;
}
.stat-card {
  background: var(--surface);
  border-radius: var(--radius);
  padding: 16px;
  box-shadow: var(--shadow);
  position: relative;
  overflow: hidden;
}
.stat-card::before {
  content: '';
  position: absolute;
  top: 0; right: 0;
  width: 80px; height: 80px;
  border-radius: 50%;
  opacity: 0.06;
  transform: translate(20px, -20px);
}
.stat-card.green::before { background: var(--primary); }
.stat-card.pink::before { background: var(--accent); }
.stat-card.blue::before { background: #a57c36; }
.stat-card.amber::before { background: #f59e0b; }
.stat-card .icon {
  width: 40px; height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  margin-bottom: 12px;
}
.stat-card.green .icon { background: var(--primary-light); color: var(--primary); }
.stat-card.pink .icon { background: var(--accent-light); color: var(--accent); }
.stat-card.blue .icon { background: #f8f1de; color: #a57c36; }
.stat-card.amber .icon { background: #fffbeb; color: #f59e0b; }
.stat-card .value {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 800;
  font-size: 22px;
  color: var(--text);
  letter-spacing: -0.03em;
  line-height: 1;
}
.stat-card .label {
  font-size: 12px;
  color: var(--text-soft);
  margin-top: 6px;
  font-weight: 500;
}

/* COMMISSION BANNER */
.commission-banner {
  background: linear-gradient(135deg, #0f172a, #1e293b);
  border-radius: var(--radius);
  padding: 20px;
  margin-bottom: 16px;
  color: #fff;
  position: relative;
  overflow: hidden;
}
.commission-banner::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(200px 200px at 90% -20%, rgba(165,124,54,0.3), transparent);
  pointer-events: none;
}
.commission-banner > * { position: relative; z-index: 1; }
.commission-banner .label {
  font-size: 12px;
  font-weight: 600;
  opacity: 0.8;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  margin-bottom: 6px;
}
.commission-banner .amount {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 800;
  font-size: 32px;
  letter-spacing: -0.04em;
  line-height: 1;
  margin-bottom: 8px;
}
.commission-banner .amount small { font-size: 0.45em; opacity: 0.8; font-weight: 600; }
.commission-banner .sub {
  font-size: 12px;
  opacity: 0.7;
  margin-bottom: 14px;
}
.progress-wrap { margin-top: 8px; }
.progress-bar-bg {
  height: 6px;
  background: rgba(255,255,255,0.15);
  border-radius: 10px;
  overflow: hidden;
}
.progress-bar-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--primary), #d9b56b);
  border-radius: 10px;
  transition: width 0.6s ease;
}
.progress-label {
  display: flex;
  justify-content: space-between;
  font-size: 11px;
  margin-top: 6px;
  opacity: 0.7;
}

/* QUICK ACTIONS */
.quick-actions {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  margin-bottom: 16px;
}
.quick-action {
  background: var(--surface);
  border-radius: var(--radius);
  padding: 14px 8px;
  text-align: center;
  box-shadow: var(--shadow);
  cursor: pointer;
  transition: all 0.2s;
  border: none;
  width: 100%;
}
.quick-action:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
.quick-action:active { transform: translateY(0); }
.quick-action .icon-wrap {
  width: 44px; height: 44px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin: 0 auto 8px;
}
.quick-action .icon-wrap.green { background: var(--primary-light); }
.quick-action .icon-wrap.pink { background: var(--accent-light); }
.quick-action .icon-wrap.blue { background: #f8f1de; }
.quick-action .icon-wrap.amber { background: #fffbeb; }
.quick-action .label {
  font-size: 11px;
  font-weight: 600;
  color: var(--text-soft);
  line-height: 1.3;
}

/* REFERRAL CARD */
.referral-card {
  background: var(--surface);
  border-radius: var(--radius);
  padding: 18px;
  margin-bottom: 16px;
  box-shadow: var(--shadow);
}
.referral-card .title {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 700;
  font-size: 14px;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.referral-link {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--bg);
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 10px 12px;
  margin-bottom: 12px;
}
.referral-link input {
  flex: 1;
  border: none;
  background: transparent;
  font-family: monospace;
  font-size: 12px;
  color: var(--text);
  outline: none;
}
.referral-link .copy-btn {
  padding: 6px 14px;
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: transform 0.2s;
  white-space: nowrap;
}
.referral-link .copy-btn:hover { transform: scale(1.05); }
.referral-note {
  font-size: 11px;
  color: var(--text-soft);
  line-height: 1.5;
}

/* SECTIONS */
.section { margin-bottom: 20px; }
.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}
.section-title {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 700;
  font-size: 15px;
  color: var(--text);
  display: flex;
  align-items: center;
  gap: 8px;
}
.section-more {
  font-size: 12px;
  color: var(--primary);
  font-weight: 600;
  cursor: pointer;
}

/* ORDER LIST */
.order-item {
  background: var(--surface);
  border-radius: var(--radius-sm);
  padding: 14px;
  margin-bottom: 10px;
  box-shadow: var(--shadow);
  display: flex;
  align-items: center;
  gap: 12px;
}
.order-item .order-icon {
  width: 40px; height: 40px;
  border-radius: 10px;
  background: var(--primary-light);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}
.order-item .info { flex: 1; min-width: 0; }
.order-item .order-num {
  font-family: monospace;
  font-size: 13px;
  font-weight: 600;
  color: var(--text);
}
.order-item .order-date {
  font-size: 11px;
  color: var(--text-soft);
  margin-top: 2px;
}
.order-item .amount {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 700;
  font-size: 14px;
  color: var(--text);
  text-align: right;
}
.order-item .status {
  font-size: 10px;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 20px;
  margin-top: 3px;
}
.status.paid { background: var(--primary-light); color: var(--primary); }
.status.pending { background: #fffbeb; color: #f59e0b; }
.status.failed { background: var(--accent-light); color: var(--accent); }

/* BOTTOM NAV */
.bottom-nav {
  position: fixed;
  bottom: 0; left: 0; right: 0;
  height: 64px;
  background: var(--surface);
  border-top: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-around;
  z-index: 1000;
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  padding-bottom: env(safe-area-inset-bottom, 0);
}
.bottom-nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 3px;
  padding: 8px 16px;
  cursor: pointer;
  color: var(--text-soft);
  transition: all 0.2s;
  border: none;
  background: none;
  flex: 1;
}
.bottom-nav-item i { font-size: 22px; }
.bottom-nav-item span { font-size: 10px; font-weight: 600; }
.bottom-nav-item.active { color: var(--primary); }
.bottom-nav-item.active i { transform: scale(1.1); }

/* TOAST */
.toast {
  position: fixed;
  top: 80px; left: 50%;
  transform: translateX(-50%) translateY(-20px);
  background: var(--text);
  color: #fff;
  padding: 12px 20px;
  border-radius: var(--radius-sm);
  font-size: 13px;
  font-weight: 600;
  z-index: 9999;
  opacity: 0;
  pointer-events: none;
  white-space: nowrap;
  box-shadow: var(--shadow-lg);
  transition: all 0.3s;
}
.toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
.toast.success { background: var(--primary); }
.toast.error { background: var(--accent); }

/* MODAL / DRAWER */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  z-index: 2000;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s;
}
.modal-overlay.show { opacity: 1; pointer-events: all; }
.modal-sheet {
  position: fixed;
  bottom: 0; left: 0; right: 0;
  background: var(--surface);
  border-radius: 24px 24px 0 0;
  z-index: 2001;
  transform: translateY(100%);
  transition: transform 0.3s ease;
  max-height: 90vh;
  overflow-y: auto;
  padding: 24px 20px;
  padding-bottom: calc(24px + env(safe-area-inset-bottom, 0));
}
.modal-sheet.show { transform: translateY(0); }

/* EMPTY STATE */
.empty-state {
  text-align: center;
  padding: 40px 20px;
  color: var(--text-soft);
}
.empty-state .icon { font-size: 48px; margin-bottom: 12px; opacity: 0.5; }
.empty-state .title { font-weight: 700; font-size: 15px; margin-bottom: 6px; color: var(--text); }
.empty-state .desc { font-size: 13px; }

/* LIST ITEM */
.list-item {
  background: var(--surface);
  border-radius: var(--radius-sm);
  padding: 14px 16px;
  margin-bottom: 8px;
  box-shadow: var(--shadow);
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  transition: all 0.2s;
}
.list-item:hover { background: var(--bg); }
.list-item .icon-wrap {
  width: 40px; height: 40px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}
.list-item .text { flex: 1; }
.list-item .title { font-weight: 600; font-size: 14px; }
.list-item .subtitle { font-size: 12px; color: var(--text-soft); margin-top: 2px; }
.list-item .arrow { color: var(--text-soft); font-size: 18px; }
.list-item .value { font-weight: 700; font-size: 14px; color: var(--text); text-align: right; }
.list-item .value.small { font-size: 12px; color: var(--text-soft); font-weight: 500; }

/* DIVIDER */
.divider { height: 1px; background: var(--border); margin: 16px 0; }

/* Menu akun: hover di desktop, ketukan di layar sentuh */
.topnav-dropdown.open .topnav-dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }

/* BAR ATAS DI LAYAR KECIL: tautan jadi ikon saja, logo tanpa tulisan */
@media (max-width: 640px) {
  .topnav { padding: 0 10px; }
  .topnav-links { gap: 2px; }
  .topnav-link { padding: 9px; font-size: 18px; }
  .topnav-link .lbl { display: none; }
  .topnav-brand .logo-text { display: none; }
  .topnav-actions { gap: 6px; }
  .topnav-dropdown-menu { position: fixed; top: calc(var(--nav-h) + 4px); right: 10px; left: auto; width: min(280px, calc(100vw - 20px)); }
}
@media (max-width: 360px) {
  .topnav-link { padding: 7px; }
  .topnav-btn { width: 36px; height: 36px; }
}

/* RESPONSIVE */
@media (max-width: 360px) {
  .quick-actions { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
  .referral-link { flex-wrap: wrap; }
  .referral-link input { font-size: 10px; min-width: 0; }
  .referral-link .copy-btn { flex-shrink: 0; }
  .user-card { flex-direction: column; align-items: flex-start; gap: 8px; }
  .commission-banner .amount { font-size: 24px; }
}
@media (min-width: 768px) {
  .page-content { max-width: 700px; }
}
@media (min-width: 1024px) {
  .stats-grid { grid-template-columns: repeat(4, 1fr); }
}
</style>
@stack('styles')
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
<link href="{{ asset('css/fafra-member.css') }}?v={{ filemtime(public_path('css/fafra-member.css')) }}" rel="stylesheet">
@endif
</head>
<body @class(['has-side' => \App\Services\Fafra\Plan::enabled() && auth()->check()])>
@if(\App\Services\Fafra\Plan::enabled() && auth()->check())
@include('partials.member-side')
@endif
<div id="loader"><div style="position:center;position:center:center;display:flex;align-items:center;justify-content:center;height:100vh;"><div style="width:40px;height:40px;border:3px solid var(--border);border-top-color:var(--primary);border-radius:50%;animation:spin 1s linear infinite;"></div></div><style>@keyframes spin{to{transform:rotate(360deg)}}</style></div>

<!-- TOP NAVBAR -->
@php
  // Dashboard mengikuti mode yang sedang aktif; fitur mode lain tidak ditampilkan
  $navMode = app(\App\Services\ModeService::class)->effectiveMode(auth()->user());
  $navDashboard = app(\App\Services\ModeService::class)->dashboardRouteName(auth()->user());
@endphp
<nav class="topnav">
  <!-- Left: Nav Links -->
  <div class="topnav-links">
    @if($navMode === 'employee')
    {{-- Karyawan tidak punya "dashboard" untuk dituju: halaman ini sudah halamannya, jadi tombolnya kembali ke toko --}}
    <a href="{{ route('shop.index') }}" class="topnav-link" title="Kembali" aria-label="Kembali">
      <i class="ri-arrow-left-line"></i> <span class="lbl">Kembali</span>
    </a>
    @else
    <a href="{{ route($navDashboard) }}" class="topnav-link {{ request()->routeIs($navDashboard) ? 'active' : '' }}" title="Dashboard" aria-label="Dashboard">
      <i class="ri-dashboard-line"></i> <span class="lbl">Dashboard</span>
    </a>
    @endif
    {{-- Halaman yang sudah punya Belanja di menu cepatnya mengisi section no_header_shop agar tidak dobel --}}
    @if(trim($__env->yieldContent('no_header_shop')) === '')
    <a href="{{ route('shop.catalog') }}" class="topnav-link" title="Belanja" aria-label="Belanja">
      <i class="ri-store-2-line"></i> <span class="lbl">Belanja</span>
    </a>
    @endif
    <a href="{{ route('guide.index') }}" class="topnav-link" title="Panduan" aria-label="Panduan">
      <i class="ri-question-line"></i> <span class="lbl">Panduan</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['tur' => 1]) }}" class="topnav-link" title="Tur" aria-label="Tur">
      <i class="ri-compass-3-line"></i> <span class="lbl">Tur</span>
    </a>
  </div>

  <!-- Center: Brand -->
  <div class="topnav-brand">
    <a href="{{ route($navMode === 'employee' ? 'shop.index' : $navDashboard) }}" style="display:flex;align-items:center;gap:10px;">
      @include('fafra.logo', ['size' => 19, 'dark' => false])
    </a>
  </div>

  <!-- Right: Actions -->
  <div class="topnav-actions">
    @auth
      @if(in_array($navMode, ['affiliate', 'distributor'], true) && auth()->user()->isAffiliate())
      <button class="topnav-btn" onclick="shareLink()" title="Share Link">
        <i class="ri-share-line"></i>
      </button>
      @endif
    @endauth

    <!-- Profile Dropdown -->
    <div class="topnav-dropdown" id="profileDrop">
      <div class="topnav-profile" id="profileBtn" role="button" tabindex="0" aria-haspopup="true" aria-label="Menu akun">
        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
      </div>
      <div class="topnav-dropdown-menu">
        <div style="padding:8px 12px 12px;border-bottom:1px solid var(--border);margin-bottom:6px;">
          <div style="font-weight:600;font-size:13px;">{{ auth()->user()->name }}</div>
          <div style="font-size:11px;color:var(--text-soft);">{{ auth()->user()->email }}</div>
        </div>

        <a href="{{ route('profile.index') }}" class="topnav-dropdown-item">
          <i class="ri-user-line"></i> Profil Saya
        </a>
        <a href="{{ route('orders.index') }}" class="topnav-dropdown-item">
          <i class="ri-file-list-line"></i> Pesanan Saya
        </a>

        <div class="topnav-dropdown-divider"></div>

        <!-- Mode Switcher -->
        @php
          $modeService = app(\App\Services\ModeService::class);
          $availableModes = $modeService->getAvailableModesWithInfo(auth()->user());
          $currentMode = $modeService->getCurrentMode(auth()->user());
        @endphp
        @if(count($availableModes) > 1)
          <div style="padding:6px 12px;font-size:10px;font-weight:600;color:var(--text-soft);text-transform:uppercase;letter-spacing:0.5px;">Mode</div>
          @foreach($availableModes as $mode => $info)
            @if($mode !== $currentMode)
            <form action="{{ route('mode.switch', $mode) }}" method="POST">
              @csrf
              <button type="submit" class="topnav-dropdown-item" style="padding-left:20px;width:100%;border:none;background:none;text-align:left;">
                <div style="width:8px;height:8px;border-radius:50%;background:{{ $info['color'] }};"></div> {{ $info['label'] }}
              </button>
            </form>
            @else
            <div class="topnav-dropdown-item" style="padding-left:20px;opacity:0.6;cursor:default;">
              <div style="width:8px;height:8px;border-radius:50%;background:{{ $info['color'] }};"></div> {{ $info['label'] }} (Active)
            </div>
            @endif
          @endforeach
          <div class="topnav-dropdown-divider"></div>
        @endif

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="topnav-dropdown-item danger" style="width:100%;border:none;background:none;text-align:left;">
            <i class="ri-logout-box-line"></i> Keluar / Logout
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>

<!-- PAGE CONTENT -->
<div class="page-content" id="mainContent" style="padding-bottom: 40px;">
  @yield('content')
</div>

<!-- TOAST -->
<div class="toast" id="globalToast"></div>

<!-- SCRIPTS -->
@stack('scripts')
<script>
// Menu akun: ketuk untuk buka/tutup (di layar sentuh hover tidak andal); ketuk di luar menutupnya
(function () {
  var drop = document.getElementById("profileDrop"), btn = document.getElementById("profileBtn");
  if (!drop || !btn) { return; }
  function toggle(e) { if (e) { e.stopPropagation(); } drop.classList.toggle("open"); btn.setAttribute("aria-expanded", drop.classList.contains("open")); }
  btn.addEventListener("click", toggle);
  btn.addEventListener("keydown", function (e) { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); toggle(); } if (e.key === "Escape") { drop.classList.remove("open"); } });
  document.addEventListener("click", function (e) { if (!drop.contains(e.target)) { drop.classList.remove("open"); } });
})();
function showModal(id) {
  document.getElementById('modalOverlay').classList.add('show');
  document.getElementById(id).classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeModal() {
  document.querySelectorAll('.modal-overlay, .modal-sheet').forEach(function(el){ el.classList.remove('show'); });
  document.body.style.overflow = '';
}
function showToast(msg, type) {
  var t = document.getElementById('globalToast');
  if (!t) return;
  t.textContent = msg;
  t.className = 'toast show ' + (type || '');
  setTimeout(function(){ t.className = 'toast'; }, 2500);
}
function copyShopLink() {
  var input = document.getElementById('shopLinkInput');
  if (input) {
    input.select();
    document.execCommand('copy');
    showToast('Link belanja berhasil dicopy!', 'success');
  }
}
function copyInviteLink() {
  var input = document.getElementById('inviteLinkInput');
  if (input) {
    input.select();
    document.execCommand('copy');
    showToast('Link undang affiliate berhasil dicopy!', 'success');
  }
}
function shareLink() {
  // Link referral hanya disisipkan di mode affiliate/distributor; di mode lain tombol bagikan memang tidak ada
  var link = "{{ in_array($navMode, ['affiliate', 'distributor'], true) && auth()->user()->affiliate ? auth()->user()->affiliate->referral_link : '' }}";
  if (navigator.share) {
    navigator.share({ title: 'FAFGEN Affiliate', text: 'Bergabung di FAFGEN Affiliate!', url: link });
  } else {
    copyInviteLink();
  }
}
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
// Remove loader
var loader = document.getElementById('loader');
if (loader) loader.style.display = 'none';
</script>
</body>
</html>
