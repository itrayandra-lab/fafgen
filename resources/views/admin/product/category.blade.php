@extends('admin.layouts.app')
@section('title', 'Kategori')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Kategori</span></li>
    </ul>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Add Form --}}
        <div class="panel">
            <h5 class="font-semibold text-lg dark:text-white-light mb-5">Tambah Kategori</h5>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nama Kategori *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                    @error('name')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Gambar (200×150px)</label>
                    <input type="file" name="image" accept="image/*" class="form-input">
                    <div style="font-size:11px;color:#888;margin-top:4px;">Maks 2MB. Format: JPG, PNG, WebP</div>
                </div>
                <button type="submit" class="btn btn-primary w-full">Tambah Kategori</button>
            </form>
        </div>

        {{-- List --}}
        <div class="panel lg:col-span-2">
            <h5 class="font-semibold text-lg dark:text-white-light mb-5">Daftar Kategori</h5>
            <div class="table-responsive">
                <table class="table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Slug</th>
                            <th>Produk</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr id="cat-row-{{ $cat->id }}">
                            <td class="font-semibold">
                                {{-- Display mode --}}
                                <span id="cat-name-{{ $cat->id }}">{{ $cat->name }}</span>
                            </td>
                            <td class="text-gray-400 text-xs">{{ $cat->slug }}</td>
                            <td>{{ $cat->products_count }}</td>
                            <td>
                                <span class="badge {{ $cat->status === 'active' ? 'badge-outline-success' : 'badge-outline-danger' }}">
                                    {{ statusLabel($cat->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('edit-form-{{ $cat->id }}').style.display='table-row'">Edit</button>
                                    <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        {{-- Inline Edit Row --}}
                        <tr id="edit-form-{{ $cat->id }}" style="display:none;background:#f8fafc;">
                            <td colspan="5">
                                <form action="{{ route('admin.categories.update', $cat) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3 py-2 flex-wrap">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-input form-input-sm" style="flex:1;min-width:150px;" required>
                                    <select name="status" class="form-select form-select-sm" style="width:120px;">
                                        <option value="active" {{ $cat->status === 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ $cat->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        @if($cat->image)
                                        <img src="{{ $cat->image_url }}" style="width:30px;height:30px;object-fit:cover;border-radius:4px;">
                                        @endif
                                        <input type="file" name="image" accept="image/*" class="form-input form-input-sm" style="width:180px;">
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                    <button type="button" class="btn btn-sm btn-outline-dark" onclick="document.getElementById('edit-form-{{ $cat->id }}').style.display='none'">{{ __('messages.cancel') }}</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-gray-400 py-8">{{ __('messages.no_categories') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $categories->links("vendor.pagination.tailwind") }}</div>
        </div>

    </div>
</div>
@endsection
