<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar — FAFGEN</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--green:#a57c36;--green-d:#8a6620;--green-light:#f8f1de;--pink:#c9a45c;--pink-d:#a57c36;--ink:#17140f;--muted:#5f5e72;--line:#e7e8f1;--surface:#f6f7fb}
html,body{height:100%;font-family:'Inter',system-ui,sans-serif;background:#fff;color:var(--ink);-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
.layout{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.brand-panel{background:#fff;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:48px 56px}
.brand-panel::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 500px at -10% 110%,rgba(165,124,54,0.14),transparent),radial-gradient(600px 400px at 110% -10%,rgba(255,92,157,0.10),transparent);pointer-events:none}
.brand-panel .dots{position:absolute;inset:0;background-image:radial-gradient(circle,rgba(165,124,54,0.18) 1px,transparent 1px);background-size:28px 28px;mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,#000 50%,transparent 100%);pointer-events:none}
.brand-logo{display:flex;align-items:center;gap:10px;position:relative;z-index:1}
.brand-logo .dot{width:11px;height:11px;border-radius:50%;background:linear-gradient(135deg,var(--green),var(--pink));box-shadow:0 0 14px rgba(165,124,54,0.5)}
.brand-logo span{font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:22px;letter-spacing:-0.04em}
.brand-center{position:relative;z-index:1;flex:1;display:flex;flex-direction:column;justify-content:center;max-width:420px}
.brand-center h1{font-family:'Space Grotesk',sans-serif;font-size:clamp(30px,3vw,40px);font-weight:700;line-height:1.1;letter-spacing:-0.03em;margin-bottom:16px}
.brand-center h1 .g{background:linear-gradient(110deg,var(--green) 0%,var(--pink) 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.brand-center p{font-size:15px;color:var(--muted);line-height:1.65;margin-bottom:30px}
.brand-pills{display:flex;flex-direction:column;gap:12px}
.pill{display:flex;align-items:center;gap:14px;padding:13px 16px;border-radius:12px;background:#fff;border:1px solid var(--line);box-shadow:0 2px 10px rgba(0,0,0,0.04)}
.pill .ico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex:none;font-size:17px}
.pill .ico.g{background:linear-gradient(135deg,#dcfaef,#c9f6e2)}
.pill .ico.p{background:linear-gradient(135deg,#ffe4f0,#ffd0e6)}
.pill .ico.v{background:linear-gradient(135deg,#ece6ff,#e2d9ff)}
.pill b{display:block;font-size:13.5px;font-weight:600;margin-bottom:1px}
.pill small{font-size:11.5px;color:var(--muted)}
.brand-footer{position:relative;z-index:1;font-size:13px;color:var(--muted)}
.brand-footer a{color:var(--green-d);font-weight:500}
.form-panel{display:flex;align-items:flex-start;justify-content:center;padding:48px 56px;background:var(--surface);overflow-y:auto}
.form-box{width:100%;max-width:400px;padding-top:8px}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--green-d);background:var(--green-light);border:1px solid rgba(165,124,54,0.2);padding:6px 14px;border-radius:30px;margin-bottom:24px}
.eyebrow span{width:6px;height:6px;border-radius:50%;background:var(--green);display:inline-block}
.form-box h2{font-family:'Space Grotesk',sans-serif;font-size:26px;font-weight:700;letter-spacing:-0.03em;margin-bottom:6px}
.form-box .sub{font-size:14px;color:var(--muted);margin-bottom:28px}
.ref-banner{display:flex;align-items:center;gap:10px;background:linear-gradient(110deg,rgba(165,124,54,0.08),rgba(255,92,157,0.06));border:1px solid rgba(165,124,54,0.2);border-radius:12px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:var(--green-d)}
.ref-banner svg{flex:none}
.alert{background:#fff0f4;border:1px solid rgba(255,92,157,0.3);border-radius:12px;padding:13px 16px;margin-bottom:20px;font-size:13px;color:#c0215a;display:flex;gap:10px;align-items:flex-start}
.field{margin-bottom:18px}
.field label{display:block;font-size:13px;font-weight:600;color:var(--ink);margin-bottom:6px}
.field input{width:100%;padding:12px 15px;font-size:14px;font-family:inherit;border:1.5px solid var(--line);border-radius:11px;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s;outline:none}
.field input:focus{border-color:var(--green);box-shadow:0 0 0 4px rgba(165,124,54,0.10)}
.field input::placeholder{color:#c5c4d4}
.field .hint{font-size:12px;color:var(--muted);margin-top:5px}
.btn-submit{width:100%;padding:14px;border:0;border-radius:12px;cursor:pointer;font-size:15px;font-weight:600;font-family:inherit;background:linear-gradient(110deg,var(--green) 0%,#cfa95e 50%,var(--pink) 100%);background-size:200% 100%;color:#fff;transition:background-position .5s,transform .2s,box-shadow .2s;box-shadow:0 8px 24px rgba(165,124,54,0.28);display:flex;align-items:center;justify-content:center;gap:9px;margin-top:4px}
.btn-submit:hover{background-position:100% 0;transform:translateY(-1px);box-shadow:0 12px 32px rgba(165,124,54,0.38)}
.login-row{text-align:center;font-size:14px;color:var(--muted);margin-top:20px;padding-top:20px;border-top:1px solid var(--line)}
.login-row a{color:var(--green-d);font-weight:600}
.btn-google{width:100%;padding:12px;border:1.5px solid var(--line);border-radius:11px;cursor:pointer;font-size:14px;font-weight:600;font-family:inherit;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s,transform .2s;display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:16px;text-decoration:none}
.btn-google:hover{border-color:var(--green);box-shadow:0 2px 8px rgba(165,124,54,0.12);transform:translateY(-1px)}
.btn-google svg{width:20px;height:20px;flex:none}
.divider{display:flex;align-items:center;gap:12px;margin-bottom:16px;color:var(--muted);font-size:12px;font-weight:600}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--line)}
.partner-row{margin-top:14px;text-align:center;padding:14px;background:#fff;border:1px solid var(--line);border-radius:12px;font-size:13px;color:var(--muted)}
.partner-row a{color:var(--pink-d);font-weight:600}
.pw-strength{margin-top:8px;display:none}
.pw-strength-bar{height:4px;border-radius:2px;background:#e5e7eb;overflow:hidden;margin-bottom:4px}
.pw-strength-fill{height:100%;border-radius:2px;transition:all .3s;width:0}
.pw-strength-fill.weak{width:33%;background:#ef4444}
.pw-strength-fill.medium{width:66%;background:#f59e0b}
.pw-strength-fill.strong{width:100%;background:#a57c36}
.pw-strength-text{font-size:11px;font-weight:600}
.pw-strength-text.weak{color:#ef4444}
.pw-strength-text.medium{color:#f59e0b}
.pw-strength-text.strong{color:#a57c36}
.ref-info{background:linear-gradient(135deg,#f8f1de,#f3e9cf);border:1.5px solid rgba(165,124,54,0.3);border-radius:12px;padding:13px 16px;margin-bottom:12px;font-size:13px;color:#765717;display:flex;gap:10px;align-items:flex-start}
.ref-info svg{flex:none;margin-top:1px}
.ref-info p{margin:0;line-height:1.6}
.flow-info{background:linear-gradient(135deg,#f8f1de,#dcfce7);border:1.5px solid rgba(165,124,54,0.3);border-radius:12px;padding:13px 16px;margin-bottom:20px;font-size:13px;color:#166534;display:flex;gap:10px;align-items:flex-start}
.flow-info svg{flex:none;margin-top:1px}
.flow-info p{margin:0;line-height:1.5}
@media(max-width:768px){html,body{height:auto;overflow-x:hidden}.layout{display:block;min-height:100vh}.brand-panel{display:none}.form-panel{padding:36px 20px;min-height:100vh;align-items:flex-start}.form-box{max-width:100%}}
</style>
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
</head>
<body>
<div class="layout">
  <div class="brand-panel">
    <div class="dots"></div>
    <a href="{{ url('/') }}" class="brand-logo">@include('fafra.logo', ['size' => 22, 'dark' => false])</a>
      <div class="brand-center">
      <h1>{!! __('messages.register_hero_title') !!}</h1>
      <p>{{ __('messages.register_hero_desc') }}</p>
      @if(\App\Services\Fafra\Plan::enabled())
      <div class="brand-pills">
        @foreach([['1','Harga mitra','Potongan sesuai peringkatmu'],['2','Tautan pribadi','Penjualan tercatat atas namamu'],['3','Buku kerja digital','Panduan 20 hari pertama']] as [$n,$t,$d])
          <div class="pill"><div class="ico g">{{ $n }}</div><div><b>{{ $t }}</b><small>{{ $d }}</small></div></div>
        @endforeach
      </div>
      @else
      <div class="brand-pills">
        <div class="pill"><div class="ico g">🔬</div><div><b>Skin Analyzer</b><small>{{ __('messages.register_pill_1') }}</small></div></div>
        <div class="pill"><div class="ico p">💗</div><div><b>Wellness AI</b><small>{{ __('messages.register_pill_2') }}</small></div></div>
        <div class="pill"><div class="ico v">🛍️</div><div><b>{{ __('messages.register_pill_3_title') }}</b><small>{{ __('messages.register_pill_3_desc') }}</small></div></div>
      </div>
    @endif
    </div>
    <div class="brand-footer">&copy; {{ date('Y') }} FAFGEN &nbsp;·&nbsp; <a href="{{ route('contact.index') }}">{{ __('messages.contact') }}</a></div>
  </div>

  <div class="form-panel">
    <div class="form-box">
      <div class="eyebrow"><span></span> {{ __('messages.free_instant_activation') }}</div>
      <h2>{{ __('messages.create_account') }}</h2>
      <p class="sub">{{ __('messages.already_have_account') }} <a href="{{ route('login') }}" style="color:var(--green-d);font-weight:600;">{{ __('messages.sign_in_here') }}</a></p>

      {{-- Friendly Flow Info --}}
      <div class="flow-info">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <div>
          <p><strong>Daftar sebagai pembeli.</strong> Gratis, langsung aktif, dan cukup untuk belanja di toko. Email dan WhatsApp boleh dikosongkan, tapi disarankan diisi agar kami bisa kirim info pesanan. Mau jadi affiliate atau distributor? Daftar dulu di sini, lalu ajukan verifikasi dari menu Affiliate.</p>
        </div>
      </div>

      @if($errors->any())
      <div class="alert">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
      </div>
      @endif

      <form action="{{ route('register') }}" method="POST">
        @csrf

        <a href="{{ route('auth.google') }}" class="btn-google">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          {{ __('messages.continue_google') }}
        </a>

        <div class="divider">{{ __('messages.or_register_email') }}</div>

          <div class="field">
            <label>{{ __('messages.full_name_label') }} <span style="color:#ef4444;">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('messages.your_name') }}" required autofocus>
          </div>
        <div class="field">
          <label>{{ __('messages.email') }} <span style="color:#9ca3af;font-weight:400;">(opsional)</span></label>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com">
        </div>
        <div class="field">
          <label>No. WhatsApp <span style="color:#9ca3af;font-weight:400;">(opsional)</span></label>
          <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
        </div>
          <div class="field">
            <label>{{ __('messages.password') }} <span style="color:#ef4444;">*</span></label>
          <input type="password" name="password" placeholder="{{ __('messages.min_8_chars') }}" required minlength="8">
          <div class="pw-strength" id="pwStrength">
            <div class="pw-strength-bar"><div class="pw-strength-fill" id="pwStrengthFill"></div></div>
            <div class="pw-strength-text" id="pwStrengthText"></div>
          </div>
        </div>
          <div class="field">
            <label>{{ __('messages.confirm_password') }} <span style="color:#ef4444;">*</span></label>
          <input type="password" name="password_confirmation" placeholder="{{ __('messages.repeat_password') }}" required>
        </div>

        {{-- Asal pendaftaran: hanya dari link yang dibagikan seseorang, tidak perlu mengetik kode --}}
        @php
          $refName = null;
          if (session('referral_affiliate_id')) {
              $refName = \App\Models\Affiliate\Affiliate::with('user:id,name')->find(session('referral_affiliate_id'))?->user?->name;
          }
        @endphp
        @if($refName)
        <div class="ref-info">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          <div><p>Kamu datang lewat link <strong>{{ \Illuminate\Support\Str::before($refName, ' ') }}</strong>. Pembelianmu akan tercatat atas namanya, tanpa biaya tambahan untukmu.</p></div>
        </div>
        @endif

        <button type="submit" class="btn-submit">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
          {{ __('messages.sign_up_now') }}
        </button>
      </form>

      <div class="login-row">{{ __('messages.already_have_account') }} <a href="{{ route('login') }}">{{ __('messages.sign_in_here') }}</a></div>
      <div class="partner-row">{{ __('messages.want_to_be_partner') }} <a href="{{ route('partner.affiliate.register') }}">{{ __('messages.sign_up_affiliate') }}</a></div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const pwInput = document.querySelector('input[name="password"]');
  const pwStrength = document.getElementById('pwStrength');
  const pwFill = document.getElementById('pwStrengthFill');
  const pwText = document.getElementById('pwStrengthText');
  if (pwInput) {
    pwInput.addEventListener('input', function() {
      const val = pwInput.value;
      if (!val) { pwStrength.style.display='none'; return; }
      pwStrength.style.display='block';
      pwFill.className = 'pw-strength-fill';
      pwText.className = 'pw-strength-text';
      if (val.length < 6) {
        pwFill.classList.add('weak'); pwText.classList.add('weak');
        pwText.textContent = i18n_pw_weak;
      } else if (val.length < 8 || !/[A-Z]/.test(val) || !/[0-9]/.test(val)) {
        pwFill.classList.add('medium'); pwText.classList.add('medium');
        pwText.textContent = i18n_pw_medium;
      } else {
        pwFill.classList.add('strong'); pwText.classList.add('strong');
        pwText.textContent = i18n_pw_strong;
      }
    });
  }
});

var i18n_pw_weak = @json(__('messages.pw_weak'));
var i18n_pw_medium = @json(__('messages.pw_medium'));
var i18n_pw_strong = @json(__('messages.pw_strong'));
</script>
</body>
</html>
