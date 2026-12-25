@extends('layouts.store')
@section('title', 'Segera Hadir')

@section('content')
@php
  $names = ['dropship' => 'Program Dropshipper'];
  $name = $names[$feature] ?? 'Fitur ini';
@endphp
<section style="padding:70px 16px;text-align:center;min-height:55vh;">
  <div style="max-width:520px;margin:0 auto;">
    <div style="font-size:54px;">🚧</div>
    <h1 style="font-size:26px;font-weight:800;margin:10px 0;">{{ $name }} segera hadir</h1>
    <p style="font-size:15px;line-height:1.7;color:#6b7280;">
      Kami sedang menyiapkannya supaya nyaman dipakai. Kamu belum perlu melakukan apa pun.
      Sementara itu kamu tetap bisa belanja, atau bergabung sebagai <strong>Affiliate</strong> dan dapat komisi dari setiap penjualan lewat link-mu.
    </p>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:22px;">
      <a href="{{ route('shop.catalog') }}" class="btn btn-inverse" style="padding:12px 22px;">Belanja sekarang</a>
      <a href="{{ route('partner.affiliate.register') }}" class="btn btn-inverse" style="padding:12px 22px;">Gabung jadi Affiliate</a>
    </div>
  </div>
</section>
@endsection
