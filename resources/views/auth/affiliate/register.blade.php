<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Daftar Mitra FAFGEN</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--raylife-primary:#a57c36;--raylife-secondary:#ec4899;--raylife-accent:#f59e0b;--raylife-light:#f0fdfa;--ink:#17140f;--muted:#5f5e72;--line:#e7e8f1;--surface:#f6f7fb}
html{scroll-behavior:smooth}
body{font-family:'Inter',system-ui,sans-serif;background:#fff;color:var(--ink);-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
.container{max-width:1100px;margin:0 auto;padding:0 20px}

/* Hero */
.hero-section{background:linear-gradient(135deg,var(--raylife-primary) 0%,#d9b56b 100%);color:#fff;padding:80px 0 60px;text-align:center;position:relative;overflow:hidden}
.hero-section::before{content:'';position:absolute;top:0;left:0;width:100%;height:100%;background:url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M20 20c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10zm10 0c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10z'/%3E%3C/g%3E%3C/svg%3E") repeat}
.hero-content{position:relative;z-index:1}
.hero-title{font-family:'Space Grotesk',sans-serif;font-size:44px;font-weight:900;margin-bottom:16px;line-height:1.2}
.hero-subtitle{font-size:18px;opacity:0.9;margin-bottom:32px;max-width:600px;margin-left:auto;margin-right:auto}
.hero-benefits{display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin-top:32px}
.benefit-item{background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);border-radius:16px;padding:20px;text-align:center;min-width:160px;backdrop-filter:blur(10px)}
.benefit-icon{font-size:32px;margin-bottom:12px}
.benefit-label{font-size:14px;font-weight:700;color:#fff}
.benefit-desc{font-size:12px;opacity:0.8;margin-top:4px}

/* Tier */
.tier-section{background:#fff;padding:60px 0}
.tier-title{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:800;color:var(--ink);text-align:center;margin-bottom:32px}
.tier-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px}
.tier-item{text-align:center;padding:28px 20px;border-radius:16px;border:2px solid #e5e7eb;position:relative;background:#fafafa}
.tier-item.highlight{border-color:var(--raylife-primary);background:var(--raylife-light)}
.tier-badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);padding:6px 14px;border-radius:20px;font-size:11px;font-weight:700;color:#fff;white-space:nowrap}
.tier-badge.green{background:var(--raylife-primary)}
.tier-badge.gray{background:#6b7280}
.tier-rate{font-size:28px;font-weight:800;margin:12px 0 8px;font-family:'Space Grotesk',sans-serif}
.tier-condition{font-size:13px;color:#6b7280;line-height:1.5}

/* Features */
.features-section{background:var(--raylife-light);padding:60px 0}
.features-title{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:800;color:var(--ink);text-align:center;margin-bottom:12px}
.features-sub{font-size:16px;color:#6b7280;text-align:center;max-width:500px;margin:0 auto 40px}
.features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px}
.feature-card{background:#fff;border-radius:16px;padding:28px;text-align:center;box-shadow:0 2px 12px rgba(0,0,0,0.05);border:1px solid #e5e7eb;transition:transform .2s}
.feature-card:hover{transform:translateY(-3px)}
.feature-icon{width:56px;height:56px;border-radius:14px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:22px;background:linear-gradient(135deg,var(--raylife-primary),#d9b56b);color:#fff}
.feature-card-title{font-size:16px;font-weight:700;color:var(--ink);margin-bottom:8px}
.feature-card-desc{font-size:13px;color:#6b7280;line-height:1.6}

/* CTA */
.cta-wrap{text-align:center;padding:40px 0 60px}
.cta-btn{display:inline-block;padding:18px 40px;background:linear-gradient(135deg,var(--raylife-secondary),#f472b6);color:#fff;border:none;border-radius:14px;font-weight:700;font-size:18px;cursor:pointer;transition:transform .2s,box-shadow .2s;font-family:inherit}
.cta-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(236,72,153,0.3)}
.cta-btn:active{transform:translateY(0)}

/* Form Section — split layout like register */
.form-wrapper{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.form-brand{background:#fff;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:48px 56px}
.form-brand::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 500px at -10% 110%,rgba(165,124,54,0.14),transparent),radial-gradient(600px 400px at 110% -10%,rgba(255,92,157,0.10),transparent);pointer-events:none}
.form-brand .dots{position:absolute;inset:0;background-image:radial-gradient(circle,rgba(165,124,54,0.18) 1px,transparent 1px);background-size:28px 28px;mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,#000 50%,transparent 100%);pointer-events:none}
.form-brand-inner{position:relative;z-index:1;flex:1;display:flex;flex-direction:column;justify-content:center;max-width:420px}
.form-brand-inner h2{font-family:'Space Grotesk',sans-serif;font-size:34px;font-weight:700;line-height:1.15;letter-spacing:-0.03em;margin-bottom:16px}
.form-brand-inner h2 .g{background:linear-gradient(110deg,var(--raylife-primary) 0%,var(--raylife-secondary) 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.form-brand-inner p{font-size:15px;color:var(--muted);line-height:1.7;margin-bottom:24px}
.form-pills{display:flex;flex-direction:column;gap:10px}
.form-pill{display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;background:#fff;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)}
.form-pill .ico{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex:none;font-size:16px}
.form-pill .ico.g{background:linear-gradient(135deg,#dcfaef,#c9f6e2)}
.form-pill .ico.p{background:linear-gradient(135deg,#ffe4f0,#ffd0e6)}
.form-pill b{display:block;font-size:13px;font-weight:600}
.form-pill small{font-size:11.5px;color:var(--muted)}
.form-brand-footer{position:relative;z-index:1;font-size:13px;color:var(--muted)}
.form-brand-footer a{color:var(--raylife-primary);font-weight:600}

.form-panel{display:flex;align-items:flex-start;justify-content:center;padding:48px 56px;background:var(--surface);overflow-y:auto}
.form-box{width:100%;max-width:400px;padding-top:12px}
.form-box .eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--raylife-primary);background:var(--raylife-light);border:1px solid rgba(165,124,54,0.2);padding:6px 14px;border-radius:30px;margin-bottom:24px}
.form-box .eyebrow span{width:6px;height:6px;border-radius:50%;background:var(--raylife-primary);display:inline-block}
.form-box h3{font-family:'Space Grotesk',sans-serif;font-size:24px;font-weight:700;margin-bottom:6px;letter-spacing:-0.02em}
.form-box .form-sub{font-size:14px;color:var(--muted);margin-bottom:28px}
.alert{background:#fff0f4;border:1px solid rgba(255,92,157,0.3);border-radius:12px;padding:13px 16px;margin-bottom:20px;font-size:13px;color:#c0215a;display:flex;gap:10px;align-items:flex-start}
.alert.success{background:#f8f1de;border-color:rgba(165,124,54,0.3);color:var(--raylife-primary)}
.field{margin-bottom:18px}
.field label{display:block;font-size:13px;font-weight:600;color:var(--ink);margin-bottom:6px}
.field input{width:100%;padding:12px 15px;font-size:14px;font-family:inherit;border:1.5px solid var(--line);border-radius:11px;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s;outline:none}
.field input:focus{border-color:var(--raylife-primary);box-shadow:0 0 0 4px rgba(165,124,54,0.10)}
.field input::placeholder{color:#c5c4d4}
.field .hint{font-size:12px;color:var(--muted);margin-top:5px}
.btn-submit{width:100%;padding:14px;border:0;border-radius:12px;cursor:pointer;font-size:15px;font-weight:600;font-family:inherit;background:linear-gradient(110deg,var(--raylife-primary) 0%,#cfa95e 50%,var(--raylife-secondary) 100%);background-size:200% 100%;color:#fff;transition:background-position .5s,transform .2s,box-shadow .2s;box-shadow:0 8px 24px rgba(165,124,54,0.28);display:flex;align-items:center;justify-content:center;gap:9px;margin-top:4px}
.btn-submit:hover{background-position:100% 0;transform:translateY(-1px)}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none}

@media(max-width:768px){
  html,body{height:auto;overflow-x:hidden}
  .hero-title{font-size:28px}
  .hero-benefits{flex-direction:column;align-items:center;gap:16px}
  .benefit-item{min-width:240px}
  .form-wrapper{grid-template-columns:1fr}
  .form-brand{display:none}
  .form-panel{padding:32px 20px;min-height:100vh}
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
      @if($referredBy)
      <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);border-radius:30px;padding:8px 18px;margin-bottom:20px;font-size:13px;color:#fff;">
        🤝 Diundang oleh <strong>{{ $referredBy }}</strong>
      </div>
      @endif
      <h1 class="hero-title">Komisi hingga {{ \App\Services\Fafra\Plan::enabled() ? \App\Models\Fafra\Tier::max('discount') : \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::maxRate()) }}%</h1>
      <p class="hero-subtitle">Bagikan link produk FAFGEN dan dapatkan komisi dari setiap penjualan.</p>
      <div class="hero-benefits">
        <div class="benefit-item"><div class="benefit-icon">💰</div><div class="benefit-label">@if(\App\Services\Fafra\Plan::enabled()) {{ \App\Models\Fafra\Tier::count() > 0 ? '6 peringkat mitra' : 'Peringkat mitra' }} @else Komisi bertingkat @endif</div><div class="benefit-desc">Naik peringkat dari penjualan pribadi dan tim</div></div>
        <div class="benefit-item"><div class="benefit-icon">🔗</div><div class="benefit-label">Link Personal</div><div class="benefit-desc">Kode referral unik milikmu</div></div>
        <div class="benefit-item"><div class="benefit-icon">💳</div><div class="benefit-label">Cair ke Rekening</div><div class="benefit-desc">Setelah akun terverifikasi</div></div>
      </div>
    </div>
  </div>
</div>

{{-- TIER EXPLANATION --}}
@if(\App\Services\Fafra\Plan::enabled())
@php $ranks = \App\Models\Fafra\Tier::byLevel(); @endphp
<div class="tier-section">
  <div class="container">
    <h2 class="tier-title">Peringkat Mitra</h2>
    <div class="tier-grid">
      @foreach($ranks as $lv)
      <div class="tier-item">
        <div class="tier-badge gray">{{ $lv->name }}</div>
        <div class="tier-rate">{{ $lv->discount }}%</div>
        <div class="tier-condition">{{ $lv->requirement($ranks) }}</div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@else
<div class="tier-section">
  <div class="container">
    <h2 class="tier-title">{{ count(\App\Services\AffiliateRates::tiers()) }} Level Komisi</h2>
    <div class="tier-grid">
      @php $levels = \App\Services\AffiliateRates::tiers(); $startLevel = \App\Services\AffiliateRates::startLevel(); @endphp
      @foreach($levels as $i => $lv)
      @php $nextLv = $levels[$i + 1] ?? null; @endphp
      <div class="tier-item {{ $lv['key'] === $startLevel ? 'highlight' : '' }}">
        <div class="tier-badge {{ $lv['key'] === $startLevel ? 'green' : 'gray' }}">{{ $lv['name'] }}{!! $lv['key'] === $startLevel ? ' &middot; level awal' : '' !!}</div>
        <div class="tier-rate">{{ \App\Services\AffiliateRates::format($lv['rate']) }}%</div>
        <div class="tier-condition">Penjualan bulanan<br>
          @if($i === 0 && $nextLv) di bawah Rp {{ \App\Services\AffiliateRates::format($nextLv['min_sales']) }}
          @elseif($nextLv) Rp {{ \App\Services\AffiliateRates::format($lv['min_sales']) }} &ndash; {{ \App\Services\AffiliateRates::format($nextLv['min_sales']) }}
          @else Rp {{ \App\Services\AffiliateRates::format($lv['min_sales']) }} ke atas @endif
        </div>
      </div>
      @endforeach
    </div>
    <p style="text-align:center;margin:18px 0 0;font-size:13px;color:#6b7280;">Level dihitung dari total penjualan satu periode, yaitu tanggal 26 sampai 25 bulan berikutnya.</p>
  </div>
</div>
@endif

{{-- FEATURES --}}
<div class="features-section">
  <div class="container">
    <h2 class="features-title">Kenapa FAFGEN Affiliate?</h2>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">🔗</div>
        <div class="feature-card-title">Link Siap Pakai</div>
        <div class="feature-card-desc">Link referral langsung aktif setelah daftar. Verifikasi akun dibutuhkan sebelum komisi dicairkan.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">📱</div>
        <div class="feature-card-title">Dashboard Mudah</div>
        <div class="feature-card-desc">Pantau penjualan dan komisi Anda kapan saja dari satu tempat.</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🧪</div>
        <div class="feature-card-title">Pengajuan Sampel</div>
        <div class="feature-card-desc">Ajukan sampel produk untuk membantu Anda mempromosikannya.</div>
      </div>
    </div>
    <div class="cta-wrap">
      @auth
        @if(!auth()->user()->affiliate)
          {{-- User sudah login tapi belum affiliate — button ke form lanjutan --}}
          <a href="{{ route('partner.affiliate.register.form') }}{{ $inviteCode ? '?invite=' . $inviteCode : '' }}" class="cta-btn">💫 Mulai Sekarang — Gratis!</a>
        @endif
      @else
        {{-- User belum login — button ke form daftar affiliate --}}
        <a href="{{ route('partner.affiliate.register.form') }}{{ $inviteCode ? '?invite=' . $inviteCode : '' }}" class="cta-btn">💫 Mulai Sekarang — Gratis!</a>
      @endauth
    </div>
  </div>
</div>
</body>
</html>