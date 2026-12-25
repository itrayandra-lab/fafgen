@extends('admin.layouts.app')
@section('title', 'Detail Pengguna')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><a href="{{ route('admin.users.index') }}" class="text-primary hover:underline">Pengguna</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>{{ $user->name }}</span></li>
    </ul>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="panel text-center">
            <div class="w-20 h-20 rounded-full bg-[#a57c36] flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="font-semibold text-lg">{{ $user->name }}</h5>
            <p class="text-gray-400 text-sm">{{ $user->email }}</p>
            <span class="badge {{ $user->role === 'admin' ? 'badge-outline-primary' : 'badge-outline-secondary' }} mt-2">
                {{ ucfirst($user->role) }}
            </span>
            <div class="mt-4 text-sm text-gray-400">Bergabung {{ $user->created_at->format('d M Y') }}</div>
        </div>

        <div class="lg:col-span-2 panel">
            <h5 class="font-semibold text-lg dark:text-white-light mb-5">Riwayat Pesanan</h5>
            <div class="table-responsive">
                <table class="table-hover">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="text-primary">{{ $order->order_number }}</a></td>
                            <td>{{ formatRupiah($order->total) }}</td>
                            <td><span class="badge badge-outline-info">{{ $order->status_label }}</span></td>
                            <td class="text-sm text-gray-400">{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-gray-400">{{ __('messages.no_orders') }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
