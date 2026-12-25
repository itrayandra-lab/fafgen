<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'FAFGEN') — FAFGEN</title>
<link rel="icon" type="image/svg" href="/admin-assets/images/favicon.svg"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="apple-touch-icon" href="/img/fafgen/icon-180.png"/>

<!-- Bootstrap Core CSS -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

<!-- Custom CSS -->
<link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/ionicons.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
<link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
<link href="{{ asset('font/flaticon.css') }}" rel="stylesheet">

<script src="{{ asset('js/modernizr.js') }}"></script>

<link href="https://fonts.googleapis.com/css?family=Merriweather:300,400,700,900|Poppins:300,400,500,600,700|Nunito:300,400,500,600,700,800" rel="stylesheet">

@stack('styles')
<style>
/* Global mobile fix */
html,body{max-width:100vw;overflow-x:hidden}
/* Fix pagination */
.pagination { display:flex; list-style:none; padding:0; margin:20px 0; gap:5px; justify-content:center; flex-wrap:wrap; }
.pagination li a, .pagination li span { display:inline-block; padding:8px 14px; border:1px solid #ddd; color:#17140f; font-size:13px; line-height:1; }
.pagination li.active span, .pagination li span[aria-current] { background:#17140f; color:#fff; border-color:#17140f; }
.pagination li a:hover { background:#cfa95e; color:#17140f; border-color:#cfa95e; }
.pagination svg { width:12px !important; height:12px !important; display:inline !important; }
/* Fix sosmed icons di footer */
.about-footer div a { background:rgba(255,255,255,0.1) !important; color:#cfa95e !important; border:none !important; }
.about-footer div a:hover { background:#cfa95e !important; color:#17140f !important; }
header.sticky {
  transition: all 0.3s ease;
}
body.page-home header.sticky {
  position: absolute !important;
  width: 100%;
  background: transparent !important;
  box-shadow: none !important;
  z-index: 999;
}
body.page-home header.sticky .logo span { color: #fff; }
body.page-home header.sticky .navbar .nav li a { color: #fff !important; }
body.page-home header.sticky .nav-right .navbar-right li a { border-color: rgba(255,255,255,0.5) !important; color: #fff !important; }
body.page-home header.sticky .nav-right .navbar-right li a .c-no { background: #D4AF37 !important; color: #1a1a1a !important; }
body.page-home header.sticky.scrolled {
  position: fixed !important;
  background: rgba(255,255,255,0.97) !important;
  box-shadow: 0 2px 15px rgba(0,0,0,0.08) !important;
}
body.page-home header.sticky.scrolled .logo span { color: #17140f; }
body.page-home header.sticky.scrolled .navbar .nav li a { color: #17140f !important; }
body.page-home header.sticky.scrolled .nav-right .navbar-right li a { border-color: #17140f !important; color: #17140f !important; }
/* Scan line effect */
.scan-line {
  position: absolute;
  top: 0;
  left: 0;
  width: 45%;
  height: 3px;
  background: linear-gradient(90deg, transparent, rgba(212,175,55,0.6), transparent);
  animation: scanDown 4s ease-in-out infinite;
  pointer-events: none;
  box-shadow: 0 0 15px rgba(212,175,55,0.4), 0 0 30px rgba(212,175,55,0.2);
}
@keyframes scanDown {
  0% { top: 10%; opacity: 0; }
  10% { opacity: 1; }
  90% { opacity: 1; }
  100% { top: 85%; opacity: 0; }
}
/* Particle dots */
.hero-particles {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  pointer-events: none;
  overflow: hidden;
}
.hero-particles span {
  position: absolute;
  width: 4px; height: 4px;
  background: rgba(212,175,55,0.5);
  border-radius: 50%;
  animation: float 6s ease-in-out infinite;
}
.hero-particles span:nth-child(1) { top:20%; left:15%; animation-delay:0s; }
.hero-particles span:nth-child(2) { top:35%; left:25%; animation-delay:1s; }
.hero-particles span:nth-child(3) { top:55%; left:10%; animation-delay:2s; }
.hero-particles span:nth-child(4) { top:70%; left:30%; animation-delay:3s; }
.hero-particles span:nth-child(5) { top:25%; left:35%; animation-delay:1.5s; }
.hero-particles span:nth-child(6) { top:80%; left:20%; animation-delay:4s; }
@keyframes float {
  0%, 100% { transform: translateY(0) scale(1); opacity: 0.4; }
  50% { transform: translateY(-15px) scale(1.5); opacity: 1; }
}
@keyframes fadeInOut {
  0%, 100% { opacity: 0.5; }
  50% { opacity: 1; }
}
</style>
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
</head>
<body @yield('body-class') style="max-width:100vw;overflow-x:hidden">

<!-- LOADER -->
<div id="loader">
  <div class="position-center-center">
    <div class="ldr"></div>
  </div>
</div>

<!-- Wrap -->
<div id="wrap">

  <!-- header -->
  <header class="sticky">
    <div class="container-full">

      <!-- Logo -->
      <div class="logo">
        <a href="{{ url('/store') }}">
          @include('fafra.logo', ['size' => 20, 'dark' => false])
        </a>
      </div>

      <nav class="navbar ownmenu navbar-expand-lg">
        <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mx-auto">
            <li class="{{ request()->routeIs('shop.*') || request()->is('store') ? 'active' : '' }}">
              <a href="{{ url('/store') }}">{{ __('messages.shop_home') }}</a>
            </li>
            <li class="{{ request()->routeIs('shop.*') || request()->routeIs('catalog*') ? 'active' : '' }}">
              <a href="{{ route('shop.catalog') }}">{{ __('messages.catalog') }}</a>
            </li>
            <li class="{{ request()->routeIs('contact*') ? 'active' : '' }}">
              <a href="{{ route('contact.index') }}">{{ __('messages.contact') }}</a>
            </li>
          </ul>
        </div>

        <!-- Nav Right -->
        <div class="nav-right">
          <ul class="navbar-right">
            <li>
              <a href="{{ auth()->check() ? route('profile.index') : route('login') }}">
                <i class="lnr lnr-user"></i>
              </a>
            </li>
            <li>
              <a href="{{ route('cart.index') }}" style="position:relative;">
                <i class="lnr lnr-cart"></i>
                <span class="c-no" id="cart-count">{{ cartCount() }}</span>
              </a>
            </li>
            <li>
              <a href="javascript:void(0);" class="search-open">
                <i class="lnr lnr-magnifier"></i>
              </a>
              <div class="search-inside animated bounceInUp">
                <i class="icon-close search-close"></i>
                <div class="search-overlay"></div>
                <div class="position-center-center">
                  <div class="search">
                    <form action="{{ route('search') }}" method="GET">
                      <input type="search" name="q" placeholder="{{ __('messages.search_placeholder') }}" value="{{ request('q') }}">
                      <button type="submit"><i class="icon-magnifier"></i></button>
                    </form>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </nav>
    </div>
    <div class="clearfix"></div>
  </header>

  <!-- Flash Messages -->
  @if(session('success'))
  <div class="alert alert-success alert-dismissible" style="margin:0;border-radius:0;padding:10px 30px;background:#d4edda;border:none;border-left:4px solid #28a745;">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" style="top:8px;">&times;</button>
  </div>
  @endif
  @if(session('error'))
  <div class="alert alert-danger alert-dismissible" style="margin:0;border-radius:0;padding:10px 30px;background:#f8d7da;border:none;border-left:4px solid #dc3545;">
    {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" style="top:8px;">&times;</button>
  </div>
  @endif

  <!-- Main Content -->
  <main class="cd-main-content">
    @yield('content')
  </main>

  <!-- FOOTER -->
  @include('partials.footer')

  <!-- GO TO TOP -->
  <a href="#" class="cd-top"><i class="fa fa-angle-up"></i></a>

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
// Header scroll effect
window.addEventListener('scroll', function() {
  const header = document.querySelector('header.sticky');
  if (header) {
    if (window.scrollY > 80) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }
});
</script>
</body>
</html>
