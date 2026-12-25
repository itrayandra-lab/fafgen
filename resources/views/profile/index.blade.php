@extends('layouts.profile')
@section('title', __('messages.my_profile'))
@section('content')
  @include('fafra.member-banner', ['photo' => 'cuci', 'group' => 'Akun', 'first' => 'Profil', 'second' => 'Saya', 'intro' => 'Perbarui data diri dan kata sandimu.'])

{{-- ============================================================
     BANNER: Wajib Ganti Password (Semua user login via ERP)
     Muncul kalau must_change_password = true (user ERP belum ganti password)
     ============================================================ --}}
@if(auth()->user()->must_change_password && auth()->user()->erp_employee_id)
<div class="password-banner" id="passwordBanner">
  <div class="banner-icon">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
      <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
    </svg>
  </div>
  <div class="banner-content">
    <div class="banner-title">Ganti Password Anda Sekarang</div>
    <div class="banner-desc">
      Password default Anda adalah <strong>ID Karyawan</strong> ({{ auth()->user()->erp_employee_id ?? '—' }}).
      Demi keamanan akun, silakan ganti dengan password yang kuat dan mudah diingat.
    </div>
    <div class="banner-actions">
      <button class="btn-ganti-password" onclick="scrollToPassword()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
        Ganti Password Sekarang
      </button>
    </div>
  </div>
  <button class="banner-close" onclick="dismissBanner()" aria-label="Tutup">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <line x1="18" y1="6" x2="6" y2="18"></line>
      <line x1="6" y1="6" x2="18" y2="18"></line>
    </svg>
  </button>
</div>
@endif

@php $employeeMode = app(\App\Services\ModeService::class)->effectiveMode(auth()->user()) === 'employee'; @endphp
@if(auth()->user()->isEmployee() && $employeeMode)
<div class="section">
  @include('partials.employee-prize-spotlight')
</div>
@endif

{{-- ============================================================
     PROFILE HEADER
     ============================================================ --}}
<div class="section">
  <div class="profile-header">
    <div class="avatar-wrap">
      @if(auth()->user()->avatar_url)
        <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="avatar-img">
      @else
        <div class="avatar-letter">
          {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
      @endif
      @if(auth()->user()->isEmployee())
        <div class="avatar-badge-employee" title="Karyawan ERP">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
        </div>
      @endif
    </div>
    <div class="profile-info-wrap">
      <h2 class="profile-name">{{ auth()->user()->name }}</h2>
      <p class="profile-email">{{ auth()->user()->email ?? '—' }}</p>
      @if(auth()->user()->phone)
        <p class="profile-phone">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.17h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.18 6.18l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7a2 2 0 0 1 1.72 2.02z"/></svg>
          {{ auth()->user()->phone }}
        </p>
      @endif
      <div class="profile-badges">
        @if(auth()->user()->isEmployee())
          <span class="badge badge-employee">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            Karyawan ERP
          </span>
        @endif
        @if(auth()->user()->isAffiliate())
          <span class="badge badge-affiliate">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            @if((auth()->user()->affiliate->tier ?? '') === 'distributor')
              Distributor
            @else
              {{ ucfirst(auth()->user()->affiliate->agent_tier ?? 'Affiliate') }}
            @endif
          </span>
        @endif
        @if(auth()->user()->isDropshipper())
          <span class="badge badge-dropship">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            Dropshipper
          </span>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- ============================================================
     ACCOUNT INFO (khusus Employee ERP)
     ============================================================ --}}
@if(auth()->user()->isEmployee() && auth()->user()->erp_employee_id && $employeeMode)
<div class="section">
  <div class="section-title">Info Akun Karyawan</div>
  <div class="card" id="tour-info-karyawan">
    <div class="info-grid">
      <div class="info-item">
        <div class="info-label">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          NIK Karyawan
        </div>
        <div class="info-value">{{ auth()->user()->erp_employee_id }}</div>
      </div>
      <div class="info-item">
        <div class="info-label">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          Status
        </div>
        <div class="info-value">
          <span class="status-badge status-active">
            <span class="status-dot"></span>
            Aktif
          </span>
        </div>
      </div>
      <div class="info-item">
        <div class="info-label">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          Diskon
        </div>
        <div class="info-value">
          <span class="discount-badge">
            {{ (auth()->user()->employeeProfile->employee_rate ?? 60) == 60 ? '40%' : (100 - (auth()->user()->employeeProfile->employee_rate ?? 60)) . '%' }} Off
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

{{-- ============================================================
     EDIT PROFILE FORM
     ============================================================ --}}
<div class="section">
  <div class="section-title">Edit Profil</div>
  <div class="card" id="tour-edit-profil">
    <form action="{{ route('profile.update') }}" method="POST">
      @csrf @method('PUT')
      <div class="form-body">
        <div class="form-group">
          <label class="form-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Nama Lengkap
          </label>
          <input type="text" name="name" class="form-input" value="{{ old('name', auth()->user()->name) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            Email
          </label>
          <input type="email" name="email" class="form-input" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="email@contoh.com">
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.17h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.18 6.18l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7a2 2 0 0 1 1.72 2.02z"/></svg>
            No. WhatsApp
          </label>
          <input type="text" name="phone" class="form-input" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="08xxxxxxxxxx">
        </div>
      </div>
      <div class="form-footer">
        <button type="submit" class="btn btn-primary btn-block">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ============================================================
     GANTI PASSWORD (di-highlight kalau ERP employee)
     ============================================================ --}}
<div class="section" id="gantiPassword">
  <div class="section-title" id="passwordSectionTitle">
    Ganti Password
    @if(auth()->user()->must_change_password && auth()->user()->erp_employee_id)
      <span class="required-badge">Wajib</span>
    @endif
  </div>
  <div class="card @if(auth()->user()->must_change_password && auth()->user()->erp_employee_id) card-password-urgent @endif">
    <form action="{{ route('profile.update-password') }}" method="POST" id="passwordForm">
      @csrf
      <div class="form-body">
        @if(auth()->user()->must_change_password && auth()->user()->erp_employee_id)
          <div class="password-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Password baru harus berbeda dari password default Anda ({{ auth()->user()->erp_employee_id ?? 'ID' }})
          </div>
        @endif
        <div class="form-group">
          <label class="form-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Password Baru
          </label>
          <div class="input-password-wrap">
            <input type="password" name="new_password" id="newPassword" class="form-input" placeholder="Min. 8 karakter" minlength="8" required>
            <button type="button" class="toggle-password" onclick="togglePassword('newPassword', this)">
              <svg class="icon-show" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="icon-hide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
            </button>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Konfirmasi Password Baru
          </label>
          <div class="input-password-wrap">
            <input type="password" name="new_password_confirmation" id="confirmPassword" class="form-input" placeholder="Ulangi password baru" minlength="8" required>
            <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword', this)">
              <svg class="icon-show" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="icon-hide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
            </button>
          </div>
        </div>
      </div>
      <div class="form-footer">
        <button type="submit" class="btn btn-password @if(auth()->user()->must_change_password && auth()->user()->erp_employee_id) btn-password-urgent @else btn-primary @endif btn-block">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          {{ auth()->user()->must_change_password && auth()->user()->erp_employee_id ? 'Simpan Password Baru' : 'Ubah Password' }}
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ============================================================
     QUICK LINKS
     ============================================================ --}}
<div class="section">
  <div class="section-title">Menu Cepat</div>
  <div class="card" id="tour-menu-cepat">
    @if(auth()->user()->isEmployee() && $employeeMode)
      @if(auth()->user()->contentCreator)
        <a href="{{ route('employee.content-creator.dashboard') }}" class="card-item" style="background:linear-gradient(135deg,#f8f1de,#f3e9cf);border:1px solid #fecdd3;border-radius:12px;margin-bottom:8px;">
          <div class="icon-wrap" style="background:#765717;color:#fff;"><i class="ri-vidicon-line"></i></div>
          <div class="text">
            <div class="title">Dashboard Content Creator</div>
            <div class="subtitle">Kelola konten & klaim hadiah menarik</div>
          </div>
          <i class="ri-arrow-right-s-line arrow"></i>
        </a>
      @else
        <a href="{{ route('employee.content-creator.join') }}" class="card-item" style="background:linear-gradient(135deg,#f8f1de,#f3e9cf);border:1px solid #fecdd3;border-radius:12px;margin-bottom:8px;">
          <div class="icon-wrap" style="background:#765717;color:#fff;"><i class="ri-vidicon-line"></i></div>
          <div class="text">
            <div class="title">Jadilah Content Creator <span style="background:#765717;color:#fff;font-size:9px;font-weight:700;padding:2px 7px;border-radius:8px;margin-left:4px;vertical-align:middle;">BARU</span></div>
            <div class="subtitle">Bagikan konten Anda & raih berbagai hadiah menarik</div>
          </div>
          <i class="ri-arrow-right-s-line arrow"></i>
        </a>
      @endif
    @endif
    @if(auth()->user()->isAffiliate() && in_array(app(\App\Services\ModeService::class)->effectiveMode(auth()->user()), ['affiliate', 'distributor'], true))
      @php $dashRoute = (auth()->user()->affiliate->tier ?? '') === 'distributor' ? 'distributor.dashboard' : 'affiliate.dashboard'; @endphp
      <a href="{{ route($dashRoute) }}" class="card-item">
        <div class="icon-wrap" style="background:#f8f1de;color:#16a34a;"><i class="ri-home-4-line"></i></div>
        <div class="text">
          <div class="title">Dashboard Affiliate</div>
          <div class="subtitle">Kelola link referral & komisi</div>
        </div>
        <i class="ri-arrow-right-s-line arrow"></i>
      </a>
    @endif
    <a href="{{ route('guide.index') }}" class="card-item">
      <div class="icon-wrap" style="background:#f8f1de;color:#17140f;"><i class="ri-question-line"></i></div>
      <div class="text">
        <div class="title">Panduan Penggunaan</div>
        <div class="subtitle">Langkah mudah belanja, jualan, dan komisi</div>
      </div>
      <i class="ri-arrow-right-s-line arrow"></i>
    </a>
    <a href="{{ route('orders.index') }}" class="card-item">
      <div class="icon-wrap" style="background:#f8f1de;color:#765717;"><i class="ri-shopping-bag-line"></i></div>
      <div class="text">
        <div class="title">Pesanan Saya</div>
        <div class="subtitle">{{ auth()->user()->orders()->count() }} pesanan</div>
      </div>
      <i class="ri-arrow-right-s-line arrow"></i>
    </a>
    <a href="{{ route('profile.addresses') }}" class="card-item">
      <div class="icon-wrap" style="background:#fef3c7;color:#d97706;"><i class="ri-map-pin-line"></i></div>
      <div class="text">
        <div class="title">Alamat Pengiriman</div>
        <div class="subtitle">Kelola alamat & kontak</div>
      </div>
      <i class="ri-arrow-right-s-line arrow"></i>
    </a>
    @if((auth()->user()->isEmployee() && $employeeMode) || auth()->user()->isDropshipper())
      <a href="{{ route('shop.index') }}" class="card-item">
        <div class="icon-wrap" style="background:#fdf4ff;color:#a21caf;"><i class="ri-store-2-line"></i></div>
        <div class="text">
          <div class="title">Toko</div>
          <div class="subtitle">
            @if($employeeMode)
              Diskon Karyawan {{ (auth()->user()->employeeProfile->employee_rate ?? 60) == 60 ? '40%' : (100 - (auth()->user()->employeeProfile->employee_rate ?? 60)) . '%' }} aktif
            @else
              Diskon Dropshipper aktif
            @endif
          </div>
        </div>
        <i class="ri-arrow-right-s-line arrow"></i>
      </a>
    @endif
  </div>
</div>

{{-- ============================================================
     LOGOUT
     ============================================================ --}}
<div class="section">
  <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-logout btn-block">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Keluar dari Akun
    </button>
  </form>
</div>

@endsection

@push('styles')
<style>
/* ── BANNER UTAMA ── */
.password-banner {
  background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
  border: 1.5px solid #f59e0b;
  border-radius: 16px;
  padding: 20px;
  margin-bottom: 20px;
  display: flex;
  align-items: flex-start;
  gap: 14px;
  position: relative;
  animation: bannerSlideIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
  box-shadow: 0 4px 20px rgba(245, 158, 11, 0.15);
}
@keyframes bannerSlideIn {
  from { opacity: 0; transform: translateY(-12px) scale(0.97); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}
.banner-icon {
  width: 52px; height: 52px;
  background: linear-gradient(135deg, #f59e0b, #d97706);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  color: #fff;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}
.banner-content { flex: 1; }
.banner-title {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 17px; font-weight: 800;
  color: #78350f; margin-bottom: 6px;
  letter-spacing: -0.02em;
}
.banner-desc {
  font-size: 13px; color: #92400e;
  line-height: 1.6; margin-bottom: 14px;
}
.banner-desc strong { color: #b45309; }
.banner-actions {}
.btn-ganti-password {
  display: inline-flex; align-items: center; gap: 7px;
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: #fff; border: none;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 13px; font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
}
.btn-ganti-password:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 16px rgba(245, 158, 11, 0.45);
}
.banner-close {
  position: absolute; top: 14px; right: 14px;
  background: none; border: none;
  color: #b45309; cursor: pointer;
  padding: 4px; border-radius: 6px;
  transition: all 0.2s;
  line-height: 1;
}
.banner-close:hover { background: rgba(180, 83, 9, 0.1); }

/* ── PROFILE HEADER ── */
.profile-header {
  background: var(--surface);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 24px;
  display: flex;
  align-items: center;
  gap: 18px;
}
.avatar-wrap {
  position: relative;
  flex-shrink: 0;
}
.avatar-letter {
  width: 72px; height: 72px;
  border-radius: 20px;
  background: linear-gradient(135deg, var(--primary), #d9b56b);
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-family: 'Space Grotesk', sans-serif;
  font-weight: 800; font-size: 28px;
}
.avatar-img {
  width: 72px; height: 72px;
  border-radius: 20px;
  object-fit: cover;
}
.avatar-badge-employee {
  position: absolute; bottom: -4px; right: -4px;
  width: 22px; height: 22px;
  background: #f59e0b;
  border-radius: 50%;
  border: 2px solid #fff;
  display: flex; align-items: center; justify-content: center;
  color: #fff;
  box-shadow: 0 2px 6px rgba(245, 158, 11, 0.4);
}
.profile-info-wrap { flex: 1; min-width: 0; }
.profile-name {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 20px; font-weight: 800;
  color: var(--text);
  letter-spacing: -0.02em;
  margin-bottom: 4px;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.profile-email {
  font-size: 13px; color: var(--text-soft);
  margin-bottom: 4px;
}
.profile-phone {
  font-size: 12px; color: var(--text-soft);
  display: flex; align-items: center; gap: 4px;
  margin-bottom: 8px;
}
.profile-badges { display: flex; flex-wrap: wrap; gap: 6px; }
.badge {
  display: inline-flex; align-items: center; gap: 4px;
  padding: 4px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 700;
}
.badge-employee {
  background: #fef3c7; color: #92400e;
  border: 1px solid #fde68a;
}
.badge-affiliate {
  background: #f8f1de; color: #166534;
  border: 1px solid #bbf7d0;
}
.badge-dropship {
  background: #fdf4ff; color: #7e22ce;
  border: 1px solid #e9d5ff;
}

/* ── ACCOUNT INFO GRID ── */
.info-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0;
}
.info-item {
  padding: 16px;
  border-right: 1px solid var(--border);
}
.info-item:last-child { border-right: none; }
@media (max-width: 520px) {
  .info-grid { grid-template-columns: 1fr; }
  .info-item { border-right: none; border-bottom: 1px solid var(--border); }
  .info-item:last-child { border-bottom: none; }
}
.info-label {
  font-size: 11px; font-weight: 600; text-transform: uppercase;
  letter-spacing: 0.04em; color: var(--text-soft);
  margin-bottom: 6px;
  display: flex; align-items: center; gap: 5px;
}
.info-value { font-size: 14px; font-weight: 700; color: var(--text); }
.status-badge {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: 12px; font-weight: 700;
}
.status-active { color: #16a34a; }
.status-dot {
  width: 7px; height: 7px;
  background: #16a34a; border-radius: 50%;
  animation: pulse-green 2s infinite;
}
@keyframes pulse-green {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.4; }
}
.discount-badge {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: #fff; padding: 3px 10px;
  border-radius: 20px; font-size: 12px; font-weight: 800;
}

/* ── FORM ── */
.form-body { padding: 20px; }
.form-label {
  display: flex; align-items: center; gap: 5px;
}
.form-footer { padding: 0 20px 20px; }

/* ── PASSWORD SECTION ── */
#passwordSectionTitle {
  display: flex; align-items: center; gap: 8px;
}
.required-badge {
  background: #ef4444; color: #fff;
  font-size: 9px; font-weight: 800;
  padding: 2px 7px; border-radius: 20px;
  letter-spacing: 0.03em;
  text-transform: uppercase;
}
.card-password-urgent {
  border: 2px solid #f59e0b;
  box-shadow: 0 4px 20px rgba(245, 158, 11, 0.12);
}
.password-hint {
  display: flex; align-items: center; gap: 6px;
  background: #fef3c7; border: 1px solid #fde68a;
  border-radius: 10px; padding: 10px 14px;
  font-size: 12px; color: #92400e;
  margin-bottom: 16px;
  line-height: 1.5;
}
.input-password-wrap { position: relative; }
.input-password-wrap .form-input { padding-right: 46px; }
.toggle-password {
  position: absolute; right: 10px; top: 50%;
  transform: translateY(-50%);
  background: none; border: none;
  color: var(--text-soft); cursor: pointer;
  padding: 4px; display: flex; align-items: center;
  transition: color 0.2s;
}
.toggle-password:hover { color: var(--text); }
.btn-password {
  font-size: 15px; padding: 14px 20px;
}
.btn-password-urgent {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: #fff; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
  border: none;
}
.btn-password-urgent:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 18px rgba(245, 158, 11, 0.45);
}

/* ── LOGOUT ── */
.btn-logout {
  background: var(--accent-light);
  color: var(--accent);
  border: 1.5px solid rgba(244, 63, 94, 0.15);
  font-size: 14px; padding: 13px 20px;
}
.btn-logout:hover { background: #f3e9cf; }
</style>
@endpush

@push('scripts')
<script>
function scrollToPassword() {
  document.getElementById('gantiPassword').scrollIntoView({ behavior: 'smooth', block: 'start' });
  // Focus password input after scroll
  setTimeout(function() {
    var input = document.getElementById('newPassword');
    if (input) input.focus();
  }, 500);
}

function dismissBanner() {
  var banner = document.getElementById('passwordBanner');
  if (banner) {
    banner.style.transition = 'all 0.3s';
    banner.style.opacity = '0';
    banner.style.transform = 'translateY(-8px) scale(0.97)';
    setTimeout(function() { banner.remove(); }, 300);
  }
}

function togglePassword(inputId, btn) {
  var input = document.getElementById(inputId);
  if (!input) return;
  var isPassword = input.type === 'password';
  input.type = isPassword ? 'text' : 'password';
  var showIcon = btn.querySelector('.icon-show');
  var hideIcon = btn.querySelector('.icon-hide');
  if (isPassword) {
    showIcon.style.display = 'none';
    hideIcon.style.display = 'block';
  } else {
    showIcon.style.display = 'block';
    hideIcon.style.display = 'none';
  }
}

// Auto-dismiss banner on scroll
var bannerDismissed = false;
window.addEventListener('scroll', function() {
  if (bannerDismissed) return;
  if (window.scrollY > 200) {
    bannerDismissed = true;
  }
});
</script>
@endpush

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('profile-v1', [
  { element: '#passwordBanner', popover: { title: 'Ganti password dulu', description: 'Password awal Anda masih ID Karyawan. Ketuk tombolnya untuk menggantinya dengan password yang hanya Anda yang tahu.', side: 'bottom' } },
  { element: '#tour-info-karyawan', popover: { title: 'Info akun karyawan', description: 'Data karyawan Anda dan besar diskon belanja. Data ini diatur oleh admin.', side: 'bottom' } },
  { element: '#tour-edit-profil', popover: { title: 'Ubah data diri', description: 'Nama, email, dan nomor WhatsApp bisa diubah di sini. Ketuk simpan setelah selesai.', side: 'top' } },
  { element: '#gantiPassword', popover: { title: 'Ganti password', description: 'Isi password baru dua kali (minimal 8 karakter), lalu simpan.', side: 'top' } },
  { element: '#tour-menu-cepat', popover: { title: 'Menu cepat', description: 'Pintasan ke pesanan, alamat tersimpan, panduan, dan dashboard Anda.', side: 'top' } }
]);
</script>
@endpush
