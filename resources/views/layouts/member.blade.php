<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') — FAFGEN</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
<link href="{{ asset('css/fafra-mitra.css') }}?v={{ filemtime(public_path('css/fafra-mitra.css')) }}" rel="stylesheet">
@stack('head')
@stack('styles')
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
<link href="{{ asset('css/fafra-member.css') }}?v={{ filemtime(public_path('css/fafra-member.css')) }}" rel="stylesheet">
</head>
<body class="has-side">
@include('partials.member-side')
<main class="mm-main">
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
