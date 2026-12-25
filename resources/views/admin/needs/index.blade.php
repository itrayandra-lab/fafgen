@extends('admin.layouts.app')
@section('title', 'Kebutuhan')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Kebutuhan</span></li>
    </ul>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Add Form --}}
        <div class="panel">
            <h5 class="font-semibold text-lg dark:text-white-light mb-5">Tambah Kebutuhan</h5>
            <form action="{{ route('admin.needs.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nama Kebutuhan *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Contoh: Wanita, Bayi, Ibu Hamil" required>
                    @error('name')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Merek / Kategori yang Termasuk</label>
                    <input type="text" name="brands" value="{{ old('brands') }}" class="form-input" placeholder="Contoh: adhwa, momalaya, babylatory (pisah koma)">
                    <div style="font-size:11px;color:#888;margin-top:4px;">Tulis kode merek atau kategori (lihat kolom kode di halaman Kategori dan Brand). Pisahkan dengan koma.</div>
                    @error('brands')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-full">Tambah Kebutuhan</button>
            </form>
        </div>

        {{-- List --}}
        <div class="panel lg:col-span-2">
            <h5 class="font-semibold text-lg dark:text-white-light mb-5">Daftar Kebutuhan</h5>
            <div class="table-responsive">
                <table class="table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Slug</th>
                            <th>Brand / Kategori</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($needs as $need)
                        <tr id="need-row-{{ $need->id }}">
                            <td class="font-semibold">{{ $need->name }}</td>
                            <td class="text-gray-400 text-xs">{{ $need->slug }}</td>
                            <td class="text-xs">
                            @if(is_array($need->brands) && count($need->brands) > 0)
                                @foreach($need->brands as $brand)
                                    <span class="badge badge-outline-primary" style="margin-bottom:2px;">{{ $brand }}</span>
                                @endforeach
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                            </td>
                            <td>
                                <span class="badge {{ $need->is_active ? 'badge-outline-success' : 'badge-outline-danger' }}">
                                    {{ $need->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('edit-form-{{ $need->id }}').style.display='table-row'">Edit</button>
                                    <form action="{{ route('admin.needs.destroy', $need) }}" method="POST" onsubmit="return confirm('Hapus kebutuhan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        {{-- Inline Edit Row --}}
                        <tr id="edit-form-{{ $need->id }}" style="display:none;background:#f8fafc;">
                            <td colspan="5">
                                <form action="{{ route('admin.needs.update', $need) }}" method="POST" class="flex items-center gap-3 py-2 flex-wrap">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $need->name }}" class="form-input form-input-sm" style="flex:1;min-width:150px;" required>
                                    <input type="text" name="brands" value="{{ is_array($need->brands) ? implode(', ', $need->brands) : ($need->brands ?? '') }}" class="form-input form-input-sm" style="flex:1;min-width:200px;" placeholder="brand1, brand2">
                                    <select name="is_active" class="form-select form-select-sm">
                                        <option value="1" {{ $need->is_active ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ !$need->is_active ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                    <button type="button" class="btn btn-sm btn-outline-dark" onclick="document.getElementById('edit-form-{{ $need->id }}').style.display='none'">Batal</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-gray-400 py-8">Belum ada kebutuhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $needs->links("vendor.pagination.tailwind") }}</div>
        </div>

    </div>
</div>
@endsection
