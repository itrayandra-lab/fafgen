@extends('admin.layouts.app')
@section('title', 'Pencairan Komisi')
@section('content')
<div class="space-y-6">

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="panel p-5">
            <div class="flex items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">⏳</div>
                <div>
                    <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['pending']) }}</div>
                    <div class="text-xs text-gray-500">Menunggu</div>
                </div>
            </div>
        </div>
        <div class="panel p-5">
            <div class="flex items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">✅</div>
                <div>
                    <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['approved']) }}</div>
                    <div class="text-xs text-gray-500">Disetujui</div>
                </div>
            </div>
        </div>
        <div class="panel p-5">
            <div class="flex items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(165,124,54,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;">💰</div>
                <div>
                    <div class="text-2xl font-bold dark:text-white-light">{{ formatRupiah($stats['paid']) }}</div>
                    <div class="text-xs text-gray-500">Dibayar</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters & Actions --}}
    <div class="panel">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Daftar Komisi</h5>
            <a href="{{ route('admin.payout.transfers') }}" class="btn btn-primary">💸 Rekap transfer per orang</a>
            <div class="flex flex-wrap gap-2">
                {{-- Tutup Buku: processMonthlyClosing --}}
                <form action="{{ route('admin.commission.process-closing') }}" method="POST" onsubmit="return confirm('Tutup buku periode {{ $closingPeriod->label() }}? Aman dijalankan ulang: komisi pending diperbarui, yang sudah disetujui/dibayar hanya diberi baris penyesuaian.')">
                    @csrf
                    <input type="hidden" name="month" value="{{ $closingPeriod->end->month }}">
                    <input type="hidden" name="year" value="{{ $closingPeriod->end->year }}">
                    <button type="submit" class="btn btn-primary btn-sm">📊 Tutup Buku {{ $closingPeriod->label() }}</button>
                </form>
                <form action="{{ route('admin.payout.bulk-approve') }}" method="POST" onsubmit="return confirm('Approve semua komisi pending?')">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-sm">Setujui semua yang menunggu</button>
                </form>
                <a href="{{ route('admin.payout.export', request()->query()) }}" class="btn btn-outline-success btn-sm">📥 Unduh CSV</a>
                <a href="{{ route('admin.payout.export-pdf', request()->query()) }}" class="btn btn-outline-danger btn-sm">📄 Unduh PDF</a>
            </div>
        </div>

        {{-- Filter --}}
        <form action="{{ route('admin.payout.index') }}" method="GET" class="flex flex-wrap gap-3 mb-4">
            <select name="status" class="form-select w-auto">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Dibayar</option>
            </select>
            <select name="type" class="form-select w-auto">
                <option value="">Semua Tipe</option>
                <option value="direct" {{ request('type') === 'direct' ? 'selected' : '' }}>Direct</option>
                <option value="override" {{ request('type') === 'override' ? 'selected' : '' }}>Override</option>
                <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input w-auto" placeholder="Dari tanggal">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input w-auto" placeholder="Sampai tanggal">
            <button type="submit" class="btn btn-primary btn-sm">Saring</button>
            @if(request()->hasAny(['status','type','date_from','date_to']))
            <a href="{{ route('admin.payout.index') }}" class="btn btn-outline-dark btn-sm">Hapus filter</a>
            @endif
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Affiliate</th>
                        <th>Order</th>
                        <th>Tipe</th>
                        <th>Base</th>
                        <th>%</th>
                        <th>Komisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commissions as $c)
                    <tr>
                        <td>
                            <span class="font-medium">{{ $c->affiliate?->user?->name ?? '-' }}</span>
                            <div class="text-xs text-gray-400">{{ $c->affiliate?->tier_label ?? '' }}</div>
                        </td>
                        <td>
                            @if($c->order)
                            <a href="{{ route('admin.orders.show', $c->order) }}" class="text-primary text-xs">{{ $c->order->order_number }}</a>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td><span class="badge bg-dark text-xs">{{ $c->commission_type ?? 'direct' }}</span>
                            @if($c->period)<div class="text-xs text-gray-500" @if($c->note) title="{{ $c->note }}" @endif>Periode {{ $c->period }}</div>@endif
                        </td>
                        <td class="text-xs">{{ formatRupiah($c->order_total) }}</td>
                        <td>{{ $c->commission_percent }}%</td>
                        <td class="font-semibold text-success">{{ formatRupiah($c->commission_amount) }}</td>
                        <td>
                            @php
                                $colors = ['pending' => 'bg-warning', 'approved' => 'bg-info', 'paid' => 'bg-success', 'void' => 'bg-danger'];
                            @endphp
                            <span class="badge {{ $colors[$c->status] ?? 'bg-dark' }}">{{ statusLabel($c->status) }}</span>
                        </td>
                        <td>
                            <div class="flex gap-1">
                                @if($c->status === 'pending')
                                <form action="{{ route('admin.payout.approve', $c) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-info btn-xs">Setujui</button>
                                </form>
                                @endif
                                @if($c->status === 'approved')
                                <form action="{{ route('admin.payout.paid', $c) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-success btn-xs">Tandai sudah dibayar</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-gray-400 py-6">{{ __('messages.no_commission_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $commissions->links() }}</div>
    </div>
</div>
@endsection
