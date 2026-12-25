@extends('admin.layouts.app')
@section('title', 'Tambah Distributor')
@section('content')
<div class="panel max-w-2xl">
    <div class="mb-5">
        <h5 class="font-semibold text-lg dark:text-white-light">Tambah Distributor</h5>
        <p class="text-sm text-gray-500 mt-1">Buat akun distributor baru. Komisi {{ \App\Services\AffiliateRates::distributorDirect() }}% dari penjualan sendiri + override dari affiliate bawahan.</p>
    </div>

    <form action="{{ route('admin.distributors.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" required autofocus>
                    @error('name')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" required>
                    @error('email')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">No. HP <span class="text-danger">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', '628') }}" class="form-input" placeholder="628xxxxxxxxxxx" required>
                    @error('phone')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password <span class="text-danger">*</span></label>
                    <input type="text" name="password" value="{{ old('password', 'urgoCy80') }}" class="form-input" required>
                    <p class="text-xs text-gray-400 mt-1">Catat password ini untuk diberikan ke member</p>
                    @error('password')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <textarea name="notes" class="form-textarea" rows="2" placeholder="Catatan internal...">{{ old('notes') }}</textarea>
            </div>

            <div class="p-3 bg-blue-50 dark:bg-blue-900/10 rounded text-sm">
                <strong>ℹ️ Info:</strong><br>
                • Distributor = tier tertinggi (tidak punya parent)<br>
                • Komisi: {{ \App\Services\AffiliateRates::distributorDirect() }}% dari penjualan sendiri + override dari affiliate bawahan<br>
                • Periode komisi 26 s/d 25, tutup buku tanggal 26<br>
                • Referral code dibuat otomatis
            </div>
        </div>

        <div class="flex justify-end items-center mt-6 gap-3">
            <a href="{{ route('admin.distributors.index') }}" class="btn btn-outline-danger">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn btn-primary">Tambah Distributor</button>
        </div>
    </form>
</div>
@endsection
