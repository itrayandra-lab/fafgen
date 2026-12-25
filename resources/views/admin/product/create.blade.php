@extends('admin.layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><a href="{{ route('admin.products.index') }}" class="text-primary hover:underline">{{ __('messages.products') }}</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Tambah</span></li>
    </ul>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="panel">
                    <h5 class="font-semibold text-lg dark:text-white-light mb-5">Informasi Produk</h5>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nama Produk *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input @error('name') border-danger @enderror" required>
                        @error('name')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Deskripsi</label>
                        <textarea name="description" rows="5" class="form-textarea">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Link Shopee / Lynk.id</label>
                        <input type="url" name="lynk_id_link" value="{{ old('lynk_id_link') }}" class="form-input @error('lynk_id_link') border-danger @enderror" placeholder="https://shopee.co.id/...">
                        <div class="text-xs text-gray-400 mt-1">Tombol "Beli" di toko akan mengarah ke link ini.</div>
                        @error('lynk_id_link')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="panel">
                    <h5 class="font-semibold text-lg dark:text-white-light mb-5">{{ __('messages.admin_price_and_stock') }}</h5>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Harga Normal (Rp) *</label>
                            <input type="number" name="price" value="{{ old('price') }}" class="form-input @error('price') border-danger @enderror" min="0" required>
                            @error('price')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Harga Diskon (Rp)</label>
                            <input type="number" name="discount_price" value="{{ old('discount_price') }}" class="form-input" min="0">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Harga Pabrik (Rp)</label>
                            <input type="number" name="cost_price" value="{{ old('cost_price') }}" class="form-input" min="0">
                            <div class="text-gray-500 text-xs mt-1">Dasar bonus margin. Kosong = bonus produk ini 0.</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Stok *</label>
                            <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-input" min="0" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Berat (gram)
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="weight" value="{{ old('weight') }}" class="form-input {{ $errors->has('weight') ? 'border-danger' : '' }}" min="1" placeholder="Contoh: 250" required>
                            @if($errors->has('weight'))
                            <span class="text-danger text-sm">{{ $errors->first('weight') }}</span>
                            @else
                            <span class="text-xs text-gray-400">{{ __('messages.admin_weight_hint') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="panel">
                    <h5 class="font-semibold text-lg dark:text-white-light mb-5">Pengaturan</h5>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Kategori</label>
                        <select name="brand" class="form-select mb-3" aria-label="Brand">
                            <option value="">Tanpa brand</option>
                            @foreach(config('brands') as $key => $b)<option value="{{ $key }}" @selected(old('brand') === $key)>Brand: {{ $b['name'] }}</option>@endforeach
                        </select>
                        <select name="category_id" class="form-select">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draf (belum tampil di toko)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center cursor-pointer gap-2">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="form-checkbox">
                            <span class="text-sm font-medium">Tampilkan di Beranda</span>
                        </label>
                    </div>

                    @if($needs->count() > 0)
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Kebutuhan</label>
                        @foreach($needs as $need)
                        <label class="flex items-center cursor-pointer gap-2 mb-1">
                            <input type="checkbox" name="needs[]" value="{{ $need->slug }}" class="form-checkbox">
                            <span class="text-sm">{{ $need->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    @endif
                </div>

                <div class="panel">
                    <h5 class="font-semibold text-lg dark:text-white-light mb-5">Gambar Produk</h5>
                    <input type="file" name="image" accept="image/*" class="form-input" id="imageInput" onchange="previewImage(this)">
                    <img id="imagePreview" src="" alt="" class="mt-3 rounded hidden w-full object-cover max-h-48">
                    <div class="text-xs text-gray-400 mt-2">Maks. 2MB. Format: JPG, PNG, WebP</div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary flex-1">{{ __('messages.admin_save_product') }}</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-danger flex-1">{{ __('messages.cancel') }}</a>
                </div>
            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('imagePreview');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
