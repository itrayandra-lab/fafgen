@extends('admin.layouts.app')
@section('title', "Review: {$affiliate->user->name}")
@section('content')
@include('admin.verification._assets')
<div class="vf">
<div class="flex items-center justify-between mb-5">
    <h5 class="font-semibold text-lg dark:text-white-light">Review Verifikasi</h5>
    <a href="{{ route('admin.verification.index') }}" class="btn btn-outline-primary">← Kembali ke Daftar</a>
</div>

{{-- Status Banner --}}
<div class="status-banner {{ $affiliate->verification_status }}">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;
            @if($affiliate->verification_status === 'verified') background:rgba(165,124,54,0.2);
            @elseif($affiliate->verification_status === 'submitted') background:rgba(165,124,54,0.2);
            @elseif($affiliate->verification_status === 'rejected') background:rgba(239,68,68,0.2);
            @else background:rgba(245,158,11,0.2); @endif">
            @if($affiliate->verification_status === 'verified') ✅
            @elseif($affiliate->verification_status === 'submitted') ⏳
            @elseif($affiliate->verification_status === 'rejected') ❌
            @else ⚠️ @endif
        </div>
        <div>
            <div style="font-weight:700;font-size:15px;">
                @if($affiliate->verification_status === 'verified') ✅ Terverifikasi
                @elseif($affiliate->verification_status === 'submitted') ⏳ Menunggu Review
                @elseif($affiliate->verification_status === 'rejected') ❌ Ditolak
                @else ⚠️ {{ __('messages.affiliate_not_filled') }}
                @endif
            </div>
            @if($affiliate->verification_verified_at)
                <div style="font-size:12px;opacity:0.7;">Diverifikasi: {{ $affiliate->verification_verified_at->format('d M Y H:i') }}</div>
            @elseif($affiliate->verification_submitted_at)
                <div style="font-size:12px;opacity:0.7;">Submitted: {{ $affiliate->verification_submitted_at->diffForHumans() }}</div>
            @endif
        </div>
    </div>
    @if($affiliate->is_rejected && $affiliate->rejection_reason)
    <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:10px 14px;max-width:300px;">
        <div style="font-size:11px;color:#991b1b;font-weight:700;margin-bottom:4px;">Alasan Penolakan:</div>
        <div style="font-size:13px;color:#991b1b;">{{ $affiliate->rejection_reason }}</div>
    </div>
    @endif
</div>

{{-- Profile Summary --}}
<div class="verif-card" style="margin-bottom:16px;">
    <div class="verif-card-header">
        <h2>👤 Profil Affiliate</h2>
    </div>
    <div class="verif-card-body" style="padding:20px;">
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <div class="avatar-md">{{ strtoupper(substr($affiliate->user->name, 0, 2)) }}</div>
            <div>
                <div class="profile-info"><h2>{{ $affiliate->user->name }}</h2></div>
                <div class="profile-meta">{{ $affiliate->user->email }} · {{ $affiliate->user->phone ?? '—' }}</div>
                <div class="profile-meta" style="margin-top:2px;">📂 Distributor: <strong>{{ $affiliate->parent?->user?->name ?? 'FAFGEN Default' }}</strong></div>
            </div>
        </div>
    </div>
</div>

{{-- Two Column Layout --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;@media(max-width:768px){grid-template-columns:1fr;}">

    {{-- LEFT COLUMN --}}
    <div>

        {{-- A. Data Identitas --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>👤 A. Data Identitas</h3>
            </div>
            <div class="section-card-body">
                <table class="info-table">
                    <tr><td>Nama Lengkap</td><td><strong>{{ $affiliate->ktp_nama ?? $affiliate->user->name }}</strong></td></tr>
                    <tr><td>Nama Panggilan</td><td>{{ $affiliate->nickname ?? '—' }} <span style="font-size:11px;color:#94a3b8;">(sama dengan nama KTP)</span></td></tr>
                    <tr><td>Jenis Kelamin</td><td>{{ $affiliate->gender ?? '—' }}</td></tr>
                    <tr><td>Tanggal Lahir</td><td>{{ $affiliate->birth_date?->format('d M Y') ?? '—' }} <span style="font-size:11px;color:#94a3b8;">(dari KTP)</span></td></tr>
                    <tr><td>Kota</td><td>{{ $affiliate->city ?? '—' }}</td></tr>
                    <tr><td>Provinsi</td><td>{{ $affiliate->province ?? '—' }}</td></tr>
                    <tr><td>Kode Pos</td><td>{{ $affiliate->postal_code ?? '—' }}</td></tr>
                    <tr><td>No. HP</td><td>{{ $affiliate->user->phone ?? '—' }}</td></tr>
                </table>
            </div>
        </div>

        {{-- B. Verifikasi Identitas --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>🪪 B. Verifikasi Identitas</h3>
            </div>
            <div class="section-card-body">
                <table class="info-table">
                    <tr><td>Nomor KTP</td><td><strong>{{ $affiliate->ktp_number ?? '—' }}</strong></td></tr>
                    <tr><td>Nama (KTP)</td><td>{{ $affiliate->ktp_nama ?? '—' }}</td></tr>
                    <tr><td>Tempat Lahir</td><td>{{ $affiliate->ktp_tempat_lahir ?? '—' }}</td></tr>
                    <tr><td>Tanggal Lahir (KTP)</td><td>{{ $affiliate->ktp_tanggal_lahir?->format('d M Y') ?? '—' }}</td></tr>
                    <tr><td>Jenis Kelamin (KTP)</td><td>{{ $affiliate->ktp_jenis_kelamin ?? '—' }}</td></tr>
                    <tr><td>Alamat (KTP)</td><td>{{ $affiliate->ktp_alamat ?? '—' }}</td></tr>
                    <tr><td>NPWP</td><td>{{ $affiliate->npwp ?: '—' }} <span style="font-size:11px;color:#94a3b8;">(opsional)</span></td></tr>
                </table>
                @if($affiliate->ktp_photo_path || $affiliate->selfie_photo_path)
                <div class="img-grid" style="margin-top:16px;">
                    @if($affiliate->ktp_photo_path)
                    @php $ktpUrl = route('admin.verification.photo', [$affiliate, 'ktp']); @endphp
                    <div class="img-cell">
                        <div class="img-label">📄 Foto KTP</div>
                        <div style="position:relative;display:inline-block;">
                            <img src="{{ $ktpUrl }}" alt="KTP"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                style="max-width:100%;max-height:200px;border-radius:10px;border:1px solid #e2e8f0;cursor:pointer;transition:transform .2s;"
                                onclick="window.open('{{ $ktpUrl }}', '_blank')">
                            <div style="display:none;align-items:center;justify-content:center;width:160px;height:100px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;color:#991b1b;font-size:12px;text-align:center;padding:8px;">
                                ⚠️ File tidak ditemukan<br><small>{{ basename($affiliate->ktp_photo_path) }}</small>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if($affiliate->selfie_photo_path)
                    @php $selfieUrl = route('admin.verification.photo', [$affiliate, 'selfie']); @endphp
                    <div class="img-cell">
                        <div class="img-label">🤳 Foto Selfie + KTP</div>
                        <div style="position:relative;display:inline-block;">
                            <img src="{{ $selfieUrl }}" alt="Selfie"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                style="max-width:100%;max-height:200px;border-radius:10px;border:1px solid #e2e8f0;cursor:pointer;transition:transform .2s;"
                                onclick="window.open('{{ $selfieUrl }}', '_blank')">
                            <div style="display:none;align-items:center;justify-content:center;width:160px;height:100px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;color:#991b1b;font-size:12px;text-align:center;padding:8px;">
                                ⚠️ File tidak ditemukan<br><small>{{ basename($affiliate->selfie_photo_path) }}</small>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:8px;padding:10px 14px;font-size:12px;color:#92400e;margin-top:10px;">
                    ⚠️ Belum ada foto KTP atau Selfie yang diupload oleh affiliate.
                </div>
                @endif
            </div>
        </div>

        {{-- D. Profil Affiliate --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>📱 D. Profil Affiliate</h3>
            </div>
            <div class="section-card-body">
                <table class="info-table">
                    <tr>
                        <td>TikTok</td>
                        <td>
                            @if($affiliate->tiktok_username) 🎵 @{{ $affiliate->tiktok_username }}@endif
                            @if($affiliate->tiktok_url)<br><a href="{{ $affiliate->tiktok_url }}" target="_blank" class="social-link">{{ $affiliate->tiktok_url }}</a>@endif
                            @if(!$affiliate->tiktok_username && !$affiliate->tiktok_url)—@endif
                        </td>
                    </tr>
                    <tr>
                        <td>Instagram</td>
                        <td>
                            @if($affiliate->instagram_username) 📸 @{{ $affiliate->instagram_username }}@endif
                            @if($affiliate->instagram_url)<br><a href="{{ $affiliate->instagram_url }}" target="_blank" class="social-link">{{ $affiliate->instagram_url }}</a>@endif
                            @if(!$affiliate->instagram_username && !$affiliate->instagram_url)—@endif
                        </td>
                    </tr>
                    <tr>
                        <td>YouTube</td>
                        <td>@if($affiliate->youtube_url) ▶️ <a href="{{ $affiliate->youtube_url }}" target="_blank" class="social-link">{{ $affiliate->youtube_url }}</a>@else — @endif</td>
                    </tr>
                    <tr>
                        <td>Facebook</td>
                        <td>@if($affiliate->facebook_url) 👤 <a href="{{ $affiliate->facebook_url }}" target="_blank" class="social-link">{{ $affiliate->facebook_url }}</a>@else — @endif</td>
                    </tr>
                    <tr><td>Threads</td><td>@if($affiliate->threads_url) 🧵 <a href="{{ $affiliate->threads_url }}" target="_blank" class="social-link">{{ $affiliate->threads_url }}</a>@else — @endif</td></tr>
                </table>
            </div>
        </div>

    </div>

    {{-- RIGHT COLUMN --}}
    <div>

        {{-- C. Data Pembayaran --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>💳 C. Data Pembayaran</h3>
            </div>
            <div class="section-card-body">
                <table class="info-table">
                    <tr><td>Bank</td><td><strong>{{ $affiliate->bank_name ?? '—' }}</strong></td></tr>
                    <tr><td>Cabang</td><td>{{ $affiliate->bank_branch ?? '—' }}</td></tr>
                    <tr><td>No. Rekening</td><td><strong>{{ $affiliate->bank_account ?? '—' }}</strong></td></tr>
                    @php
                        // Bandingkan nama rekening dengan nama KTP tanpa peduli huruf besar, tanda baca, dan spasi
                        $__norm = fn ($s) => preg_replace('/[^a-z]/', '', strtolower((string) $s));
                        $__nameMismatch = $affiliate->account_holder && $affiliate->ktp_nama
                            && $__norm($affiliate->account_holder) !== $__norm($affiliate->ktp_nama);
                    @endphp
                    <tr><td>Nama Pemilik</td><td>
                        {{ $affiliate->account_holder ?? '—' }}
                        @if($__nameMismatch)
                            <div style="margin-top:4px;color:#b45309;font-size:12px;font-weight:600;">⚠️ Berbeda dengan nama KTP ({{ $affiliate->ktp_nama }}). Pastikan rekening atas nama sendiri sebelum menyetujui.</div>
                        @endif
                    </td></tr>
                    <tr><td>DANA</td><td>{{ $affiliate->dana_number ?: '—' }}</td></tr>
                    <tr><td>OVO</td><td>{{ $affiliate->ovo_number ?: '—' }}</td></tr>
                    <tr><td>GoPay</td><td>{{ $affiliate->gopay_number ?: '—' }}</td></tr>
                </table>
            </div>
        </div>

        {{-- E. Pengalaman Affiliate --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>💼 E. Pengalaman Affiliate</h3>
            </div>
            <div class="section-card-body">
                <table class="info-table">
                    <tr><td>Pernah affiliate?</td>
                        <td>
                            @if($affiliate->has_affiliate_experience === true) ✅ Ya
                            @elseif($affiliate->has_affiliate_experience === false) ❌ Belum
                            @else — @endif
                        </td>
                    </tr>
                    @if($affiliate->previous_affiliate_platforms && count($affiliate->previous_affiliate_platforms) > 0)
                    <tr>
                        <td>Platform sebelumnya</td>
                        <td>
                            @foreach($affiliate->previous_affiliate_platforms as $p)
                                @if($p === 'shopee') 🛒 Shopee
                                @elseif($p === 'tiktok_shop') 🎵 TikTok Shop
                                @elseif($p === 'tokopedia') 🏪 Tokopedia
                                @elseif($p === 'lazada') 📦 Lazada
                                @elseif($p === 'brand_lain') ✨ Brand lain
                                @else {{ $p }} @endif{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </td>
                    </tr>
                    @endif
                    @if($affiliate->other_brand_name)
                    <tr><td>Nama brand lain</td><td>{{ $affiliate->other_brand_name }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- F. Komitmen --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>🤝 F. Syarat & Ketentuan</h3>
            </div>
            <div class="section-card-body">
                @php
                    $commitments = [
                        'commit_no_spam' => __('messages.affiliate_commit_no_spam'),
                        'commit_no_false_claim' => __('messages.affiliate_commit_no_false_claim'),
                        'commit_follow_rules' => 'Mengikuti aturan dan kebijakan FAFGEN Affiliate',
                        'commit_use_official_material' => 'Menggunakan materi promosi resmi FAFGEN',
                        'commit_accurate_data' => 'Data yang diberikan adalah asli dan benar',
                    ];
                @endphp
                @foreach($commitments as $field => $label)
                    <div class="commit-item {{ $affiliate->$field ? 'done' : 'miss' }}">
                        <span class="commit-check">{{ $affiliate->$field ? '✓' : '✗' }}</span>
                        <span>{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

{{-- Action Buttons --}}
@if(in_array($affiliate->verification_status, ['submitted', 'rejected', 'pending'], true))
<div class="action-bar">
    <h4>📋 Aksi Admin</h4>
    @if($affiliate->verification_status === 'submitted')
    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:12px 14px;margin-bottom:14px;font-size:13px;color:#075985;line-height:1.6;">
        <strong>Yang perlu diperiksa sebelum menyetujui:</strong>
        <ol style="margin:6px 0 0 18px;padding:0;">
            <li>Foto KTP jelas terbaca, dan nama serta NIK sama dengan data di atas.</li>
            <li>Foto selfie menunjukkan orang yang sama memegang KTP.</li>
            <li>Nama pemilik rekening sama dengan nama di KTP (komisi ditransfer ke rekening ini).</li>
        </ol>
        <div style="margin-top:6px;">Kalau ada yang tidak sesuai, klik <strong>Tolak</strong> dan tulis alasannya. Affiliate akan diminta memperbaiki datanya.</div>
    </div>
    @elseif($affiliate->verification_status === 'pending')
    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:12px 14px;margin-bottom:14px;font-size:13px;color:#92400e;">
        Affiliate ini <strong>belum mengirim data verifikasi</strong>, jadi belum ada yang perlu disetujui atau ditolak.
    </div>
    @endif
    @if($affiliate->verification_status !== 'pending')
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;">
        <form method="POST" action="{{ route('admin.verification.approve', $affiliate) }}" onsubmit="return confirm('Setujui verifikasi {{ addslashes($affiliate->user->name) }}? Setelah disetujui, komisinya bisa dicairkan.')">
            @csrf
            <button type="submit" class="action-btn action-btn-approve">✅ Setujui Verifikasi</button>
        </form>
        <button type="button" onclick="document.getElementById('rejectForm').style.display='block'"
            class="action-btn action-btn-reject">❌ Tolak Verifikasi</button>
    </div>
    @endif

    <div id="rejectForm" class="reject-form">
        <form method="POST" action="{{ route('admin.verification.reject', $affiliate) }}">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#991b1b;">
                    Alasan Penolakan <span style="color:red">*</span>
                </label>
                <textarea name="rejection_reason" rows="3" required minlength="10"
                    placeholder="Contoh: Foto KTP buram, nama rekening tidak sesuai KTP, dsb..."></textarea>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="action-btn action-btn-reject" style="border:none;background:#ef4444;color:#fff;">{{ __('messages.admin_send_rejection') }}</button>
                <button type="button" onclick="document.getElementById('rejectForm').style.display='none'"
                    class="action-btn btn-ghost">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>
@else
<div class="verified-badge">
    ✅ Affiliate ini sudah terverifikasi.
    <a href="{{ route('admin.verification.index') }}" style="color:#a57c36;margin-left:8px;font-weight:600;">← Kembali ke Daftar</a>
</div>
@endif

</div>
@endsection
