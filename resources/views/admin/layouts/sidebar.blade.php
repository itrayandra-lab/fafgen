<div :class="{'dark text-white-dark': $store.app.semidark}">
    <nav x-data="{}" class="sidebar fixed min-h-screen h-full top-0 bottom-0 w-[260px] shadow-[5px_0_25px_0_rgba(94,92,154,0.1)] z-50 transition-all duration-300">
        <div class="bg-white dark:bg-[#0e1726] h-full">
            <div class="flex justify-between items-center px-4 py-3">
                <a href="{{ route('admin.dashboard') }}" class="main-logo flex items-center shrink-0">
                    @include('fafra.logo', ['size' => 18, 'dark' => false])
                    <span class="text-xs ltr:ml-1 text-gray-400">Admin</span>
                </a>
                <a href="javascript:;" class="collapse-icon w-8 h-8 rounded-full flex items-center hover:bg-gray-500/10 dark:hover:bg-dark-light/10 dark:text-white-light transition duration-300 rtl:rotate-180" @click="$store.app.toggleSidebar()">
                    <svg class="w-5 h-5 m-auto" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M13 19L7 12L13 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M16.9998 19L10.9998 12L16.9998 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

<ul class="perfect-scrollbar relative font-semibold space-y-0.5 h-[calc(100vh-80px)] overflow-y-auto overflow-x-hidden p-4 py-0" x-data="{activeDropdown: '{{ request()->segment(2) }}'}">

{{-- Dashboard --}}
<li class="nav-item">
    <a href="{{ route('admin.dashboard') }}" class="group {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274C22 8.77128 22 9.91549 22 12.2039V13.725C22 17.6258 22 19.5763 20.8284 20.7881C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.7881C2 19.5763 2 17.6258 2 13.725V12.2039Z" fill="currentColor"/><path d="M9 17.25C8.58579 17.25 8.25 17.5858 8.25 18C8.25 18.4142 8.58579 18.75 9 18.75H15C15.4142 18.75 15.75 18.4142 15.75 18C15.75 17.5858 15.4142 17.25 15 17.25H9Z" fill="currentColor"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Dashboard</span>
        </div>
    </a>
</li>

{{-- Kotak Update: semua kabar terbaru (konten karyawan, pengajuan sampel, verifikasi) --}}
<li class="nav-item">
    <a href="{{ route('admin.notifications.index') }}" class="group {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <span class="shrink-0" style="width:20px;text-align:center;">🔔</span>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Kotak Update</span>
            @php $__n = auth()->user()->unreadNotifications()->count(); @endphp
            @if($__n > 0)
            <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto;">{{ $__n }}</span>
            @endif
        </div>
    </a>
</li>

{{-- ============================================= --}}
{{-- SECTION: PESANAN --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>📦 Pesanan</span></h2>

{{-- Pesanan Utama --}}
<li class="nav-item">
    <a href="{{ route('admin.orders.index') }}" class="group {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M7 12L10 15L17 9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Pesanan</span>
        </div>
    </a>
</li>

{{-- ============================================= --}}
{{-- SECTION: DROPSHIPPER (belum dibuka: lihat config/features.php) --}}
@unless(feature('dropship'))
<li class="nav-item">
    <a href="javascript:void(0);" class="group" style="opacity:.55;cursor:default;">
        <div class="flex items-center">
            <span class="shrink-0" style="width:20px;text-align:center;">🚚</span>
            <span class="ltr:pl-3 text-black dark:text-[#655e50]">Dropshipper · segera hadir</span>
        </div>
    </a>
</li>
@endunless
@if(feature('dropship'))
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>🚚 Dropshipper</span></h2>

{{-- Dropshipper Management --}}
<li class="menu nav-item">
    <button type="button" class="nav-link group" :class="{'active': activeDropdown === 'dropshippers'}" @click="activeDropdown === 'dropshippers' ? activeDropdown = null : activeDropdown = 'dropshippers'">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M6 6h15M6 12h15M6 18h15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M3 6V4a1 1 0 011-1h1m16 18v1a1 1 0 01-1 1H4a1 1 0 01-1-1v-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Manajemen Dropshipper</span>
        </div>
        <div class="rtl:rotate-180" :class="{'!rotate-90': activeDropdown === 'dropshippers'}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </button>
    <ul x-cloak x-show="activeDropdown === 'dropshippers'" x-collapse class="sub-menu text-gray-500">
        <li><a href="{{ route('admin.dropshippers.index') }}" class="{{ request()->routeIs('admin.dropshippers.index') && !request('routeIs', 'admin.dropship.orders') ? 'text-primary' : '' }}">Data Dropshipper</a></li>
        <li><a href="{{ route('admin.dropship.orders.index') }}" class="{{ request()->routeIs('admin.dropship.orders.*') ? 'text-primary' : '' }}">Pesanan Dropship</a></li>
    </ul>
</li>

@endif
{{-- ============================================= --}}
{{-- SECTION: PRODUK & KATALOG --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>🛍️ Produk & Promo</span></h2>

{{-- Products --}}
<li class="menu nav-item">
    <button type="button" class="nav-link group" :class="{'active': activeDropdown === 'products'}" @click="activeDropdown === 'products' ? activeDropdown = null : activeDropdown = 'products'">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M3.5 9.5H20.5V19C20.5 20.1046 19.6046 21 18.5 21H5.5C4.39543 21 3.5 20.1046 3.5 19V9.5Z" fill="currentColor"/><path d="M14.5 14C14.5 15.1046 13.3807 16 12 16C10.6193 16 9.5 15.1046 9.5 14C9.5 12.8954 10.6193 12 12 12C13.3807 12 14.5 12.8954 14.5 14Z" fill="currentColor"/><path d="M2 7C2 5.89543 2.89543 5 4 5H20C21.1046 5 22 5.89543 22 7V9.5H2V7Z" fill="currentColor"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Produk</span>
        </div>
        <div class="rtl:rotate-180" :class="{'!rotate-90': activeDropdown === 'products'}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </button>
    <ul x-cloak x-show="activeDropdown === 'products'" x-collapse class="sub-menu text-gray-500">
        <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.index') ? 'text-primary' : '' }}">Semua Produk</a></li>
        <li><a href="{{ route('admin.products.create') }}" class="{{ request()->routeIs('admin.products.create') ? 'text-primary' : '' }}">+ Tambah Produk</a></li>
        <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'text-primary' : '' }}">Kategori</a></li>
        <li><a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'text-primary' : '' }}">Brand</a></li>
        <li><a href="{{ route('admin.needs.index') }}" class="{{ request()->routeIs('admin.needs.*') ? 'text-primary' : '' }}">Kebutuhan</a></li>
    </ul>
</li>

{{-- Promo --}}
<li class="menu nav-item">
    <button type="button" class="nav-link group" :class="{'active': activeDropdown === 'promo'}" @click="activeDropdown === 'promo' ? activeDropdown = null : activeDropdown = 'promo'">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 8.5C2 5 3.5 3.5 7 3.5H17C20.5 3.5 22 5 22 8.5V9.5C22 10.05 21.55 10.5 21 10.5C19.9 10.5 19 11.4 19 12.5C19 13.6 19.9 14.5 21 14.5C21.55 14.5 22 14.95 22 15.5V16.5C22 20 20.5 21.5 17 21.5H7C3.5 21.5 2 20 2 16.5V15.5C2 14.95 2.45 14.5 3 14.5C4.1 14.5 5 13.6 5 12.5C5 11.4 4.1 10.5 3 10.5C2.45 10.5 2 10.05 2 9.5V8.5Z" fill="currentColor"/><path d="M10 7L10 18" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="5 5"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Promo & Voucher</span>
        </div>
        <div class="rtl:rotate-180" :class="{'!rotate-90': activeDropdown === 'promo'}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </button>
    <ul x-cloak x-show="activeDropdown === 'promo'" x-collapse class="sub-menu text-gray-500">
        <li><a href="{{ route('admin.promo.index') }}" class="{{ request()->routeIs('admin.promo.index') ? 'text-primary' : '' }}">Promo Produk</a></li>
        <li><a href="{{ route('admin.vouchers.index') }}" class="{{ request()->routeIs('admin.vouchers.*') ? 'text-primary' : '' }}">Voucher</a></li>
    </ul>
</li>

{{-- ============================================= --}}
{{-- SECTION: MITRA BISNIS (Distributor + Affiliate) --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>🤝 Mitra Bisnis</span></h2>

{{-- Distributors (dropdown — di sini karena distributor adalah top-level upline) --}}
<li class="menu nav-item">
    <button type="button" class="nav-link group" :class="{'active': activeDropdown === 'distributors'}" @click="activeDropdown === 'distributors' ? activeDropdown = null : activeDropdown = 'distributors'">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M17 21v-2a4 4 0 00-8 0v-2h8m-16 12v2a4 4 0 008 0m8 8v2a4 4 0 01-8 0m16-6V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v6a2 2 0 002v4h4a2 2 0 002-2zm0-16H7a2 2 0 00-2-2V3a2 2 0 00-2 2v14a2 2 0 002-2h10a2 2 0 002 2v2m-4-2h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Distributor</span>
        </div>
        <div class="rtl:rotate-180" :class="{'!rotate-90': activeDropdown === 'distributors'}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </button>
    <ul x-cloak x-show="activeDropdown === 'distributors'" x-collapse class="sub-menu text-gray-500">
        <li><a href="{{ route('admin.distributors.index') }}" class="{{ request()->routeIs('admin.distributors.index') ? 'text-primary' : '' }}">Semua Distributor</a></li>
        <li><a href="{{ route('admin.distributors.create') }}">+ Tambah Distributor</a></li>
    </ul>
</li>

{{-- Affiliates (dropdown — semua level: Basic, Growth, Champion) --}}
<li class="menu nav-item">
    <button type="button" class="nav-link group" :class="{'active': activeDropdown === 'affiliates'}" @click="activeDropdown === 'affiliates' ? activeDropdown = null : activeDropdown = 'affiliates'">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M17 21v-2a4 4 0 00-8 0v-2h8m-16 12v2a4 4 0 008 0m8 8v2a4 4 0 01-8 0m16-6V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v6a2 2 0 002v4h4a2 2 0 002-2zm0-16H7a2 2 0 00-2-2V3a2 2 0 00-2 2v14a2 2 0 002-2h10a2 2 0 002 2v2m-4-2h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Affiliate</span>
        </div>
        <div class="rtl:rotate-180" :class="{'!rotate-90': activeDropdown === 'affiliates'}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </button>
    <ul x-cloak x-show="activeDropdown === 'affiliates'" x-collapse class="sub-menu text-gray-500">
        <li><a href="{{ route('admin.affiliates.index') }}" class="{{ request()->routeIs('admin.affiliates.index') && !request('agent_tier') ? 'text-primary' : '' }}">Semua Affiliate</a></li>
        @if(! \App\Services\Fafra\Plan::enabled())
        @foreach(\App\Services\AffiliateRates::tiers() as $sidebarLevel)
        <li><a href="{{ route('admin.affiliates.index', ['agent_tier' => $sidebarLevel['key']]) }}">{{ $sidebarLevel['name'] }}</a></li>
        @endforeach
        @endif
        <li>
            <a href="{{ route('admin.verification.index') }}" class="{{ request()->routeIs('admin.verification.*') ? 'text-primary' : '' }}" style="display:flex;align-items:center;justify-content:space-between;">
                <span>📋 Verifikasi</span>
                @php $pendingVerif = \App\Models\Affiliate\Affiliate::where('verification_status', 'submitted')->where('tier', '!=', 'distributor')->count(); @endphp
                @if($pendingVerif > 0)
                <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;flex:none;">{{ $pendingVerif }}</span>
                @endif
            </a>
        </li>
        <li><a href="{{ route('admin.affiliates.create') }}">+ Tambah Affiliate</a></li>
    </ul>
</li>

{{-- Sampel Produk (affiliate) --}}
<li class="nav-item">
    <a href="{{ route('admin.sample-requests.index') }}" class="group {{ request()->routeIs('admin.sample-requests.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M8 12H16M8 8H16M8 16H12" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Sampel dari Mitra</span>
            @php $pendingSamples = \App\Models\SampleRequest::where('status', 'pending')->count(); @endphp
            @if($pendingSamples > 0)
            <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto;">{{ $pendingSamples }}</span>
            @endif
        </div>
    </a>
</li>

{{-- ============================================= --}}
{{-- SECTION: CONTENT CREATOR --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>💼 Karyawan</span></h2>

<li class="nav-item">
    <a href="{{ route('admin.employees.index') }}" class="group {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <span class="shrink-0" style="width:20px;text-align:center;">👥</span>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Daftar Karyawan & Batas Belanja</span>
        </div>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('admin.content-creators.index') }}" class="group {{ (request()->routeIs('admin.content-creators.index') || request()->routeIs('admin.content-creators.show')) ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M10 9L15 12L10 15V9Z" fill="white"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Konten Karyawan</span>
        </div>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.content-creators.sample-requests.index') }}" class="group {{ request()->routeIs('admin.content-creators.sample-requests.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M8 12H16M8 8H16M8 16H12" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Sampel Karyawan</span>
            @php $pendingContentSamples = \App\Models\ContentCreator\ContentSampleRequest::where('status', 'pending')->count(); @endphp
            @if($pendingContentSamples > 0)
            <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto;">{{ $pendingContentSamples }}</span>
            @endif
        </div>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.content-creators.prizes.index') }}" class="group {{ request()->routeIs('admin.content-creators.prizes.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M12 8L13.5 10.5L16 11L14 13L14.5 16L12 14.5L9.5 16L10 13L8 11L10.5 10.5L12 8Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Hadiah Karyawan</span>
        </div>
    </a>
</li>

{{-- ============================================= --}}
{{-- SECTION: KEUANGAN --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>💰 Keuangan</span></h2>

{{-- Komisi & Payout --}}
<li class="nav-item">
    <a href="{{ route('admin.payout.index') }}" class="group {{ request()->routeIs('admin.payout.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M12 6V18M15 9.5C15 8.12 13.657 7 12 7C10.343 7 9 8.12 9 9.5C9 10.88 10.343 12 12 12C13.657 12 15 13.12 15 14.5C15 15.88 13.657 17 12 17C10.343 17 9 15.88 9 14.5" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Pencairan Komisi</span>
        </div>
    </a>
</li>

{{-- Reward --}}
<li class="nav-item">
    <a href="{{ route('admin.rewards.index') }}" class="group {{ request()->routeIs('admin.rewards.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M12 8L13.5 10.5L16 11L14 13L14.5 16L12 14.5L9.5 16L10 13L8 11L10.5 10.5L12 8Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Reward & Bonus</span>
        </div>
    </a>
</li>

@if(\App\Services\Fafra\Plan::enabled())
<li class="nav-item">
    <a href="{{ route('admin.ranks.index') }}" class="group {{ request()->routeIs('admin.ranks.*') ? 'active' : '' }}">
        <div class="flex items-center"><span class="ltr:pl-8 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Peringkat Mitra</span></div>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.point-rewards.index') }}" class="group {{ request()->routeIs('admin.point-rewards.*') ? 'active' : '' }}">
        <div class="flex items-center"><span class="ltr:pl-8 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Hadiah Poin</span></div>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.guide.index') }}" class="group {{ request()->routeIs('admin.guide.*') ? 'active' : '' }}">
        <div class="flex items-center"><span class="ltr:pl-8 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Buku Panduan Mitra</span></div>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.articles.index') }}" class="group {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
        <div class="flex items-center"><span class="ltr:pl-8 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Artikel</span></div>
    </a>
</li>
@endif

{{-- Affiliate Tier Settings --}}
<li class="nav-item">
    <a href="{{ route('admin.tiering-settings.index') }}" class="group {{ request()->routeIs('admin.tiering-settings.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" fill="currentColor"/><path opacity="0.5" d="M2 12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274C22 8.77128 22 9.91549 22 12.2039" stroke="currentColor" stroke-width="1.5"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Komisi &amp; Level</span>
        </div>
    </a>
</li>

{{-- ============================================= --}}
{{-- SECTION: TOKO & PENGIRIMAN --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>🏪 Toko & Pengiriman</span></h2>

{{-- Site Settings / Pengaturan Toko (langsung 1 halaman) --}}
<li class="nav-item">
    <a href="{{ route('admin.settings.index') }}" class="group {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" fill="currentColor"/><path opacity="0.5" d="M2 12.88V11.12C2 10.08 2.85 9.22 3.9 9.22C5.71 9.22 6.45 7.94 5.54 6.37C5.02 5.47 5.33 4.3 6.24 3.78L7.97 2.79C8.76 2.32 9.78 2.6 10.25 3.39L10.36 3.58C11.26 5.15 12.74 5.15 13.65 3.58L13.76 3.39C14.23 2.6 15.25 2.32 16.04 2.79L17.77 3.78C18.68 4.3 18.99 5.47 18.47 6.37C17.56 7.94 18.3 9.22 20.11 9.22C21.15 9.22 22.01 10.07 22.01 11.12V12.88C22.01 13.92 21.16 14.78 20.11 14.78C18.3 14.78 17.56 16.06 18.47 17.63C18.99 18.54 18.68 19.7 17.77 20.22L16.04 21.21C15.25 21.68 14.23 21.4 13.76 20.61L13.65 20.42C12.75 18.85 11.27 18.85 10.36 20.42L10.25 20.61C9.78 21.4 8.76 21.68 7.97 21.21L6.24 20.22C5.33 19.7 5.02 18.53 5.54 17.63C6.45 16.06 5.71 14.78 3.9 14.78C2.85 14.78 2 13.92 2 12.88z" fill="currentColor"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Pengaturan Toko</span>
        </div>
    </a>
</li>

{{-- Banner / Sliders --}}
<li class="nav-item">
    <a href="{{ route('admin.sliders.index') }}" class="group {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M2 13.5H22M8.5 2V22M2 8.5H8.5" stroke="currentColor" stroke-width="1.5"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Banner Homepage</span>
        </div>
    </a>
</li>

{{-- Metode Pengiriman --}}
<li class="nav-item">
    <a href="{{ route('admin.shipping-methods.index') }}" class="group {{ request()->routeIs('admin.shipping-methods.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" fill="currentColor"/><path opacity="0.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Metode Pengiriman</span>
        </div>
    </a>
</li>

{{-- Lokasi Gudang --}}
<li class="nav-item">
    <a href="{{ route('admin.site-identities.index') }}" class="group {{ request()->routeIs('admin.site-identities.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Lokasi Gudang</span>
        </div>
    </a>
</li>
{{-- Pengetahuan Fara --}}
<li class="nav-item">
    <a href="{{ route('admin.raybot-knowledge.index') }}" class="group {{ request()->routeIs('admin.raybot-knowledge.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <span class="shrink-0" style="width:20px;text-align:center;">🤖</span>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Pengetahuan Fara</span>
        </div>
    </a>
</li>


{{-- ============================================= --}}
{{-- SECTION: PENGGUNA --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>👥 Pengguna</span></h2>

{{-- Users --}}
<li class="nav-item">
    <a href="{{ route('admin.users.index') }}" class="group {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M3 20.9999C3 18.2385 5.23858 15.9999 8 15.9999H16C18.7614 15.9999 21 18.2385 21 20.9999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="9" r="4" fill="currentColor"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Semua Pengguna</span>
        </div>
    </a>
</li>

{{-- Inbox / Contact Messages --}}
<li class="nav-item">
    <a href="{{ route('admin.contacts.index') }}" class="group {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12C22 15.7712 22 17.6569 20.8284 18.8284C19.6569 20 17.7712 20 14 20H10C6.22876 20 4.34315 20 3.17157 18.8284C2 17.6569 2 15.7712 2 12Z" fill="currentColor"/><path d="M6 8L8.1589 9.79908C9.99553 11.3296 10.9139 12.0949 12 12.0949C13.0861 12.0949 14.0045 11.3296 15.8411 9.79908L18 8" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Pesan Masuk</span>
        </div>
    </a>
</li>

{{-- ============================================= --}}
{{-- SECTION: ACCOUNT --}}
<h2 class="py-3 px-7 flex items-center uppercase font-extrabold bg-white-light/30 dark:bg-dark dark:bg-opacity-[0.08] -mx-4 mb-1 text-xs"><span>⚙️ Akun</span></h2>

<li class="nav-item">
    <a href="{{ route('home') }}" class="group" target="_blank">
        <div class="flex items-center">
            <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M15 12H9M15 12L13 10M15 12L13 14" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Lihat Toko</span>
        </div>
    </a>
</li>

<li class="nav-item">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-link group w-full text-left">
            <div class="flex items-center">
                <svg class="group-hover:!text-primary shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M9 2H7C4.23858 2 2 4.23858 2 7V17C2 19.7614 4.23858 22 7 22H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M15 16L19 12M19 12L15 8M19 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span class="ltr:pl-3 text-black dark:text-[#655e50] dark:group-hover:text-white-dark">Logout</span>
            </div>
        </button>
    </form>
</li>

</ul>
</div>
</nav>
</div>
