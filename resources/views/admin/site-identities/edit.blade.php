@extends('admin.layouts.app')
@section('title', 'Edit Lokasi Pengiriman')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><a href="{{ route('admin.site-identities.index') }}" class="text-primary hover:underline">Site Identity</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Edit</span></li>
    </ul>

    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Edit Lokasi Pengiriman</h5>
            @if($siteIdentity->is_default)
            <span class="badge bg-success">
                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                LOKASI DEFAULT
            </span>
            @endif
        </div>

        <form action="{{ route('admin.site-identities.update', $siteIdentity) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Lokasi --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">
                        Nama Lokasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $siteIdentity->name) }}" class="form-input" placeholder="Contoh: Gudang Utama Bandung" required>
                    @error('name')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- City ID (Raja Ongkir) --}}
                <div>
                    <label class="block text-sm font-medium mb-1">
                        City ID (Raja Ongkir) <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="city_id" value="{{ old('city_id', $siteIdentity->city_id) }}" class="form-input" placeholder="Contoh: 23" required>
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
                    <input type="text" name="city_name" value="{{ old('city_name', $siteIdentity->city_name) }}" class="form-input" placeholder="Contoh: Bandung" required>
                    @error('city_name')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Provinsi --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Provinsi</label>
                    <input type="text" name="province_name" value="{{ old('province_name', $siteIdentity->province_name) }}" class="form-input" placeholder="Contoh: Jawa Barat">
                    @error('province_name')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $siteIdentity->phone) }}" class="form-input" placeholder="Contoh: 022-1234567">
                    @error('phone')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Contact Person --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $siteIdentity->contact_person) }}" class="form-input" placeholder="Nama kontak">
                    @error('contact_person')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3" class="form-input" placeholder="Contoh: Nanjung Industrial Park, Jl. Terusan Nanjung Kav.9, Sukabirus, Kec. Margaasih, Kabupaten Bandung">{{ old('address', $siteIdentity->address) }}</textarea>
                    @error('address')
                    <span class="text-danger text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Options --}}
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default', $siteIdentity->is_default) ? 'checked' : '' }} class="form-checkbox" {{ $siteIdentity->is_default ? 'disabled' : '' }}>
                        <span class="text-sm font-medium">Jadikan sebagai lokasi DEFAULT</span>
                    </label>
                    @if($siteIdentity->is_default)
                    <p class="text-xs text-gray-400 mt-1">Lokasi ini sudah menjadi default</p>
                    @else
                    <p class="text-xs text-gray-400 mt-1">Lokasi default akan digunakan untuk perhitungan ongkir</p>
                    @endif
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $siteIdentity->is_active) ? 'checked' : '' }} class="form-checkbox">
                        <span class="text-sm font-medium">Lokasi Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t">
                <button type="submit" class="btn btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Update
                </button>
                <a href="{{ route('admin.site-identities.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
