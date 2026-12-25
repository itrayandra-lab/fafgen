@extends('layouts.store')
@section('title', trim($__env->yieldContent('legal_title')))

@push('styles')
<style>
.lg-page{background:#f6f7f9;padding:28px 0 90px;min-height:80vh;font-family:'Poppins','Inter',system-ui,sans-serif;color:#17140f}
.lg-wrap{max-width:1000px;margin:0 auto;padding:0 16px}
.lg-grid{display:grid;grid-template-columns:230px 1fr;gap:24px;align-items:start}
.lg-nav{position:sticky;top:76px;background:#fff;border:1px solid #e8eaee;border-radius:18px;padding:10px}
.lg-nav h6{font-size:11px;font-weight:700;letter-spacing:.9px;text-transform:uppercase;color:#8a929d;margin:8px 10px 6px}
.lg-nav a{display:block;padding:10px 12px;border-radius:12px;font-size:13.5px;font-weight:500;color:#4a5563;text-decoration:none;line-height:1.4}
.lg-nav a:hover{background:#f8f1de;color:#17140f}
.lg-nav a.on{background:#17140f;color:#fff;font-weight:600}
.lg-card{background:#fff;border:1px solid #e8eaee;border-radius:22px;padding:30px 32px}
.lg-card h1{font-size:25px;font-weight:700;margin:0 0 6px;line-height:1.3;color:#17140f}
.lg-meta{font-size:12.5px;color:#8a929d;margin:0 0 22px}
.lg-lead{font-size:15px;line-height:1.8;color:#4a5563;margin:0 0 20px;padding:14px 16px;background:#f8f1de;border-left:4px solid #cfa95e;border-radius:10px}
.lg-card h2{font-size:17px;font-weight:700;margin:26px 0 8px;color:#17140f;line-height:1.4}
.lg-card p,.lg-card li{font-size:14.5px;line-height:1.85;color:#4a5563}
.lg-card p{margin:0 0 10px}
.lg-card ul{margin:0 0 10px;padding-left:20px}
.lg-card li{margin:3px 0}
.lg-card a{color:#17140f;font-weight:600;text-decoration:underline;text-decoration-color:#cfa95e;text-decoration-thickness:2px;text-underline-offset:3px}
.lg-card b{color:#17140f}
.lg-note{margin-top:24px;padding:14px 16px;background:#f6f7f9;border-radius:12px;font-size:13px;line-height:1.7;color:#6b7480}
.lg-help{margin-top:26px;padding:18px 20px;border-radius:16px;background:#17140f;color:#fff;display:flex;gap:14px;align-items:center;justify-content:space-between;flex-wrap:wrap}
.lg-help span{font-size:14px;line-height:1.6;color:rgba(255,255,255,.85)}
.lg-help a{background:#cfa95e;color:#17140f;text-decoration:none;padding:10px 20px;border-radius:999px;font-size:13.5px;font-weight:700}
@media(max-width:820px){
  .lg-grid{grid-template-columns:1fr}
  .lg-nav{position:static;display:flex;gap:6px;overflow-x:auto;padding:8px;border-radius:14px;scrollbar-width:none}
  .lg-nav::-webkit-scrollbar{display:none}
  .lg-nav h6{display:none}
  .lg-nav a{flex:none;white-space:nowrap;padding:8px 14px;border-radius:999px;font-size:13px;border:1px solid #e8eaee}
  .lg-nav a.on{border-color:#17140f}
  .lg-card{padding:22px 18px;border-radius:18px}
  .lg-card h1{font-size:21px}
}
</style>
@endpush

@section('content')
<section class="lg-page">
  <div class="lg-wrap">
    <div class="lg-grid">
      <nav class="lg-nav" aria-label="Kebijakan">
        <h6>Kebijakan &amp; Bantuan</h6>
        <a href="{{ route('legal.privacy') }}" class="{{ request()->routeIs('legal.privacy') ? 'on' : '' }}">Kebijakan Privasi</a>
        <a href="{{ route('legal.terms') }}" class="{{ request()->routeIs('legal.terms') ? 'on' : '' }}">Syarat &amp; Ketentuan</a>
        <a href="{{ route('legal.returns') }}" class="{{ request()->routeIs('legal.returns') ? 'on' : '' }}">Pengembalian &amp; Penukaran</a>
        <a href="{{ route('legal.shipping') }}" class="{{ request()->routeIs('legal.shipping') ? 'on' : '' }}">Pengiriman &amp; Pembayaran</a>
        <a href="{{ route('guide.index') }}">Panduan Penggunaan</a>
      </nav>

      <article class="lg-card">
        <h1>@yield('legal_title')</h1>
        <p class="lg-meta">Terakhir diperbarui: 21 Oktober 2026</p>
        @yield('legal_body')

        <div class="lg-help">
          <span>Masih ada yang ingin ditanyakan? Tim FAFGEN siap membantu.</span>
          <a href="{{ route('contact.index') }}">Hubungi Kami</a>
        </div>
      </article>
    </div>
  </div>
</section>
@endsection
