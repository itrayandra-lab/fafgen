<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Store') — FAFGEN</title>
@php
  // Isi section sudah di-escape oleh Blade, jadi dicetak apa adanya di bawah.
  $seoDesc = trim($__env->yieldContent('meta_description')) ?: 'Toko online resmi FAFGEN untuk perawatan kulit, kosmetik, serta kebutuhan ibu dan anak. Pembayaran lewat Midtrans, pengiriman dengan kurir ekspedisi.';
  $seoUrl = trim($__env->yieldContent('canonical')) ?: e(url()->current());
  $seoImage = trim($__env->yieldContent('og_image')) ?: (setting('store_logo_image') ? e(asset('storage/' . setting('store_logo_image'))) : '');
  $seoNoindex = $__env->hasSection('noindex')
      || request()->is('keranjang*', 'checkout*', 'pesanan*', 'profil*', 'dropship*', 'affiliate*', 'distributor*', 'partner*', 'login', 'daftar*', 'search', 'store/search')
      || request()->hasAny(['q', 'sort', 'needs']);
@endphp
<meta name="description" content="{!! $seoDesc !!}">
@if($seoNoindex)
<meta name="robots" content="noindex, follow">
@else
<link rel="canonical" href="{!! $seoUrl !!}">
@endif
<meta property="og:site_name" content="FAFGEN">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="@yield('title', 'Store') — FAFGEN">
<meta property="og:description" content="{!! $seoDesc !!}">
<meta property="og:url" content="{!! $seoUrl !!}">
@if($seoImage)
<meta property="og:image" content="{!! $seoImage !!}">
<meta name="twitter:card" content="summary_large_image">
@endif
@stack('head')
<link rel="icon" type="image/svg" href="/admin-assets/images/favicon.svg"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="apple-touch-icon" href="/img/fafgen/icon-180.png"/>
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/ionicons.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}?v={{ filemtime(public_path('css/main.css')) }}" rel="stylesheet">
<link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
<link href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}" rel="stylesheet">
<link href="{{ asset('font/flaticon.css') }}" rel="stylesheet">
<script src="{{ asset('js/modernizr.js') }}" defer></script>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css?family=Merriweather:300,400,700,900|Poppins:300,400,500,600,700|Nunito:300,400,500,600,700,800&display=swap" rel="stylesheet">
<style>
/* Global mobile fix: prevent horizontal scroll */
/* html tetap hidden (merambat ke viewport); body & #wrap pakai clip agar tidak menjadi scroll
   container, sehingga header sticky bisa menempel ke layar. Browser lama jatuh ke hidden. */
html{max-width:100vw;overflow-x:hidden}
body{max-width:100vw;overflow-x:hidden;overflow-x:clip}
/* Banner judul halaman: dipusatkan dengan flex (sebelumnya melenceng ke kanan di layar lebar) dan dibuat lebih ringkas */
.sub-bnr{display:flex !important;align-items:center;justify-content:center;min-height:150px !important;padding:34px 15px}
.sub-bnr .position-center-center{position:static !important;transform:none !important;left:auto !important;top:auto !important;width:100% !important}
.sub-bnr .position-center-center .container{width:100% !important;max-width:1100px;margin:0 auto}
.sub-bnr h4{font-size:30px !important;margin:0 0 8px !important}
#wrap{overflow:visible;overflow-x:hidden;overflow-x:clip;width:100%}
/* Fix position-center-center di mobile — ini yang bikin sub-banner geser */
/* Problem: left:50% + transform:-50% behaves wrongly when parent has overflow */
@media(max-width:991px){
  .sub-bnr{
    overflow:hidden !important;
    width:100% !important;
    max-width:100vw !important;
    position:relative !important;
  }
  .sub-bnr .position-center-center{
    position:relative !important;
    top:auto !important;
    left:auto !important;
    right:auto !important;
    transform:none !important;
    -webkit-transform:none !important;
    width:100% !important;
    display:flex !important;
    flex-direction:column !important;
    align-items:center !important;
    justify-content:center !important;
    padding:30px 16px !important;
    text-align:center !important;
  }
}
.pagination{display:flex;list-style:none;padding:0;margin:20px 0;gap:5px;justify-content:center;flex-wrap:wrap}
.pagination li a,.pagination li span{display:inline-block;padding:8px 14px;border:1px solid #ddd;color:#17140f;font-size:13px;line-height:1}
.pagination li.active span,.pagination li span[aria-current]{background:#17140f;color:#fff;border-color:#17140f}
.pagination li a:hover{background:#cfa95e;color:#17140f;border-color:#cfa95e}
.pagination svg{width:12px!important;height:12px!important;display:inline!important}
/* Fix sosmed icons di footer */
.about-footer div a { background:rgba(255,255,255,0.1) !important; color:#cfa95e !important; border:none !important; }
.about-footer div a:hover { background:#cfa95e !important; color:#17140f !important; }
/* Brand marquee */
@keyframes marquee { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
.brand-marquee-inner { animation: marquee 20s linear infinite; }
.brand-marquee-inner:hover { animation-play-state: paused; }
/* Gambar kartu produk punya width/height (cegah layout shift); tinggi tetap mengikuti rasio asli */
.arrival-block .item img,.papular-block .item img{height:auto}
/* Fix product card spacing */
.arrival-block .item { padding: 12px !important; }
.arrival-block .item-name { padding: 12px 8px !important; }
.arrival-block .item-name a.i-tittle {
  min-height: 36px;
  display: -webkit-box !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
  overflow: hidden !important;
  font-size: 13px !important;
  line-height: 1.4 !important;
}
/* Harga: coret di baris atas, harga final di baris bawah */
.arrival-block .item-name .price {
  display: flex !important;
  flex-direction: column !important;
  align-items: flex-start !important;
  gap: 1px !important;
  font-size: 15px !important;
  font-weight: 700 !important;
}
.arrival-block .item-name .price .line-through {
  font-size: 12px !important;
  font-weight: 400 !important;
  color: #999 !important;
  text-decoration: line-through !important;
  display: block !important;
}
.arrival-block .item-name .price .price-final {
  font-size: 15px !important;
  font-weight: 700 !important;
  color: #17140f !important;
  display: block !important;
}
/* Mobile Affiliate Bar */
.rl-mobile-aff-bar{display:none;background:linear-gradient(90deg,#17140f,#1a252f);padding:10px 16px;text-align:center;font-size:12px;color:#fff;align-items:center;justify-content:center;gap:12px}
.rl-mobile-aff-bar span{color:#cfa95e;font-weight:600}
.rl-mobile-aff-bar a{color:#fff;font-weight:700;text-decoration:underline;font-size:12px}
@media(max-width:767px){
  .rl-mobile-aff-bar{display:flex !important}
}
/* Fix product hover overlay */
.arrival-block .overlay{background:rgba(0,0,0,0.4) !important}
.arrival-block .item:hover .img-1{opacity:1 !important;visibility:visible !important}
.arrival-block .overlay a{background:rgba(255,255,255,0.9) !important;color:#17140f !important;border:none !important;border-radius:50% !important;width:40px !important;height:40px !important;line-height:40px !important}
.arrival-block .overlay a:hover{background:#cfa95e !important;color:#17140f !important}
.arrival-block .add-crt{background:rgba(23,20,15,0.9) !important;border-radius:8px !important;padding:10px 16px !important}
.arrival-block .add-crt a{background:none !important;color:#fff !important;width:auto !important;height:auto !important;line-height:normal !important;border-radius:0 !important;font-size:13px !important}
.arrival-block .add-crt button{background:none !important;color:#fff !important;border:none !important;border-radius:0 !important;font-size:13px !important;font-weight:600;box-shadow:none !important}
.papular-block .overlay{background:rgba(0,0,0,0.4) !important}
.papular-block .item:hover .img-1{opacity:1 !important;visibility:visible !important}
.papular-block .overlay .inn{background:none !important;border:none !important;padding:0 !important}
.papular-block .overlay .inn a{background:rgba(255,255,255,0.9) !important;color:#17140f !important;border:none !important;border-radius:50% !important;width:40px !important;height:40px !important;line-height:40px !important;display:inline-flex !important;align-items:center !important;justify-content:center !important;margin:0 4px !important}
.papular-block .overlay .inn a:hover{background:#cfa95e !important}
.papular-block .overlay .position-bottom{bottom:15px !important;left:0 !important;right:0 !important;text-align:center !important}
/* MOBILE FIRST FIXES */
.sub-bnr{max-height:320px !important;overflow:hidden !important}
.sub-bnr .position-center-center{position:absolute !important;top:50% !important;transform:translateY(-50%) !important}
/* Fix teks miring di sub-banner & breadcrumb */
.sub-bnr p, .sub-bnr .breadcrumb, .sub-bnr .breadcrumb li,
.sub-bnr .breadcrumb li a { font-style: normal !important; font-family: 'Poppins',sans-serif !important; }
.sub-bnr h4 { font-style: normal !important; }
/* Disable Stellar parallax di mobile — override background-position yang diset JS */
@media (max-width: 767px) {
  .sub-bnr[style*="background-position"] {
    background-position: center center !important;
  }
  .sub-bnr { background-attachment: scroll !important; }
}

/* Tab produk: warna aktif kuning pucat sulit dibaca di latar putih */
.arrival-block .nav li a.active{color:#17140f !important}

/* Jarak antar-bagian & tab produk di HP (heading 80px dan tab 50px terlalu renggang) */
@media(max-width:767px){
  .heading{margin-bottom:18px !important}
  .heading span{display:block;padding:0 8px;line-height:1.6 !important}
  .arrival-block .nav{margin-bottom:16px !important;display:flex !important;justify-content:center;flex-wrap:nowrap;padding:0}
  .arrival-block .nav li a{margin:0 9px !important;font-size:14px !important;white-space:nowrap}
  .arrival-block .nav li a.active{border-bottom:2px solid #cfa95e !important}
  .arrival-block .nav .top-tgs{top:-19px !important;right:-12px !important;font-size:9px !important;padding:1px 6px !important}
}

/* Fix desktop header layout — ONLY desktop */
@media (min-width: 992px) {
  header.sticky { position: relative; }
  header.sticky .container-full {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0 30px !important;
    height: 60px !important;
    flex-wrap: nowrap !important;
  }
  header.sticky .logo {
    display: flex !important;
    align-items: center !important;
    height: 60px !important;
    flex-shrink: 0 !important;
  }
  header.sticky .logo::before,
  header.sticky .logo::after { display: none !important; }
  header.sticky #desktopNav {
    display: flex !important;
    align-items: center !important;
    flex: 1 !important;
    height: 60px !important;
    padding: 0 !important;
    margin: 0 !important;
    position: relative !important;
  }
  header.sticky #desktopNavMenu {
    display: flex !important;
    flex: 1 !important;
    height: 60px !important;
    align-items: center !important;
  }
  header.sticky #desktopNavMenu .navbar-nav {
    display: flex !important;
    align-items: center !important;
    height: 60px !important;
    flex: 1 !important;
    justify-content: center !important;
  }
  /* Desktop nav-right: fix float dan vertical align */
  header.sticky .nav-right {
    float: none !important;
    display: flex !important;
    align-items: center !important;
    margin-top: 0 !important;
    height: 60px !important;
    flex-shrink: 0 !important;
  }
  header.sticky .nav-right .navbar-right {
    display: flex !important;
    align-items: center !important;
    gap: 4px !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
    height: 60px !important;
  }
  header.sticky .nav-right .navbar-right > li {
    display: flex !important;
    align-items: center !important;
    margin: 0 !important;
    height: 60px !important;
  }
  header.sticky .nav-right .navbar-right > li > a {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-top: 0 !important;
    vertical-align: middle !important;
  }
}

</style>
<script>
// Disable Stellar parallax on mobile BEFORE it initializes
if (window.innerWidth <= 767) {
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-stellar-background-ratio]').forEach(function(el) {
      el.removeAttribute('data-stellar-background-ratio');
      el.style.backgroundPosition = 'center center';
      el.style.backgroundAttachment = 'scroll';
    });
  });
}
</script>
@stack('styles')
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
@php
  // Halaman kerja member memakai sidebar, bukan header toko, supaya menunya tidak berganti saat berpindah.
  $memberArea = \App\Services\Fafra\Plan::enabled() && auth()->check()
      && request()->routeIs('affiliate.*', 'orders.index', 'orders.show', 'dropship.orders.*', 'employee.content-creator.*');
@endphp
@if($memberArea)
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
<link href="{{ asset('css/fafra-member.css') }}?v={{ filemtime(public_path('css/fafra-member.css')) }}" rel="stylesheet">
@endif
</head>
<body style="background:#17140f;" data-area="{{ request()->segment(1) }}" @class(['has-side' => $memberArea])>

<!-- LOADER -->
<div id="loader"><div class="position-center-center"><div class="ldr"></div></div></div>

<div id="wrap">

  @if($memberArea)
  @include('partials.member-side')
  @else
  <!-- TOP BAR -->
  @include('partials.header')

  {{-- Affiliate Indicator Floating Badge --}}
  <x-affiliate-indicator />

  {{-- Mobile Banner Bar (hanya saat mode mitra aktif) --}}
  @auth
  @if(auth()->user()->isAffiliate() && auth()->user()->active_mode === 'affiliate')
  <div class="rl-mobile-aff-bar">
    <span>{{ auth()->user()->affiliate->tier_label ?? 'FAFGEN Affiliate' }}</span>
    <a href="{{ (auth()->user()->affiliate->tier ?? '') === 'distributor' ? route('distributor.dashboard') : route('affiliate.dashboard') }}">Dashboard</a>
  </div>
  @elseif(auth()->user()->isDropshipper() && auth()->user()->active_mode === 'dropshipper')
  <div class="rl-mobile-aff-bar" style="background:linear-gradient(90deg,#a57c36,#765717);">
    <span style="color:#fff;">{{ __('messages.store_dropshipper_mode') }}</span>
    <a href="{{ route('dropship.dashboard') }}" style="color:#cfa95e;font-weight:700;">Dashboard</a>
  </div>
  @endif
  @endauth

  @endif

  @if(session('success'))
  <div class="alert alert-success alert-dismissible" style="margin:0;border-radius:0;padding:10px 30px;background:#d4edda;border:none;border-left:4px solid:#28a745;">
    {{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
  @endif
  @if(session('error'))
  <div class="alert alert-danger alert-dismissible" style="margin:0;border-radius:0;padding:10px 30px;background:#f8d7da;border:none;border-left:4px solid #dc3545;">
    {{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
  @endif

  <main class="cd-main-content" style="background:transparent;">
    @yield('content')
  </main>

  <!-- FOOTER -->
  @unless($memberArea)
  @include('partials.footer')
  @endunless

  <a href="#" class="cd-top" style="display:none!important;"></a>
</div>

<script src="{{ asset('js/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/own-menu.js') }}?v={{ filemtime(public_path('js/own-menu.js')) }}"></script>
<script src="{{ asset('js/jquery.lighter.js') }}"></script>
<script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>

@stack('scripts')

<script>
// Disable Stellar parallax on mobile to prevent sub-banner shifting
if (window.innerWidth <= 767) {
  document.querySelectorAll('[data-stellar-background-ratio]').forEach(function(el) {
    el.removeAttribute('data-stellar-background-ratio');
    el.style.backgroundPosition = 'center center';
    el.style.backgroundAttachment = 'scroll';
  });
  // Also prevent jQuery stellar init from running on mobile
  if (window.jQuery) {
    jQuery(document).ready(function($) {
      if ($.stellar) {
        $.stellar('destroy');
      }
    });
  }
}

// ── SHARE PRODUCT LINK (shared for /store & /katalog) ──
window.copyShareProductLink = function(slug, btn, e) {
    if (e) { e.preventDefault(); e.stopPropagation(); }
    var referralCode = "{{ auth()->check() && auth()->user()->affiliate ? auth()->user()->affiliate->referral_code : '' }}";
    var shareUrl = '{{ url("/store/produk/") }}/' + slug + (referralCode ? '?ref=' + referralCode : '');
    var button = btn && btn instanceof Element ? btn : (event && event.currentTarget ? event.currentTarget : null);
    if (!button) return;
    var originalHTML = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin margin-right-5"></i>...';

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(shareUrl).then(function() {
            var toastFn = window.showToast || function(){};
            if (typeof showToast === 'function') showToast('Link produk berhasil disalin! Bagikan ke orang lain untuk dapat komisi.', 'success');
            button.disabled = false;
            button.innerHTML = originalHTML;
        }).catch(function() {
            fallbackCopyShare(shareUrl, button, originalHTML);
        });
    } else {
        fallbackCopyShare(shareUrl, button, originalHTML);
    }
};

function fallbackCopyShare(text, button, originalHTML) {
    var textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try { document.execCommand('copy'); } catch(err) {}
    document.body.removeChild(textarea);
    if (typeof showToast === 'function') showToast('Link produk berhasil disalin! Bagikan ke orang lain untuk dapat komisi.', 'success');
    button.disabled = false;
    button.innerHTML = originalHTML;
}
</script>

<!-- RAYBOT CHATBOT -->
@include('partials.raybot')

</body>
</html>
