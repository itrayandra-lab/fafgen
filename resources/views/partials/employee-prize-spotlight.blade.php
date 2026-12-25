@php
  $latestMonthlyPrize = \App\Models\ContentCreator\ContentPrizeAnnouncement::with('contentCreator.user')
      ->where('period_type', 'monthly')
      ->orderByDesc('period_year')->orderByDesc('period_month')
      ->first();
  $latestYearlyPrize = \App\Models\ContentCreator\ContentPrizeAnnouncement::with('contentCreator.user')
      ->where('period_type', 'yearly')
      ->orderByDesc('period_year')
      ->first();
@endphp
@if($latestMonthlyPrize || $latestYearlyPrize)
<div style="background:linear-gradient(135deg,#17140f,#0f3460);border-radius:16px;padding:20px;margin-bottom:16px;">
  <div style="font-size:14px;font-weight:700;color:#fff;margin-bottom:12px;display:flex;align-items:center;gap:8px;">🏆 Hadiah Content Creator</div>
  @if($latestMonthlyPrize)
  <div style="display:flex;align-items:center;gap:10px;{{ $latestYearlyPrize ? 'margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,0.12);' : '' }}">
    <span style="font-size:22px;">🥇</span>
    <div>
      <div style="font-size:11px;color:#94a3b8;">Pemenang Bulan {{ $latestMonthlyPrize->period_label }}</div>
      <div style="font-size:13px;font-weight:700;color:#fff;">{{ $latestMonthlyPrize->contentCreator->user->name ?? '-' }}</div>
      <div style="font-size:12px;color:#fbbf24;">🎁 {{ $latestMonthlyPrize->prize_description }}</div>
    </div>
  </div>
  @endif
  @if($latestYearlyPrize)
  <div style="display:flex;align-items:center;gap:10px;">
    <span style="font-size:22px;">🏆</span>
    <div>
      <div style="font-size:11px;color:#94a3b8;">Grand Prize Tahun {{ $latestYearlyPrize->period_label }}</div>
      <div style="font-size:13px;font-weight:700;color:#fff;">{{ $latestYearlyPrize->contentCreator->user->name ?? '-' }}</div>
      <div style="font-size:12px;color:#fbbf24;">🎁 {{ $latestYearlyPrize->prize_description }}</div>
    </div>
  </div>
  @endif
</div>
@endif
