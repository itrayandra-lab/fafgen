<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Daftar Dropshipper FAFGEN</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#a57c36;--blue-d:#765717;--blue-light:#f8f1de;--purple:#a57c36;--ink:#17140f;--muted:#5f5e72;--line:#e7e8f1;--surface:#f6f7fb;--red:#ef4444;--green:#a57c36}
html,body{height:100%;font-family:'Inter',system-ui,sans-serif;background:#fff;color:var(--ink);-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
.layout{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.brand-panel{background:#fff;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:48px 56px}
.brand-panel::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 500px at -10% 110%,rgba(165,124,54,0.14),transparent),radial-gradient(600px 400px at 110% -10%,rgba(139,92,246,0.10),transparent);pointer-events:none}
.brand-panel .dots{position:absolute;inset:0;background-image:radial-gradient(circle,rgba(165,124,54,0.18) 1px,transparent 1px);background-size:28px 28px;mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,#000 50%,transparent 100%);pointer-events:none}
.brand-logo{display:flex;align-items:center;gap:10px;position:relative;z-index:1}
.brand-logo .dot{width:11px;height:11px;border-radius:50%;background:linear-gradient(135deg,var(--blue),#a57c36);box-shadow:0 0 14px rgba(165,124,54,0.5)}
.brand-logo span{font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:22px;letter-spacing:-0.04em}
.brand-center{position:relative;z-index:1;flex:1;display:flex;flex-direction:column;justify-content:center;max-width:420px}
.brand-center h1{font-family:'Space Grotesk',sans-serif;font-size:clamp(30px,3vw,40px);font-weight:700;line-height:1.1;letter-spacing:-0.03em;margin-bottom:16px}
.brand-center h1 .g{background:linear-gradient(110deg,var(--blue) 0%,#a57c36 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.brand-center p{font-size:15px;color:var(--muted);line-height:1.65;margin-bottom:30px}
.brand-pills{display:flex;flex-direction:column;gap:12px}
.pill{display:flex;align-items:center;gap:14px;padding:13px 16px;border-radius:12px;background:#fff;border:1px solid var(--line);box-shadow:0 2px 10px rgba(0,0,0,0.04)}
.pill .ico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex:none;font-size:17px}
.pill .ico.b{background:linear-gradient(135deg,#f3e9cf,#e6dcc6)}
.pill .ico.g{background:linear-gradient(135deg,#dcfce7,#bbf7d0)}
.pill .ico.p{background:linear-gradient(135deg,#f3e9cf,#e6dcc6)}
.pill b{display:block;font-size:13.5px;font-weight:600;margin-bottom:1px}
.pill small{font-size:11.5px;color:var(--muted)}
.brand-footer{position:relative;z-index:1;font-size:13px;color:var(--muted)}
.brand-footer a{color:var(--blue-d);font-weight:500}
.form-panel{display:flex;align-items:flex-start;justify-content:center;padding:32px 48px;background:var(--surface);overflow-y:auto}
.form-box{width:100%;max-width:460px;padding-top:8px}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--blue-d);background:var(--blue-light);border:1px solid rgba(165,124,54,0.2);padding:6px 14px;border-radius:30px;margin-bottom:20px}
.eyebrow span{width:6px;height:6px;border-radius:50%;background:var(--blue);display:inline-block}
.form-box h2{font-family:'Space Grotesk',sans-serif;font-size:24px;font-weight:700;letter-spacing:-0.03em;margin-bottom:4px}
.form-box .sub{font-size:14px;color:var(--muted);margin-bottom:24px}
.alert{background:#fff0f4;border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:13px 16px;margin-bottom:16px;font-size:13px;color:#dc2626;display:flex;gap:10px;align-items:flex-start}
.alert svg{flex:none}
.alert.success{background:#dcfce7;border-color:rgba(165,124,54,0.3);color:#166534}
.alert.info{background:var(--blue-light);border-color:rgba(165,124,54,0.3);color:#765717}
.field{margin-bottom:16px}
.field label{display:block;font-size:13px;font-weight:600;color:var(--ink);margin-bottom:8px}
.field label .opt{font-weight:400;color:var(--muted);font-size:12px}
.field input,.field select,.field textarea{width:100%;padding:12px 14px;font-size:14px;font-family:inherit;border:1.5px solid var(--line);border-radius:10px;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s;outline:none}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--blue);box-shadow:0 0 0 4px rgba(165,124,54,0.10)}
.field input::placeholder{color:#c5c4d4}
.field .hint{font-size:12px;color:var(--muted);margin-top:6px;line-height:1.5}
.field .error{font-size:12px;color:var(--red);margin-top:4px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.section-label{display:flex;align-items:center;gap:10px;font-size:12px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.06em;margin:28px 0 16px}
.section-label::after{content:'';flex:1;height:1px;background:var(--line)}
/* Platform Grid - Multiple Selection */
.platform-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:8px}
.platform-option{display:flex;flex-direction:column;align-items:center;gap:10px;padding:18px 10px;border:2px solid var(--line);border-radius:14px;cursor:pointer;transition:all .2s;text-align:center;position:relative;background:#fff}
.platform-option:hover{border-color:var(--blue);background:#f8fafc}
.platform-option.selected{border-color:var(--blue);background:var(--blue-light)}
.platform-option input{display:none}
.platform-option .picon{width:36px;height:36px;display:flex;align-items:center;justify-content:center}
.platform-option .picon svg{width:100%;height:100%}
.platform-option .plabel{font-size:12px;font-weight:600;color:var(--ink);line-height:1.2}
.platform-option .pcheck{position:absolute;top:-8px;right:-8px;width:20px;height:20px;background:var(--blue);border-radius:50%;display:none;align-items:center;justify-content:center;border:2px solid #fff}
.platform-option .pcheck svg{width:12px;height:12px;color:#fff}
.platform-option.selected .pcheck{display:flex}
/* Other Platform Input */
.other-platform-wrap{margin-top:16px;display:none}
.other-platform-wrap.show{display:block}
.other-platform-wrap input{background:#fffbeb;border-color:rgba(245,158,11,0.4)}
.other-platform-wrap input:focus{border-color:var(--amber);box-shadow:0 0 0 4px rgba(245,158,11,0.10)}
.btn-submit{width:100%;padding:15px;border:0;border-radius:12px;cursor:pointer;font-size:15px;font-weight:600;font-family:inherit;background:linear-gradient(110deg,var(--blue) 0%,#d9b56b 50%,#a57c36 100%);background-size:200% 100%;color:#fff;transition:background-position .5s,transform .2s,box-shadow .2s;box-shadow:0 8px 24px rgba(165,124,54,0.28);display:flex;align-items:center;justify-content:center;gap:9px;margin-top:24px}
.btn-submit:hover{background-position:100% 0;transform:translateY(-1px)}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none}
.login-row{margin-top:20px;text-align:center;padding:16px;background:#fff;border:1px solid var(--line);border-radius:12px;font-size:13px;color:var(--muted)}
.login-row a{color:var(--blue-d);font-weight:600}
.info-note{background:#fffbeb;border:1.5px solid rgba(245,158,11,0.3);border-radius:12px;padding:16px;margin-top:20px;font-size:13px;color:#92400e;display:flex;gap:12px;align-items:flex-start}
.info-note .icon{flex:none;width:20px;height:20px;opacity:0.8}
.info-note p{margin:0;line-height:1.6}
.discount-badge{display:inline-flex;align-items:center;gap:6px;background:linear-gradient(110deg,#fbbf24,#f59e0b);color:#78350f;font-size:12px;font-weight:700;padding:6px 14px;border-radius:20px;margin-bottom:20px}
.flow-info{background:linear-gradient(135deg,#f8f1de,#f3e9cf);border:1.5px solid rgba(165,124,54,0.3);border-radius:12px;padding:13px 16px;margin-bottom:20px;font-size:13px;color:#765717;display:flex;gap:10px;align-items:flex-start}
.flow-info svg{flex:none;margin-top:2px}
.flow-info p{margin:0;line-height:1.55}
@media(max-width:768px){html,body{height:auto;overflow-x:hidden}.layout{display:block;min-height:100vh}.brand-panel{display:none}.form-panel{padding:24px 20px;min-height:100vh;align-items:flex-start}.form-box{max-width:100%}.platform-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:480px){.platform-grid{grid-template-columns:repeat(2,1fr)}}
</style>
</head>
<body>
<div class="layout">
  <div class="brand-panel">
    <div class="dots"></div>
    <a href="{{ url('/') }}" class="brand-logo">
      @include('fafra.logo', ['size' => 22, 'dark' => false])
    </a>

    <div class="brand-center">
      <h1>Daftar Dropshipper<br><span class="g">FAFGEN</span></h1>
      <p>Jual produk FAFGEN tanpa perlu stok barang. Deposit tidak dipungut biaya, mulai jual hari ini!</p>

      <div class="discount-badge">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        Diskon 15% untuk Dropshipper
      </div>

      <div class="brand-pills">
        <div class="pill">
          <div class="ico b">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          </div>
          <div><b>Tanpa Stok</b><small>Tidak perlu modal untuk stok barang</small></div>
        </div>
        <div class="pill">
          <div class="ico g">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </div>
          <div><b>Harga Khusus</b><small>Dapat diskon 15% dari harga normal</small></div>
        </div>
        <div class="pill">
          <div class="ico p">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          </div>
          <div><b>FAFGEN Kirim</b><small>Proses order & pengiriman dari FAFGEN</small></div>
        </div>
        <div class="pill">
          <div class="ico b">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          </div>
          <div><b>Multi Platform</b><small>Bisa jual di TikTok, Shopee, IG, dll</small></div>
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
      <div class="eyebrow"><span></span> Dropshipper FAFGEN</div>
      <h2>Buat Akun Dropshipper</h2>
      <p class="sub">Daftar gratis, mulai jualan hari ini!</p>

      @if(session('success'))
      <div class="alert success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        {{ session('success') }}
      </div>
      @endif
      @if(session('error'))
      <div class="alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ session('error') }}
      </div>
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

      <form action="{{ route('dropship.register.submit') }}" method="POST" id="regForm">
        @csrf

        {{-- JIKA SUDAH LOGIN: Form simplified --}}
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
              <div style="font-size:13px;color:#6b7280;margin-top:4px;">📱 {{ auth()->user()->phone }}</div>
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
            <div class="hint">Wajib untuk koordinasi order & notifikasi WhatsApp</div>
          </div>

          <div class="field">
            <label for="store_name">Nama Toko Online <span style="color:#ef4444;">*</span></label>
            <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}" placeholder="Contoh: Toko Cantik Shop" required>
            <div class="hint">Nama toko online kamu di platform yang dipilih</div>
          </div>

        @else
          {{-- JIKA BELUM LOGIN: Form lengkap (tanpa Google button) --}}

          <div class="field">
            <label for="name">Nama Lengkap <span style="color:#ef4444;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
          </div>
          <div class="field-row">
            <div class="field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com">
            </div>
            <div class="field">
              <label for="phone">No. WhatsApp</label>
              <input type="text" id="phone" name="phone" value="{{ old('phone', $userData['phone'] ?? '') }}" placeholder="08xxxxxxxxxx" required>
              <div class="hint">Untuk koordinasi & notifikasi order</div>
            </div>
          </div>
          <div class="field">
            <label for="store_name">Nama Toko Online <span style="color:#ef4444;">*</span></label>
            <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}" placeholder="Contoh: Toko Cantik Shop" required>
            <div class="hint">Nama toko online kamu di platform yang dipilih</div>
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

        {{-- Platform Selection - Multiple --}}
        <div class="section-label">Platform Jualan</div>
        <div style="font-size:13px;color:#6b7280;margin-bottom:14px;">Pilih satu atau lebih platform yang kamu gunakan untuk berjualan.</div>

        <div class="platform-grid" id="platformGrid">
          @php
            $platforms = [
              [
                'key' => 'tiktok',
                'label' => 'TikTok Shop',
                'icon' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>',
                'color' => '#000000'
              ],
              [
                'key' => 'shopee',
                'label' => 'Shopee',
                'icon' => '<svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="6" fill="#EE4D2D"/><text x="12" y="16.6" text-anchor="middle" font-family="Poppins,Arial,sans-serif" font-size="13" font-weight="700" fill="#fff">S</text></svg>',
                'color' => '#EE4D2D'
              ],
              [
                'key' => 'instagram',
                'label' => 'Instagram',
                'icon' => '<svg viewBox="0 0 24 24" fill="url(#insta-gradient)"><defs><linearGradient id="insta-gradient" x1="0%" y1="100%" x2="100%" y2="0%"><stop offset="0%" stop-color="#FFDC80"/><stop offset="50%" stop-color="#F56040"/><stop offset="100%" stop-color="#833AB4"/></linearGradient></defs><rect x="2" y="2" width="20" height="20" rx="5" fill="none" stroke="url(#insta-gradient)" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="url(#insta-gradient)" stroke-width="2"/><circle cx="18" cy="6" r="1.5" fill="url(#insta-gradient)"/></svg>',
                'color' => '#E4405F'
              ],
              [
                'key' => 'facebook',
                'label' => 'Facebook',
                'icon' => '<svg viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
                'color' => '#1877F2'
              ],
              [
                'key' => 'lazada',
                'label' => 'Lazada',
                'icon' => '<svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="6" fill="#0F147A"/><text x="12" y="16.6" text-anchor="middle" font-family="Poppins,Arial,sans-serif" font-size="13" font-weight="700" fill="#fff">L</text></svg>',
                'color' => '#0F147A'
              ],
              [
                'key' => 'tokopedia',
                'label' => 'Tokopedia',
                'icon' => '<svg viewBox="0 0 24 24" fill="#03AC0E"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-6h2v6zm4 0h-2v-6h2v6zm0-8H9V7h6v2z"/><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z" fill="none"/><circle cx="12" cy="12" r="10" fill="none" stroke="#03AC0E" stroke-width="2"/><path d="M12 6v6l4 2" fill="none" stroke="#03AC0E" stroke-width="2" stroke-linecap="round"/></svg>',
                'color' => '#03AC0E'
              ],
              [
                'key' => 'whatsapp',
                'label' => 'WhatsApp',
                'icon' => '<svg viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
                'color' => '#25D366'
              ],
              [
                'key' => 'lainnya',
                'label' => 'Lainnya',
                'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>',
                'color' => '#6b7280'
              ],
            ];
            $selectedPlatforms = old('platforms', []);
          @endphp

          @foreach($platforms as $p)
            <label class="platform-option {{ in_array($p['key'], $selectedPlatforms) ? 'selected' : '' }}" data-platform="{{ $p['key'] }}">
              <input type="checkbox" name="platforms[]" value="{{ $p['key'] }}" {{ in_array($p['key'], $selectedPlatforms) ? 'checked' : '' }}>
              <div class="picon" style="color: {{ $p['color'] }}">{!! $p['icon'] !!}</div>
              <div class="plabel">{{ $p['label'] }}</div>
              <div class="pcheck">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
              </div>
            </label>
          @endforeach
        </div>

        {{-- Error message for platforms --}}
        @error('platforms')
          <div class="error" style="margin-top:6px;">{{ $message }}</div>
        @enderror

        {{-- Other Platform Input --}}
        <div class="other-platform-wrap {{ in_array('lainnya', $selectedPlatforms) ? 'show' : '' }}" id="otherPlatformWrap">
          <div class="field">
            <label for="platform_other">Nama Platform Lainnya</label>
            <input type="text" id="platform_other" name="platform_other" value="{{ old('platform_other') }}" placeholder="Contoh: Bukalapak, Blibli">
            <div class="hint">Sebutkan nama platform jualan kamu yang lain</div>
          </div>
        </div>

        <div class="info-note">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
          </svg>
          <p>Setelah daftar, tim FAFGEN akan mengecek & mengaktifkan akun dropshipper kamu dalam 1x24 jam kerja.</p>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          @auth
            Daftar Jadi Dropshipper
          @else
            Daftar - Gratis!
          @endauth
        </button>
      </form>

      @guest
      <div class="login-row">Sudah punya akun dropshipper? <a href="{{ route('login') }}">Masuk di sini</a></div>
      @endguest
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Platform selection toggle
  const platformGrid = document.getElementById('platformGrid');
  const otherWrap = document.getElementById('otherPlatformWrap');

  if (platformGrid) {
    platformGrid.addEventListener('click', function(e) {
      const option = e.target.closest('.platform-option');
      if (!option) return;

      const checkbox = option.querySelector('input[type="checkbox"]');
      const platform = option.dataset.platform;

      // Toggle selection
      checkbox.checked = !checkbox.checked;
      option.classList.toggle('selected', checkbox.checked);

      // Show/hide other platform input
      const lainnyaChecked = document.querySelector('input[value="lainnya"]')?.checked;
      if (lainnyaChecked) {
        otherWrap.classList.add('show');
      } else {
        otherWrap.classList.remove('show');
      }
    });

    // Initial check
    const lainnyaChecked = document.querySelector('input[value="lainnya"]')?.checked;
    if (lainnyaChecked) {
      otherWrap.classList.add('show');
    }
  }

  // Phone normalization
  const phone = document.querySelector('input[name="phone"]');
  if (phone) {
    phone.addEventListener('input', function(e) {
      let v = e.target.value.replace(/\D/g, '');
      if (v.startsWith('08')) v = '628' + v.substring(2);
      e.target.value = v;
    });
  }

  // Form submit validation
  const form = document.getElementById('regForm');
  const btn = document.getElementById('submitBtn');
  if (form && btn) {
    form.addEventListener('submit', function(e) {
      // Check if at least one platform selected
      const platforms = document.querySelectorAll('input[name="platforms[]"]:checked');
      if (platforms.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 platform jualan!');
        return;
      }

      // Check "lainnya" has value if selected
      const lainnyaChecked = document.querySelector('input[value="lainnya"]')?.checked;
      if (lainnyaChecked) {
        const otherInput = document.getElementById('platform_other');
        if (!otherInput.value.trim()) {
          e.preventDefault();
          alert('Silakan isi nama platform lainnya!');
          otherInput.focus();
          return;
        }
      }

      // Password validation for guests
      const pw = document.querySelector('input[name="password"]');
      const cf = document.querySelector('input[name="password_confirmation"]');
      if (pw && cf) {
        if (pw.value !== cf.value) {
          e.preventDefault();
          alert('Password dan konfirmasi password tidak sama!'); return;
        }
        if (pw.value.length < 8) {
          e.preventDefault();
          alert('Password minimal 8 karakter!'); return;
        }
      }

      btn.disabled = true;
      btn.innerHTML = 'Memproses...';
    });
  }
});
</script>
</body>
</html>
