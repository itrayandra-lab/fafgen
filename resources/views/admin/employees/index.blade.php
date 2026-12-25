@extends('admin.layouts.app')
@section('title', 'Karyawan')
@section('content')
<div class="space-y-5">

    {{-- Judul --}}
    <div class="panel p-5">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h5 class="font-bold text-lg" style="color:#17140f;">👥 Karyawan</h5>
                <p class="text-sm text-gray-500 mt-1">Daftar karyawan yang berhak harga karyawan. Akun dibuat otomatis saat karyawan pertama kali masuk dengan NIK.</p>
            </div>
            @if(config('erp.enabled'))
            <form action="{{ route('admin.employees.sync-erp') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-info">🔄 Ambil data dari ERP</button>
            </form>
            @endif
        </div>
    </div>

    @error('limit')
    <div style="background:#fee2e2;border:1px solid #fca5a5;padding:12px 16px;border-radius:10px;font-size:13px;color:#991b1b;">❌ {{ $message }}</div>
    @enderror

    {{-- Batas belanja diskon --}}
    <div class="panel p-5">
        <h6 class="font-semibold" style="color:#17140f;">🛒 Batas belanja dengan diskon karyawan</h6>
        <p class="text-sm text-gray-500 mt-1 mb-3">
            Berapa kali transaksi per bulan karyawan boleh belanja dengan harga karyawan. Setelah jatah habis, karyawan tetap bisa belanja
            dengan harga normal. Jatah dihitung per bulan kalender dan pesanan yang dibatalkan tidak dihitung.
        </p>
        <form action="{{ route('admin.employees.limit') }}" method="POST" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            @csrf
            <input type="number" name="limit" value="{{ old('limit', $limit) }}" min="1" max="50" required class="form-input" style="width:110px;">
            <span class="text-sm text-gray-600">transaksi per bulan</span>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

    {{-- Daftar karyawan --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;display:flex;justify-content:space-between;align-items:center;">
            <span style="font-weight:600;font-size:14px;color:#17140f;">Daftar Karyawan ({{ $employees->count() }})</span>
        </div>
        <div class="table-responsive" style="padding:0;">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Karyawan</th>
                        <th style="padding:12px 16px;">NIK</th>
                        <th style="padding:12px 16px;">Jatah bulan ini</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Terakhir masuk</th>
                        <th style="padding:12px 16px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                    @php $active = $emp->employee_status === 'active'; @endphp
                    <tr>
                        <td style="padding:12px 16px;">
                            <div style="font-weight:600;font-size:13px;color:#17140f;">{{ $emp->user->name ?? '-' }}</div>
                            <div style="font-size:11px;color:#9ca3af;">{{ $emp->user->email ?? '-' }}</div>
                        </td>
                        <td style="padding:12px 16px;">
                            <code style="font-size:12px;background:#f3f4f6;padding:3px 8px;border-radius:6px;">{{ $emp->user->erp_employee_id ?? '-' }}</code>
                        </td>
                        <td style="padding:12px 16px;">
                            <span style="font-size:12px;font-weight:700;color:{{ $emp->used_this_month >= $limit ? '#b91c1c' : '#065f46' }};">
                                {{ $emp->used_this_month }} dari {{ $limit }}
                            </span>
                            <div style="font-size:11px;color:#9ca3af;">{{ $emp->used_this_month >= $limit ? 'habis, harga normal' : 'transaksi terpakai' }}</div>
                        </td>
                        <td style="padding:12px 16px;">
                            <span style="font-size:12px;font-weight:600;color:{{ $active ? '#a57c36' : '#ef4444' }};">● {{ $active ? 'Aktif' : 'Nonaktif' }}</span>
                            @if($emp->user?->must_change_password)
                                <div style="font-size:11px;color:#b45309;">belum ganti password</div>
                            @endif
                        </td>
                        <td style="padding:12px 16px;font-size:11px;color:#9ca3af;">
                            {{ $emp->user?->last_erp_login?->format('d/m/Y H:i') ?? 'Belum pernah masuk' }}
                        </td>
                        <td style="padding:12px 16px;text-align:center;">
                            <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap;">
                                <form action="{{ route('admin.employees.toggle', $emp) }}" method="POST"
                                      onsubmit="return confirm('{{ $active ? 'Nonaktifkan' : 'Aktifkan kembali' }} {{ addslashes($emp->user->name ?? '') }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        {{ $active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                @if($emp->user?->erp_employee_id)
                                <form action="{{ route('admin.employees.reset-password', $emp) }}" method="POST"
                                      onsubmit="return confirm('Reset password {{ addslashes($emp->user->name ?? '') }} ke NIK-nya ({{ $emp->user->erp_employee_id }})? Dia diminta menggantinya sekali saat masuk berikutnya.')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Kembalikan password ke NIK</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:40px 16px;">
                            <div style="font-size:36px;margin-bottom:8px;">👤</div>
                            <div style="font-size:14px;font-weight:600;color:#17140f;">Belum ada karyawan</div>
                            <div style="font-size:12px;color:#9ca3af;margin-top:4px;">Karyawan akan muncul otomatis saat pertama kali masuk dengan NIK.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
