@extends('admin.layouts.app')
@section('title', 'Rekap Transfer Komisi')
@section('content')
<div class="space-y-6">
    <div class="panel">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h5 class="font-semibold text-lg dark:text-white-light">Rekap Transfer · {{ $label }}</h5>
                <p class="text-xs text-gray-500">Satu baris per orang. Alur: Setujui → transfer lewat bank → Tandai sudah ditransfer. Akun internal FAFGEN tidak ikut.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form method="GET" class="flex gap-2">
                    <select name="period" class="form-select" onchange="this.form.submit()">
                        @foreach($periods as $p)
                            <option value="{{ $p['key'] }}" {{ $p['key'] === $period ? 'selected' : '' }}>{{ $p['label'] }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('admin.payout.transfers.export', ['period' => $period]) }}" class="btn btn-outline-primary">⬇️ CSV transfer</a>
                <a href="{{ route('admin.payout.index') }}" class="btn btn-outline-secondary">Daftar per komisi</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
            <div class="p-3 bg-gray-50 rounded"><div class="text-xs text-gray-500">Menunggu persetujuan</div><div class="font-bold">{{ formatRupiah($rows->sum('pending')) }}</div></div>
            <div class="p-3 bg-gray-50 rounded"><div class="text-xs text-gray-500">Siap ditransfer</div><div class="font-bold">{{ formatRupiah($rows->sum('approved')) }}</div></div>
            <div class="p-3 bg-gray-50 rounded"><div class="text-xs text-gray-500">Sudah ditransfer</div><div class="font-bold">{{ formatRupiah($rows->sum('paid')) }}</div></div>
        </div>

        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr><th>Nama</th><th>Rekening</th><th class="text-right">Jumlah</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                @forelse($rows as $r)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $r['name'] }}</div>
                            <div class="text-xs text-gray-500">{{ $r['tier'] === 'distributor' ? 'Distributor' : 'Affiliate' }}</div>
                        </td>
                        <td class="text-xs">
                            @if($r['bank'] && $r['account'])
                                {{ $r['bank'] }} · {{ $r['account'] }}<br>a.n. {{ $r['holder'] }}
                            @else
                                <span class="text-red-600">Rekening belum diisi</span>
                            @endif
                            @unless($r['verified'])<br><span class="text-red-600">Belum terverifikasi</span>@endunless
                        </td>
                        <td class="text-right font-bold">{{ formatRupiah($r['net']) }}</td>
                        <td>
                            @if($r['carry_over'])
                                <span class="badge bg-warning">Minus, dibawa ke periode berikut</span>
                            @else
                                <span class="badge {{ ['pending' => 'bg-warning', 'approved' => 'bg-info', 'paid' => 'bg-success'][$r['status']] }}">
                                    {{ ['pending' => 'Menunggu persetujuan', 'approved' => 'Siap ditransfer', 'paid' => 'Sudah ditransfer'][$r['status']] }}
                                </span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($r['status'] === 'pending' && !$r['carry_over'])
                                <form action="{{ route('admin.payout.transfers.approve', $r['affiliate']) }}" method="POST">
                                    @csrf <input type="hidden" name="period" value="{{ $period }}">
                                    <button class="btn btn-sm btn-outline-primary" {{ $r['verified'] ? '' : 'disabled' }}>Setujui</button>
                                </form>
                            @elseif($r['status'] === 'approved' && !$r['carry_over'])
                                <form action="{{ route('admin.payout.transfers.paid', $r['affiliate']) }}" method="POST"
                                      onsubmit="return confirm('Tandai {{ addslashes($r['name']) }} sudah ditransfer {{ formatRupiah($r['to_pay']) }}?')">
                                    @csrf <input type="hidden" name="period" value="{{ $period }}">
                                    <button class="btn btn-sm btn-success">Tandai sudah ditransfer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-gray-500 py-8">Belum ada komisi di periode ini. Jalankan tutup buku dulu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
