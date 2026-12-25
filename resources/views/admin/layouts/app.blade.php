 <!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — FAFGEN Admin</title>
    <link rel="icon" type="image/svg" href="/admin-assets/images/favicon.svg"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="/admin-build/assets/app-rprX-FHT.css"/>
    <script src="/admin-assets/js/perfect-scrollbar.min.js"></script>
    <script defer src="/admin-assets/js/popper.min.js"></script>
    <script defer src="/admin-assets/js/tippy-bundle.umd.min.js"></script>
    <script defer src="/admin-assets/js/sweetalert.min.js"></script>
    <link rel="stylesheet" href="/admin-assets/css/raylife-admin.css?v=1"/>
    @stack('styles')
    @if(\App\Services\Fafra\Plan::enabled())<link rel="stylesheet" href="{{ asset('css/fafra-admin.css') }}?v={{ filemtime(public_path('css/fafra-admin.css')) }}">@endif
</head>
<body x-data="main" class="antialiased relative font-nunito text-sm font-normal overflow-x-hidden"
    :class="[$store.app.sidebar ? 'toggle-sidebar' : '', $store.app.theme === 'dark' || $store.app.isDarkMode ? 'dark' : '', $store.app.menu, $store.app.layout, $store.app.rtlClass]">

    <!-- sidebar overlay -->
    <div x-cloak class="fixed inset-0 bg-[black]/60 z-50 lg:hidden" :class="{'hidden': !$store.app.sidebar}" @click="$store.app.toggleSidebar()"></div>

    <!-- screen loader -->
    <div class="screen_loader fixed inset-0 bg-[#fafafa] dark:bg-[#060818] z-[60] grid place-content-center animate__animated">
        <svg width="64" height="64" viewBox="0 0 135 135" xmlns="http://www.w3.org/2000/svg" fill="#a57c36">
            <path d="M67.447 58c5.523 0 10-4.477 10-10s-4.477-10-10-10-10 4.477-10 10 4.477 10 10 10zm9.448 9.447c0 5.523 4.477 10 10 10 5.522 0 10-4.477 10-10s-4.478-10-10-10c-5.523 0-10 4.477-10 10zm-9.448 9.448c-5.523 0-10 4.477-10 10 0 5.522 4.477 10 10 10s10-4.478 10-10c0-5.523-4.477-10-10-10zM58 67.447c0-5.523-4.477-10-10-10s-10 4.477-10 10 4.477 10 10 10 10-4.477 10-10z"><animateTransform attributeName="transform" type="rotate" from="0 67 67" to="-360 67 67" dur="2.5s" repeatCount="indefinite"/></path>
        </svg>
    </div>

    <div class="main-container text-black dark:text-white-dark min-h-screen" :class="[$store.app.navbar]">

        {{-- SIDEBAR --}}
        @include('admin.layouts.sidebar')

        <div class="main-content flex flex-col min-h-screen">

            {{-- HEADER --}}
            @include('admin.layouts.header')

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="mx-6 mt-4">
                <div class="flex items-center p-3.5 rounded text-success bg-success-light dark:bg-success-dark-light">
                    <span class="ltr:pr-2 rtl:pl-2"><strong>{{ __('messages.success') }}!</strong> {{ session('success') }}</span>
                    <button type="button" class="ltr:ml-auto rtl:mr-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">✕</button>
                </div>
            </div>
            @endif
            @if(session('error'))
            {{-- <div class="mx-6 mt-4"> --}}
                <div class="flex items-center p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light">
                    <span class="ltr:pr-2 rtl:pl-2"><strong>{{ __('messages.error') }}!</strong> {{ session('error') }}</span>
                    <button type="button" class="ltr:ml-auto rtl:mr-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">✕</button>
                </div>
            </div>
            @endif

            <div class="p-6 animate__animated" :class="[$store.app.animation]">
                @if(\App\Services\Fafra\Plan::enabled())
                    @include('admin.partials.fafra-hero')
                @endif
                @include('admin.partials.page-help')
                @yield('content')
            </div>

            {{-- FOOTER --}}
            <div class="mt-auto p-6 pt-0">
                <div class="text-center dark:text-white-dark/60">
                    © {{ date('Y') }} FAFGEN Admin. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <script src="/admin-assets/js/alpine-collaspe.min.js"></script>
    <script src="/admin-assets/js/alpine-persist.min.js"></script>
    <script defer src="/admin-assets/js/alpine-ui.min.js"></script>
    <script defer src="/admin-assets/js/alpine-focus.min.js"></script>
    <script defer src="/admin-assets/js/alpine.min.js"></script>
    <script src="/admin-assets/js/custom.js"></script>
    @stack('scripts')
</body>
</html>
