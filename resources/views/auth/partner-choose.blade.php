<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ __('messages.become_partner') }} — FAFGEN</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
:root {
  --green: #a57c36;
  --green-d: #8a6620;
  --green-light: #f8f1de;
  --pink: #c9a45c;
  --pink-d: #a57c36;
  --ink: #17140f;
  --muted: #5f5e72;
  --line: #e7e8f1;
  --surface: #f6f7fb;
}
html, body { min-height: 100%; font-family: 'Inter', system-ui, sans-serif; background: var(--surface); color: var(--ink); -webkit-font-smoothing: antialiased; }
a { text-decoration: none; color: inherit; }
.brand-header { display: flex; align-items: center; gap: 10px; padding: 24px 32px; }
.brand-header .dot { width: 11px; height: 11px; border-radius: 50%; background: linear-gradient(135deg, var(--green), var(--pink)); box-shadow: 0 0 14px rgba(165,124,54,0.5); }
.brand-header span { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px; letter-spacing: -0.04em; }
.container { max-width: 920px; margin: 30px auto 60px; padding: 0 20px; }
.heading { text-align: center; margin-bottom: 36px; }
.heading .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--green-d); background: var(--green-light); border: 1px solid rgba(165,124,54,0.2); padding: 6px 14px; border-radius: 30px; margin-bottom: 16px; }
.heading .eyebrow span { width: 6px; height: 6px; border-radius: 50%; background: var(--green); display: inline-block; }
.heading h1 { font-family: 'Space Grotesk', sans-serif; font-size: clamp(28px, 3vw, 38px); font-weight: 700; line-height: 1.15; letter-spacing: -0.03em; margin-bottom: 12px; }
.heading p { font-size: 15px; color: var(--muted); max-width: 540px; margin: 0 auto; line-height: 1.6; }
.options { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
.option-card { background: #fff; border: 1.5px solid var(--line); border-radius: 16px; padding: 30px 24px; display: flex; flex-direction: column; transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden; }
.option-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(400px 200px at 50% -20%, rgba(165,124,54,0.10), transparent); pointer-events: none; opacity: 0; transition: opacity 0.2s; }
.option-card.affiliate { background-image: linear-gradient(135deg, #fff 0%, #f8f1de 100%); }
.option-card.dropshipper { background-image: linear-gradient(135deg, #fff 0%, #fff5fa 100%); }
.option-card:hover { border-color: var(--green); transform: translateY(-4px); box-shadow: 0 12px 32px rgba(20,20,31,0.08); }
.option-card.dropshipper:hover { border-color: var(--pink); }
.option-card:hover::before { opacity: 1; }
.option-card .ico-wrap { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 18px; }
.option-card.affiliate .ico-wrap { background: linear-gradient(135deg, var(--green), #cfa95e); }
.option-card.dropshipper .ico-wrap { background: linear-gradient(135deg, var(--pink), #ffa1c7); }
.option-card .ico-wrap svg { width: 28px; height: 28px; stroke: #fff; }
.option-card h2 { font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px; }
.option-card .tag { display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; padding: 4px 10px; border-radius: 30px; margin-bottom: 14px; }
.option-card.affiliate .tag { background: var(--green-light); color: var(--green-d); }
.option-card.dropshipper .tag { background: #ffe9f2; color: var(--pink-d); }
.option-card p { font-size: 14px; color: var(--muted); line-height: 1.6; margin-bottom: 18px; }
.option-card ul { list-style: none; margin-bottom: 22px; }
.option-card ul li { font-size: 13.5px; padding: 7px 0; color: var(--ink); display: flex; align-items: flex-start; gap: 9px; }
.option-card ul li .check { color: var(--green-d); font-weight: 700; flex: none; margin-top: 1px; }
.option-card.dropshipper ul li .check { color: var(--pink-d); }
.btn-option { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 18px; border-radius: 12px; font-size: 14.5px; font-weight: 600; font-family: inherit; transition: transform 0.2s, box-shadow 0.2s; margin-top: auto; }
.option-card.affiliate .btn-option { background: linear-gradient(110deg, var(--green), #cfa95e); color: #fff; box-shadow: 0 6px 16px rgba(165,124,54,0.3); }
.option-card.dropshipper .btn-option { background: linear-gradient(110deg, var(--pink), #ffa1c7); color: #fff; box-shadow: 0 6px 16px rgba(255,92,157,0.3); }
.btn-option:hover { transform: translateY(-2px); }
.btn-option svg { width: 16px; height: 16px; transition: transform 0.2s; }
.btn-option:hover svg { transform: translateX(3px); }
.divider-text { text-align: center; margin: 14px 0; font-size: 13px; color: var(--muted); }
.back-row { text-align: center; margin-top: 32px; font-size: 13px; color: var(--muted); }
.back-row a { color: var(--ink); font-weight: 600; }
.back-row a:hover { color: var(--green-d); }
@media (max-width: 720px) {
  .options { grid-template-columns: 1fr; }
  .container { margin-top: 18px; }
}
</style>
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
</head>
<body>
<div class="brand-header">
  @include('fafra.logo', ['size' => 22, 'dark' => false])
</div>

<div class="container">
  <div class="heading">
    <div class="eyebrow"><span></span> {{ __('messages.partner_type') ?? 'Pilih Jenis Partner' }}</div>
    <h1>{{ __('messages.become_partner') }}</h1>
    <p>{{ __('messages.partner_choose_intro') }}</p>
  </div>

  <div class="options">
    {{-- AFFILIATE --}}
    <div class="option-card affiliate">
      <div class="ico-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
        </svg>
      </div>
      <span class="tag">Affiliate</span>
      <h2>{{ __('messages.partner_as_affiliate') }}</h2>
      <p>{{ __('messages.partner_as_affiliate_desc') }}</p>
      <ul>
        <li><span class="check">✓</span> {{ __('messages.partner_affiliate_benefit_1') }}</li>
        <li><span class="check">✓</span> {{ __('messages.partner_affiliate_benefit_2') }}</li>
        <li><span class="check">✓</span> {{ __('messages.partner_affiliate_benefit_3') }}</li>
        <li><span class="check">✓</span> {{ __('messages.partner_affiliate_benefit_4') }}</li>
      </ul>
      <a href="{{ route('partner.affiliate.register') }}" class="btn-option">
        {{ __('messages.register_as_affiliate') }}
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
      </a>
    </div>

    {{-- DROPSHIPPER --}}
    <div class="option-card dropshipper">
      <div class="ico-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <path d="M16 3h5v5M21 3l-7 7M3 21l7-7M21 16v5h-5M14 14l7 7M3 3h5v5M3 3l7 7M16 21h-5v-5M11 21l-7-7"/>
        </svg>
      </div>
      <span class="tag">Dropshipper{{ feature('dropship') ? '' : ' · segera hadir' }}</span>
      <h2>{{ __('messages.partner_as_dropshipper') }}</h2>
      <p>{{ __('messages.partner_as_dropshipper_desc') }}</p>
      <ul>
        <li><span class="check">✓</span> {{ __('messages.partner_dropshipper_benefit_1') }}</li>
        <li><span class="check">✓</span> {{ __('messages.partner_dropshipper_benefit_2') }}</li>
        <li><span class="check">✓</span> {{ __('messages.partner_dropshipper_benefit_3') }}</li>
        <li><span class="check">✓</span> {{ __('messages.partner_dropshipper_benefit_4') }}</li>
      </ul>
      @if(feature('dropship'))
      <a href="{{ route('dropship.daftar') }}" class="btn-option">
        {{ __('messages.register_as_dropshipper') }}
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
      </a>
      @else
      <span class="btn-option" style="opacity:.55;cursor:default;box-shadow:none;">Segera hadir</span>
      @endif
    </div>
  </div>

  <div class="back-row">
    {{ __('messages.already_have_account') ?? 'Sudah punya akun?' }} <a href="{{ route('login') }}">← {{ __('messages.sign_in') }}</a>
  </div>
</div>

</body>
</html>
