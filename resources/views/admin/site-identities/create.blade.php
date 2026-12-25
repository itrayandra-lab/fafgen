@extends('admin.layouts.app')
@section('title', 'Tambah Lokasi Pengiriman')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><a href="{{ route('admin.site-identities.index') }}" class="text-primary hover:underline">Site Identity</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Tambah</span></li>
    </ul>

    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Tambah Lokasi Pengiriman</h5>
        </div>

        <form action="{{ route('admin.site-identities.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Lokasi --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">
                        Nama Lokasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Contoh: Gudang Utama Bandung" required>
                    @error('name')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- City ID (Raja Ongkir) --}}
                <div>
                    <label class="block text-sm font-medium mb-1">
                        City ID (Raja Ongkir) <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="city_id" value="{{ old('city_id') }}" class="form-input" placeholder="Contoh: 23" required>
                    <p class="text-xs text-gray-400 mt-1">Masukkan ID kota sesuai Raja Ongkir (Bandung = 23)</p>
                    @error('city_id')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Kota --}}
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Nama Kota <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="city_name" value="{{ old('city_name') }}" class="form-input" placeholder="Contoh: Bandung" required>
                    @error('city_name')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Provinsi --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Provinsi</label>
                    <input type="text" name="province_name" value="{{ old('province_name') }}" class="form-input" placeholder="Contoh: Jawa Barat">
                    @error('province_name')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="Contoh: 022-1234567">
                    @error('phone')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Contact Person --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" class="form-input" placeholder="Nama kontak">
                    @error('contact_person')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3" class="form-input" placeholder="Contoh: Nanjung Industrial Park, Jl. Terusan Nanjung Kav.9, Sukabirus, Kec. Margaasih, Kabupaten Bandung">{{ old('address') }}</textarea>
                    @error('address')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Options --}}
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }} class="form-checkbox">
                        <span class="text-sm font-medium">Jadikan sebagai lokasi DEFAULT</span>
                    </label>
                    <p class="text-xs text-gray-400 mt-1">Lokasi default akan digunakan untuk perhitungan ongkir</p>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="form-checkbox">
                        <span class="text-sm font-medium">Lokasi Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t">
                <button type="submit" class="btn btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan
                </button>
                <a href="{{ route('admin.site-identities.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
