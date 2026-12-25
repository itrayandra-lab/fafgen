<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Daftar FAFGEN Affiliate</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--green:#a57c36;--green-d:#8a6620;--green-light:#f8f1de;--pink:#c9a45c;--ink:#17140f;--muted:#5f5e72;--line:#e7e8f1;--surface:#f6f7fb;--red:#ef4444;--amber:#f59e0b}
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
.pill b{display:block;font-size:13.5px;font-weight:600;margin-bottom:1px}
.pill small{font-size:11.5px;color:var(--muted)}
.brand-footer{position:relative;z-index:1;font-size:13px;color:var(--muted)}
.brand-footer a{color:var(--green-d);font-weight:500}
.form-panel{display:flex;align-items:flex-start;justify-content:center;padding:32px 48px;background:var(--surface);overflow-y:auto}
.form-box{width:100%;max-width:460px;padding-top:8px}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--green-d);background:var(--green-light);border:1px solid rgba(165,124,54,0.2);padding:6px 14px;border-radius:30px;margin-bottom:20px}
.eyebrow span{width:6px;height:6px;border-radius:50%;background:var(--green);display:inline-block}
.form-box h2{font-family:'Space Grotesk',sans-serif;font-size:24px;font-weight:700;letter-spacing:-0.03em;margin-bottom:4px}
.form-box .sub{font-size:14px;color:var(--muted);margin-bottom:24px}
.alert{background:#fff0f4;border:1px solid rgba(255,92,157,0.3);border-radius:12px;padding:13px 16px;margin-bottom:16px;font-size:13px;color:#c0215a;display:flex;gap:10px;align-items:flex-start}
.alert svg{flex:none}
.alert.success{background:var(--green-light);border-color:rgba(165,124,54,0.3);color:var(--green-d)}
.alert.info{background:#f8f1de;border-color:rgba(165,124,54,0.3);color:#765717}
.invite-banner{background:linear-gradient(135deg,#f8f1de,#dcfce7);border:1.5px solid rgba(165,124,54,0.3);border-radius:14px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:12px}
.invite-banner .icon{font-size:22px;flex:none}
.invite-banner .text{font-size:13px;color:#166534}
.invite-banner .text strong{display:block;font-weight:700;font-size:14px;margin-bottom:2px}
.btn-google{width:100%;padding:12px;border:1.5px solid var(--line);border-radius:12px;cursor:pointer;font-size:14px;font-weight:600;font-family:inherit;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s,transform .2s;display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:16px}
.btn-google:hover{border-color:var(--green);box-shadow:0 2px 8px rgba(165,124,54,0.12);transform:translateY(-1px)}
.btn-google svg{width:20px;height:20px;flex:none}
.divider{display:flex;align-items:center;gap:12px;margin-bottom:18px;color:var(--muted);font-size:12px;font-weight:600}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--line)}
.field{margin-bottom:14px}
.field label{display:block;font-size:13px;font-weight:600;color:var(--ink);margin-bottom:6px}
.field label .opt{font-weight:400;color:var(--muted);font-size:12px}
.field input,.field select,.field textarea{width:100%;padding:11px 14px;font-size:14px;font-family:inherit;border:1.5px solid var(--line);border-radius:10px;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s;outline:none}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--green);box-shadow:0 0 0 4px rgba(165,124,54,0.10)}
.field input::placeholder{color:#c5c4d4}
.field .hint{font-size:12px;color:var(--muted);margin-top:5px;line-height:1.4}
.field .error{font-size:12px;color:var(--red);margin-top:4px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.section-label{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin:20px 0 12px}
.section-label::after{content:'';flex:1;height:1px;background:var(--line)}
.btn-submit{width:100%;padding:14px;border:0;border-radius:12px;cursor:pointer;font-size:15px;font-weight:600;font-family:inherit;background:linear-gradient(110deg,var(--green) 0%,#cfa95e 50%,var(--pink) 100%);background-size:200% 100%;color:#fff;transition:background-position .5s,transform .2s,box-shadow .2s;box-shadow:0 8px 24px rgba(165,124,54,0.28);display:flex;align-items:center;justify-content:center;gap:9px;margin-top:8px}
.btn-submit:hover{background-position:100% 0;transform:translateY(-1px)}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none}
.pw-strength{margin-top:6px;display:none}
.pw-strength-bar{height:4px;border-radius:2px;background:#e5e7eb;overflow:hidden;margin-bottom:4px}
.pw-strength-fill{height:100%;border-radius:2px;transition:all .3s;width:0}
.pw-strength-fill.weak{width:33%;background:#ef4444}
.pw-strength-fill.medium{width:66%;background:#f59e0b}
.pw-strength-fill.strong{width:100%;background:#a57c36}
.pw-strength-text{font-size:11px;font-weight:600}
.pw-strength-text.weak{color:#ef4444}
.pw-strength-text.medium{color:#f59e0b}
.pw-strength-text.strong{color:#a57c36}
.verif-note{background:#fffbeb;border:1.5px solid rgba(245,158,11,0.3);border-radius:12px;padding:13px 16px;margin-bottom:20px;font-size:13px;color:#92400e;display:flex;gap:10px;align-items:flex-start}
.verif-note .icon{flex:none;font-size:18px}
.verif-note p{margin:0;line-height:1.5}
.cutoff{margin:0 0 20px;font-size:12.5px;color:#92400e}
.cutoff summary{cursor:pointer;font-weight:600;padding:2px 0}
.cutoff p{margin:6px 0 0;line-height:1.6}
.invite-box{margin:2px 0 18px;font-size:13px;color:#4b5563}
.invite-box summary{cursor:pointer;font-weight:600;color:#065f46;padding:2px 0}
.ref-info{background:linear-gradient(135deg,#fffbeb,#fef9c3);border:1.5px solid rgba(245,158,11,0.35);border-radius:12px;padding:13px 16px;margin-bottom:8px;font-size:13px;color:#92400e;display:flex;gap:10px;align-items:flex-start}
.ref-info .icon{flex:none;font-size:18px}
.ref-info p{margin:0;line-height:1.5}
@media(max-width:768px){html,body{height:auto;overflow-x:hidden}.layout{display:block;min-height:100vh}.brand-panel{display:none}.form-panel{padding:24px 16px;min-height:100vh;align-items:flex-start}.form-box{max-width:100%}}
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
      <h1>Daftar Affiliate<br><span class="g">FAFGEN</span></h1>
      <p>Daftar sekarang, mulai promosikan produk FAFGEN dan dapatkan komisi hingga {{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::maxRate()) }}%.</p>
      <div class="brand-pills">
        <div class="pill">
          <div class="ico g">💰</div>
          <div><b>Komisi {{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::affiliateRate(\App\Services\AffiliateRates::startLevel())) }}%</b><small>Level awal ({{ \App\Services\AffiliateRates::levelName(\App\Services\AffiliateRates::startLevel()) }}), dari penjualan via link referral kamu</small></div>
        </div>
        <div class="pill">
          <div class="ico p">🏆</div>
          @php $topLevel = collect(\App\Services\AffiliateRates::tiers())->last(); @endphp
          @if(\App\Services\Fafra\Plan::enabled())
          <div><b>Naik peringkat</b><small>Sampai {{ $topLevel['name'] }} {{ \App\Services\AffiliateRates::format($topLevel['rate']) }}%, dari penjualan pribadi dan tim</small></div>
          @else
          <div><b>Naik Level</b><small>{{ $topLevel['name'] }} {{ \App\Services\AffiliateRates::format($topLevel['rate']) }}% jika penjualan ≥ Rp {{ \App\Services\AffiliateRates::format($topLevel['min_sales']) }}</small></div>
          @endif
        </div>
        <div class="pill">
          <div class="ico g">🏪</div>
          <div><b>Payout ke Rekening</b><small>Verifikasi identitas & data bank nanti di dashboard</small></div>
        </div>
      </div>
    </div>

    <div class="brand-footer">
      &copy; {{ date('Y') }} FAFGEN &nbsp;·&nbsp;
      <a href="{{ route('contact.index') }}">Kontak</a>
    </div>
  </div>

  <div class="form-panel">
    <div class="form-box">
      <div class="eyebrow"><span></span> Affiliate FAFGEN</div>
      <h2>Buat Akun Affiliate</h2>
      <p class="sub">Daftar gratis, aktivasi instan.</p>

      @if(session('success'))
      <div class="alert success">✅ {{ session('success') }}</div>
      @endif
      @if(session('error'))
      <div class="alert">⚠️ {{ session('error') }}</div>
      @endif
      @if($errors->any())
      <div class="alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
      </div>
      @endif

      {{-- Info Banner untuk Google User --}}
      @if(session('info'))
      <div style="background:#f8f1de;border:1px solid rgba(165,124,54,0.3);border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#765717;display:flex;gap:10px;align-items:flex-start;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex:none;margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <div>{{ session('info') }}</div>
      </div>
      @endif

      {{-- Distributor Invite Banner --}}
      @if($referredBy)
      <div class="invite-banner">
        <div class="icon">🎁</div>
        <div class="text">
          <strong>Undangan dari {{ $referredBy }}</strong>
          Kamu akan terdaftar sebagai affiliate di bawah distributor ini.
        </div>
      </div>
      @endif

      {{-- Info singkat: satu baris + penjelasan opsional yang terlipat --}}
      <div class="verif-note" style="margin-bottom:12px;">
        <div class="icon">&#128203;</div>
        <p>Setelah daftar, lengkapi <strong>verifikasi KTP &amp; rekening</strong> di dashboard (diperiksa 1&times;24 jam).</p>
      </div>
      <details class="cutoff">
        <summary>Kapan waktu terbaik untuk daftar?</summary>
        <p>Setiap periode komisi berjalan dari tanggal <strong>26</strong> sampai tanggal <strong>25</strong> bulan berikutnya, lalu dibukukan. Mendaftar tepat setelah penutupan (sekitar tanggal 26) memberi waktu paling panjang untuk mengumpulkan penjualan.</p>
      </details>

      <form action="{{ route('partner.affiliate.register.submit') }}" method="POST" id="regForm">
        @csrf

        {{-- JIKA SUDAH LOGIN: Form simplified (hanya phone + referral code) --}}
        @auth
          {{-- Tampilkan data akun --}}
          <div style="background:#f8f1de;border:1.5px solid rgba(165,124,54,0.3);border-radius:12px;padding:14px 16px;margin-bottom:20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <div style="font-size:12px;color:#6b7280;">Akun kamu</div>
              @if(auth()->user()->google_id)
                <span style="background:#4285f4;color:#fff;font-size:10px;padding:2px 8px;border-radius:10px;font-weight:600;">Google</span>
              @endif
            </div>
            <div style="font-size:15px;font-weight:700;color:#1f2937;">{{ auth()->user()->name }}</div>
            <div style="font-size:13px;color:#6b7280;">{{ auth()->user()->email }}</div>
            @if(auth()->user()->phone)
              <div style="font-size:13px;color:#6b7280;margin-top:2px;">📱 {{ auth()->user()->phone }}</div>
            @endif
          </div>

          {{-- Phone - required untuk Google user atau yang belum punya phone --}}
          <div class="field">
            <label for="phone">
              No. WhatsApp
              @if(!auth()->user()->phone || auth()->user()->google_id)
                <span style="color:#ef4444;">*</span>
              @else
                <span style="color:#9ca3af;font-weight:400;">(opsional)</span>
              @endif
            </label>
            <input type="text" id="phone" name="phone"
              value="{{ $userData['phone'] ?? auth()->user()->phone ?? '' }}"
              placeholder="08xxxxxxxxxx"
              {{ !auth()->user()->phone || auth()->user()->google_id ? 'required' : '' }}
              style="width:100%;padding:12px 15px;font-size:14px;font-family:inherit;border:1.5px solid #e7e8f1;border-radius:10px;outline:none;"
              onfocus="this.style.borderColor='#a57c36';this.style.boxShadow='0 0 0 4px rgba(165,124,54,0.10)'"
              onblur="this.style.borderColor='#e7e8f1';this.style.boxShadow='none'">
            <div class="hint">Wajib untuk jadi affiliate dan menerima notifikasi WhatsApp</div>
          </div>

        @else
          {{-- JIKA BELUM LOGIN: Form lengkap (TANPA Google - affiliate WAJIB punya phone) --}}

          <div class="field">
            <label for="name">Nama Lengkap <span style="color:#ef4444;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $userData['name'] ?? '') }}" placeholder="Nama lengkap Anda" required autofocus>
          </div>
          <div class="field-row">
              <div class="field">
                <label for="email">Email <span style="color:#ef4444;">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $userData['email'] ?? '') }}" placeholder="email@contoh.com" required>
              </div>
              <div class="field">
                <label for="phone">No. WhatsApp <span style="color:#ef4444;">*</span></label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $userData['phone'] ?? '') }}" placeholder="08xxxxxxxxxx" required>
              </div>
          </div>
          <div class="field-row">
              <div class="field">
                <label for="password">Password <span style="color:#ef4444;">*</span></label>
                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required minlength="8">
              </div>
              <div class="field">
                <label for="password_confirmation">Konfirmasi Password <span style="color:#ef4444;">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang password" required>
              </div>
          </div>

        @endauth

        {{-- Kode undangan Distributor: hanya relevan bila diajak Distributor FAFGEN --}}
        @if($inviteCode)
        <input type="hidden" name="invite" value="{{ $inviteCode }}">
        <div class="field">
          <label>Undangan Distributor</label>
          <input type="text" value="Diundang oleh {{ $referredBy }}" disabled style="background:#f8f1de;border-color:#a57c36;color:#166534">
          <div class="hint">Kamu akan bergabung di tim distributor ini. Tidak perlu mengisi apa pun.</div>
        </div>
        @else
        <details class="invite-box" {{ ($errors->has('invite') || old('invite')) ? 'open' : '' }}>
          <summary>Diajak masuk tim oleh Distributor FAFGEN?</summary>
          <div class="field" style="margin:10px 0 0;">
            <label for="invite">Kode Undangan Tim</label>
            <input type="text" id="invite" name="invite" value="{{ old('invite') }}" placeholder="Contoh: ABC123" autocomplete="off">
            <div class="hint">Kode ini ada di Link Undangan Tim milik Distributor (bagian setelah /invite/). Isi hanya jika ada Distributor yang mengajak kamu. Kalau tidak ada, abaikan bagian ini dan langsung daftar.</div>
          </div>
        </details>
        @endif

        <button type="submit" class="btn-submit" id="submitBtn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
          @auth
            Gabung Affiliate
          @else
            Daftar — Gratis!
          @endauth
        </button>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Phone normalization
  const phone = document.querySelector('input[name="phone"]');
  if (phone) {
    phone.addEventListener('input', function(e) {
      let v = e.target.value.replace(/\D/g, '');
      if (v.startsWith('08')) v = '628' + v.substring(2);
      e.target.value = v;
    });
  }

  // Password strength
  const pwInput = document.getElementById('password');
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
        pwText.textContent = 'Lemah';
      } else if (val.length < 8 || !/[A-Z]/.test(val) || !/[0-9]/.test(val)) {
        pwFill.classList.add('medium'); pwText.classList.add('medium');
        pwText.textContent = 'Sedang — perlu huruf besar & angka';
      } else {
        pwFill.classList.add('strong'); pwText.classList.add('strong');
        pwText.textContent = 'Kuat ✓';
      }
    });
  }

  // Form submit
  const form = document.getElementById('regForm');
  const btn = document.getElementById('submitBtn');
  if (form && btn) {
    form.addEventListener('submit', function(e) {
      const pw = document.querySelector('input[name="password"]').value;
      const cf = document.querySelector('input[name="password_confirmation"]').value;
      if (pw !== cf) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak sama!'); return;
      }
      if (pw.length < 8) {
        e.preventDefault();
        alert('Password minimal 8 karakter!'); return;
      }
      btn.disabled = true;
      btn.innerHTML = '⏳ Memproses...';
    });
  }
});
</script>
</body>
</html>
