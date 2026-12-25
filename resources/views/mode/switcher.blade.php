@extends('layouts.choose-mode')

@section('title', 'Ganti Mode')

@push('styles')
<style>
  .ms { width: 100%; max-width: 520px; padding: 24px 16px; }
  .ms-head { text-align: center; margin-bottom: 24px; }
  .ms-badge { width: 64px; height: 64px; border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 30px; margin-bottom: 14px; }
  .ms-head h1 { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.25; }
  .ms-head p { margin-top: 6px; font-size: 14px; color: #64748b; }
  .ms-list { display: flex; flex-direction: column; gap: 12px; }
  .ms-item { display: flex; align-items: center; gap: 14px; background: #fff; border: 2px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; text-decoration: none; transition: transform .15s, box-shadow .15s, border-color .15s; width: 100%; text-align: left; font: inherit; cursor: pointer; }
  .ms-item:hover, .ms-item:focus-visible { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(15, 23, 42, .08); outline: none; }
  .ms-ico { flex: none; width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
  .ms-txt { flex: 1; min-width: 0; }
  .ms-txt strong { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; font-size: 16px; color: #0f172a; }
  .ms-txt span { display: block; margin-top: 2px; font-size: 13px; line-height: 1.45; color: #64748b; }
  .ms-pill { font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; }
  .ms-go { flex: none; color: #94a3b8; }
  .ms-foot { margin-top: 22px; display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
  .ms-btn { display: inline-block; padding: 11px 24px; border-radius: 12px; font-size: 14px; font-weight: 700; text-decoration: none; background: #0f172a; color: #fff; }
  .ms-btn.ghost { background: transparent; color: #475569; border: 2px solid #e2e8f0; }
  .ms-btn:hover { opacity: .9; text-decoration: none; }
</style>
@endpush

@section('content')
@php
    $icons = ['customer' => '🛍️', 'affiliate' => '💰', 'distributor' => '👑', 'dropshipper' => '📦', 'employee' => '💼'];
    $employeeRate = auth()->user()->employeeProfile->employee_rate ?? 60;
    $texts = [
        'customer'    => 'Belanja dengan harga normal.',
        'affiliate'   => 'Dapat komisi dari link yang kamu bagikan.',
        'distributor' => 'Kelola tim affiliate, link undangan, dan override penjualan.',
        'dropshipper' => 'Diskon 15% dan unggah resi sendiri.',
        'employee'    => 'Harga karyawan: diskon ' . (100 - $employeeRate) . '% dari harga normal.',
    ];
    $current = $modeService->getModeInfo($currentMode);
@endphp

<div class="ms">
  <div class="ms-head">
    <div class="ms-badge" style="background:{{ $current['color'] }}18;">{{ $icons[$currentMode] ?? '🛍️' }}</div>
    <h1>Mode Aktif: {{ $current['label'] }}</h1>
    <p>Pilih mode yang ingin kamu pakai. Harga dan menu mengikuti mode yang dipilih.</p>
  </div>

  <div class="ms-list">
    @foreach($availableModes as $mode => $info)
      @php $isActive = $mode === $currentMode; @endphp
      <form method="POST" action="{{ route('mode.switch', $mode) }}" style="margin:0">
      @csrf
      <button type="submit" class="ms-item"
         style="{{ $isActive ? 'border-color:' . $info['color'] . ';background:' . $info['color'] . '0d;' : '' }}"
         onmouseover="this.style.borderColor='{{ $info['color'] }}'" onmouseout="this.style.borderColor='{{ $isActive ? $info['color'] : '#e2e8f0' }}'">
        <div class="ms-ico" style="background:{{ $info['color'] }}1f;">{{ $icons[$mode] ?? '🛍️' }}</div>
        <div class="ms-txt">
          <strong>
            {{ $info['label'] }}
            @if($isActive)<span class="ms-pill" style="background:{{ $info['color'] }};color:#fff;">Sedang dipakai</span>@endif
          </strong>
          <span>{{ $texts[$mode] ?? $info['description'] }}</span>
        </div>
        <span class="ms-go">
          @if($isActive)
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $info['color'] }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
          @else
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
          @endif
        </span>
      </button>
      </form>
    @endforeach
  </div>

  <div class="ms-foot">
    <a href="{{ route('shop.index') }}" class="ms-btn">Ke toko</a>
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('shop.index') }}" class="ms-btn ghost">Kembali</a>
  </div>
</div>
@endsection
