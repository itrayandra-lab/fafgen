@extends('layouts.dashboard')
@section('title', 'Laporan Komisi')
@section('content')
  @include('fafra.member-banner', ['photo' => 'catat', 'group' => 'Jualan', 'first' => 'Laporan', 'second' => 'Komisi', 'intro' => 'Unduh atau bagikan ringkasan komisimu per periode.'])

<div class="user-card">
  <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
  <div class="info">
    <div class="name">{{ auth()->user()->name }}</div>
    <div class="email">{{ auth()->user()->email }}</div>
  </div>
</div>

<div class="section">
  <div class="section-header">
    <div class="section-title">📄 Laporan Komisi</div>
  </div>

  <div style="background:var(--surface);border-radius:16px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
    <form method="POST">
      @csrf
      <label style="display:block;font-size:13px;font-weight:600;margin-bottom:8px;color:var(--text-soft);">Pilih periode</label>
      <select name="period" required style="width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;background:var(--bg);margin-bottom:12px;">
        @foreach($periods as $p)
          <option value="{{ $p['key'] }}" {{ $loop->first ? 'selected' : '' }}>{{ $p['label'] }}{{ $p['closed'] ? '' : ' (berjalan)' }}</option>
        @endforeach
      </select>

      <div style="font-size:12px;color:var(--text-soft);margin-bottom:14px;">
        Periode dihitung tanggal 26 sampai 25. Angkanya sama dengan hasil tutup buku. Periode yang masih berjalan hanya perkiraan.
      </div>

      <button type="submit" formaction="{{ route('affiliate.report.generate') }}"
              style="width:100%;padding:14px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;margin-bottom:10px;">
        <i class="ri-download-cloud-line"></i> Unduh PDF
      </button>
      <button type="submit" formaction="{{ route('affiliate.report.share') }}" formtarget="_blank"
              style="width:100%;padding:14px;background:#16a34a;color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">
        <i class="ri-whatsapp-line"></i> Bagikan lewat WhatsApp
      </button>
    </form>
  </div>
</div>
@endsection
