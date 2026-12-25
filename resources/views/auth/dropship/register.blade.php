<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Daftar Dropshipper FAFGEN - Jual Tanpa Stok</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#a57c36;--blue-d:#765717;--blue-light:#f8f1de;--purple:#a57c36;--ink:#17140f;--muted:#5f5e72;--line:#e7e8f1;--surface:#f6f7fb;--green:#a57c36;--amber:#f59e0b}
html{scroll-behavior:smooth}
body{font-family:'Inter',system-ui,sans-serif;background:#fff;color:var(--ink);-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
.container{max-width:1100px;margin:0 auto;padding:0 20px}

/* Hero */
.hero-section{background:linear-gradient(135deg,var(--blue) 0%,var(--purple) 100%);color:#fff;padding:80px 0 60px;text-align:center;position:relative;overflow:hidden}
.hero-section::before{content:'';position:absolute;top:0;left:0;width:100%;height:100%;background:url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M20 20c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10zm10 0c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10z'/%3E%3C/g%3E%3C/svg%3E") repeat}
.hero-content{position:relative;z-index:1}
.hero-title{font-family:'Space Grotesk',sans-serif;font-size:44px;font-weight:900;margin-bottom:16px;line-height:1.2}
.hero-subtitle{font-size:18px;opacity:0.9;margin-bottom:24px;max-width:600px;margin-left:auto;margin-right:auto}
.hero-discount{display:inline-flex;align-items:center;gap:8px;margin:0 auto 32px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);border-radius:30px;padding:10px 24px;font-size:16px;font-weight:700;backdrop-filter:blur(10px)}
.hero-discount svg{width:18px;height:18px;opacity:0.9}
.hero-benefits{display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin-top:32px}
.benefit-item{background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);border-radius:16px;padding:20px;text-align:center;min-width:160px;backdrop-filter:blur(10px)}
.benefit-icon{width:40px;height:40px;margin:0 auto 12px;display:flex;align-items:center;justify-content:center}
.benefit-icon svg{width:100%;height:100%}
.benefit-label{font-size:14px;font-weight:700;color:#fff}
.benefit-desc{font-size:12px;opacity:0.8;margin-top:4px}

/* Discount Tier */
.tier-section{background:#fff;padding:60px 0}
.tier-title{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:800;color:var(--ink);text-align:center;margin-bottom:12px}
.tier-sub{font-size:16px;color:#6b7280;text-align:center;max-width:500px;margin:0 auto 32px}
.tier-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px}
.tier-item{text-align:center;padding:28px 20px;border-radius:16px;border:2px solid #e5e7eb;position:relative;background:#fafafa}
.tier-item.highlight{border-color:var(--blue);background:var(--blue-light)}
.tier-badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);padding:6px 14px;border-radius:20px;font-size:11px;font-weight:700;color:#fff;white-space:nowrap;display:inline-flex;align-items:center;gap:6px}
.tier-badge svg{width:14px;height:14px}
.tier-badge.blue{background:var(--blue)}
.tier-badge.amber{background:var(--amber)}
.tier-badge.gray{background:#6b7280}
.tier-rate{font-size:28px;font-weight:800;margin:12px 0 8px;font-family:'Space Grotesk',sans-serif}
.tier-condition{font-size:13px;color:#6b7280;line-height:1.5}

/* Features */
.features-section{background:var(--blue-light);padding:60px 0}
.features-title{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:800;color:var(--ink);text-align:center;margin-bottom:12px}
.features-sub{font-size:16px;color:#6b7280;text-align:center;max-width:500px;margin:0 auto 40px}
.features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px}
.feature-card{background:#fff;border-radius:16px;padding:28px;text-align:center;box-shadow:0 2px 12px rgba(0,0,0,0.05);border:1px solid #e5e7eb;transition:transform .2s}
.feature-card:hover{transform:translateY(-3px)}
.feature-icon{width:56px;height:56px;border-radius:14px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--blue),var(--purple));color:#fff}
.feature-icon svg{width:24px;height:24px}
.feature-card-title{font-size:16px;font-weight:700;color:var(--ink);margin-bottom:8px}
.feature-card-desc{font-size:13px;color:#6b7280;line-height:1.6}

/* CTA */
.cta-wrap{text-align:center;padding:40px 0 60px}
.cta-btn{display:inline-block;padding:18px 40px;background:linear-gradient(135deg,var(--blue),var(--purple));color:#fff;border:none;border-radius:14px;font-weight:700;font-size:18px;cursor:pointer;transition:transform .2s,box-shadow .2s;font-family:inherit}
.cta-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(165,124,54,0.3)}
.cta-btn:active{transform:translateY(0)}
.cta-sub{margin-top:16px;font-size:14px;color:#6b7280}
.cta-sub a{color:var(--blue-d);font-weight:600}

@media(max-width:768px){
  html,body{height:auto;overflow-x:hidden}
  .hero-title{font-size:28px}
  .hero-benefits{flex-direction:column;align-items:center;gap:16px}
  .benefit-item{min-width:240px}
  .features-grid{grid-template-columns:1fr}
  .tier-grid{grid-template-columns:1fr}
}
</style>
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
</head>
<body>

{{-- HERO SECTION --}}
<div class="hero-section">
  <div class="hero-content">
    <div class="container">
      <h1 class="hero-title">Jual Produk FAFGEN Tanpa Stok</h1>
      <p class="hero-subtitle">Daftar jadi Dropshipper, promosikan produk, dan dapat harga khusus hingga 15% lebih murah!</p>
      <div class="hero-discount">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        Diskon {{ config('dropship.discount_percent', 15) }}% - Harga Spesial Dropshipper
      </div>
      <div class="hero-benefits">
        <div class="benefit-item">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          </div>
          <div class="benefit-label">Tanpa Stok</div>
          <div class="benefit-desc">Tidak perlu modal stok barang</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </div>
          <div class="benefit-label">Diskon 15%</div>
          <div class="benefit-desc">Harga khusus dropshipper</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          </div>
          <div class="benefit-label">Multi Platform</div>
          <div class="benefit-desc">TikTok, Shopee, IG, WA, dll</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          </div>
          <div class="benefit-label">FAFGEN Kirim</div>
          <div class="benefit-desc">Order & kirim dari FAFGEN</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          </div>
          <div class="benefit-label">Tanpa Deposit</div>
          <div class="benefit-desc">Gratis, tidak dipungut biaya</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- TIER EXPLANATION --}}
<div class="tier-section">
  <div class="container">
    <h2 class="tier-title">Keuntungan Dropshipper FAFGEN</h2>
    <p class="tier-sub">Tidak perlu stok, tidak perlu modal besar. Cukup promosikan dan dapatkan keuntungan dari selisih harga.</p>
    <div class="tier-grid">
      <div class="tier-item highlight">
        <div class="tier-badge blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          Diskon 15%
        </div>
        <div class="tier-rate">15%</div>
        <div class="tier-condition">Dapat harga khusus dropshipper<br>untuk semua produk FAFGEN</div>
      </div>
      <div class="tier-item">
        <div class="tier-badge amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
          Tanpa Stok
        </div>
        <div class="tier-rate">Rp 0</div>
        <div class="tier-condition">Tidak perlu stok barang.<br>FAFGEN yang urus pengiriman.</div>
      </div>
      <div class="tier-item">
        <div class="tier-badge gray">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          Performa
        </div>
        <div class="tier-rate">Mudah</div>
        <div class="tier-condition">Cukup promosikan produk,<br>dapat commission dari selisih</div>
      </div>
    </div>
  </div>
</div>

{{-- FEATURES --}}
<div class="features-section">
  <div class="container">
    <h2 class="features-title">Kenapa Dropshipper FAFGEN?</h2>
    <p class="features-sub">Program dropship yang transparan, mudah, dan menguntungkan.</p>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        </div>
        <div class="feature-card-title">Aktivasi Instan</div>
        <div class="feature-card-desc">Daftar hari ini, bisa langsung promosikan besok. Tidak perlu tunggu approval lama.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
        </div>
        <div class="feature-card-title">Dashboard Mudah</div>
        <div class="feature-card-desc">Pantau order & histori dari dashboard yang user-friendly. Akses kapan saja.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="feature-card-title">Tanpa Minimum Order</div>
        <div class="feature-card-desc">Ngga ada minimum order - pesan 1 pcs juga bisa. Sesuaikan dengan kemampuan.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>
        <div class="feature-card-title">Produk Berkualitas</div>
        <div class="feature-card-desc">Jual produk FAFGEN yang terpercaya. Customer puas, kamu dapat review bintang 5.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <div class="feature-card-title">Pengiriman Cepat</div>
        <div class="feature-card-desc">FAFGEN proses order dengan cepat. Customer senang, repeat order meningkat.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="feature-card-title">Support Penuh</div>
        <div class="feature-card-desc">Tim FAFGEN siap bantu kamu sukses - training, tips marketing, materials promosi.</div>
      </div>
    </div>

    <div class="cta-wrap">
      @auth
        @if(!auth()->user()->isDropshipper())
          <a href="{{ route('dropship.register.form') }}" class="cta-btn">Mulai Sekarang - Gratis!</a>
        @else
          <a href="{{ route('dropship.dashboard') }}" class="cta-btn">Lihat Dashboard Dropshipper</a>
        @endif
      @else
        <a href="{{ route('dropship.register.form') }}" class="cta-btn" style="background:linear-gradient(135deg,var(--blue),var(--purple));">Mulai Sekarang - Gratis!</a>
      @endauth
      <div class="cta-sub">Sudah punya akun? <a href="{{ route('login', ['ref' => 'dropship']) }}">Masuk di sini</a></div>
    </div>
  </div>
</div>

</body>
</html>
