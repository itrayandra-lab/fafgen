<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ __('messages.sign_in') }} — FAFGEN</title>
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
html, body { height: 100%; font-family: 'Inter', system-ui, sans-serif; background: #fff; color: var(--ink); -webkit-font-smoothing: antialiased; }
a { text-decoration: none; color: inherit; }
.layout { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; }
.brand-panel { background: #fff; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; padding: 48px 56px; }
.brand-panel::before { content: ""; position: absolute; inset: 0; background: radial-gradient(700px 500px at -10% 110%, rgba(165,124,54,0.14), transparent), radial-gradient(600px 400px at 110% -10%, rgba(255,92,157,0.10), transparent); pointer-events: none; }
.brand-panel .dots { position: absolute; inset: 0; background-image: radial-gradient(circle, rgba(165,124,54,0.18) 1px, transparent 1px); background-size: 28px 28px; mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, #000 50%, transparent 100%); pointer-events: none; }
.brand-logo { display: flex; align-items: center; gap: 10px; position: relative; z-index: 1; }
.brand-logo .dot { width: 11px; height: 11px; border-radius: 50%; background: linear-gradient(135deg, var(--green), var(--pink)); box-shadow: 0 0 14px rgba(165,124,54,0.5); }
.brand-logo span { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px; letter-spacing: -0.04em; }
.brand-center { position: relative; z-index: 1; flex: 1; display: flex; flex-direction: column; justify-content: center; max-width: 420px; }
.brand-center h1 { font-family: 'Space Grotesk', sans-serif; font-size: clamp(32px, 3.2vw, 42px); font-weight: 700; line-height: 1.1; letter-spacing: -0.03em; margin-bottom: 18px; }
.brand-center h1 .g { background: linear-gradient(110deg, var(--green) 0%, var(--pink) 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
.brand-center p { font-size: 16px; color: var(--muted); line-height: 1.65; margin-bottom: 36px; }
.brand-pills { display: flex; flex-direction: column; gap: 14px; }
.pill { display: flex; align-items: center; gap: 14px; padding: 14px 18px; border-radius: 14px; background: #fff; border: 1px solid var(--line); box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
.pill .ico { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex: none; font-size: 18px; }
.pill .ico.g { background: linear-gradient(135deg, #dcfaef, #c9f6e2); }
.pill .ico.p { background: linear-gradient(135deg, #ffe4f0, #ffd0e6); }
.pill .ico.v { background: linear-gradient(135deg, #ece6ff, #e2d9ff); }
.pill b { display: block; font-size: 14px; font-weight: 600; margin-bottom: 2px; }
.pill small { font-size: 12px; color: var(--muted); }
.brand-footer { position: relative; z-index: 1; font-size: 13px; color: var(--muted); }
.brand-footer a { color: var(--green-d); font-weight: 500; }
.form-panel { display: flex; align-items: center; justify-content: center; padding: 48px 56px; background: var(--surface); overflow-y: auto; }
.form-box { width: 100%; max-width: 400px; }
.form-box .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--green-d); background: var(--green-light); border: 1px solid rgba(165,124,54,0.2); padding: 6px 14px; border-radius: 30px; margin-bottom: 28px; }
.form-box .eyebrow span { width: 6px; height: 6px; border-radius: 50%; background: var(--green); display: inline-block; }
.form-box h2 { font-family: 'Space Grotesk', sans-serif; font-size: 28px; font-weight: 700; letter-spacing: -0.03em; margin-bottom: 8px; }
.form-box .sub { font-size: 14px; color: var(--muted); margin-bottom: 32px; }
.alert { background: #fff0f4; border: 1px solid rgba(255,92,157,0.3); border-radius: 12px; padding: 14px 16px; margin-bottom: 22px; font-size: 13px; color: #c0215a; display: flex; gap: 10px; align-items: flex-start; }
.alert svg { flex: none; margin-top: 1px; }
.alert.success { background: #f8f1de; border-color: rgba(165,124,54,0.3); color: var(--green-d); }
.field { margin-bottom: 20px; }
.field label { display: block; font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 7px; }
.field input { width: 100%; padding: 13px 16px; font-size: 14.5px; font-family: inherit; border: 1.5px solid var(--line); border-radius: 12px; background: #fff; color: var(--ink); transition: border-color 0.2s, box-shadow 0.2s; outline: none; }
.field input:focus { border-color: var(--green); box-shadow: 0 0 0 4px rgba(165,124,54,0.12); }
.field input::placeholder { color: #c5c4d4; }
.pw-wrap { position: relative; }
.pw-wrap input { padding-right: 46px; }
.pw-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: 0; cursor: pointer; color: var(--muted); display: flex; align-items: center; padding: 4px; border-radius: 6px; }
.pw-toggle:hover { color: var(--ink); }
.remember-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
.remember-row label { display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: var(--muted); cursor: pointer; }
.remember-row input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--green); cursor: pointer; }
.btn-submit { width: 100%; padding: 14px; border: 0; border-radius: 12px; cursor: pointer; font-size: 15px; font-weight: 600; font-family: inherit; background: linear-gradient(110deg, var(--green) 0%, #cfa95e 50%, var(--pink) 100%); background-size: 200% 100%; color: #fff; transition: background-position 0.5s, transform 0.2s, box-shadow 0.2s; box-shadow: 0 8px 24px rgba(165,124,54,0.3); display: flex; align-items: center; justify-content: center; gap: 10px; }
.btn-submit:hover { background-position: 100% 0; transform: translateY(-1px); box-shadow: 0 12px 32px rgba(165,124,54,0.38); }
.btn-submit:active { transform: translateY(0); }
.divider { display: flex; align-items: center; gap: 12px; margin: 24px 0; font-size: 13px; color: var(--muted); }
.divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--line); }
.google-btn { width: 100%; padding: 13px; border: 1.5px solid var(--line); border-radius: 12px; cursor: pointer; font-size: 14.5px; font-weight: 600; font-family: inherit; background: #fff; color: var(--ink); transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s; display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 20px; text-decoration: none; }
.google-btn:hover { border-color: #ddd; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.partner-row { margin-top: 16px; text-align: center; padding: 16px; background: #fff; border: 1px solid var(--line); border-radius: 12px; font-size: 13px; color: var(--muted); }
.partner-row a { color: var(--pink-d); font-weight: 600; }
.partner-row a:hover { color: var(--pink); }
.flow-info{background:linear-gradient(135deg,#f8f1de,#f3e9cf);border:1.5px solid rgba(165,124,54,0.3);border-radius:12px;padding:13px 16px;margin-bottom:24px;font-size:13px;color:#765717;display:flex;gap:10px;align-items:flex-start}
.flow-info svg{flex:none;margin-top:2px}
.flow-info p{margin:0;line-height:1.55}
@media (max-width: 768px) {
  html, body { height: auto; overflow-x: hidden; }
  .layout { display: block; min-height: 100vh; }
  .brand-panel { display: none; }
  .form-panel { padding: 32px 20px; min-height: 100vh; align-items: flex-start; }
  .form-box { max-width: 100%; }
}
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
    <a href="{{ url('/') }}" class="brand-logo">
      @include('fafra.logo', ['size' => 22, 'dark' => false])
    </a>
    <div class="brand-center">
      <h1>{!! __('messages.login_hero_title') !!}</h1>
      <p>{{ __('messages.login_hero_desc') }}</p>
      @if(\App\Services\Fafra\Plan::enabled())
      <div class="roles">
        @foreach([['Pembeli','Belanja, pantau pesanan, simpan alamat.','Toko'],
                  ['Mitra','Tautan pribadi, komisi, tim, peringkat, buku kerja.','Dasbor Mitra'],
                  ['Distributor','Jaringan mitra di bawahmu dan penjualannya.','Dasbor Distributor'],
                  ['Karyawan & Dropshipper','Harga khusus sesuai akun.','Toko']] as [$role,$can,$to])
          <div><b>{{ $role }}</b><p>{{ $can }}</p><small>Masuk ke: {{ $to }}</small></div>
        @endforeach
      </div>
      @else
      <div class="brand-pills">
        <div class="pill">
          <div class="ico g">🔬</div>
          <div>
            <b>Skin Analyzer</b>
            <small>{{ __('messages.login_pill_1') }}</small>
          </div>
        </div>
        <div class="pill">
          <div class="ico p">💗</div>
          <div>
            <b>Wellness AI</b>
            <small>{{ __('messages.login_pill_2') }}</small>
          </div>
        </div>
        <div class="pill">
          <div class="ico v">🛍️</div>
          <div>
            <b>{{ __('messages.login_pill_3_title') }}</b>
            <small>{{ __('messages.login_pill_3_desc') }}</small>
          </div>
        </div>
      </div>
    @endif
    </div>
    <div class="brand-footer">
      &copy; {{ date('Y') }} FAFGEN &nbsp;·&nbsp;
      <a href="{{ route('contact.index') }}">{{ __('messages.contact') }}</a>
    </div>
  </div>

  <div class="form-panel">
    <div class="form-box">
      <div class="eyebrow"><span></span> {{ __('messages.welcome_back') }}</div>
      <h2>{{ __('messages.sign_in_account') }}</h2>
      <p class="sub">{{ __('messages.dont_have_account') }} <a href="{{ route('register') }}" style="color:var(--green-d);font-weight:600;">{{ __('messages.free_register') }}</a></p>

      {{-- Friendly Flow Info --}}

      @if($errors->any())
      <div class="alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
      </div>
      @endif

      @if(session('success'))
      <div class="alert success">✅ {{ session('success') }}</div>
      @endif

      <a href="{{ route('auth.google', ['ref' => 'dropship']) }}" class="google-btn">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="20" height="20">
          <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
          <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
          <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
          <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
        </svg>
        {{ __('messages.continue_google') }}
      </a>

      <div class="divider" style="margin-bottom:20px">{{ __('messages.or') ?? 'atau' }}</div>

      <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="field">
          <label for="login">Username / Email</label>
          <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="Masukkan username atau email" required autofocus>
        </div>
        <div class="field">
          <label for="password">{{ __('messages.password') }}</label>
          <div class="pw-wrap">
            <input type="password" id="password" name="password" placeholder="••••••••" required>
            <button type="button" class="pw-toggle" onclick="togglePw()" aria-label="{{ __('messages.show_password') }}">
              <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>
        <div class="remember-row">
          <label><input type="checkbox" name="remember"> {{ __('messages.remember_me') }}</label>
          <a href="{{ route('password.request') }}" style="font-size:13.5px;color:var(--green-d);font-weight:600;text-decoration:none">Lupa password?</a>
        </div>
        <button type="submit" class="btn-submit">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
          {{ __('messages.sign_in') }}
        </button>
      </form>

      <div class="partner-row">
        {{ __('messages.become_partner') }}
        <a href="{{ route('partner.choose') }}">{{ __('messages.click_here') }}</a>
      </div>
    </div>
  </div>
</div>

<script>
function togglePw() {
  var inp = document.getElementById('password');
  var ico = document.getElementById('eye-icon');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
  } else {
    inp.type = 'password';
    ico.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-8z"/><circle cx="12" cy="12" r="3"/>';
  }
}
</script>
</body>
</html>
