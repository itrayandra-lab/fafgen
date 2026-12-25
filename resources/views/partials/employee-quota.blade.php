@php
  $__u = auth()->user();
  $__show = $__u && app(\App\Services\ModeService::class)->effectiveMode($__u) === 'employee' && $__u->isActiveEmployee();
  if ($__show) {
      $__limit = \App\Services\EmployeeQuota::limit();
      $__used = \App\Services\EmployeeQuota::used($__u);
      $__left = max(0, $__limit - $__used);
  }
@endphp
@if($__show)
<div style="max-width:1100px;margin:0 auto;padding:14px 15px 0;">
  <div style="border-radius:12px;padding:12px 16px;font-size:14px;line-height:1.6;
       background:{{ $__left > 0 ? '#f8f1de' : '#fff7ed' }};border:1px solid {{ $__left > 0 ? '#a7f3d0' : '#fed7aa' }};color:{{ $__left > 0 ? '#065f46' : '#9a3412' }};">
    @if($__left > 0)
      💼 <strong>Harga karyawan aktif.</strong> Jatah belanja berdiskon bulan ini: sisa <strong>{{ $__left }}</strong> dari {{ $__limit }} transaksi.
    @else
      💼 <strong>Jatah diskon karyawan bulan ini sudah habis</strong> ({{ $__used }} dari {{ $__limit }} transaksi). Kamu tetap bisa belanja dengan harga normal. Jatah kembali bulan depan.
    @endif
  </div>
</div>
@endif
