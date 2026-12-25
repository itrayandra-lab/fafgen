@extends('layouts.store')
@section('title', 'Join Content Creator')

@push('styles')
<style>
.cc-page{padding:24px 0 80px;min-height:80vh;font-family:'Inter','Poppins',sans-serif;background:#f5f7fa}
.cc-container{max-width:700px;margin:0 auto;padding:0 16px}
.cc-header{margin-bottom:24px;text-align:center}
.cc-header .emoji{font-size:40px;margin-bottom:8px}
.cc-header h1{font-size:22px;font-weight:800;color:#17140f;margin-bottom:6px}
.cc-header p{font-size:13px;color:#6b7280;line-height:1.6}
.cc-card{background:#fff;border-radius:16px;padding:24px;margin-bottom:20px;box-shadow:0 2px 8px rgba(0,0,0,0.04);border:1px solid #f0f0f0}

.form-group{margin-bottom:16px}
.form-group label{display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px}
.form-group .input-prefix{position:relative}
.form-group .input-prefix span{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:13px}
.form-group .input-prefix input{padding-left:26px}
.form-group .form-control{width:100%;padding:12px 14px;border:1px solid #e5e7eb;border-radius:10px;font-size:13px;transition:border-color 0.2s;background:#fff}
.form-group .form-control:focus{outline:none;border-color:#a57c36;box-shadow:0 0 0 3px rgba(165,124,54,0.1)}
.form-group .form-hint{font-size:11px;color:#9ca3af;margin-top:4px}
.form-error{font-size:11px;color:#dc2626;margin-top:4px}

.btn-submit{width:100%;padding:14px;border:none;border-radius:12px;font-size:14px;font-weight:700;color:#fff;background:linear-gradient(135deg,#765717,#231c12);cursor:pointer;transition:all 0.2s}
.btn-submit:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(225,29,72,0.3)}

.cc-flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;display:flex;align-items:center;gap:8px}
.cc-flash.error{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}

.perk-list{list-style:none;padding:0;margin:0}
.perk-list li{display:flex;align-items:flex-start;gap:10px;padding:8px 0;font-size:13px;color:#374151}
.perk-list li .icon{flex:none;font-size:18px}

.back-link{display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#6b7280;text-decoration:none;margin-bottom:16px;font-weight:500}
.back-link:hover{color:#17140f}

@media(min-width:768px){ .cc-page{padding:40px 0 60px} }
</style>
@endpush

@section('content')
<section class="cc-page">
  <div class="cc-container">

    <a href="{{ route('profile.index') }}" class="back-link">← Kembali ke Profil</a>

    @if(session('error'))
    <div class="cc-flash error">❌ {{ session('error') }}</div>
    @endif

    <div class="cc-header">
      <div class="emoji">🎬</div>
      <h1>Program Content Creator</h1>
      <p>Bagikan konten kreatif terbaik Anda dan dapatkan berbagai hadiah menarik dari kami.</p>
    </div>

    <div class="cc-card">
      <ul class="perk-list">
        <li><span class="icon">📹</span> Simpan link video TikTok atau Instagram kapan saja. Tidak perlu persetujuan.</li>
        <li><span class="icon">📦</span> Minta sampel produk untuk bahan video (diperiksa tim FAFGEN).</li>
        <li><span class="icon">🎁</span> Hadiah bulanan dan tahunan dipilih tim dari konten terbaik, lalu diumumkan di dashboard kamu.</li>
      </ul>
    </div>

    <div class="cc-card">
      <h3 style="font-size:15px;font-weight:700;color:#17140f;margin-bottom:16px;">📝 Daftar Sekarang</h3>
      <form action="{{ route('employee.content-creator.store') }}" method="POST">
        @csrf

        <div class="form-group">
          <label>Link Profil Instagram</label>
          <input type="url" name="instagram_username" class="form-control" placeholder="https://instagram.com/username_anda" value="{{ old('instagram_username') }}">
          @error('instagram_username')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Link Profil TikTok</label>
          <input type="url" name="tiktok_username" class="form-control" placeholder="https://tiktok.com/@username_anda" value="{{ old('tiktok_username') }}">
          <div class="form-hint">Isi minimal salah satu link profil (Instagram atau TikTok).</div>
          @error('tiktok_username')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-submit">Gabung Jadi Content Creator</button>
      </form>
    </div>

  </div>
</section>
@endsection
