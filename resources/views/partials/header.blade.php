  <style>
  /* ═══ Dropdown compact styling ═══ */
  .navbar-nav .dropdown-menu {
    border-radius: 10px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    border: 1px solid #f0f0f0;
    min-width: 220px;
    padding: 8px 0;
  }
  .navbar-nav .dropdown-menu li a {
    padding: 8px 16px !important;
    font-size: 13px !important;
    color: #444 !important;
    line-height: 1.4 !important;
  }
  .navbar-nav .dropdown-menu li a:hover {
    background: #fbf6ea !important;
    color: #8a6620 !important;
  }
  .navbar-nav .dropdown-menu li.divider {
    height: 1px;
    background: #f0f0f0;
    margin: 6px 0;
  }
  .navbar-nav .dropdown-menu li[style*="font-size:10px"] {
    padding: 4px 16px 2px !important;
    font-size: 10px !important;
    color: #999 !important;
    letter-spacing: 1px !important;
    text-transform: uppercase !important;
    font-weight: 600 !important;
    pointer-events: none;
  }

  /* ═══ Koleksi dropdown — clean mega menu ═══ */
  .koleksi-dropdown {
    padding: 8px 0 !important;
    min-width: 200px !important;
    max-width: 220px !important;
    border-radius: 10px !important;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12) !important;
    border: 1px solid #f0f0f0 !important;
  }
  /* Override semua li & a di dalam koleksi-dropdown */
  .koleksi-dropdown li {
    padding: 0 !important;
    margin: 0 !important;
    list-style: none !important;
    background: none !important;
    border: none !important;
    border-bottom: none !important;
  }
  .koleksi-dropdown li a {
    display: block !important;
    padding: 5px 16px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    color: #444 !important;
    line-height: 1.4 !important;
    text-transform: none !important;
    letter-spacing: 0 !important;
    background: none !important;
    white-space: nowrap !important;
  }
  .koleksi-dropdown li a:hover {
    background: #f8f1de !important;
    color: #a57c36 !important;
  }
  /* Semua produk - sedikit lebih bold */
  .koleksi-dropdown .kd-all a {
    font-weight: 700 !important;
    font-size: 11px !important;
    color: #222 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    padding-bottom: 8px !important;
    border-bottom: 1px solid #f0f0f0 !important;
    margin-bottom: 2px !important;
  }
  /* Label section */
  .koleksi-dropdown .kd-label {
    display: block !important;
    padding: 6px 16px 2px !important;
    font-size: 9px !important;
    font-weight: 700 !important;
    color: #bbb !important;
    text-transform: uppercase !important;
    letter-spacing: 1.2px !important;
    cursor: default !important;
  }
  /* Separator */
  .koleksi-dropdown .kd-sep {
    height: 1px !important;
    background: #f0f0f0 !important;
    margin: 4px 16px !important;
  }
  /* See all */
  .koleksi-dropdown .kd-footer a {
    font-weight: 700 !important;
    color: #a57c36 !important;
    font-size: 11px !important;
    padding-top: 8px !important;
    border-top: 1px solid #f0f0f0 !important;
    margin-top: 4px !important;
  }

  /* Hapus pseudo-element dari tema (::before & ::after) yang bikin garis kuning */
  .koleksi-dropdown li a:before,
  .koleksi-dropdown li a:after,
  .koleksi-dropdown li:before,
  .koleksi-dropdown li:after {
    display: none !important;
    content: none !important;
    background: none !important;
    border: none !important;
    width: 0 !important;
    height: 0 !important;
  }

  /* ═══ Navbar Styles ═══ */
  .navbar-nav {
    display: flex;
    align-items: center;
    height: 50px;
  }
  .navbar-nav > li > a {
    font-size: 12px !important;
    font-weight: 500 !important;
    padding: 0 15px !important;
    line-height: 50px !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
  }
  .navbar-nav > li {
    display: flex;
    align-items: center;
  }
  .navbar-nav > li:last-child > a {
    color: #a57c36 !important;
  }
  header.sticky .logo {
    display: flex;
    align-items: center;
    height: 50px;
  }
  header.sticky .logo a {
    font-size: 18px !important;
  }

  /* ─── DESKTOP HEADER (> 991px) ─── */
  @media (min-width: 992px) {
    header.sticky {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-start !important;
      padding: 0 30px !important;
      height: 70px !important;
      background: #fff !important;
    }
    header.sticky .container-full {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      width: 100% !important;
      max-width: 100% !important;
      padding: 0 !important;
      height: 70px !important;
      margin: 0 !important;
    }
    header.sticky .logo {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      height: 70px !important;
      margin: 0 20px 0 0 !important;
      padding: 0 !important;
      flex-shrink: 0 !important;
      float: none !important;
    }
    header.sticky .logo a {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      height: 100% !important;
      padding: 0 !important;
    }
    header.sticky .logo img {
      max-height: 50px !important;
      max-width: 150px !important;
      object-fit: contain !important;
      display: block !important;
    }
    header.sticky .logo span {
      line-height: 1 !important;
      display: flex !important;
      align-items: center !important;
      white-space: nowrap !important;
      height: 70px !important;
    }
    header.sticky #desktopNav {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      margin: 0 !important;
      padding: 0 !important;
      flex: 1 !important;
      float: none !important;
      border: none !important;
      height: 70px !important;
    }
    header.sticky #desktopNav .navbar-nav {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      height: 70px !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    header.sticky #desktopNav .navbar-nav > li {
      display: flex !important;
      align-items: center !important;
      height: 70px !important;
      margin: 0 !important;
      padding: 0 !important;
      float: none !important;
    }
    header.sticky #desktopNav .navbar-nav > li > a {
      display: flex !important;
      align-items: center !important;
      height: 70px !important;
      line-height: 70px !important;
      padding: 0 15px !important;
      margin: 0 !important;
      float: none !important;
    }
    header.sticky .nav-right {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      margin: 0 !important;
      padding: 0 !important;
      margin-left: auto !important;
      flex-shrink: 0 !important;
      height: 70px !important;
      float: none !important;
    }
    header.sticky .nav-right .navbar-right {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      height: 70px !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    header.sticky .nav-right .navbar-right > li {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      height: 70px !important;
      margin: 0 5px !important;
      padding: 0 !important;
      float: none !important;
    }
    header.sticky .nav-right .navbar-right > li > a {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 38px !important;
      height: 38px !important;
      padding: 0 !important;
      margin: 0 !important;
      float: none !important;
      border-radius: 50% !important;
      border: 1.5px solid #e5e7eb !important;
    }
  }

  /* Tombol hamburger hanya untuk HP; di desktop tampil sebagai kotak kecil yang nyasar */
  @media (min-width: 992px) {
    #mobileNavToggle { display: none !important; }
  }

  /* ─── MOBILE HEADER (≤991px) ─── */
  /* Sembunyikan elemen drawer di desktop */
  #mobileDrawer, #mobileNavBackdrop,
  #mobileNavClose { display: none; }

  /* Drawer pill styles */
  .drawer-pill {
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 600; padding: 7px 10px;
    border-radius: 8px; text-decoration: none; border: none; cursor: pointer;
    color: #374151; background: #f3f4f6; flex: 1; min-width: 64px; text-align: center;
  }
  .drawer-pill-gold  { color: #d97706 !important; background: #fef3c7 !important; }
  .drawer-pill-blue  { color: #765717 !important; background: #f8f1de !important; }
  .drawer-pill-red   { color: #dc2626 !important; background: #fef2f2 !important; }
  .drawer-link {
    display: flex; align-items: center; justify-content: space-between;
    padding: 15px 24px; font-size: 14px; font-weight: 600; color: #1f2937;
    text-decoration: none; border-bottom: 1px solid #f3f4f6;
    text-transform: uppercase; letter-spacing: 0.3px;
    background: transparent; border-left: none; border-right: none; border-top: none;
    width: 100%; cursor: pointer; font-family: inherit;
  }
  .drawer-link:hover, .drawer-link.active { color: #17140f !important; background: #f8f1de !important; }
  .drawer-accordion-btn { border-bottom: 1px solid #f3f4f6 !important; }
  .drawer-accordion-body {
    display: none; background: #f9fafb;
    border-bottom: 1px solid #f3f4f6;
    padding: 4px 0 8px 0;
  }
  .drawer-accordion.open .drawer-accordion-body { display: block; }
  .drawer-accordion.open .drawer-accordion-btn svg { transform: rotate(180deg); }
  .drawer-sub-link {
    display: block; padding: 9px 24px 9px 36px;
    font-size: 13px; font-weight: 500; color: #374151;
    text-decoration: none; text-transform: none; letter-spacing: 0;
  }
  .drawer-sub-link:hover { color: #17140f; background: #f8f1de; }
  .drawer-guide {
    display: flex; align-items: center; gap: 12px; margin: 14px 16px 6px;
    padding: 12px 14px; border-radius: 14px; background: #cfa95e; color: #17140f;
    text-decoration: none; font-family: inherit;
  }
  .drawer-guide .gi { flex: none; width: 36px; height: 36px; border-radius: 10px; background: #17140f; color: #cfa95e; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 700; }
  .drawer-guide .gt { font-size: 14px; font-weight: 700; line-height: 1.3; }
  .drawer-guide .gs { font-size: 12px; font-weight: 500; opacity: .8; line-height: 1.4; }
  .drawer-lang { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 24px 10px; border-top: 1px solid #f3f4f6; margin-top: 8px; }
  .drawer-lang .lb { font-size: 13px; font-weight: 600; color: #4b5563; }
  .drawer-lang .lp { display: flex; gap: 6px; }
  .drawer-lang .lp a { min-width: 46px; text-align: center; padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; text-decoration: none; border: 1.5px solid #d9dde3; color: #17140f; background: #fff; }
  .drawer-lang .lp a.on { background: #17140f; border-color: #17140f; color: #fff; }
  .drawer-sub-label {
    padding: 8px 24px 3px 36px; font-size: 10px; font-weight: 700;
    color: #aaa; text-transform: uppercase; letter-spacing: 1px;
  }

  @media (max-width: 991px) {

    /* 1 ── Header: satu baris flex 56px */
    header.sticky {
      position: sticky !important; top: 0 !important;
      z-index: 9990 !important; background: #fff !important;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08) !important;
    }
    header.sticky .container-full {
      display: flex !important; flex-direction: row !important;
      align-items: center !important; justify-content: space-between !important;
      padding: 0 16px !important; height: 56px !important;
      min-height: 56px !important; max-height: 56px !important;
      flex-wrap: nowrap !important;
    }

    /* 2 ── Logo: kiri */
    header.sticky .logo {
      display: flex !important; align-items: center !important;
      height: 56px !important; width: auto !important;
      margin: 0 !important; border: none !important;
      overflow: visible !important; flex-shrink: 0 !important;
    }
    header.sticky .logo::before,
    header.sticky .logo::after { display: none !important; }
    header.sticky .logo span { font-size: 16px !important; font-weight: 800 !important; line-height: 1 !important; }
    header.sticky .logo img  { height: 32px !important; width: auto !important; }

    /* 3 ── Navbar: flex row kanan */
    header.sticky #desktopNav {
      display: flex !important; flex-direction: row !important;
      align-items: center !important; justify-content: flex-end !important;
      gap: 6px !important; flex: 1 !important;
      padding: 0 !important; margin: 0 !important;
      min-height: 0 !important; height: 56px !important;
      position: static !important; width: auto !important;
    }
    /* Desktop nav menu: sembunyikan di mobile */
    #desktopNavMenu { display: none !important; }
    /* 4 ── Nav-right icons */
    .nav-right {
      display: flex !important; align-items: center !important;
      gap: 6px !important; position: static !important;
      top: auto !important; right: auto !important;
      height: 56px !important; flex-shrink: 0 !important;
    }
    .nav-right .navbar-right {
      display: flex !important; align-items: center !important;
      gap: 6px !important; list-style: none !important;
      margin: 0 !important; padding: 0 !important; height: 56px !important;
    }
    .nav-right .navbar-right > li {
      display: flex !important; align-items: center !important;
      width: auto !important; height: 56px !important;
      padding: 0 !important; margin: 0 !important;
    }
    .nav-right .navbar-right > li > a {
      display: flex !important; align-items: center !important;
      justify-content: center !important; width: 38px !important;
      height: 38px !important; border-radius: 50% !important;
      border: 1.5px solid #e5e7eb !important; color: #374151 !important;
      font-size: 15px !important; position: relative !important;
      padding: 0 !important; line-height: 1 !important;
    }
    .nav-right .navbar-right > li > a .c-no {
      position: absolute !important; top: -4px !important; right: -4px !important;
      width: 18px !important; height: 18px !important;
      border-radius: 50% !important; background: #17140f !important;
      color: #fff !important; font-size: 10px !important;
      line-height: 18px !important; text-align: center !important;
    }
    .nav-right .search-inside { display: none !important; }
    .nav-right .search-inside.mobile-search-open { display: flex !important; }
    .nav-right .search-inside.mobile-search-open {
      position: fixed !important; top: 0 !important; left: 0 !important;
      width: 100vw !important; height: 100vh !important;
      z-index: 99999 !important; background: rgba(0,0,0,0.85) !important;
    }
    .nav-right .search-inside.mobile-search-open .search {
      width: 90vw !important; max-width: 480px !important;
    }
    .nav-right .search-inside.mobile-search-open .search input {
      font-size: 16px !important; height: 48px !important;
    }
    .nav-right .search-inside.mobile-search-open .search button {
      width: 48px !important; height: 48px !important;
    }

    /* 5 ── Hamburger */
    #mobileNavToggle {
      display: flex !important; align-items: center !important;
      justify-content: center !important; width: 38px !important;
      height: 38px !important; border-radius: 8px !important;
      border: 1.5px solid #e5e7eb !important; background: #fff !important;
      cursor: pointer !important; flex-shrink: 0 !important;
      padding: 0 !important; position: static !important;
      left: auto !important; top: auto !important;
    }
    .navbar-toggler { display: none !important; }
    #mobileNavToggle span {
      display: block !important; width: 18px !important; height: 2px !important;
      background: #374151 !important; border-radius: 2px !important; position: relative !important;
    }
    #mobileNavToggle span::before,
    #mobileNavToggle span::after {
      content: '' !important; display: block !important;
      position: absolute !important; width: 18px !important; height: 2px !important;
      background: #374151 !important; border-radius: 2px !important; left: 0 !important;
    }
    #mobileNavToggle span::before { top: -5px !important; }
    #mobileNavToggle span::after  { top:  5px !important; }

    /* 6 ── Drawer: SEPENUHNYA terpisah dari header */
    #mobileDrawer {
      display: block !important;
      position: fixed !important; top: 0 !important; left: -100% !important;
      width: 82% !important; max-width: 320px !important;
      height: 100vh !important; background: #fff !important;
      z-index: 99999 !important; overflow-y: auto !important; overflow-x: hidden !important;
      transition: left 0.28s cubic-bezier(0.4,0,0.2,1) !important;
      box-shadow: none !important; padding: 0 !important;
    }
    #mobileDrawer.open {
      left: 0 !important;
      box-shadow: 8px 0 32px rgba(0,0,0,0.2) !important;
    }

    /* 7 ── Backdrop */
    #mobileNavBackdrop {
      display: none !important; position: fixed !important;
      top: 0 !important; left: 0 !important;
      width: 100vw !important; height: 100vh !important;
      background: rgba(0,0,0,0.5) !important; z-index: 99998 !important; cursor: pointer !important;
    }
    #mobileNavBackdrop.open { display: block !important; }

    /* 8 ── Drawer internals */
    #mobileNavClose {
      display: flex !important; position: absolute !important;
      top: 14px !important; right: 14px !important;
      width: 32px !important; height: 32px !important;
      border: none !important; background: #f3f4f6 !important;
      border-radius: 50% !important; font-size: 15px !important;
      cursor: pointer !important; color: #6b7280 !important;
      z-index: 10 !important; align-items: center !important;
      justify-content: center !important; line-height: 1 !important;
    }
    #drawerUserPanel {
      padding: 52px 20px 16px; border-bottom: 2px solid #f3f4f6;
    }
    #drawerNav { padding-bottom: 40px; }

    /* 8a ── Plugin sticky tema mengunci tinggi pembungkus saat halaman baru dimuat (header masih
          terlipat/tinggi), sehingga muncul celah kosong di bawah header. Jadikan pembungkus
          itu sendiri yang menempel, dengan tinggi mengikuti isinya. */
    #siteHeader-sticky-wrapper {
      height: auto !important; position: sticky !important; top: 0 !important; z-index: 9990 !important;
    }
    header.sticky {
      position: static !important;
      /* tema memberi header min-height 110px + padding 10px, padahal isinya cuma 56px */
      height: auto !important; min-height: 0 !important; padding: 0 !important;
    }

    /* 8b ── Cegah hamburger turun ke baris kedua: Bootstrap .navbar memakai flex-wrap */
    header.sticky #desktopNav { flex-wrap: nowrap !important; min-width: 0 !important; }
    header.sticky .logo { min-width: 0 !important; flex-shrink: 1 !important; }
    /* Sejajarkan secara vertikal: tema memberi .nav-right margin-top 11px dan logo punya jarak baris */
    .nav-right { margin-top: 0 !important; }
    header.sticky .logo a { display: flex !important; align-items: center !important; line-height: 1 !important; }
    header.sticky .logo span {
      font-size: 15px !important; letter-spacing: .4px !important;
      white-space: nowrap !important;
    }

    /* 9 ── Top bar: sembunyikan di mobile */
    .top-bar { display: none !important; }
  }

  /* HP kecil: rapatkan tombol agar logo + 4 tombol muat satu baris */
  @media (max-width: 420px) {
    header.sticky .container-full { padding: 0 12px !important; }
    header.sticky #desktopNav,
    .nav-right,
    .nav-right .navbar-right { gap: 4px !important; }
    .nav-right .navbar-right > li > a { width: 34px !important; height: 34px !important; font-size: 14px !important; }
    #mobileNavToggle { width: 34px !important; height: 34px !important; }
    header.sticky .logo span { font-size: 14px !important; letter-spacing: .2px !important; }
  }

  /* ═══ Dashboard Navigation - untuk affiliate/dropshipper ═══ */
  .dashboard-nav {
    background: #f8f9fa;
    border-bottom: 1px solid #eee;
    padding: 12px 0;
    margin-bottom: 20px;
  }
  .dashboard-nav ul {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 24px;
    align-items: center;
  }
  .dashboard-nav ul li a {
    font-size: 13px;
    font-weight: 500;
    color: #555;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.2s;
  }
  .dashboard-nav ul li a:hover,
  .dashboard-nav ul li a.active {
    color: #a57c36;
    background: #e8f5f0;
  }
  .dashboard-nav .nav-right {
    margin-left: auto;
  }
  .dashboard-nav .nav-right a {
    font-size: 12px;
    color: #999;
  }
  .dashboard-nav .nav-right a:hover {
    color: #dc3545;
  }

  /* ═══ Desktop Top Bar Styles ═══ */
  .top-bar {
    background: rgba(0, 0, 0, 0.95);
    height: 40px !important;
  }
  .top-bar .container-full {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 40px;
  }
  .top-bar p {
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
  }
  .top-bar p i {
    font-size: 11px;
  }
  .top-bar .login-info {
    display: flex;
    align-items: center;
  }
  .top-bar .login-info ul {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
  }
  .top-bar .login-info li {
    display: flex;
    align-items: center;
    font-size: 11px;
  }
  .top-bar .login-info li a,
  .top-bar .login-info li button {
    white-space: nowrap;
  }

  /* ─── MOBILE TOP BAR ─── */
  @media (max-width: 767px) {
    .top-bar {
      display: none !important;
    }
  }
  </style>

  <!-- TOP BAR -->
  @if(setting('store_top_bar_show', '1') !== '0')
  <div class="top-bar">
    <div class="container-full">
      <p class="top-bar-email">
        @if(setting('store_header_email'))
          <i class="icon-envelope"></i> <a href="mailto:{{ setting('store_header_email') }}" style="color:rgba(255,255,255,0.7);text-decoration:none;">{{ setting('store_header_email') }}</a>
        @endif
        @if(setting('store_header_phone'))
          <span style="margin-left:8px;color:rgba(255,255,255,0.6);">|</span>
          <span style="margin-left:8px;"><a href="tel:{{ setting('store_header_phone') }}" style="color:rgba(255,255,255,0.7);text-decoration:none;">{{ setting('store_header_phone') }}</a></span>
        @endif
        @if(setting('store_header_wa_link'))
          <span style="margin-left:8px;"><a href="{{ setting('store_header_wa_link') }}" target="_blank" style="color:#25D366;text-decoration:none;font-weight:600;">WA</a></span>
        @endif
        <span style="margin-left:12px;">
          <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}"
             style="color:rgba(255,255,255,0.7);text-decoration:none;font-size:11px;font-weight:600;border:1px solid rgba(255,255,255,0.25);padding:2px 8px;border-radius:4px;">
            {{ strtoupper(app()->getLocale()) }}
          </a>
          <a href="{{ route('guide.index') }}" style="margin-left:8px;color:#cfa95e;text-decoration:none;font-size:11px;font-weight:600;">Panduan</a>
          @auth
            @php
              $modeService = app(\App\Services\ModeService::class);
              $availableModes = $modeService->getAvailableModes(auth()->user());
            @endphp
            @if(count($availableModes) > 1)
              <span style="margin-left:8px;">
                <x-mode-switcher />
              </span>
            @endif
          @endauth
        </span>
      </p>
      @if(auth()->check() && auth()->user()->isAffiliate() && auth()->user()->active_mode === 'affiliate')
        @php
          $affiliate = auth()->user()->affiliate;
          $tierDisplay = $affiliate->tier === 'distributor'
            ? 'FAFGEN Distributor'
            : 'FAFGEN Affiliate';
        @endphp
        <p class="call"><i class="fa fa-star"></i> Dashboard — {{ $tierDisplay }}</p>
      @elseif(auth()->check() && auth()->user()->active_mode === 'dropshipper')
        <p class="call"><i class="fa fa-cube"></i> Mode Dropshipper</p>
      @elseif(auth()->check() && auth()->user()->active_mode === 'employee')
        <p class="call"><i class="fa fa-user"></i> Mode Karyawan</p>
      @else
        @if(\App\Services\Fafra\Plan::enabled())<p class="call"><a href="{{ route('join') }}" class="top-join">Jadi Mitra FAFGEN &middot; Daftar gratis hari ini</a></p>@else<p class="call"><i class="icon-call-in"></i> FAFGEN — Beauty &amp; Wellness</p>@endif
      @endif
      <div class="login-info">
        <ul>
          @auth
            <li class="user-name-mobile"><a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : app(\App\Services\ModeService::class)->accountUrl(auth()->user()) }}">{{ auth()->user()->name }}</a></li>
            @if(auth()->user()->active_mode === 'affiliate' && auth()->user()->isAffiliate())
              @if(auth()->user()->affiliate->tier === 'distributor')
              <li><a href="{{ route('distributor.dashboard') }}" style="font-weight:600;">{{ strtoupper(__('messages.dashboard')) }}</a></li>
              @else
              <li><a href="{{ route('affiliate.dashboard') }}" style="font-weight:600;">{{ strtoupper(__('messages.dashboard')) }}</a></li>
              @endif
            @elseif(auth()->user()->active_mode === 'dropshipper' && auth()->user()->isDropshipper())
              <li><a href="{{ route('dropship.dashboard') }}" style="font-weight:600;">{{ strtoupper('Dashboard Dropshipper') }}</a></li>
            @endif
              <li><a href="{{ route('orders.index') }}">{{ strtoupper(__('messages.my_orders')) }}</a></li>
              <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">@csrf
                  <button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.7);cursor:pointer;font-size:12px;padding:0;line-height:50px;">{{ strtoupper(__('messages.sign_out')) }}</button>
                </form>
              </li>
          @else
            <li><a href="{{ route('login') }}" style="font-weight:700;">{{ strtoupper(__('messages.sign_in')) }}</a> <span style="color:rgba(255,255,255,0.4);margin:0 4px;">/</span> <a href="{{ route('register') }}" style="font-weight:700;">{{ strtoupper(__('messages.sign_up')) }}</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </div>
  @endif

  <!-- HEADER -->
  <header class="sticky" id="siteHeader">
    <div class="container-full">

      {{-- LOGO --}}
      <div class="logo">
        <a href="{{ setting('store_logo_url', '/store') }}">
          @if(setting('store_logo_type') === 'image' && setting('store_logo_image'))
            <img src="{{ asset('storage/' . setting('store_logo_image')) }}" alt="{{ setting('store_logo_text', 'FAFGEN') }}" style="height:36px;max-width:150px;object-fit:contain;">
          @else
            @include('fafra.logo', ['size' => 21, 'dark' => false])
          @endif
        </a>
      </div>

      {{-- DESKTOP NAV (hidden on mobile via CSS) --}}
      <nav class="navbar ownmenu navbar-expand-lg" id="desktopNav">
        <div id="desktopNavMenu">
          <ul class="navbar-nav mx-auto">

            @php
              $navRaw = setting('store_nav_visibility');
              $navVis = is_string($navRaw) ? json_decode($navRaw, true) : ($navRaw ?? []);
              if (!is_array($navVis)) $navVis = [];
              $navVisible = fn($key, $default = true) => ($navVis[$key] ?? $default) !== false;
            @endphp

            @if($navVisible('home'))
            <li class="{{ request()->is('store') ? 'active' : '' }}">
              <a href="{{ url('/store') }}">{{ __('messages.home') }}</a>
            </li>
            @endif

            @if($navVisible('koleksi', true) && \App\Services\Fafra\Plan::enabled())
            @include('fafra.megamenu')
            @elseif($navVisible('koleksi', true))
            <li class="dropdown {{ request()->is('store/katalog*') ? 'active' : '' }}">
              <a href="{{ route('shop.catalog') }}" class="dropdown-toggle" data-toggle="dropdown">{{ __('messages.collection') }}</a>
              <ul class="dropdown-menu koleksi-dropdown">
                <li class="kd-all"><a href="{{ route('shop.catalog') }}">{{ __('messages.all_products') }}</a></li>
                @if($navNeeds->count())
                <li><span class="kd-label">{{ __('messages.by_needs') }}</span></li>
                @foreach($navNeeds as $need)
                <li><a href="{{ route('shop.catalog', ['needs' => $need->slug]) }}">{{ $need->name }}</a></li>
                @endforeach
                <li class="kd-sep"></li>
                @else
                <li class="kd-sep"></li>
                @endif
                <li><span class="kd-label">{{ __('messages.by_brand') }}</span></li>
                @php $navCats = \App\Models\Ecommerce\Category::where('status','active')->orderBy('name')->take(4)->get(); @endphp
                @foreach($navCats as $cat)
                <li><a href="{{ route('shop.catalog', ['kategori' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                @endforeach
                <li class="kd-footer"><a href="{{ route('shop.catalog') }}">{{ __('messages.see_all') }} →</a></li>
              </ul>
            </li>
            @endif

            @php
              $customNavLinksRaw = setting('store_nav_custom_links');
              $customNavLinks = [];
              if ($customNavLinksRaw) {
                $decoded = json_decode($customNavLinksRaw, true);
                if (is_array($decoded)) {
                  usort($decoded, fn($a,$b) => ($a['position']??99)<=>($b['position']??99));
                  $customNavLinks = $decoded;
                }
              }
            @endphp
            @foreach($customNavLinks as $link)
              @if($link['active'] ?? true)
                @if(!empty($link['children']))
                <li class="dropdown">
                  <a href="{{ $link['url']??'#' }}" class="dropdown-toggle" data-toggle="dropdown">{{ $link['label']??'' }}</a>
                  <ul class="dropdown-menu koleksi-dropdown">
                    @foreach($link['children'] as $child)
                      @if(!empty($child['label']) && !empty($child['url']))
                      <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                      @endif
                    @endforeach
                  </ul>
                </li>
                @else
                <li><a href="{{ $link['url']??'#' }}">{{ $link['label']??'' }}</a></li>
                @endif
              @endif
            @endforeach

            @if(\App\Services\Fafra\Plan::enabled())
              @foreach(['promo' => 'Promo', 'bundles' => 'Paket', 'catalogue' => 'E-Katalog', 'finder' => 'Cari Mitra'] as $route => $label)
              <li class="{{ request()->routeIs($route) ? 'active' : '' }}"><a href="{{ route($route) }}">{{ $label }}</a></li>
              @endforeach
            @endif

            @if($navVisible('kontak', true))
            <li><a href="{{ route('contact.index') }}">{{ __('messages.contact') }}</a></li>
            @endif

            @if($navVisible('panduan', true))
            <li class="{{ request()->is('panduan') ? 'active' : '' }}"><a href="{{ route('guide.index') }}">Panduan</a></li>
            @endif

            @php
              $partnerIsAdmin = auth()->check() && in_array(auth()->user()->role, ['admin','super_admin']);
              $canJoinDropship = feature('dropship') && $navVisible('jual_sekarang', true) && !$partnerIsAdmin && !(auth()->check() && auth()->user()->isDropshipper());
              $canJoinAffiliate = $navVisible('join_affiliate', true) && !$partnerIsAdmin && !(auth()->check() && auth()->user()->isAffiliate());
            @endphp
            @if($canJoinDropship || $canJoinAffiliate || (!feature('dropship') && !$partnerIsAdmin))
            <li class="dropdown">
              <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" style="color:#a57c36;font-weight:700;">Gabung Mitra</a>
              <ul class="dropdown-menu koleksi-dropdown">
                @if($canJoinDropship)
                <li><a href="{{ route('dropship.register') }}">{{ __('messages.join_dropshipper') }}</a></li>
                @elseif(!feature('dropship') && !$partnerIsAdmin)
                <li><a href="javascript:void(0);" style="opacity:.55;cursor:default;">Dropshipper · segera hadir</a></li>
                @endif
                @if($canJoinAffiliate)
                <li><a href="{{ route('partner.affiliate.register') }}">{{ __('messages.join_affiliate') }}</a></li>
                @endif
              </ul>
            </li>
            @endif

          </ul>
        </div>

        {{-- NAV RIGHT: icons --}}
        <div class="nav-right">
          <ul class="navbar-right">
            <li>
              <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('profile.index')) : route('login') }}">
                <i class="lnr lnr-user"></i>
              </a>
            </li>
            <li>
              <a href="{{ route('cart.index') }}">
                <i class="lnr lnr-cart"></i>
                <span class="c-no" id="cart-count">{{ cartCount() }}</span>
              </a>
            </li>
            <li>
              <a href="javascript:void(0);" class="search-open"><i class="lnr lnr-magnifier"></i></a>
              <div class="search-inside animated bounceInUp">
                <i class="icon-close search-close"></i>
                <div class="search-overlay"></div>
                <div class="position-center-center">
                  <div class="search">
                    <form action="{{ route('shop.search') }}" method="GET">
                      <input type="search" name="q" placeholder="{{ __('messages.search_placeholder') }}" value="{{ is_string(request('q')) ? request('q') : '' }}">
                      <button type="submit"><i class="icon-magnifier"></i></button>
                    </form>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>

        {{-- HAMBURGER BUTTON (mobile only) --}}
        <button id="mobileNavToggle" type="button" aria-label="Open menu" aria-expanded="false">
          <span></span>
        </button>

      </nav>
    </div>
  </header>

  {{-- ═══ MOBILE DRAWER (completely separate from header, outside Bootstrap) ═══ --}}
  <div id="mobileNavBackdrop"></div>
  <div id="mobileDrawer" role="dialog" aria-label="Menu navigasi">

    {{-- Close button --}}
    <button id="mobileNavClose" type="button" aria-label="Tutup menu">✕</button>

    {{-- User panel --}}
    <div id="drawerUserPanel">
      @auth
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
        <div style="width:40px;height:40px;border-radius:50%;background:#e5e7eb;display:flex;align-items:center;justify-content:center;font-size:17px;font-weight:700;color:#374151;flex-shrink:0;">
          {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
        <div style="min-width:0;">
          <div style="font-size:14px;font-weight:700;color:#111;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
          <div style="font-size:11px;color:#9ca3af;">{{ auth()->user()->email }}</div>
          @php
            $__ms = app(\App\Services\ModeService::class);
            $__effective = $__ms->effectiveMode(auth()->user());
            $__modes = $__ms->getAvailableModes(auth()->user());
          @endphp
          @if($__effective !== 'customer')<div style="font-size:11px;color:#765717;font-weight:700;">Mode {{ $__ms->getModeInfo($__effective)['label'] }}</div>@endif
        </div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
        <a href="{{ route('profile.index') }}" class="drawer-pill">{{ __('messages.profile') }}</a>
        <a href="{{ route('orders.index') }}" class="drawer-pill">{{ __('messages.orders') }}</a>
        @if(auth()->user()->active_mode==='affiliate' && auth()->user()->isAffiliate())
          @php $dist = auth()->user()->affiliate->tier==='distributor'; @endphp
          <a href="{{ $dist ? route('distributor.dashboard') : route('affiliate.dashboard') }}" class="drawer-pill drawer-pill-gold">{{ __('messages.dashboard') }}</a>
        @elseif(auth()->user()->active_mode==='dropshipper' && auth()->user()->isDropshipper())
          <a href="{{ route('dropship.dashboard') }}" class="drawer-pill drawer-pill-blue">{{ __('messages.dashboard') }}</a>
        @elseif($__effective === 'employee' && auth()->user()->isActiveEmployee())
          <a href="{{ route('employee.content-creator.dashboard') }}" class="drawer-pill drawer-pill-gold">{{ __('messages.dashboard') }}</a>
        @endif
        @if(count($__modes) > 1)
          <a href="{{ route('mode.switcher') }}" class="drawer-pill">Ganti mode</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" style="display:contents;">@csrf
          <button type="submit" class="drawer-pill drawer-pill-red">{{ __('messages.logout') }}</button>
        </form>
      </div>
      @else
      <div style="display:flex;gap:10px;">
        <a href="{{ route('login') }}" style="flex:1;text-align:center;font-size:14px;font-weight:700;color:#fff;background:#17140f;padding:10px 0;border-radius:10px;text-decoration:none;">{{ __('messages.sign_in_button') }}</a>
        <a href="{{ route('register') }}" style="flex:1;text-align:center;font-size:14px;font-weight:700;color:#17140f;background:#cfa95e;padding:10px 0;border-radius:10px;text-decoration:none;">{{ __('messages.sign_up_button') }}</a>
      </div>
      @endauth
    </div>

    <a href="{{ route('guide.index') }}" class="drawer-guide">
      <span class="gi">?</span>
      <span><span class="gt">Panduan Penggunaan</span><br><span class="gs">Cara belanja, jualan, dan komisi</span></span>
    </a>

    {{-- Nav links --}}
    <nav id="drawerNav">
      @php
        $navRaw2 = setting('store_nav_visibility');
        $navVis2 = is_string($navRaw2) ? json_decode($navRaw2,true) : ($navRaw2??[]);
        if(!is_array($navVis2)) $navVis2=[];
        $nv2 = fn($k,$d=true) => ($navVis2[$k]??$d)!==false;
      @endphp

      @if($nv2('home'))
      <a href="{{ url('/store') }}" class="drawer-link {{ request()->is('store') ? 'active' : '' }}">{{ __('messages.home') }}</a>
      @endif

      @if($nv2('koleksi',true))
      <div class="drawer-accordion">
        <button class="drawer-link drawer-accordion-btn" type="button">
          {{ __('messages.collection') }}
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="drawer-accordion-body">
          <a href="{{ route('shop.catalog') }}" class="drawer-sub-link">{{ __('messages.all_products_drawer') }}</a>
          @if($navNeeds->count())
          <div class="drawer-sub-label">{{ __('messages.needs_label') }}</div>
          @foreach($navNeeds as $need)
          <a href="{{ route('shop.catalog',['needs'=>$need->slug]) }}" class="drawer-sub-link">{{ $need->name }}</a>
          @endforeach
          @endif
          @php $dCats = \App\Models\Ecommerce\Category::where('status','active')->orderBy('name')->take(4)->get(); @endphp
          @if($dCats->count())
          <div class="drawer-sub-label">{{ __('messages.brand_label') }}</div>
          @foreach($dCats as $c)
          <a href="{{ route('shop.catalog',['kategori'=>$c->slug]) }}" class="drawer-sub-link">{{ $c->name }}</a>
          @endforeach
          @endif
        </div>
      </div>
      @endif

      @php
        $cLinks = [];
        $cRaw = setting('store_nav_custom_links');
        if($cRaw){ $cd=json_decode($cRaw,true); if(is_array($cd)){ usort($cd,fn($a,$b)=>($a['position']??99)<=>($b['position']??99)); $cLinks=$cd; } }
      @endphp
      @foreach($cLinks as $cl)
        @if($cl['active']??true)
          @if(!empty($cl['children']))
          <div class="drawer-accordion">
            <button class="drawer-link drawer-accordion-btn" type="button">
              {{ $cl['label']??'' }}
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="drawer-accordion-body">
              @foreach($cl['children'] as $ch)
                @if(!empty($ch['label'])&&!empty($ch['url']))
                <a href="{{ $ch['url'] }}" class="drawer-sub-link">{{ $ch['label'] }}</a>
                @endif
              @endforeach
            </div>
          </div>
          @else
          <a href="{{ $cl['url']??'#' }}" class="drawer-link">{{ $cl['label']??'' }}</a>
          @endif
        @endif
      @endforeach

      @if($nv2('kontak',true))
      @if(\App\Services\Fafra\Plan::enabled())
        @foreach(['promo' => 'Promo', 'bundles' => 'Paket Hemat', 'catalogue' => 'E-Katalog', 'finder' => 'Cari Mitra', 'join' => 'Gabung Mitra'] as $route => $label)
        <a href="{{ route($route) }}" class="drawer-link">{{ $label }}</a>
        @endforeach
      @endif
      <a href="{{ route('contact.index') }}" class="drawer-link">{{ __('messages.contact') }}</a>
      @endif


      @php
        $dIsAdmin = auth()->check() && in_array(auth()->user()->role,['admin','super_admin']);
        $dJoinDrop = $nv2('jual_sekarang',true) && !$dIsAdmin && !(auth()->check() && auth()->user()->isDropshipper());
        $dJoinAff = $nv2('join_affiliate',true) && !$dIsAdmin && !(auth()->check() && auth()->user()->isAffiliate());
      @endphp
      @if($dJoinDrop || $dJoinAff)
      <div class="drawer-accordion">
        <button class="drawer-link drawer-accordion-btn" type="button">
          Gabung Mitra
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="drawer-accordion-body">
          @if($dJoinDrop)
          <a href="{{ route('dropship.register') }}" class="drawer-sub-link">{{ __('messages.join_dropshipper') }}</a>
          @endif
          @if($dJoinAff)
          <a href="{{ route('partner.affiliate.register') }}" class="drawer-sub-link">{{ __('messages.join_affiliate') }}</a>
          @endif
        </div>
      </div>
      @endif

    </nav>

    <div class="drawer-lang">
      <span class="lb">Bahasa / Language</span>
      <span class="lp">
        <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'on' : '' }}">ID</a>
        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">EN</a>
      </span>
    </div>
  </div>

  <script>
  (function(){
    var btn      = document.getElementById('mobileNavToggle');
    var drawer   = document.getElementById('mobileDrawer');
    var backdrop = document.getElementById('mobileNavBackdrop');
    var closeBtn = document.getElementById('mobileNavClose');
    if(!btn||!drawer) return;

    function open(){
      drawer.classList.add('open');
      backdrop.classList.add('open');
      document.body.style.overflow='hidden';
      btn.setAttribute('aria-expanded','true');
    }
    function close(){
      drawer.classList.remove('open');
      backdrop.classList.remove('open');
      document.body.style.overflow='';
      btn.setAttribute('aria-expanded','false');
    }

    btn.addEventListener('click', function(e){ e.stopPropagation(); drawer.classList.contains('open')?close():open(); });
    if(closeBtn) closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', function(e){ if(e.key==='Escape') close(); });
    window.addEventListener('resize', function(){ if(window.innerWidth>991) close(); });

    // Accordion
    document.querySelectorAll('.drawer-accordion-btn').forEach(function(b){
      b.addEventListener('click', function(){
        var acc = this.closest('.drawer-accordion');
        var isOpen = acc.classList.contains('open');
        document.querySelectorAll('.drawer-accordion.open').forEach(function(el){ el.classList.remove('open'); });
        if(!isOpen) acc.classList.add('open');
      });
    });

    // Mobile search toggle
    document.querySelectorAll('.search-open').forEach(function(btn){
      btn.addEventListener('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        var searchInside = document.querySelector('.search-inside');
        if (searchInside) {
          var isOpen = searchInside.classList.contains('mobile-search-open');
          if (isOpen) {
            searchInside.classList.remove('mobile-search-open');
          } else {
            searchInside.classList.add('mobile-search-open');
          }
        }
      });
    });
    document.querySelectorAll('.search-close').forEach(function(btn){
      btn.addEventListener('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        var searchInside = document.querySelector('.search-inside');
        if (searchInside) searchInside.classList.remove('mobile-search-open');
      });
    });
    document.querySelectorAll('.search-overlay').forEach(function(el){
      el.addEventListener('click', function(){
        var searchInside = document.querySelector('.search-inside');
        if (searchInside) searchInside.classList.remove('mobile-search-open');
      });
    });
  })();
  </script>
