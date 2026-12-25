@extends('admin.layouts.app')
@section('title', 'Daftar Verifikasi Affiliate')
@section('content')
@include('admin.verification._assets')
<div class="vf">
<div class="flex items-center justify-between mb-5">
    <h5 class="font-semibold text-lg dark:text-white-light">Verifikasi Affiliate</h5>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">← Dashboard</a>
</div>

{{-- Stats Cards --}}
<div class="stats-grid">
    <div class="stat-box" style="border-top:3px solid #f59e0b;">
        <div class="stat-num" style="color:#f59e0b;">{{ $stats['pending'] }}</div>
        <div class="stat-label">Belum Verifikasi</div>
    </div>
    <div class="stat-box" style="border-top:3px solid #a57c36;">
        <div class="stat-num" style="color:#a57c36;">{{ $stats['submitted'] }}</div>
        <div class="stat-label">Menunggu Review</div>
    </div>
    <div class="stat-box" style="border-top:3px solid #a57c36;">
        <div class="stat-num" style="color:#a57c36;">{{ $stats['verified'] }}</div>
        <div class="stat-label">Terverifikasi</div>
    </div>
    <div class="stat-box" style="border-top:3px solid #ef4444;">
        <div class="stat-num" style="color:#ef4444;">{{ $stats['rejected'] }}</div>
        <div class="stat-label">Ditolak</div>
    </div>
</div>

{{-- Table Card --}}
<div class="verif-card">
    <div class="verif-card-header">
        <h2>📋 Daftar Verifikasi Affiliate</h2>
        <form method="GET" class="filter-bar">
            <select name="status" onchange="this.form.submit()" class="filter-select">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Verifikasi</option>
                <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Menunggu Review</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="search-field">
            <button type="submit" class="btn-sm btn-ghost">🔍 Cari</button>
            @if(request('q') || request('status'))
                <a href="{{ route('admin.verification.index') }}" class="btn-sm btn-ghost">✕ Hapus filter</a>
            @endif
        </form>
    </div>

    <form id="bulkForm" method="POST" action="{{ route('admin.verification.bulk-approve') }}">
        @csrf
        <div style="overflow-x:auto;">
            <table class="verif-table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" id="checkAll" onchange="toggleAll(this)"></th>
                        <th>Affiliate</th>
                        <th>Tier</th>
                        <th>Upline</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Submitted</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($affiliates as $aff)
                    <tr class="row-{{ $aff->verification_status }}">
                        <td>
                            <input type="checkbox" name="ids[]" value="{{ $aff->id }}" class="row-check"
                                {{ $aff->verification_status === 'verified' ? 'disabled' : '' }}>
                        </td>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">{{ strtoupper(substr($aff->user->name, 0, 1)) }}</div>
                                <div>
                                    <div class="user-name">{{ $aff->user->name }}</div>
                                    <div class="user-email">{{ $aff->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $tierColors = [
                                    'basic' => '#a57c36',
                                    'growth' => '#a57c36',
                                    'champion' => '#f59e0b',
                                ];
                                $tierColor = $tierColors[$aff->tier] ?? '#6b7280';
                            @endphp
                            <span class="dist-tag" style="background:{{ $tierColor }}20; color:{{ $tierColor }};">
                                {{ ucfirst($aff->tier) }}
                            </span>
                        </td>
                        <td>
                            @if($aff->parent)
                                <span class="dist-tag">{{ $aff->parent->user->name }}</span>
                            @else
                                <span style="color:#cbd5e1;font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($aff->verification_status === 'pending')
                                <span class="badge badge-pending">⚠️ Belum Verifikasi</span>
                            @elseif($aff->verification_status === 'submitted')
                                <span class="badge badge-submitted">⏳ Menunggu Review</span>
                            @elseif($aff->verification_status === 'verified')
                                <span class="badge badge-verified">✅ Terverifikasi</span>
                            @else
                                <span class="badge badge-rejected">❌ Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <div class="data-pill" style="flex-direction:column;align-items:flex-start;gap:4px;">
                                @if($aff->ktp_number)
                                    <span>📄 KTP: {{ $aff->ktp_number }}</span>
                                @endif
                                @if($aff->ktp_photo_path)
                                    <span>🖼️ Foto KTP</span>
                                @endif
                                @if($aff->has_payout_info && $aff->bank_name)
                                    <span>🏦 {{ $aff->bank_name }} {{ $aff->bank_account }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($aff->verification_submitted_at)
                                <span style="font-size:12px;color:#64748b;">{{ $aff->verification_submitted_at->diffForHumans() }}</span>
                            @else
                                <span style="font-size:12px;color:#cbd5e1;">Belum mengirim data</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.verification.show', $aff) }}" class="btn-view" title="Review Detail">👁️</a>
                                @if($aff->verification_status !== 'verified')
                                    <form method="POST" action="{{ route('admin.verification.approve', $aff) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-sm btn-approve" title="Approve" onclick="return confirm('Approve verifikasi {{ $aff->user->name }}?')">✅</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="icon">📋</div>
                                <p>{{ __('messages.no_verification_data') }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Bulk Bar --}}
        <div class="bulk-bar">
            <div style="font-size:13px;color:#64748b;">
                <span id="selectedCount">0</span> dipilih
            </div>
            <button type="submit" class="btn-sm btn-approve" onclick="return confirm('Approve semua yang dipilih?')">
                ✅ Approve Terpilih
            </button>
        </div>
    </form>

    {{-- Pagination --}}
    @if($affiliates->hasPages())
    <div class="pagination">
        {{ $affiliates->withQueryString()->links() }}
    </div>
    @endif
</div>

</div>
@endsection
