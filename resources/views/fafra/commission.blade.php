@php
  $lines = collect(app(\App\Services\Fafra\NetworkPlan::class)->desired(\App\Support\CommissionPeriod::current(), app(\App\Services\AffiliateCommissionService::class)->internalAffiliateId()))
      ->where('affiliate_id', $affiliate->id);
  $rank = \App\Models\Fafra\Tier::where('level', $affiliate->rank_level)->first();
@endphp
<div class="dx-hero" id="tour-komisi">
  <div class="label">Estimasi komisi periode {{ $data['period']->label() }}</div>
  <div class="amount">{{ formatRupiah($lines->sum('commission_amount')) }}</div>
  <div class="formula">Penjualan & bonus pribadi {{ formatRupiah($lines->where('commission_type', 'direct')->sum('commission_amount')) }} · dari tim {{ formatRupiah($lines->where('commission_type', 'override')->sum('commission_amount')) }}</div>
  <div class="dx-note">Perkiraan. Angka final dihitung saat tutup buku pada <strong>{{ $closing }}</strong>, lalu disetujui admin dan ditransfer.</div>
</div>
<div class="dx-card" id="tour-level">
  <div class="dx-title">{{ $rank?->code }} · {{ $rank?->name }}</div>
  <p class="dx-hint">Syarat, tim, dan tautan ajak ada di halaman <a href="{{ route('fafra.rank') }}">Peringkat &amp; Tim</a>. Belanjamu sendiri langsung dipotong sesuai peringkat.</p>
</div>
