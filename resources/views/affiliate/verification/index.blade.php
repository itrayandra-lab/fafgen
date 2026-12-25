<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Verifikasi Akun — FAFGEN Affiliate</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--green:#a57c36;--green-d:#8a6620;--green-light:#f8f1de;--pink:#c9a45c;--ink:#17140f;--muted:#5f5e72;--line:#e7e8f1;--surface:#f6f7fb;--red:#ef4444;--amber:#f59e0b;--blue:#a57c36;--purple:#a57c36}
html,body{min-height:100%;font-family:'Inter',system-ui,sans-serif;background:var(--surface);color:var(--ink);-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
.topnav{display:flex;align-items:center;padding:14px 24px;background:#fff;border-bottom:1px solid var(--line);gap:10px}
.topnav .brand{display:flex;align-items:center;gap:8px;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:18px}
.topnav .brand .dot{width:9px;height:9px;border-radius:50%;background:linear-gradient(135deg,var(--green),var(--pink))}
.topnav .back{font-size:13px;color:var(--muted);margin-left:auto;display:flex;align-items:center;gap:4px}
.topnav .back:hover{color:var(--ink)}
.page-header{background:#fff;border-bottom:1px solid var(--line);padding:20px 24px 0}
.page-header h1{font-family:'Space Grotesk',sans-serif;font-size:20px;font-weight:700;letter-spacing:-0.02em;margin-bottom:4px}
.page-header p{font-size:13px;color:var(--muted);margin-bottom:18px}
.steps{display:flex;gap:0;padding:0 24px;background:#fff}
.step{flex:1;display:flex;flex-direction:column;align-items:center;gap:5px;padding:14px 6px;position:relative;cursor:default}
.step::after{content:'';position:absolute;top:24px;left:50%;width:100%;height:2px;background:var(--line);z-index:0}
.step:last-child::after{display:none}
.step .num{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;border:2px solid var(--line);background:#fff;color:var(--muted);position:relative;z-index:1;transition:all .3s}
.step .label{font-size:10px;font-weight:600;color:var(--muted);text-align:center;white-space:nowrap}
.step.active .num{background:var(--green);border-color:var(--green);color:#fff;transform:scale(1.1)}
.step.active .label{color:var(--green-d)}
.step.done .num{background:var(--green-light);border-color:var(--green);color:var(--green-d)}
.step.done .label{color:var(--green-d)}
.step.done::after{background:var(--green)}
.progress-wrap{padding:0 24px 16px;background:#fff}
.progress-bar{height:4px;background:#e5e7eb;border-radius:2px;overflow:hidden}
.progress-fill{height:100%;background:linear-gradient(90deg,var(--green),#cfa95e);border-radius:2px;transition:width .5s ease}
.card{max-width:640px;margin:0 auto 24px;padding:0 16px}
.card-inner{background:#fff;border-radius:16px;border:1px solid var(--line);overflow:hidden}
.step-content{padding:24px 28px 20px}
.step-content h2{font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:700;margin-bottom:3px}
.step-content .desc{font-size:13px;color:var(--muted);margin-bottom:20px;line-height:1.5}
.alert{background:#fff0f4;border:1px solid rgba(255,92,157,0.3);border-radius:10px;padding:11px 14px;margin-bottom:16px;font-size:13px;color:#c0215a}
.alert.success{background:var(--green-light);border-color:rgba(165,124,54,0.3);color:var(--green-d)}
.alert.info{background:#f8f1de;border-color:rgba(165,124,54,0.3);color:#765717}
.alert.warning{background:#fffbeb;border-color:rgba(245,158,11,0.3);color:#92400e}
.alert.green{background:#f8f1de;border-color:rgba(165,124,54,0.3);color:#065f46}
.section-tag{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;color:var(--purple);background:#f8f1de;border:1px solid rgba(139,92,246,0.2);padding:4px 10px;border-radius:20px;margin-bottom:14px;text-transform:uppercase;letter-spacing:0.04em}
.field{margin-bottom:14px}
.field label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
.field label .req{color:var(--red)}
.field label .opt{font-weight:400;color:var(--muted);font-size:12px}
.field input,.field select,.field textarea{width:100%;padding:10px 13px;font-size:14px;font-family:inherit;border:1.5px solid var(--line);border-radius:10px;background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s;outline:none}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--green);box-shadow:0 0 0 4px rgba(165,124,54,0.10)}
.field input::placeholder,.field textarea::placeholder{color:#c5c4d4}
.field .hint{font-size:12px;color:var(--muted);margin-top:5px}
.field .error{font-size:12px;color:var(--red);margin-top:4px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
textarea{resize:vertical}

/* Upload area */
.upload-area{border:2px dashed var(--line);border-radius:12px;padding:28px 16px;text-align:center;cursor:pointer;transition:border-color .2s,background .2s;background:#fafafa;position:relative}
.upload-area:hover{border-color:var(--green);background:#f8f1de}
.upload-area.dragover{border-color:var(--green);background:#f8f1de}
.upload-area input{display:none}
.upload-area .icon{font-size:36px;margin-bottom:8px;display:block}
.upload-area .title{font-size:13px;font-weight:600;margin-bottom:3px;color:var(--ink)}
.upload-area .sub{font-size:11px;color:var(--muted)}
.upload-area.has-file{border-style:solid;border-color:var(--green);background:var(--green-light)}
.upload-area.has-file .title{color:var(--green-d)}
.photo-preview{position:relative;display:inline-block}
.photo-preview img{max-width:100%;max-height:180px;border-radius:10px;border:1.5px solid var(--line)}
.photo-preview .remove-btn{position:absolute;top:8px;right:8px;background:#ef4444;color:#fff;border:none;border-radius:50%;width:24px;height:24px;font-size:12px;cursor:pointer;display:flex;align-items:center;justify-content:center}

/* Navigation */
.photo-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:10px}
.pa-btn{flex:1;min-width:150px;padding:11px 14px;border:1.5px solid var(--line);border-radius:12px;background:#fff;font-family:inherit;font-weight:600;font-size:13px;color:var(--ink,#0f172a);cursor:pointer;transition:border-color .15s,background .15s}
.pa-btn:hover{border-color:var(--green,#a57c36);background:#f8f1de}
.step-nav{display:flex;justify-content:space-between;align-items:center;padding:18px 28px;border-top:1px solid var(--line);gap:12px}
.btn-back{display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--muted);padding:10px 14px;border-radius:10px;border:1.5px solid var(--line);background:#fff;cursor:pointer;transition:all .2s}
.btn-back:hover{border-color:var(--green);color:var(--green-d)}
.btn-next,.btn-submit{background:var(--green);color:#fff;border:0;border-radius:10px;padding:11px 20px;font-size:14px;font-weight:600;font-family:inherit;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:7px;box-shadow:0 4px 12px rgba(165,124,54,0.3)}
.btn-next:hover{background:var(--green-d);box-shadow:0 6px 16px rgba(165,124,54,0.4)}
.btn-submit{background:linear-gradient(110deg,var(--green) 0%,#cfa95e 50%,var(--pink) 100%);background-size:200%;box-shadow:0 6px 20px rgba(165,124,54,0.35)}
.btn-submit:hover{background-position:100%}
.btn-next:disabled,.btn-submit:disabled{opacity:.6;cursor:not-allowed}

/* Username sosial media */
.handle-input{display:flex;align-items:center;border:1.5px solid var(--line);border-radius:10px;background:#fff;overflow:hidden;transition:border-color .2s,box-shadow .2s}
.handle-input:focus-within{border-color:var(--green);box-shadow:0 0 0 3px rgba(165,124,54,0.1)}
.handle-input .at{padding:0 4px 0 12px;color:var(--muted);font-weight:600}
.field .handle-input input{border:0;box-shadow:none;padding-left:2px;flex:1;min-width:0}
.handle-check{font-size:12px;margin-top:6px;min-height:16px}
.handle-check a{color:var(--green-d);font-weight:600;text-decoration:none}
.handle-check.bad{color:#b91c1c}
/* Checkbox */
.cb-list{display:flex;flex-direction:column;gap:10px}
.cb-item{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border:1.5px solid var(--line);border-radius:10px;cursor:pointer;transition:all .2s;background:#fff;user-select:none}
.cb-item:hover{border-color:var(--green);background:#f8f1de}
.cb-item input[type="checkbox"],
.cb-item input[type="radio"]{display:none;width:18px;height:18px;margin-top:1px;cursor:pointer;accent-color:var(--green)}
.cb-item .cb-check{width:18px;height:18px;border:2px solid var(--line);border-radius:5px;flex:none;display:flex;align-items:center;justify-content:center;font-size:11px;transition:all .2s;margin-top:1px}
.cb-item.checked .cb-check{background:var(--green);border-color:var(--green);color:#fff}
.cb-item.checked{border-color:var(--green);background:var(--green-light)}
.cb-item .cb-text{flex:1}
.cb-item .cb-title{font-size:13px;font-weight:600}
.cb-item .cb-sub{font-size:12px;color:var(--muted);margin-top:1px}

/* Success screen */
.success-screen{text-align:center;padding:40px 20px}
.success-icon{font-size:64px;margin-bottom:16px}
.success-title{font-family:'Space Grotesk',sans-serif;font-size:22px;font-weight:700;margin-bottom:8px;color:var(--ink)}
.success-desc{font-size:14px;color:var(--muted);line-height:1.6;max-width:400px;margin:0 auto 24px}
.success-note{background:var(--green-light);border:1px solid rgba(165,124,54,0.3);border-radius:12px;padding:16px;margin-top:20px;text-align:left}
.success-note .note-title{font-weight:700;color:var(--green-d);margin-bottom:8px;font-size:13px}
.success-note .note-item{display:flex;align-items:center;gap:8px;font-size:13px;color:#065f46;margin-bottom:6px}
.success-note .note-item:last-child{margin-bottom:0}
.success-note .note-item .check{color:var(--green);font-weight:700}

/* OCR auto-fill notice */
.ocr-notice{background:#fef3c7;border:1px solid rgba(245,158,11,0.3);border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;color:#92400e;display:none}
.ocr-notice.show{display:block}
.ocr-notice strong{color:#b45309}

@media(max-width:600px){
  .sosmed-grid{grid-template-columns:1fr}
  .field-row{grid-template-columns:1fr}
  .step .label{display:none}
}
</style>
</head>
<body>

{{-- Top nav --}}
<div class="topnav">
  <a href="{{ url('/') }}" class="brand">@include('fafra.logo', ['size' => 22, 'dark' => false])</a>
  <a href="{{ route('affiliate.dashboard') }}" class="back">← Kembali</a>
</div>

{{-- Header --}}
<div class="page-header">
  <h1>Verifikasi Akun Affiliate</h1>
  <p>Lengkapi data di bawah untuk bisa <strong>menerima payout komisi</strong>.</p>
  <div class="steps">
    <div class="step {{ $step > 0 ? 'done' : ($step == 0 ? 'active' : '') }}" id="step-indicator-0">
      <div class="num">{{ $step > 0 ? '✓' : '1' }}</div>
      <div class="label">Identitas</div>
    </div>
    <div class="step {{ $step > 1 ? 'done' : ($step == 1 ? 'active' : '') }}" id="step-indicator-1">
      <div class="num">{{ $step > 1 ? '✓' : '2' }}</div>
      <div class="label">Pembayaran</div>
    </div>
    <div class="step {{ $step > 2 ? 'done' : ($step == 2 ? 'active' : '') }}" id="step-indicator-2">
      <div class="num">{{ $step > 2 ? '✓' : '3' }}</div>
      <div class="label">Info Lain</div>
    </div>
    <div class="step {{ $step > 3 ? 'done' : ($step == 3 ? 'active' : '') }}" id="step-indicator-3">
      <div class="num">{{ $step > 3 ? '✓' : '4' }}</div>
      <div class="label">Syarat</div>
    </div>
  </div>
</div>

<div class="progress-wrap">
  <div class="progress-bar"><div class="progress-fill" style="width:{{ min(100, $step * 25) }}%"></div></div>
</div>

<div class="card">
<div class="card-inner">

@if(session('success'))
<div class="alert success" style="margin:16px 16px 0;border-radius:12px 12px 0 0">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert" style="margin:16px 16px 0;border-radius:12px 12px 0 0">⚠️ {{ session('error') }}</div>
@endif
@if($affiliate->is_rejected)
<div class="alert" style="margin:16px 16px 0;border-radius:12px">
  ⚠️ <strong>Verifikasi sebelumnya ditolak.</strong>
  @if($affiliate->rejection_reason) Alasan: {{ $affiliate->rejection_reason }} @endif
  <br>Perbaiki datanya (tombol ← Kembali untuk membuka langkah sebelumnya), lalu centang syarat dan kirim ulang.
</div>
@endif

<form id="verificationForm" enctype="multipart/form-data">
@csrf

{{-- ══════════════════════════════════════════ --}}
{{-- STEP 1: Identitas (Gabungan Identitas + KTP) --}}
{{-- ══════════════════════════════════════════ --}}
<div class="step-content" id="step-0" style="{{ $step > 0 ? 'display:none' : '' }}">
  <h2>1. Identitas & Verifikasi</h2>
  <p class="desc">Upload foto KTP terlebih dahulu untuk auto-fill data, atau isi manual.</p>

  {{-- OCR Notice --}}
  <div class="ocr-notice" id="ocrNotice">
    🤖 <strong>Data terdeteksi dari KTP!</strong> Silakan periksa dan edit jika perlu.
  </div>

  <div class="section-tag" style="margin-bottom:8px">📸 Upload Foto KTP</div>
  <p style="font-size:12px;color:var(--muted);margin-bottom:12px;margin-top:-8px;">Upload KTP → data akan otomatis terisi</p>

  <div class="field">
    <label>Foto KTP (depan) <span class="req">*</span></label>
    <div class="upload-area {{ $affiliate->ktp_photo_path ? 'has-file' : '' }}" id="ktpUpload">
      @if($affiliate->ktp_photo_path)
        <div class="photo-saved" style="padding:4px 0;"><span class="icon">✅</span><div class="title">Foto KTP sudah tersimpan dengan aman</div><div class="sub">Demi keamanan, foto tidak ditampilkan lagi. Hanya admin FAFGEN yang bisa melihatnya.</div><button type="button" onclick="event.stopPropagation();removePhoto('ktp')" style="margin-top:10px;background:#fff;border:1.5px solid var(--green);color:var(--green-d);border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer;">Ganti foto</button></div>
      @else
        <span class="icon">🪪</span>
        <div class="title">Ketuk untuk memilih foto KTP</div>
        <div class="sub">JPG/PNG, maks 5MB</div>
      @endif
      <input type="file" id="ktp_photo" name="ktp_photo" accept="image/*">
    </div>
    <div class="photo-actions">
      <button type="button" class="pa-btn" onclick="photoCamera('ktp_photo')">📷 Ambil foto sekarang</button>
      <button type="button" class="pa-btn" onclick="photoPick('ktp_photo')">🖼️ Pilih dari galeri</button>
    </div>
    <input type="file" id="ktp_photo_cam" accept="image/*" capture="environment" hidden onchange="photoFromCamera('ktp_photo', this)">
    <div class="hint">Letakkan KTP di tempat terang, foto penuh dan tegak. Pastikan tulisan terbaca dan tidak silau, supaya datanya terisi otomatis.</div>
  </div>

  <div class="section-tag" style="margin-top:16px;margin-bottom:8px">📋 Data Diri</div>

  <div class="field-row">
    <div class="field">
      <label for="ktp_nama">Nama Lengkap (sesuai KTP) <span class="req">*</span></label>
      <input type="text" id="ktp_nama" name="ktp_nama" value="{{ $affiliate->ktp_nama ?? old('ktp_nama', auth()->user()->name) }}" placeholder="Nama sesuai KTP">
    </div>
    <div class="field">
      <label for="ktp_number">NIK / No. KTP <span class="req">*</span></label>
      <input type="text" id="ktp_number" name="ktp_number" value="{{ $affiliate->ktp_number ?? old('ktp_number') }}" placeholder="16 digit NIK" maxlength="20">
    </div>
  </div>

  <div class="field-row">
    <div class="field">
      <label for="gender">Jenis Kelamin <span class="req">*</span></label>
      <select id="gender" name="gender">
        <option value="">— Pilih —</option>
        <option value="Laki-laki" {{ ($affiliate->gender ?? old('gender')) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
        <option value="Perempuan" {{ ($affiliate->gender ?? old('gender')) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
      </select>
    </div>
    <div class="field">
      <label for="ktp_tanggal_lahir">Tanggal Lahir <span class="req">*</span></label>
      <input type="date" id="ktp_tanggal_lahir" name="ktp_tanggal_lahir" value="{{ $affiliate->ktp_tanggal_lahir?->format('Y-m-d') ?? old('ktp_tanggal_lahir') }}">
    </div>
  </div>

  <div class="field">
    <label for="ktp_tempat_lahir">Tempat Lahir <span class="opt">(opsional)</span></label>
    <input type="text" id="ktp_tempat_lahir" name="ktp_tempat_lahir" value="{{ $affiliate->ktp_tempat_lahir ?? old('ktp_tempat_lahir') }}" placeholder="Contoh: Jakarta">
  </div>

  <div class="field">
    <label for="address">Alamat Domisili</label>
    <textarea id="address" name="address" rows="2" placeholder="Alamat lengkap domisili saat ini">{{ $affiliate->address ?? old('address') }}</textarea>
  </div>

  <div class="field-row">
    <div class="field">
      <label for="city">Kota/Kabupaten</label>
      <input type="text" id="city" name="city" value="{{ $affiliate->city ?? old('city') }}" placeholder="Jakarta Selatan">
    </div>
    <div class="field">
      <label for="province">Provinsi</label>
      <input type="text" id="province" name="province" value="{{ $affiliate->province ?? old('province') }}" placeholder="DKI Jakarta">
    </div>
  </div>

  <div class="field">
    <label for="postal_code">Kode Pos <span class="opt">(opsional)</span></label>
    <input type="text" id="postal_code" name="postal_code" value="{{ $affiliate->postal_code ?? old('postal_code') }}" placeholder="12345" maxlength="10">
  </div>

  <div class="section-tag" style="margin-top:16px;margin-bottom:8px">🤳 Foto Selfie + KTP</div>
  <div class="field">
    <label>Foto Selfie dengan KTP <span class="req">*</span></label>
    <div class="upload-area {{ $affiliate->selfie_photo_path ? 'has-file' : '' }}" id="selfieUpload">
      @if($affiliate->selfie_photo_path)
        <div class="photo-saved" style="padding:4px 0;"><span class="icon">✅</span><div class="title">Foto selfie + KTP sudah tersimpan dengan aman</div><div class="sub">Demi keamanan, foto tidak ditampilkan lagi. Hanya admin FAFGEN yang bisa melihatnya.</div><button type="button" onclick="event.stopPropagation();removePhoto('selfie')" style="margin-top:10px;background:#fff;border:1.5px solid var(--green);color:var(--green-d);border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer;">Ganti foto</button></div>
      @else
        <span class="icon">🤳</span>
        <div class="title">Ketuk untuk memilih foto selfie + KTP</div>
        <div class="sub">JPG/PNG, maks 5MB</div>
      @endif
      <input type="file" id="selfie_photo" name="selfie_photo" accept="image/*">
    </div>
    <div class="photo-actions">
      <button type="button" class="pa-btn" onclick="photoCamera('selfie_photo')">🤳 Ambil selfie sekarang</button>
      <button type="button" class="pa-btn" onclick="photoPick('selfie_photo')">🖼️ Pilih dari galeri</button>
    </div>
    <input type="file" id="selfie_photo_cam" accept="image/*" capture="user" hidden onchange="photoFromCamera('selfie_photo', this)">
    <div class="hint">Tatap kamera dengan memegang KTP di samping wajah kamu.</div>
  </div>
</div>

{{-- ══════════════════════════════════════════ --}}
{{-- STEP 2: Pembayaran --}}
{{-- ══════════════════════════════════════════ --}}
<div class="step-content" id="step-1" style="{{ $step != 1 ? 'display:none' : '' }}">
  <h2>2. Data Pembayaran</h2>
  <p class="desc">Rekening bank untuk payout komisi. NPWP & e-wallet opsional.</p>

  <div class="section-tag">🏦 Transfer Bank</div>
  <div class="field-row">
    <div class="field">
      <label for="bank_name">Nama Bank <span class="req">*</span></label>
      @php
        $savedBank = $affiliate->bank_name;
        $bankOther = $savedBank && !in_array($savedBank, \App\Models\Affiliate\Affiliate::BANKS, true) ? $savedBank : null;
        $bankPick  = $bankOther ? 'Lainnya' : $savedBank;
      @endphp
      <select id="bank_name" name="bank_name" required onchange="document.getElementById('bankOtherField').style.display = this.value === 'Lainnya' ? 'block' : 'none'">
        <option value="">— Pilih Bank —</option>
        @foreach(\App\Models\Affiliate\Affiliate::BANKS as $b)
        <option value="{{ $b }}" {{ $bankPick === $b ? 'selected' : '' }}>{{ $b }}</option>
        @endforeach
      </select>
      <div id="bankOtherField" style="margin-top:8px;{{ $bankPick === 'Lainnya' ? '' : 'display:none' }}">
        <input type="text" id="bank_other" name="bank_other" value="{{ $bankOther }}" placeholder="Tulis nama bank, mis. Bank Jatim" maxlength="100">
      </div>
    </div>
    <div class="field">
      <label for="bank_account">Nomor Rekening <span class="req">*</span></label>
      <input type="text" id="bank_account" name="bank_account" value="{{ $affiliate->bank_account ?? old('bank_account') }}" placeholder="1234567890" inputmode="numeric" required>
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="account_holder">Nama Pemilik Rekening <span class="req">*</span></label>
      <input type="text" id="account_holder" name="account_holder" value="{{ $affiliate->account_holder ?? old('account_holder') }}" placeholder="Sesuai nama di rekening" required>
      <div class="hint">Rekening harus atas nama kamu sendiri, sama dengan nama di KTP.</div>
    </div>
    <div class="field">
      <label for="bank_branch">Cabang Bank <span class="opt">(opsional)</span></label>
      <input type="text" id="bank_branch" name="bank_branch" value="{{ $affiliate->bank_branch ?? old('bank_branch') }}" placeholder="KC Jakarta Selatan">
    </div>
  </div>

  <div class="section-tag" style="margin-top:8px">📄 NPWP</div>
  <div class="field">
    <label for="npwp">Nomor NPWP <span class="opt">(opsional)</span></label>
    <input type="text" id="npwp" name="npwp" value="{{ $affiliate->npwp ?? old('npwp') }}" placeholder="01.234.567.8-123.456" maxlength="25" inputmode="numeric">
    <div class="hint">15 digit, atau 16 digit untuk NPWP baru (sama dengan NIK). Untuk bukti potong pajak.</div>
  </div>
  <div class="alert info" style="margin-top:8px;">
    ℹ️ <strong>Informasi Pajak:</strong> Dengan NPWP → potongan pajak <strong>2%</strong>. Tanpa NPWP → potongan pajak <strong>4%</strong>.
  </div>

  <div class="section-tag" style="margin-top:8px">💚 E-Wallet (opsional)</div>
  <div class="field-row">
    <div class="field">
      <label for="dana_number">DANA</label>
      <input type="text" id="dana_number" name="dana_number" value="{{ $affiliate->dana_number ?? old('dana_number') }}" placeholder="0812xxxxxxxx">
    </div>
    <div class="field">
      <label for="ovo_number">OVO</label>
      <input type="text" id="ovo_number" name="ovo_number" value="{{ $affiliate->ovo_number ?? old('ovo_number') }}" placeholder="0812xxxxxxxx">
    </div>
  </div>
  <div class="field">
    <label for="gopay_number">GoPay / ShopeePay</label>
    <input type="text" id="gopay_number" name="gopay_number" value="{{ $affiliate->gopay_number ?? old('gopay_number') }}" placeholder="0812xxxxxxxx">
  </div>
</div>

{{-- ══════════════════════════════════════════ --}}
{{-- STEP 3: Info Tambahan (Sosmed + Pengalaman) --}}
{{-- ══════════════════════════════════════════ --}}
<div class="step-content" id="step-2" style="{{ $step != 2 ? 'display:none' : '' }}">
  <h2>3. Info Tambahan</h2>
  <p class="desc">Platform sosial media & pengalaman affiliate sebelumnya.</p>

  <div class="section-tag">📱 Sosial Media</div>
  <p style="font-size:12px;color:var(--muted);margin-bottom:12px;">Cukup tulis <strong>username</strong> saja, tidak perlu link. Isi <strong>minimal 1</strong> dari TikTok, Instagram, YouTube, atau Facebook. Setelah diisi, ketuk <strong>Cek akun</strong> untuk memastikan akunnya benar milikmu.</p>

  <div class="field">
    <label for="tiktok_username">🎵 TikTok</label>
    <div class="handle-input"><span class="at">@</span><input type="text" id="tiktok_username" name="tiktok_username" value="{{ old('tiktok_username', $affiliate->tiktok_username) }}" placeholder="username" autocapitalize="off" autocomplete="off" autocorrect="off" spellcheck="false" data-handle="tiktok"></div>
    <div class="handle-check" id="check-tiktok"></div>
  </div>
  <div class="field">
    <label for="instagram_username">📸 Instagram</label>
    <div class="handle-input"><span class="at">@</span><input type="text" id="instagram_username" name="instagram_username" value="{{ old('instagram_username', $affiliate->instagram_username) }}" placeholder="username" autocapitalize="off" autocomplete="off" autocorrect="off" spellcheck="false" data-handle="instagram"></div>
    <div class="handle-check" id="check-instagram"></div>
  </div>
  <div class="field">
    <label for="youtube_username">▶️ YouTube</label>
    <div class="handle-input"><span class="at">@</span><input type="text" id="youtube_username" name="youtube_username" value="{{ old('youtube_username', \App\Support\SocialHandle::fromUrl('youtube', $affiliate->youtube_url)) }}" placeholder="username" autocapitalize="off" autocomplete="off" autocorrect="off" spellcheck="false" data-handle="youtube"></div>
    <div class="handle-check" id="check-youtube"></div>
  </div>
  <div class="field">
    <label for="facebook_username">👤 Facebook</label>
    <div class="handle-input"><span class="at">@</span><input type="text" id="facebook_username" name="facebook_username" value="{{ old('facebook_username', \App\Support\SocialHandle::fromUrl('facebook', $affiliate->facebook_url)) }}" placeholder="username" autocapitalize="off" autocomplete="off" autocorrect="off" spellcheck="false" data-handle="facebook"></div>
    <div class="handle-check" id="check-facebook"></div>
  </div>
  <div class="field">
    <label for="threads_username">🧵 Threads <span class="opt">(opsional)</span></label>
    <div class="handle-input"><span class="at">@</span><input type="text" id="threads_username" name="threads_username" value="{{ old('threads_username', \App\Support\SocialHandle::fromUrl('threads', $affiliate->threads_url)) }}" placeholder="username" autocapitalize="off" autocomplete="off" autocorrect="off" spellcheck="false" data-handle="threads"></div>
    <div class="handle-check" id="check-threads"></div>
  </div>
  <div class="section-tag" style="margin-top:16px">⭐ Pengalaman Affiliate</div>

  <div class="field" style="margin-bottom:16px">
    <label style="font-size:14px;font-weight:700;margin-bottom:10px;display:block">Pernah jadi affiliate sebelumnya?</label>
    <div style="display:flex;gap:12px">
      <label class="cb-item {{ $affiliate->has_affiliate_experience == '1' || $affiliate->has_affiliate_experience === true ? 'checked' : '' }}" style="flex:1;text-align:center">
        <input type="radio" name="has_affiliate_experience" value="1" {{ $affiliate->has_affiliate_experience == '1' || $affiliate->has_affiliate_experience === true ? 'checked' : '' }}>
        <div class="cb-check" style="margin:0 auto 6px">{{ $affiliate->has_affiliate_experience == '1' || $affiliate->has_affiliate_experience === true ? '✓' : '' }}</div>
        <div class="cb-title">Ya, pernah</div>
      </label>
      <label class="cb-item {{ $affiliate->has_affiliate_experience == '0' || $affiliate->has_affiliate_experience === false ? 'checked' : '' }}" style="flex:1;text-align:center">
        <input type="radio" name="has_affiliate_experience" value="0" {{ $affiliate->has_affiliate_experience == '0' || $affiliate->has_affiliate_experience === false ? 'checked' : '' }}>
        <div class="cb-check" style="margin:0 auto 6px">{{ $affiliate->has_affiliate_experience == '0' || $affiliate->has_affiliate_experience === false ? '✓' : '' }}</div>
        <div class="cb-title">Belum pernah</div>
      </label>
    </div>
  </div>
  <div class="cb-list">
    @foreach([
      'shopee' => ['label' => 'Shopee Affiliate', 'icon' => '🛒'],
      'tiktok_shop' => ['label' => 'TikTok Shop', 'icon' => '🎵'],
      'tokopedia' => ['label' => 'Tokopedia', 'icon' => '🏪'],
      'lazada' => ['label' => 'Lazada', 'icon' => '📦'],
      'brand_lain' => ['label' => 'Brand Lainnya', 'icon' => '✨'],
    ] as $key => $p)
    <label class="cb-item {{ isset($affiliate->previous_affiliate_platforms) && in_array($key, $affiliate->previous_affiliate_platforms ?? []) ? 'checked' : '' }}">
      <input type="checkbox" name="previous_affiliate_platforms[]" value="{{ $key }}" {{ isset($affiliate->previous_affiliate_platforms) && in_array($key, $affiliate->previous_affiliate_platforms ?? []) ? 'checked' : '' }}>
      <div class="cb-check cb-check-dynamic">{{ isset($affiliate->previous_affiliate_platforms) && in_array($key, $affiliate->previous_affiliate_platforms ?? []) ? '✓' : '' }}</div>
      <div class="cb-text">
        <div class="cb-title">{{ $p['icon'] }} {{ $p['label'] }}</div>
        @if($key === 'brand_lain')
        <input type="text" name="other_brand_name" value="{{ $affiliate->other_brand_name ?? old('other_brand_name') }}" placeholder="Nama brand..." style="margin-top:6px">
        @endif
      </div>
    </label>
    @endforeach
  </div>
</div>

{{-- ══════════════════════════════════════════ --}}
{{-- STEP 4: Syarat & Ketentuan + Submit --}}
{{-- ══════════════════════════════════════════ --}}
<div class="step-content" id="step-3" style="{{ $step != 3 ? 'display:none' : '' }}">
  <h2>4. Syarat & Ketentuan</h2>
  <p class="desc">Baca dan setujui ketentuan berikut sebelum menjadi FAFGEN Affiliate.</p>

  <div class="section-tag">📱 Nomor WhatsApp</div>
  <div class="field" id="phoneBox">
    <label for="phoneInput">Nomor WhatsApp <span class="req">*</span></label>
    @if(\App\Services\PhoneVerificationService::isVerified(auth()->user()))
      <div class="alert success" id="phoneDone">✓ {{ auth()->user()->phone }} sudah terverifikasi.</div>
    @else
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <input type="tel" id="phoneInput" value="{{ auth()->user()->phone }}" placeholder="081234567890" inputmode="tel" style="flex:1;min-width:160px">
        <button type="button" class="btn-next" id="btnSendCode" onclick="sendPhoneCode()">Kirim kode</button>
      </div>
      <div style="display:none;gap:8px;flex-wrap:wrap;margin-top:8px" id="codeRow">
        <input type="text" id="codeInput" inputmode="numeric" maxlength="6" placeholder="Kode 6 digit" style="flex:1;min-width:160px">
        <button type="button" class="btn-next" onclick="checkPhoneCode()">Verifikasi</button>
      </div>
      <div id="phoneMsg" style="margin-top:8px;font-size:13px"></div>
    @endif
    <div class="hint">Kami kirim kode 6 digit ke WhatsApp ini untuk memastikan nomornya benar dan aktif.</div>
  </div>

  <div class="section-tag" style="margin-top:16px">📜 Syarat & Ketentuan</div>
  <p style="font-size:12px;color:var(--muted);margin-bottom:12px;">Centang <strong>semua</strong> pernyataan di bawah untuk mengirim verifikasi.</p>
  <div class="cb-list">
    @foreach([
      'term_no_spam'        => 'Saya <strong>tidak akan melakukan spam</strong> atau menyebarkan informasi yang tidak benar tentang FAFGEN Affiliate.',
      'term_no_false_claim' => 'Saya <strong>tidak akan membuat klaim palsu</strong> tentang produk, harga, atau manfaat FAFGEN.',
      'term_follow_rules'   => 'Saya <strong>akan mengikuti</strong> semua aturan, tata tertib, dan kebijakan yang berlaku di FAFGEN Affiliate.',
      'term_use_official'   => 'Saya <strong>hanya akan menggunakan materi promosi resmi</strong> dari FAFGEN untuk kegiatan affiliate.',
      'term_accurate_data'  => 'Data yang saya berikan adalah <strong>data asli dan benar</strong> sesuai identitas saya.',
    ] as $term => $text)
    <label class="cb-item">
      <input type="checkbox" name="{{ $term }}">
      <div class="cb-check cb-check-dynamic"></div>
      <div class="cb-text"><div class="cb-title" style="font-weight:500">{!! $text !!}</div></div>
    </label>
    @endforeach
  </div>
  <div class="alert warning" style="margin-top:16px">⚠️ Pastikan semua data sudah benar. Data tidak bisa diubah setelah submission.</div>
</div>

{{-- ══════════════════════════════════════════ --}}
{{-- SUCCESS SCREEN --}}
{{-- ══════════════════════════════════════════ --}}
<div class="step-content" id="step-success" style="display:none">
  <div class="success-screen">
    <div class="success-icon">🎉</div>
    <div class="success-title">Selamat! Data Verifikasi Terkirim!</div>
    <p class="success-desc">Terima kasih telah melengkapi data verifikasi. Tim FAFGEN akan memproses dalam 1-3 hari kerja.</p>

    <div id="successCountdown" style="font-size:13px;color:#64748b;margin-bottom:16px;"></div>

    <a href="{{ route('affiliate.dashboard') }}" id="successDashboardBtn" style="display:inline-flex;align-items:center;gap:8px;background:var(--green);color:#fff;padding:12px 24px;border-radius:10px;font-weight:600;font-size:14px;text-decoration:none;">
      ← Kembali ke Dashboard
    </a>

    <div class="success-note">
      <div class="note-title">📌 Yang perlu kamu tahu:</div>
      <div class="note-item"><span class="check">✓</span> Review data memakan waktu 1-3 hari kerja</div>
      <div class="note-item"><span class="check">✓</span> Kamu akan mendapat notifikasi setelah diverifikasi</div>
      <div class="note-item"><span class="check">✓</span> Setelah verifikasi, kamu bisa langsung promosikan dan dapat komisi</div>
    </div>
  </div>
</div>

{{-- Navigation --}}
<div class="step-nav" id="stepNav">
  <button type="button" class="btn-back" id="btnBack" onclick="prevStep()" style="{{ $step == 0 ? 'visibility:hidden' : '' }}">← Kembali</button>
  <button type="button" class="btn-next" id="btnNext" onclick="nextStep()">Simpan & Lanjut →</button>
  <button type="button" class="btn-submit" id="btnSubmit" onclick="submitVerification()" style="display:none">📤 Kirim Verifikasi</button>
</div>

</form>
</div>
</div>
</div>

<script>
let currentStep = {{ $step }};
const totalSteps = 4;

document.addEventListener('DOMContentLoaded', function() {
  // Radio button styling
  document.querySelectorAll('input[name="has_affiliate_experience"]').forEach(r => {
    r.addEventListener('change', function() {
      document.querySelectorAll('input[name="has_affiliate_experience"]').forEach(r2 => {
        const lbl = r2.closest('.cb-item');
        lbl.classList.toggle('checked', r2.checked);
        lbl.querySelector('.cb-check').textContent = r2.checked ? '✓' : '';
      });
    });
  });

  // Checkbox styling
  document.querySelectorAll('.cb-item input[type="checkbox"]').forEach(cb => {
    cb.addEventListener('change', function() {
      const lbl = this.closest('.cb-item');
      lbl.classList.toggle('checked', this.checked);
      lbl.querySelector('.cb-check').textContent = this.checked ? '✓' : '';
    });
  });

  // NPWP formatting
  const npwp = document.getElementById('npwp');
  if (npwp) {
    npwp.addEventListener('input', function(e) {
      let v = e.target.value.replace(/\D/g,'').substring(0,16);
      if (v.length === 16) { e.target.value = v; return; } // NPWP baru = NIK, tanpa titik
      let f = '';
      if (v.length>0) f=v.substring(0,2);
      if (v.length>2) f+='.'+v.substring(2,5);
      if (v.length>5) f+='.'+v.substring(5,8);
      if (v.length>8) f+='.'+v.substring(8,9);
      if (v.length>9) f+='-'+v.substring(9,12);
      if (v.length>12) f+='.'+v.substring(12,15);
      e.target.value = f;
    });
  }
});

function showStep(n) {
  // Hide all steps
  for (let i = 0; i < 4; i++) {
    const el = document.getElementById('step-' + i);
    if (el) el.style.display = 'none';
  }
  const successEl = document.getElementById('step-success');
  if (successEl) successEl.style.display = 'none';

  // If all steps complete (n >= 4), show success screen
  if (n === 'success' || n >= totalSteps) {
    if (successEl) successEl.style.display = 'block';
    document.getElementById('stepNav').style.display = 'none';
    window.scrollTo({ top: 0, behavior: 'smooth' });
    return;
  }

  const el = document.getElementById('step-' + n);
  if (el) el.style.display = 'block';

  // Update step indicators
  document.querySelectorAll('.step').forEach((stepEl, i) => {
    stepEl.classList.remove('active', 'done');
    const numEl = stepEl.querySelector('.num');
    if (i < n) {
      stepEl.classList.add('done');
      numEl.textContent = '✓';
    } else if (i === n) {
      stepEl.classList.add('active');
      numEl.textContent = i + 1;
    } else {
      numEl.textContent = i + 1;
    }
  });

  // Update progress bar
  const progressFill = document.querySelector('.progress-fill');
  if (progressFill) {
    progressFill.style.width = Math.min(100, n * 25) + '%';
  }

  // Update buttons
  const btnBack = document.getElementById('btnBack');
  const btnNext = document.getElementById('btnNext');
  const btnSubmit = document.getElementById('btnSubmit');
  if (btnBack) btnBack.style.visibility = n === 0 ? 'hidden' : 'visible';
  if (btnNext) btnNext.style.display = n < totalSteps - 1 ? 'flex' : 'none';
  if (btnSubmit) btnSubmit.style.display = n === totalSteps - 1 ? 'flex' : 'none';

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function saveStep() {
  const form = document.getElementById('verificationForm');
  const formData = new FormData(form);
  formData.append('step', currentStep);

  // Get file input
  const ktpFile = document.getElementById('ktp_photo');
  if (ktpFile && ktpFile.files && ktpFile.files[0] && !window.ktpAlreadyUploaded) {
    formData.set('ktp_photo', ktpFile.files[0]);
  } else {
    formData.delete('ktp_photo');
  }

  // Get selfie file input
  const selfieFile = document.getElementById('selfie_photo');
  if (selfieFile && selfieFile.files && selfieFile.files[0]) {
    formData.set('selfie_photo', selfieFile.files[0]);
  } else {
    formData.delete('selfie_photo');
  }

  // Pemeriksaan cepat di browser; aturan lengkapnya dicek ulang di server
  if (currentStep === 1) {
    const bank_name = formData.get('bank_name');
    if (!bank_name || !formData.get('bank_account') || !formData.get('account_holder')
        || (bank_name === 'Lainnya' && !formData.get('bank_other'))) {
      alert('Lengkapi data bank (Nama Bank, No. Rekening, Nama Pemilik)');
      return;
    }
  }

  if (currentStep === 2) {
    const sosmed = ['tiktok_username', 'instagram_username', 'youtube_username', 'facebook_username'];
    if (!sosmed.some(k => (formData.get(k) || '').trim())) {
      alert('Isi minimal satu sosial media: TikTok, Instagram, YouTube, atau Facebook.');
      return;
    }
  }

  const btn = document.getElementById('btnNext');
  btn.disabled = true;
  btn.textContent = '⏳ Menyimpan...';

  try {
    const res = await fetch('{{ route("affiliate.verification.step") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: formData
    });
    const data = await res.json();

    if (data.success) {
      currentStep = data.step;
      showStep(currentStep);
    } else {
      alert(errorText(data));
    }
  } catch(e) {
    alert('Gagal: ' + e.message);
  } finally {
    btn.disabled = false;
    btn.textContent = 'Simpan & Lanjut →';
  }
}

// Semua pesan kesalahan dari server sekaligus (validasi Laravel hanya menaruh yang pertama di "message")
function errorText(data) {
  if (data && data.errors) return '⚠️ Periksa lagi:\n• ' + Object.values(data.errors).map(e => e[0]).join('\n• ');
  return (data && (data.message || data.error)) || 'Terjadi kesalahan. Coba lagi.';
}

function nextStep() { saveStep(); }
function prevStep() {
  if (currentStep > 0) {
    currentStep--;
    showStep(currentStep);
  }
}

async function phonePost(url, body) {
  const res = await fetch(url, {method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'}, body: JSON.stringify(body)});
  return res.json().catch(() => ({success:false, message:'Terjadi kesalahan, coba lagi.'}));
}
async function sendPhoneCode() {
  const m = document.getElementById('phoneMsg');
  const d = await phonePost('{{ route("affiliate.verification.phone.send") }}', {phone: document.getElementById('phoneInput').value});
  m.style.color = d.success ? '#047857' : '#b91c1c';
  m.textContent = d.message || (d.errors ? Object.values(d.errors)[0][0] : 'Gagal mengirim kode.');
  if (d.success) document.getElementById('codeRow').style.display = 'flex';
}
async function checkPhoneCode() {
  const m = document.getElementById('phoneMsg');
  const d = await phonePost('{{ route("affiliate.verification.phone.check") }}', {code: document.getElementById('codeInput').value});
  m.style.color = d.success ? '#047857' : '#b91c1c';
  m.textContent = d.message || 'Kode salah.';
  if (d.success) setTimeout(() => location.reload(), 900);
}
async function submitVerification() {
  // Collect all form data including terms (step 3 data)
  const form = document.getElementById('verificationForm');
  const formData = new FormData(form);

  // Add terms checkboxes explicitly (in case they're not in the form for some reason)
  const terms = ['term_no_spam', 'term_no_false_claim', 'term_follow_rules', 'term_use_official', 'term_accurate_data'];
  const unchecked = terms.filter(t => !document.querySelector(`input[name="${t}"]`).checked);

  if (unchecked.length > 0) {
    alert('Harap centang semua syarat dan ketentuan terlebih dahulu.');
    return;
  }

  // First: auto-save terms (step 3) to ensure they're in DB before submit
  formData.set('step', '3');
  const saveRes = await fetch('{{ route("affiliate.verification.step") }}', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Accept': 'application/json',
    },
    body: formData
  });

  const saveData = await saveRes.json();

  if (!saveData.success) {
    alert(errorText(saveData));
    return;
  }

  // Update current step
  currentStep = saveData.step;
  showStep(currentStep);

  // If not all steps complete yet, don't submit
  if (currentStep < 3) {
    return; // User needs to complete remaining steps
  }

  // All complete — now submit
  const btn = document.getElementById('btnSubmit');
  btn.disabled = true;
  btn.textContent = '⏳ Mengirim...';

  try {
    const res = await fetch('{{ route("affiliate.verification.submit") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: JSON.stringify({})
    });
    const data = await res.json();

    if (data.success) {
      showStep('success');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      // Countdown redirect
      let countdown = 5;
      const countdownEl = document.getElementById('successCountdown');
      const btnEl = document.getElementById('successDashboardBtn');
      const interval = setInterval(() => {
        countdown--;
        if (countdownEl) countdownEl.textContent = `Dialihkan ke dashboard dalam ${countdown} detik...`;
        if (countdown <= 0) {
          clearInterval(interval);
          window.location.href = data.redirect || '{{ route("affiliate.dashboard") }}';
        }
      }, 1000);
      // Immediate redirect on button click
      if (btnEl) {
        btnEl.addEventListener('click', () => clearInterval(interval));
      }
    } else {
      alert('❌ ' + (data.error || data.message || 'Terjadi kesalahan.'));
      btn.disabled = false;
      btn.textContent = '📤 Kirim Verifikasi';
    }
  } catch(e) {
    alert('Error: ' + e.message);
    btn.disabled = false;
    btn.textContent = '📤 Kirim Verifikasi';
  }
}

// USERNAME SOSMED: rapikan ketikan (buang @, spasi, atau ambil dari link yang ditempel) lalu tampilkan link "Cek akun"
@php
  $handleRules = [];
  foreach (\App\Support\SocialHandle::PLATFORMS as $key => [$hName, $hDomain, $hPrefix, $hRule, $hExample]) {
      $handleRules[$key] = ['domain' => $hDomain, 'prefix' => $hPrefix, 'rule' => trim($hRule, '/'), 'example' => $hExample];
  }
@endphp
const HANDLES = @json($handleRules);
function cleanHandle(p, v) {
  v = (v || '').trim();
  const m = v.match(new RegExp('(?:^|//|\\.)(?:[a-z]+\\.)?' + HANDLES[p].domain.replace('.', '\\.') + '/(.*)$', 'i'));
  if (m) {
    const id = p === 'facebook' && m[1].match(/profile\.php\?(?:.*&)?id=(\d+)/);
    if (id) return id[1];
    v = m[1].split(/[?#]/)[0].split('/')[0];
  }
  return v.replace(/^@+/, '').replace(/\s+/g, '');
}
function handleUrl(p, u) {
  return p === 'facebook' && /^\d+$/.test(u) ? 'https://www.facebook.com/profile.php?id=' + u : HANDLES[p].prefix + u;
}
function updateHandle(input) {
  const p = input.dataset.handle, box = document.getElementById('check-' + p), u = cleanHandle(p, input.value);
  box.className = 'handle-check';
  if (!u) { box.textContent = ''; return; }
  if (!new RegExp(HANDLES[p].rule).test(u)) {
    box.classList.add('bad');
    box.textContent = 'Username belum sesuai. Tulis username saja, tanpa spasi (' + HANDLES[p].example + ').';
    return;
  }
  const url = handleUrl(p, u);
  box.innerHTML = '✓ @' + u.replace(/[<>&"]/g, '') + ' · <a target="_blank" rel="noopener">Cek akun ↗</a>';
  box.querySelector('a').href = url;
}
document.querySelectorAll('[data-handle]').forEach(i => {
  i.addEventListener('input', () => updateHandle(i));
  i.addEventListener('blur', () => { const u = cleanHandle(i.dataset.handle, i.value); if (u !== i.value) { i.value = u; updateHandle(i); } });
  updateHandle(i);
});
// FILE UPLOAD HANDLER
function bindFileInput(inputId) {
  const input = document.getElementById(inputId);
  if (!input) return;
  input.addEventListener('change', function() {
    if (!this.files || !this.files[0]) return;
    const file = this.files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
      const areaId = inputId.replace('_photo', 'Upload');
      const area = document.getElementById(areaId);
      if (!area) return;
      area.classList.add('has-file');
      const isSelfie = inputId === 'selfie_photo';
      const removeType = isSelfie ? 'selfie' : 'ktp';
      area.innerHTML = `
        <div class="photo-preview">
          <img src="${e.target.result}" alt="Preview" id="${inputId.replace('_photo', 'PreviewImg')}">
          <button type="button" class="remove-btn" onclick="removePhoto('${removeType}')">×</button>
        </div>
        <input type="file" id="${inputId}" name="${inputId}" accept="image/*">
      `;
      // innerHTML membuat input baru yang kosong — pasang kembali file yang dipilih
      const newInput = document.getElementById(inputId);
      if (newInput) {
        const dt = new DataTransfer();
        dt.items.add(file);
        newInput.files = dt.files;
      }
      bindFileInput(inputId);
      if (!isSelfie) readKtp(file);
    };
    reader.readAsDataURL(file);
  });
}

// Upload KTP + baca datanya langsung (OCR), lalu isi form
async function readKtp(file) {
  const notice = document.getElementById('ocrNotice');
  const showNotice = (html, bg, color) => {
    if (!notice) return;
    notice.innerHTML = html;
    notice.style.background = bg;
    notice.style.color = color;
    notice.classList.add('show');
  };

  showNotice('⏳ <strong>Membaca data KTP...</strong> mohon tunggu sebentar.', '#f8f1de', '#1d4ed8');

  const fd = new FormData();
  fd.append('ktp_photo', file);

  try {
    const res = await fetch('{{ route("affiliate.verification.ocr") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: fd
    });
    const data = await res.json();

    if (!res.ok || !data.success) {
      const msg = (data.errors && data.errors.ktp_photo && data.errors.ktp_photo[0]) || data.message || 'Gagal mengunggah foto KTP.';
      showNotice('❌ ' + msg, '#fee2e2', '#991b1b');
      return;
    }

    // Foto sudah tersimpan di server — tidak perlu dikirim ulang saat "Simpan & Lanjut"
    window.ktpAlreadyUploaded = true;

    const ocr = data.ocr;
    if (!ocr) {
      showNotice('⚠️ ' + (data.message || 'Data KTP belum terbaca otomatis. Silakan isi manual.'), '#fef3c7', '#92400e');
      return;
    }

    const map = {
      ktp_nama: 'ktp_nama',
      ktp_number: 'ktp_number',
      ktp_tempat_lahir: 'ktp_tempat_lahir',
      ktp_tanggal_lahir: 'ktp_tanggal_lahir',
      ktp_jenis_kelamin: 'gender',
      ktp_alamat: 'address',
    };
    const filled = [];
    Object.keys(map).forEach(k => {
      const el = document.getElementById(map[k]);
      if (ocr[k] && el) { el.value = ocr[k]; filled.push(k); }
    });
    // Kota & provinsi hanya diisi kalau masih kosong (domisili bisa beda dengan KTP)
    [['city', 'city'], ['province', 'province']].forEach(([k, id]) => {
      const el = document.getElementById(id);
      if (ocr[k] && el && !el.value.trim()) { el.value = ocr[k]; filled.push(k); }
    });

    showNotice('🤖 <strong>' + filled.length + ' data terdeteksi dari KTP!</strong> Silakan periksa dan perbaiki jika ada yang kurang tepat.', '#d1fae5', '#065f46');
  } catch (e) {
    showNotice('❌ Gagal membaca KTP: ' + e.message, '#fee2e2', '#991b1b');
  }
}

function removePhoto(type) {
  const areaId = type + 'Upload';
  const area = document.getElementById(areaId);
  if (!area) return;

  const inputId = type + '_photo';
  if (type === 'ktp') window.ktpAlreadyUploaded = false;

  area.classList.remove('has-file');
  if (type === 'selfie') {
    area.innerHTML = `
      <span class="icon">🤳</span>
      <div class="title">Ketuk untuk memilih foto selfie + KTP</div>
      <div class="sub">JPG/PNG, maks 5MB</div>
      <input type="file" id="${inputId}" name="${inputId}" accept="image/*">
    `;
  } else {
    area.innerHTML = `
      <span class="icon">🪪</span>
      <div class="title">Ketuk untuk memilih foto KTP</div>
      <div class="sub">JPG/PNG, maks 5MB</div>
      <input type="file" id="${inputId}" name="${inputId}" accept="image/*">
    `;
  }
  bindFileInput(inputId);
}

// Tombol di bawah kolom foto: ambil foto langsung (kamera) atau pilih dari galeri/berkas
function photoPick(id) {
  const input = document.getElementById(id);
  if (input) input.click();
}
function photoCamera(id) {
  const cam = document.getElementById(id + '_cam');
  if (cam) cam.click();
}
function photoFromCamera(id, cam) {
  const file = cam.files && cam.files[0];
  if (!file) return;
  const main = document.getElementById(id);
  if (main) {
    const dt = new DataTransfer();
    dt.items.add(file);
    main.files = dt.files;
    main.dispatchEvent(new Event('change'));   // jalur yang sama dengan memilih berkas biasa (pratinjau, baca KTP)
  }
  cam.value = '';
}

// DRAG & DROP
document.querySelectorAll('.upload-area').forEach(area => {
  area.addEventListener('click', e => {
    if (e.target.tagName === 'INPUT' || e.target.classList.contains('remove-btn')) return;
    const input = area.querySelector('input[type="file"]');
    if (input) input.click();
  });
  area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('dragover'); });
  area.addEventListener('dragleave', () => area.classList.remove('dragover'));
  area.addEventListener('drop', e => {
    e.preventDefault();
    area.classList.remove('dragover');
    const input = area.querySelector('input[type="file"]');
    if (input && e.dataTransfer.files[0]) {
      const dt = new DataTransfer();
      dt.items.add(e.dataTransfer.files[0]);
      input.files = dt.files;
      input.dispatchEvent(new Event('change'));
    }
  });
});

// Init file inputs
bindFileInput('ktp_photo');
bindFileInput('selfie_photo');

// Init current step
showStep(currentStep);</script>
@include('partials.tour-assets')
<script>
RLTour.auto('verif', [
  { element: '.steps', popover: { title: 'Empat langkah singkat', description: 'Identitas, Pembayaran, Info Lain, lalu Syarat. Data tersimpan di tiap langkah, jadi Anda bisa melanjutkan kapan saja.', side: 'bottom' } },
  { element: '#ktpUpload', popover: { title: 'Mulai dari foto KTP', description: 'Unggah foto KTP yang jelas. Datanya akan terisi otomatis, tinggal diperiksa dan dibetulkan jika ada yang salah.', side: 'bottom' } },
  { element: '#btnNext', popover: { title: 'Simpan dan lanjut', description: 'Ketuk tombol ini untuk menyimpan dan pindah ke langkah berikutnya.', side: 'top' } }
]);
</script>
</body>
</html>
