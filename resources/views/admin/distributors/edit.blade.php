@extends('admin.layouts.app')
@section('title', 'Edit Distributor — ' . $distributor->user->name)
@section('content')
<div class="panel">
    <div class="mb-5">
        <h5 class="font-semibold text-lg dark:text-white-light">Edit Distributor</h5>
        <p class="text-sm text-gray-500 mt-1">{{ $distributor->user->name }}</p>
    </div>

    <form action="{{ route('admin.distributors.update', $distributor) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-6">

            {{-- Basic Info --}}
            <div>
                <h6 class="font-semibold text-sm text-gray-500 uppercase tracking-wide mb-3">Data Akun</h6>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $distributor->user->name) }}" class="form-input" required>
                        @error('name')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $distributor->user->email) }}" class="form-input" required>
                        @error('email')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            {{-- Distributor Settings --}}
            <div>
                <h6 class="font-semibold text-sm text-gray-500 uppercase tracking-wide mb-3">Pengaturan Distributor</h6>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Level</label>
                        <input type="text" value="Distributor" class="form-input bg-gray-100" disabled>
                        <input type="hidden" name="tier" value="distributor">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Diskon (%)</label>
                        <input type="number" name="discount_percent" value="{{ old('discount_percent', $distributor->discount_percent) }}" class="form-input" min="0" max="100" step="0.5" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ $distributor->status === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ $distributor->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            <option value="suspended" {{ $distributor->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Referral --}}
            <div>
                <h6 class="font-semibold text-sm text-gray-500 uppercase tracking-wide mb-3">Referral</h6>
                <div>
                    <label class="block text-sm font-medium mb-1">Referral Code</label>
                    <input type="text" value="{{ $distributor->referral_code }}" class="form-input bg-gray-100 font-mono" disabled>
                    <p class="text-xs text-gray-400 mt-1">
                        Invite link: <a href="{{ route('distributor.invite', $distributor->referral_code) }}" class="text-primary" target="_blank">{{ route('distributor.invite', $distributor->referral_code) }}</a>
                    </p>
                </div>
            </div>

            {{-- Bank Info --}}
            <div>
                <h6 class="font-semibold text-sm text-gray-500 uppercase tracking-wide mb-3">Rekening untuk Transfer Komisi</h6>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Bank</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $distributor->bank_name) }}" class="form-input" placeholder="Contoh: BCA, Mandiri">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Cabang Bank</label>
                        <input type="text" name="bank_branch" value="{{ old('bank_branch', $distributor->bank_branch) }}" class="form-input" placeholder="Contoh: KC Jakarta Selatan">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Nomor Rekening</label>
                        <input type="text" name="bank_account" value="{{ old('bank_account', $distributor->bank_account) }}" class="form-input" placeholder="1234567890">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Pemilik Rekening</label>
                        <input type="text" name="account_holder" value="{{ old('account_holder', $distributor->account_holder) }}" class="form-input" placeholder="Nama sesuai di rekening">
                    </div>
                </div>
            </div>

            {{-- NPWP & Address --}}
            <div>
                <h6 class="font-semibold text-sm text-gray-500 uppercase tracking-wide mb-3">NPWP & Alamat <span class="text-gray-400 normal-case font-normal">(opsional)</span></h6>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">NPWP</label>
                        <input type="text" name="npwp" value="{{ old('npwp', $distributor->npwp) }}" class="form-input" placeholder="01.234.567.8-123.456" maxlength="25">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $distributor->province) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota/Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city', $distributor->city) }}" class="form-input">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
                    <textarea name="address" class="form-textarea" rows="2" placeholder="Jl. nama jalan, RT/RW, Kelurahan, Kecamatan">{{ old('address', $distributor->address) }}</textarea>
                </div>
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-sm font-medium mb-1">Catatan Internal</label>
                <textarea name="notes" class="form-textarea" rows="2" placeholder="Catatan untuk distributor ini...">{{ old('notes', $distributor->notes) }}</textarea>
            </div>

        </div>

        <div class="flex justify-end items-center mt-6 gap-3">
            <a href="{{ route('admin.distributors.show', $distributor) }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('messages.save_changes') }}</button>
        </div>
    </form>
</div>
@endsection
