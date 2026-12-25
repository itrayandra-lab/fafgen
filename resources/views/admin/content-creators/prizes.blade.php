@extends('admin.layouts.app')
@section('title', 'Hadiah Content Creator')
@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="panel p-5">
        <a href="{{ route('admin.content-creators.index') }}" style="font-size:13px;color:#6b7280;text-decoration:none;font-weight:500;">← Kembali ke Content Creator</a>
        <h5 class="font-bold text-lg mt-1" style="color:#17140f;">🏆 Hadiah Content Creator</h5>
        <p class="text-sm text-gray-500 mt-1">Umumkan pemenang bulanan & tahunan setelah kamu review performa konten TikTok/IG mereka secara manual.</p>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;padding:12px 16px;border-radius:10px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px;">
        ✅ {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div style="background:#fee2e2;border:1px solid #fca5a5;padding:12px 16px;border-radius:10px;font-size:13px;color:#991b1b;">
        @foreach($errors->all() as $error)
        <div>❌ {{ $error }}</div>
        @endforeach
    </div>
    @endif

    {{-- Form --}}
    <div class="panel" style="border-radius:16px;padding:20px;">
        <h6 class="font-semibold text-sm mb-4" style="color:#17140f;">📝 Umumkan Pemenang Baru</h6>
        <form action="{{ route('admin.content-creators.prizes.store') }}" method="POST" id="prizeForm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Content Creator *</label>
                    <select name="content_creator_id" class="form-select w-full" required>
                        <option value="">— Pilih creator —</option>
                        @foreach($creators as $creator)
                        <option value="{{ $creator->id }}">{{ $creator->user->name ?? '-' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Periode *</label>
                    <select name="period_type" id="periodType" class="form-select w-full" required onchange="document.getElementById('monthField').classList.toggle('hidden', this.value !== 'monthly')">
                        <option value="monthly">Bulanan</option>
                        <option value="yearly">Tahunan</option>
                    </select>
                </div>
                <div id="monthField">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Bulan *</label>
                    <select name="period_month" class="form-select w-full">
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $m)
                        <option value="{{ $i + 1 }}" {{ (now()->month === $i + 1) ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun *</label>
                    <input type="number" name="period_year" class="form-input w-full" value="{{ now()->year }}" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Hadiah *</label>
                    <input type="text" name="prize_description" class="form-input w-full" placeholder="cth: Voucher Belanja Rp500.000, Motor, Umroh, dll" required>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">🏆 Umumkan Pemenang</button>
        </form>
    </div>

    {{-- History --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;">
            <span style="font-weight:600;font-size:14px;color:#17140f;">Riwayat Pengumuman</span>
        </div>
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Creator</th>
                        <th style="padding:12px 16px;">Periode</th>
                        <th style="padding:12px 16px;">Hadiah</th>
                        <th style="padding:12px 16px;">Diumumkan Oleh</th>
                        <th style="padding:12px 16px;">Tanggal</th>
                        <th style="padding:12px 16px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $a)
                    <tr>
                        <td style="padding:12px 16px;font-weight:600;font-size:13px;">{{ $a->contentCreator->user->name ?? '-' }}</td>
                        <td style="padding:12px 16px;">
                            <span style="display:inline-flex;align-items:center;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;background:{{ $a->period_type === 'yearly' ? '#fef3c7' : '#f8f1de' }};color:{{ $a->period_type === 'yearly' ? '#d97706' : '#765717' }};">
                                {{ $a->period_type === 'yearly' ? '🏆' : '🥇' }} {{ $a->period_label }}
                            </span>
                        </td>
                        <td style="padding:12px 16px;">{{ $a->prize_description }}</td>
                        <td style="padding:12px 16px;font-size:12px;color:#6b7280;">{{ $a->announcer->name ?? '-' }}</td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">{{ $a->announced_at?->format('d M Y') ?? '-' }}</td>
                        <td style="padding:12px 16px;text-align:center;">
                            <form action="{{ route('admin.content-creators.prizes.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-full px-3 py-1 text-xs font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:24px 16px;color:#9ca3af;font-size:13px;">Belum ada pengumuman hadiah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
