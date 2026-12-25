@extends('layouts.dashboard')
@section('title', 'Akun Dinonaktifkan')

@section('content')
<div style="max-width:520px;margin:40px auto;text-align:center;padding:0 16px;">
  <div style="font-size:48px;">⏸️</div>
  <h2 style="margin:8px 0;">Akun {{ $affiliate->tier === 'distributor' ? 'distributor' : 'affiliate' }} kamu sedang dinonaktifkan</h2>
  <p style="color:#6b7280;">
    Dashboard, link, dan komisi baru tidak aktif untuk sementara. Belanja di toko tetap bisa seperti biasa.
    Hubungi tim FAFGEN kalau kamu merasa ini keliru.
  </p>
  <a href="{{ route('shop.catalog') }}" class="btn btn-primary" style="margin-top:12px;display:inline-block;">Ke toko</a>
</div>
@endsection
