@extends('admin.layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div style="max-width:900px;margin:0 auto;">

    {{-- Page Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <div>
            <h1 style="font-size:22px;font-weight:700;color:#1e293b;">🔔 Kotak Update</h1>
            <p style="font-size:13px;color:#94a3b8;margin-top:2px;">Kabar terbaru dari karyawan dan mitra. Tidak perlu persetujuan; ini hanya pemberitahuan.</p>
        </div>
        @if($stats['unread'] > 0)
        <form method="POST" action="{{ route('admin.notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="btn-sm btn-approve" style="padding:8px 16px;border:none;cursor:pointer;">
                ✓ Tandai semua sudah dibaca
            </button>
        </form>
        @endif
    </div>

    {{-- Stats Cards --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;">
        <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px 16px;text-align:center;">
            <div style="font-size:28px;font-weight:800;color:#1e293b;">{{ $stats['total'] }}</div>
            <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-top:2px;">Total</div>
        </div>
        <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px 16px;text-align:center;">
            <div style="font-size:28px;font-weight:800;color:#ef4444;">{{ $stats['unread'] }}</div>
            <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-top:2px;">Belum Dibaca</div>
        </div>
        <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px 16px;text-align:center;">
            <div style="font-size:28px;font-weight:800;color:#a57c36;">{{ $stats['read'] }}</div>
            <div style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-top:2px;">Sudah Dibaca</div>
        </div>
    </div>

    {{-- Filter --}}
    <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
        <a href="{{ route('admin.notifications.index') }}"
           style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;background:{{ !request('unread') ? '#a57c36' : '#fff' }};color:{{ !request('unread') ? '#fff' : '#64748b' }};border:1px solid {{ !request('unread') ? '#a57c36' : '#e2e8f0' }};">
            Semua
        </a>
        <a href="{{ route('admin.notifications.index', ['unread' => 1]) }}"
           style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;background:{{ request('unread') ? '#a57c36' : '#fff' }};color:{{ request('unread') ? '#fff' : '#64748b' }};border:1px solid {{ request('unread') ? '#a57c36' : '#e2e8f0' }};">
            Belum Dibaca ({{ $stats['unread'] }})
        </a>
    </div>

    {{-- Per jenis kabar --}}
    <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
        @foreach($categories as $key => [$icon, $label])
        <a href="{{ route('admin.notifications.index', ['category' => $key]) }}"
           style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid #e2e8f0;background:{{ request('category') === $key ? '#a57c36' : '#fff' }};color:{{ request('category') === $key ? '#fff' : '#64748b' }};">
            {{ $icon }} {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Notifications List --}}
    <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;">
        @forelse($notifications as $notif)
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;gap:14px;align-items:flex-start;
            @if(is_null($notif->read_at)) background:#f8f1de; @endif">
            {{-- Icon --}}
            <div style="flex:none;width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;
                background:@if(($notif->data['type'] ?? '') === 'success') #d1fae5; @elseif(($notif->data['type'] ?? '') === 'error') #fee2e2; @else #dbeafe; @endif;">
                @if(($notif->data['type'] ?? '') === 'success') ✅
                @elseif(($notif->data['type'] ?? '') === 'error') ❌
                @else {{ ['konten' => '🎬', 'sampel' => '🧴', 'karyawan' => '👤', 'verifikasi' => '🪪', 'pembayaran' => '💳'][$notif->data['category'] ?? ''] ?? '📋' }} @endif
            </div>

            {{-- Content --}}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                    <span style="font-size:13px;font-weight:700;color:#1e293b;">{{ $notif->data['title'] ?? 'Notifikasi' }}</span>
                    @if(is_null($notif->read_at))
                    <span style="width:8px;height:8px;border-radius:50%;background:#ef4444;flex:none;"></span>
                    @endif
                </div>
                <div style="font-size:13px;color:#64748b;line-height:1.5;margin-bottom:6px;">{{ $notif->data['message'] ?? $notif->data['body'] ?? '—' }}</div>
                <div style="font-size:11px;color:#94a3b8;">{{ $notif->created_at->format('d M Y H:i') }} · {{ $notif->created_at->diffForHumans() }}</div>
                @if(!empty($notif->data['url']))
                <a href="{{ $notif->data['url'] }}" style="display:inline-flex;align-items:center;gap:4px;margin-top:8px;font-size:12px;color:#a57c36;font-weight:600;">
                    Lihat detail →
                </a>
                @endif
            </div>

            {{-- Actions --}}
            <div style="flex:none;display:flex;gap:6px;align-items:center;">
                @if(is_null($notif->read_at))
                <form method="POST" action="{{ route('admin.notifications.mark-read', $notif->id) }}">
                    @csrf
                    <button type="submit" style="padding:5px 10px;border-radius:6px;font-size:11px;font-weight:600;color:#a57c36;background:#d1fae5;border:1px solid #a7f3d0;cursor:pointer;">
                        ✓ Baca
                    </button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.notifications.destroy', $notif->id) }}" onsubmit="return confirm('Hapus notifikasi ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding:5px 8px;border-radius:6px;font-size:11px;color:#ef4444;background:#fee2e2;border:1px solid #fecaca;cursor:pointer;">
                        🗑
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div style="padding:64px 20px;text-align:center;">
            <div style="font-size:40px;margin-bottom:12px;">🔔</div>
            <div style="font-size:15px;font-weight:600;color:#64748b;margin-bottom:4px;">Tidak ada notifikasi</div>
            <div style="font-size:13px;color:#94a3b8;">Notifikasi akan muncul saat ada aktivitas yang perlu perhatian.</div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($notifications->hasPages())
    <div style="margin-top:16px;">
        {{ $notifications->withQueryString()->links() }}
    </div>
    @endif

</div>
@endsection
