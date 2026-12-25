@extends('layouts.member')
@push('head')<link href="{{ asset('css/fafra-mitra.css') }}?v={{ filemtime(public_path('css/fafra-mitra.css')) }}" rel="stylesheet">@endpush
@php
  $banners = [
    'fafra.rank' => ['tangga', 'Tim & hadiah', 'Peringkat', '& Tim', 'Lihat posisimu, syarat peringkat berikutnya, dan orang-orang di timmu.'],
    'fafra.training.today' => ['catat', 'Kerja harian', 'Tugas', 'Hari Ini', 'Sedikit tapi rutin: catat kontak baru, hubungi, lalu tindak lanjuti.'],
    'fafra.training.workbook' => ['mentor', 'Mulai', 'Buku', 'Kerja', 'Dua puluh hari pertama, satu halaman setiap kalinya.'],
    'fafra.training.prospects' => ['komunitas', 'Kerja harian', 'Daftar', 'Kontak', 'Siapa yang sudah kamu kenalkan, dan kapan perlu dihubungi lagi.'],
    'fafra.training.notes' => ['flatlay', 'Kerja harian', 'Catatan', 'Pribadi', 'Ide, pertanyaan pelanggan, dan hal yang ingin kamu ingat.'],
    'fafra.training.guide' => ['cuci', 'Tim & hadiah', 'Buku', 'Panduan', 'Cara menjelaskan produk dan melayani pelanggan dengan jujur.'],
    'fafra.rewards' => ['paket', 'Tim & hadiah', 'Hadiah', 'Poin', 'Tukar poin dari penjualanmu dengan hadiah yang tersedia.'],
  ];
  [$photo, $group, $first, $second, $intro] = $banners[request()->route()->getName()] ?? ['mitra', 'Area mitra', 'Ruang', 'Kerjamu', ''];
@endphp
@section('content')
<div class="ff">
  <header class="mb-hero" style="--photo:url('{{ asset('img/fafra/'.$photo.'.webp') }}')">
    <span>{{ $group }}</span>
    <h1>{{ $first }} <i>{{ $second }}</i></h1>
    <p>{{ $intro }}</p>
  </header>
  @if(session('success'))<p class="alert ok">{{ session('success') }}</p>@endif
  @if(session('error'))<p class="alert error">{{ session('error') }}</p>@endif
  @yield('mitra')
</div>
@endsection
