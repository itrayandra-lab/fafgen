@extends('admin.layouts.app')
@section('title', 'Brand')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Brand</span></li>
    </ul>

    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Kelola Logo Brand</h5>
            <button type="button" class="btn btn-primary gap-2" onclick="toggleForm('add-brand-form')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Tambah Brand
            </button>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="mb-4 p-3 rounded bg-success-light text-success dark:bg-success-dark-light">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
        @endif

        {{-- Add Brand Form --}}
        <div id="add-brand-form" style="display:none;margin-bottom:20px;padding:20px;background:#f8fafc;border-radius:8px;border:1px dashed #d0d5dd;">
            <form id="ajax-add-brand-form" onsubmit="return handleAddBrand(event)">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Brand *</label>
                        <input type="text" name="name" id="add_brand_name" class="form-input" placeholder="Nama brand" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Logo (maks 2MB)</label>
                        <input type="file" name="image" id="add_brand_image" accept="image/*" class="form-input" onchange="previewAddImage(this)">
                        <div id="add_image_preview" style="margin-top:8px;display:none;">
                            <img id="add_preview_img" src="" style="max-width:120px;max-height:60px;object-fit:contain;border:1px solid #e0e6ed;border-radius:6px;">
                            <button type="button" onclick="clearAddImage()" style="font-size:11px;color:#ef4444;background:none;border:none;cursor:pointer;padding:2px 6px;">× Hapus</button>
                        </div>
                        <div id="add_upload_progress" style="display:none;margin-top:6px;">
                            <div style="height:4px;background:#e5e7eb;border-radius:2px;overflow:hidden;">
                                <div id="add_progress_bar" style="height:100%;background:#a57c36;width:0%;transition:width .3s;"></div>
                            </div>
                            <small style="font-size:11px;color:#888;">Mengupload...</small>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-success w-full" id="add_brand_submit">Simpan Brand</button>
                    </div>
                </div>
                <div id="add-brand-error" style="display:none;margin-top:10px;padding:10px 14px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#dc2626;font-size:13px;"></div>
            </form>
        </div>

        {{-- Brand Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="brand-grid">
            @forelse($brands as $brand)
            <div class="border border-[#e0e6ed] dark:border-[#1b2e4b] rounded-md overflow-hidden" id="brand-card-{{ $brand->id }}">
                {{-- Preview --}}
                <div style="height:120px;background:#f8fafc;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #e0e6ed;">
                    @if($brand->image)
                        <img src="{{ $brand->image_url }}" alt="{{ $brand->name }}" style="max-width:80%;max-height:80px;object-fit:contain;" id="brand-img-{{ $brand->id }}">
                    @else
                        <span id="brand-placeholder-{{ $brand->id }}" style="font-size:18px;font-weight:800;color:#ccc;letter-spacing:2px;text-transform:uppercase;">{{ $brand->name }}</span>
                    @endif
                </div>

                {{-- Info + Upload --}}
                <div style="padding:15px;">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h6 class="font-semibold text-sm">{{ $brand->name }}</h6>
                            <span style="font-size:11px;color:#888;" id="brand-count-{{ $brand->id }}">{{ $brand->products_count }} produk</span>
                        </div>
                        @if($brand->image)
                            <span class="badge badge-outline-success" style="font-size:10px;">Logo ✓</span>
                        @else
                            <span class="badge badge-outline-warning" style="font-size:10px;">Belum ada logo</span>
                        @endif
                    </div>

                    <form id="upload-form-{{ $brand->id }}" onsubmit="return handleImageUpload(event, {{ $brand->id }})">
                        @csrf
                        <div style="margin-bottom:8px;">
                            <label class="block text-xs font-medium mb-1 text-gray-500">Upload / Ganti Logo</label>
                            <input type="file" name="image" accept="image/*"
                                class="form-input form-input-sm w-full"
                                style="padding:6px 10px;font-size:13px;"
                                onchange="previewUpdateImage(this, {{ $brand->id }})"
                                id="update_image_{{ $brand->id }}"
                                required>
                            <div id="update_preview_{{ $brand->id }}" style="margin-top:6px;display:none;">
                                <img id="update_preview_img_{{ $brand->id }}" src="" style="max-width:100px;max-height:50px;object-fit:contain;border:1px solid #e0e6ed;border-radius:4px;">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-full" id="upload-btn-{{ $brand->id }}">
                            {{ $brand->image ? 'Update Logo' : 'Upload Logo' }}
                        </button>
                        <div id="upload-status-{{ $brand->id }}" style="display:none;margin-top:6px;font-size:12px;"></div>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8 text-gray-400">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin:0 auto 12px;display:block;opacity:0.3"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <p>Belum ada brand. Tambahkan brand pertama!</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content');
    const input = document.querySelector('input[name="_token"]');
    return input ? input.value : '';
}
function toggleForm(id) {
    const el = document.getElementById(id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

// ── Image Preview: Add Form ──
function previewAddImage(input) {
    const preview = document.getElementById('add_image_preview');
    const img = document.getElementById('add_preview_img');
    const file = input.files[0];
    if (!file) { preview.style.display = 'none'; return; }
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB!'); input.value = ''; preview.style.display = 'none'; return;
    }
    const reader = new FileReader();
    reader.onload = function(e) { img.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(file);
}

function clearAddImage() {
    document.getElementById('add_brand_image').value = '';
    document.getElementById('add_image_preview').style.display = 'none';
}

// ── Handle Add Brand (AJAX) ──
async function handleAddBrand(e) {
    e.preventDefault();
    const form = document.getElementById('ajax-add-brand-form');
    const nameInput = document.getElementById('add_brand_name');
    const imageInput = document.getElementById('add_brand_image');
    const submitBtn = document.getElementById('add_brand_submit');
    const errorDiv = document.getElementById('add-brand-error');
    const progressDiv = document.getElementById('add_upload_progress');
    const progressBar = document.getElementById('add_progress_bar');

    errorDiv.style.display = 'none';
    submitBtn.disabled = true;
    submitBtn.innerHTML = '⏳ Menyimpan...';
    progressDiv.style.display = 'block';

    const formData = new FormData();
    formData.append('name', nameInput.value.trim());
    if (imageInput.files[0]) {
        formData.append('image', imageInput.files[0]);
    }

    try {
            const response = await fetch('/admin/api/brands', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();
        progressDiv.style.display = 'none';

        if (data.success) {
            // Reset form
            form.reset();
            clearAddImage();
            toggleForm('add-brand-form');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Simpan Brand';

            // Add new brand card to grid
            const grid = document.getElementById('brand-grid');
            const emptyMsg = grid.querySelector('.col-span-full');
            if (emptyMsg) emptyMsg.remove();

            const card = createBrandCard(data.brand);
            grid.insertAdjacentHTML('afterbegin', card);

            // Show success
            showToast('Brand berhasil ditambahkan!', 'success');
        } else {
            errorDiv.innerHTML = '<strong>Gagal:</strong> ' + (data.message || 'Terjadi kesalahan.');
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Simpan Brand';
        }
    } catch (err) {
        progressDiv.style.display = 'none';
        errorDiv.innerHTML = '<strong>Error:</strong> Tidak dapat terhubung ke server. Pastikan kamu terhubung ke internet.';
        errorDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Simpan Brand';
    }

    return false;
}

// ── Image Preview: Update Form ──
function previewUpdateImage(input, brandId) {
    const preview = document.getElementById('update_preview_' + brandId);
    const img = document.getElementById('update_preview_img_' + brandId);
    const file = input.files[0];
    if (!file) { preview.style.display = 'none'; return; }
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB!'); input.value = ''; preview.style.display = 'none'; return;
    }
    const reader = new FileReader();
    reader.onload = function(e) { img.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(file);
}

// ── Handle Image Upload (AJAX) ──
async function handleImageUpload(e, brandId) {
    e.preventDefault();
    const form = document.getElementById('upload-form-' + brandId);
    const imageInput = document.getElementById('update_image_' + brandId);
    const submitBtn = document.getElementById('upload-btn-' + brandId);
    const statusDiv = document.getElementById('upload-status-' + brandId);

    if (!imageInput.files[0]) {
        alert('Pilih gambar terlebih dahulu!'); return false;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '⏳ Upload...';
    statusDiv.style.display = 'none';
    statusDiv.style.color = '#888';
    statusDiv.innerHTML = 'Mengupload...';
    statusDiv.style.display = 'block';

    const formData = new FormData();
    formData.append('image', imageInput.files[0]);

    try {
        const response = await fetch('/admin/api/brands/' + brandId + '/image', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();

        if (data.success) {
            // Update image preview
            const brandImg = document.getElementById('brand-img-' + brandId);
            const placeholder = document.getElementById('brand-placeholder-' + brandId);
            if (placeholder) placeholder.style.display = 'none';
            if (brandImg) {
                brandImg.src = data.brand.image_url + '?t=' + Date.now();
            } else {
                const previewDiv = document.querySelector('#brand-card-' + brandId + ' > div:first-child');
                if (previewDiv) {
                    previewDiv.innerHTML = '<img id="brand-img-' + brandId + '" src="' + data.brand.image_url + '?t=' + Date.now() + '" style="max-width:80%;max-height:80px;object-fit:contain;">';
                }
            }

            // Hide preview
            document.getElementById('update_preview_' + brandId).style.display = 'none';
            imageInput.value = '';

            // Update status
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Update Logo';
            statusDiv.style.color = '#a57c36';
            statusDiv.innerHTML = '✓ Logo berhasil diupload!';
            setTimeout(() => { statusDiv.style.display = 'none'; }, 3000);

            showToast('Logo berhasil diupload!', 'success');
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Update Logo';
            statusDiv.style.color = '#ef4444';
            statusDiv.innerHTML = '✗ Gagal: ' + (data.message || 'Unknown error');
            statusDiv.style.display = 'block';
        }
    } catch (err) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Update Logo';
        statusDiv.style.color = '#ef4444';
        statusDiv.innerHTML = '✗ Tidak dapat terhubung ke server.';
        statusDiv.style.display = 'block';
    }

    return false;
}

// ── Create Brand Card HTML ──
function createBrandCard(brand) {
    const csrfInput = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
    const placeholderText = brand.name.substring(0, 10).toUpperCase();
    return '<div class="border border-[#e0e6ed] dark:border-[#1b2e4b] rounded-md overflow-hidden" id="brand-card-' + brand.id + '">' +
        '<div style="height:120px;background:#f8fafc;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #e0e6ed;">' +
            (brand.image
                ? '<img id="brand-img-' + brand.id + '" src="' + brand.image_url + '" style="max-width:80%;max-height:80px;object-fit:contain;">'
                : '<span id="brand-placeholder-' + brand.id + '" style="font-size:18px;font-weight:800;color:#ccc;letter-spacing:2px;text-transform:uppercase;">' + placeholderText + '</span>'
            ) +
        '</div>' +
        '<div style="padding:15px;">' +
            '<div class="flex items-center justify-between mb-3">' +
                '<div><h6 class="font-semibold text-sm">' + brand.name + '</h6><span style="font-size:11px;color:#888;" id="brand-count-' + brand.id + '">' + brand.products_count + ' produk</span></div>' +
                (brand.image
                    ? '<span class="badge badge-outline-success" style="font-size:10px;">Logo ✓</span>'
                    : '<span class="badge badge-outline-warning" style="font-size:10px;">Belum ada logo</span>'
                ) +
            '</div>' +
            '<form id="upload-form-' + brand.id + '" onsubmit="return handleImageUpload(event, ' + brand.id + ')">' +
                csrfInput +
                '<div style="margin-bottom:8px;">' +
                    '<label class="block text-xs font-medium mb-1 text-gray-500">Upload / Ganti Logo</label>' +
                    '<input type="file" name="image" accept="image/*" class="form-input form-input-sm w-full" style="padding:6px 10px;font-size:13px;" onchange="previewUpdateImage(this, ' + brand.id + ')" id="update_image_' + brand.id + '">' +
                    '<div id="update_preview_' + brand.id + '" style="margin-top:6px;display:none;"><img id="update_preview_img_' + brand.id + '" src="" style="max-width:100px;max-height:50px;object-fit:contain;border:1px solid #e0e6ed;border-radius:4px;"></div>' +
                '</div>' +
                '<button type="submit" class="btn btn-sm btn-primary w-full" id="upload-btn-' + brand.id + '">' + (brand.image ? 'Update Logo' : 'Upload Logo') + '</button>' +
                '<div id="upload-status-' + brand.id + '" style="display:none;margin-top:6px;font-size:12px;"></div>' +
            '</form>' +
        '</div>' +
    '</div>';
}

// ── Toast notification ──
function showToast(message, type) {
    const colors = { success: '#a57c36', error: '#ef4444', warning: '#f59e0b' };
    const bgColors = { success: 'rgba(165,124,54,0.1)', error: 'rgba(239,68,68,0.1)', warning: 'rgba(245,158,11,0.1)' };
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:24px;right:24px;padding:12px 20px;background:' + bgColors[type] + ';color:' + colors[type] + ';border:1px solid ' + colors[type] + ';border-radius:10px;font-size:14px;font-weight:600;z-index:99999;box-shadow:0 4px 12px rgba(0,0,0,0.15);animation:slideUp .3s ease;';
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .3s'; setTimeout(() => toast.remove(), 300); }, 3000);
}

// Add CSS animation
const style = document.createElement('style');
style.textContent = '@keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}';
document.head.appendChild(style);
</script>
@endpush
