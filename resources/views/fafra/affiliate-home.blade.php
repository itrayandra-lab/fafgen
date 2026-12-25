@php
  $steps = \App\Services\Fafra\MemberFlow::steps($affiliate);
  $done = count(array_filter($steps, fn ($s) => $s['done']));
  $nextStep = collect($steps)->first(fn ($s) => ! $s['done']);
  $lines = collect(app(\App\Services\Fafra\NetworkPlan::class)->desired(\App\Support\CommissionPeriod::current(), app(\App\Services\AffiliateCommissionService::class)->internalAffiliateId()))
      ->where('affiliate_id', $affiliate->id);
  $tiers = \App\Models\Fafra\Tier::byLevel();
  $rank = $tiers->get($affiliate->rank_level);
  $contacts = \App\Models\Fafra\Prospect::where('user_id', $affiliate->user_id)->count();
  $team = $affiliate->children()->count();
@endphp

<header class="mh-head">
  <div>
    <p>Periode {{ $data['period']->label() }}</p>
    <h1>Halo, <i>{{ \Illuminate\Support\Str::of(auth()->user()->name)->after('Demo ')->before(' ') }}.</i></h1>
  </div>
  <div class="mh-actions">
    <a class="btn-fa" href="{{ route('fafra.training.today') }}">Tugas Hari Ini</a>
    <a class="btn-fa ghost" href="{{ route('catalogue') }}">Buka E-Katalog</a>
  </div>
</header>

@if($affiliate->is_rejected)
  <p class="mh-alert bad"><b>Verifikasi belum diterima.</b> {{ $affiliate->rejection_reason ?? 'Lengkapi lalu kirim ulang.' }} <a href="{{ route('affiliate.verification') }}">Perbaiki data</a></p>
@elseif($affiliate->is_awaiting_review)
  <p class="mh-alert"><b>Verifikasi sedang diperiksa admin</b>, biasanya 1–3 hari kerja. Tautanmu tetap bisa dipakai.</p>
@endif

<section class="mh-flow" id="tour-verify" aria-label="Alur mulai">
  <div class="mh-flow-head"><h2>Alur mulaimu</h2><span>{{ $done }} dari {{ count($steps) }} selesai</span></div>
  <ol>
    @foreach($steps as $i => $step)
    <li @class(['done' => $step['done'], 'now' => $nextStep && $step['title'] === $nextStep['title']])>
      <i>@if($step['done'])<span class="ri-check-line"></span>@else{{ $i + 1 }}@endif</i>
      <h3>{{ $step['title'] }}</h3>
      <p>{{ $step['text'] }}</p>
      @if($nextStep && $step['title'] === $nextStep['title'])<a class="btn-fa" href="{{ route($step['route']) }}">{{ $step['action'] }}</a>@endif
    </li>
    @endforeach
  </ol>
</section>

<section class="mh-kpi" id="tour-komisi">
  <a class="main" href="#tour-riwayat"><span>Estimasi komisi</span><b>{{ formatRupiah($lines->sum('commission_amount')) }}</b><small>Pribadi {{ formatRupiah($lines->where('commission_type', 'direct')->sum('commission_amount')) }} · tim {{ formatRupiah($lines->where('commission_type', 'override')->sum('commission_amount')) }}</small></a>
  <a href="{{ route('fafra.rank') }}" id="tour-level"><span>Peringkat</span><b>{{ $rank?->code }}</b><small>{{ $rank?->name }}</small></a>
  <a href="{{ route('fafra.training.prospects') }}"><span>Kontak</span><b>{{ $contacts }}</b><small>tercatat</small></a>
  <a href="{{ route('fafra.rank') }}"><span>Tim langsung</span><b>{{ $team }}</b><small>mitra</small></a>
</section>
<p class="mh-note">Perkiraan. Angka final dihitung saat tutup buku {{ $closing }}, lalu disetujui admin dan ditransfer. Penghasilan tidak dijamin.</p>

<div class="mh-cols">
  <div>
    @include('partials.partner.link-cards', ['links' => $links, 'products' => $products])
  </div>
  <div>
    <div class="dx-card">
      <div class="dx-title">Pesanan terbaru lewat kodemu</div>
      @forelse(array_slice($data['orders'], 0, 5) as $order)
      <div class="dx-row">
        <div><div style="font-weight:700;">#{{ $order['number'] }}</div><div class="sub">{{ $order['date'] }} · {{ $order['own'] ? 'Belanja sendiri' : 'Pembeli: '.\Illuminate\Support\Str::before($order['buyer'] ?? 'Pelanggan', ' ') }}</div></div>
        <div style="text-align:right;"><div style="font-weight:700;">{{ formatRupiah($order['total']) }}</div><span class="dx-badge {{ $order['payment_status'] === 'paid' ? 'paid' : ($order['payment_status'] === 'failed' ? 'failed' : 'pending') }}">{{ $order['payment_status'] === 'paid' ? 'Lunas' : ($order['payment_status'] === 'failed' ? 'Gagal' : 'Belum bayar') }}</span></div>
      </div>
      @empty
      <div class="dx-empty">Belum ada pesanan. Bagikan tautan belanjamu, pesanan akan muncul di sini.</div>
      @endforelse
    </div>
    @include('partials.partner.history', ['history' => $data['history'], 'closing' => $closing])
  </div>
</div>
