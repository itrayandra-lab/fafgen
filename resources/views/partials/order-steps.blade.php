{{-- Tahapan pesanan dalam bahasa biasa. Variabel: $order. Dipakai di kartu putih halaman detail pesanan. --}}
@php
  $pickup = $order->isPickup();
  $labels = ['Dibayar', 'Disiapkan', $pickup ? 'Siap diambil' : 'Dikirim', $pickup ? 'Sudah diambil' : 'Sampai'];
  $stage = match (true) {
      $order->status === 'cancelled', $order->payment_status !== 'paid' => -1,
      $order->status === 'delivered' => 3,
      $order->status === 'shipped' => 2,
      default => 0,
  };
@endphp
@if($stage >= 0)
<div style="background:#fff;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:6px;padding:18px 16px 12px;margin-bottom:20px;">
  <div style="display:flex;">
    {{-- Tahap yang sudah lewat (termasuk Dibayar) dicentang; tahap berikutnya ditandai sebagai yang sedang ditunggu --}}
    @foreach($labels as $i => $label)
    @php $done = $i <= $stage; $next = $i === $stage + 1; @endphp
    <div style="flex:1;text-align:center;position:relative;font-size:11px;color:{{ ($done || $next) ? '#17140f' : '#999' }};font-weight:{{ ($done || $next) ? '600' : '400' }};">
      <div style="width:24px;height:24px;border-radius:50%;margin:0 auto 6px;border:2px solid {{ ($done || $next) ? '#2e7d32' : '#d9d9d9' }};background:{{ $done ? '#2e7d32' : '#fff' }};{{ $next ? 'box-shadow:0 0 0 4px rgba(46,125,50,.15);' : '' }}color:#fff;font-size:12px;line-height:20px;font-weight:700;">{{ $done ? '✓' : '' }}</div>
      {{ $label }}
    </div>
    @endforeach
  </div>
</div>
@endif
