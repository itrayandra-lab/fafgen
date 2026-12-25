@extends('admin.layouts.app')
@section('title', 'Metode Pengiriman')
@section('content')

{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h5 class="font-semibold text-lg dark:text-white-light">Metode Pengiriman</h5>
        <p class="text-sm text-gray-500 mt-1">Nyalakan atau matikan kurir yang muncul saat pembeli checkout.</p>
    </div>
    <div class="flex items-center gap-3">
        <button type="button" onclick="syncKomerce()" id="syncBtn" class="btn btn-sm" style="background:#f59e0b;color:#fff;border:none;">
            🔄 Sync dari Komerce
        </button>
        <button type="button" onclick="toggleAddForm()" class="btn btn-primary btn-sm">
            + Tambah Manual
        </button>
    </div>
</div>

{{-- Sync Status --}}
<div id="syncStatus" class="hidden mb-4 p-4 rounded-lg border text-sm"></div>

{{-- Success Message --}}
@if(session('success'))
<div class="flex items-center p-3.5 rounded text-success bg-success-light dark:bg-success-dark-light mb-4">
    <span>✓</span>
    <span class="ltr:ml-2 rtl:mr-2"><strong>Berhasil!</strong> {{ session('success') }}</span>
</div>
@endif

{{-- Summary Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="panel text-center">
        <div class="text-2xl font-bold text-success">{{ $methods->where('is_active', true)->count() }}</div>
        <div class="text-xs text-gray-500 mt-1">Aktif</div>
    </div>
    <div class="panel text-center">
        <div class="text-2xl font-bold text-gray-400">{{ $methods->where('is_active', false)->count() }}</div>
        <div class="text-xs text-gray-500 mt-1">Nonaktif</div>
    </div>
    <div class="panel text-center">
        <div class="text-2xl font-bold text-gray-700 dark:text-gray-300">{{ $methods->count() }}</div>
        <div class="text-xs text-gray-500 mt-1">Total</div>
    </div>
</div>

{{-- ======= TABLE ======= --}}
<div class="panel">
    <div class="table-responsive">
        <table class="table-hover">
            <thead>
                <tr>
                    <th class="!w-12">Status</th>
                    <th>Nama Metode</th>
                    <th>Kurir</th>
                    <th>Service</th>
                    <th>Deskripsi</th>
                    <th class="!w-20">Sort</th>
                    <th class="!w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($methods as $method)
                <tr class="{{ !$method->is_active ? 'opacity-50' : '' }}">
                    {{-- Status Toggle --}}
                    <td>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only"
                                id="toggle-{{ $method->id }}"
                                {{ $method->is_active ? 'checked' : '' }}
                                onchange="toggleStatus({{ $method->id }}, this.checked)">
                            <div class="relative w-11 h-6 rounded-full transition-colors"
                                 :class="{{ $method->is_active }} ? 'bg-success' : 'bg-gray-200 dark:bg-gray-700'"
                                 onclick="document.getElementById('toggle-{{ $method->id }}').click()">
                                <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform dark:bg-white-dark"
                                     :class="{{ $method->is_active }} ? '!translate-x-5' : ''"></div>
                            </div>
                        </label>
                    </td>

                    {{-- Name --}}
                    <td>
                        <span class="font-semibold text-sm">{{ $method->name }}</span>
                        <div class="text-xs text-gray-400">{{ $method->code }}</div>
                    </td>

                    {{-- Courier --}}
                    <td>
                        <span class="badge bg-primary/10 text-primary text-xs uppercase">{{ $method->courier }}</span>
                    </td>

                    {{-- Service --}}
                    <td>
                        <span class="text-sm">{{ $method->service ?: '—' }}</span>
                    </td>

                    {{-- Description --}}
                    <td>
                        <span class="text-xs text-gray-500">{{ $method->description ?: '—' }}</span>
                    </td>

                    {{-- Sort Order --}}
                    <td>
                        <input type="number"
                               class="form-input form-input-sm !w-16 text-center"
                               value="{{ $method->sort_order }}"
                               min="0"
                               onchange="updateSort({{ $method->id }}, this.value)">
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    onclick="openEdit({{ $method->id }}, '{{ $method->code }}', '{{ $method->name }}', '{{ $method->courier }}', '{{ $method->service }}', '{{ addslashes($method->description ?? '') }}', {{ $method->is_active ? 'true' : 'false' }}, {{ $method->sort_order }})"
                                    class="btn btn-sm btn-outline-primary">✏️</button>
                            <form action="{{ route('admin.shipping-methods.destroy', $method) }}" method="POST" onsubmit="return confirm('Hapus metode ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-400 py-8">
                        Belum ada metode pengiriman. Klik "+ Tambah Metode" untuk menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ======= ADD FORM MODAL ======= --}}
<div id="add-form" x-data="{ open: false }" x-show="open" x-cloak
     class="fixed inset-0 bg-black/40 z-[9999] flex items-center justify-center p-4"
     @click.self="open = false" @keydown.escape.window="open = false">
    <div class="bg-white dark:bg-[#1e2533] rounded-xl shadow-2xl w-full max-w-md p-6"
         @click.stop>
        <h3 class="font-bold text-lg mb-4">➕ Tambah Metode Pengiriman</h3>
        <form action="{{ route('admin.shipping-methods.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Metode <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="JNE Reguler" required>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Kode <span class="text-red-500">*</span></label>
                        <input type="text" name="code" class="form-input" placeholder="jne_reg" required>
                        <p class="text-xs text-gray-400 mt-1">Kode unik, tanpa spasi</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Sort Order</label>
                        <input type="number" name="sort_order" class="form-input" value="0" min="0">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Kurir <span class="text-red-500">*</span></label>
                        <select name="courier" class="form-select" required>
                            <option value="">Pilih Kurir</option>
                            <option value="jne">JNE</option>
                            <option value="jnt">J&T Express</option>
                            <option value="sicepat">SiCepat</option>
                            <option value="pos">POS Indonesia</option>
                            <option value="tiki">TIKI</option>
                            <option value="ninja">Ninja Express</option>
                            <option value="grab">Grab Express</option>
                            <option value="gojek">Gojek</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Service</label>
                        <input type="text" name="service" class="form-input" placeholder="reg / OKE / YES">
                        <p class="text-xs text-gray-400 mt-1">Kode service RajaOngkir</p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi</label>
                    <input type="text" name="description" class="form-input" placeholder="3-5 hari kerja">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="add_is_active" value="1" checked class="w-4 h-4 accent-success">
                    <label for="add_is_active" class="text-sm cursor-pointer">Aktif (tampilkan di storefront)</label>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" @click="open = false" class="btn btn-outline-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ======= EDIT FORM MODAL ======= --}}
<div id="edit-form" x-data="{ open: false }" x-show="open" x-cloak
     class="fixed inset-0 bg-black/40 z-[9999] flex items-center justify-center p-4"
     @click.self="open = false" @keydown.escape.window="open = false">
    <div class="bg-white dark:bg-[#1e2533] rounded-xl shadow-2xl w-full max-w-md p-6"
         @click.stop>
        <h3 class="font-bold text-lg mb-4">✏️ Edit Metode Pengiriman</h3>
        <form id="edit-form-inner" method="POST">
            @csrf @method('PUT')
            <input type="hidden" id="edit-id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Metode <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-input" required>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Kode</label>
                        <input type="text" id="edit-code-display" class="form-input bg-gray-100 dark:bg-gray-700" disabled>
                        <input type="hidden" name="code" id="edit-code">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Sort Order</label>
                        <input type="number" name="sort_order" id="edit-sort" class="form-input" min="0">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Kurir <span class="text-red-500">*</span></label>
                        <select name="courier" id="edit-courier" class="form-select" required>
                            <option value="jne">JNE</option>
                            <option value="jnt">J&T Express</option>
                            <option value="sicepat">SiCepat</option>
                            <option value="pos">POS Indonesia</option>
                            <option value="tiki">TIKI</option>
                            <option value="ninja">Ninja Express</option>
                            <option value="grab">Grab Express</option>
                            <option value="gojek">Gojek</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Service</label>
                        <input type="text" name="service" id="edit-service" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi</label>
                    <input type="text" name="description" id="edit-description" class="form-input">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="edit-is-active" value="1" class="w-4 h-4 accent-success">
                    <label for="edit-is-active" class="text-sm cursor-pointer">Aktif (tampilkan di storefront)</label>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" @click="open = false" class="btn btn-outline-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleAddForm() {
    document.getElementById('add-form').__x.$data.open = true;
}

function openEdit(id, code, name, courier, service, description, isActive, sortOrder) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-code').value = code;
    document.getElementById('edit-code-display').value = code;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-courier').value = courier;
    document.getElementById('edit-service').value = service || '';
    document.getElementById('edit-description').value = description || '';
    document.getElementById('edit-is-active').checked = isActive;
    document.getElementById('edit-sort').value = sortOrder;
    document.getElementById('edit-form-inner').action = '/admin/shipping-methods/' + id;
    document.getElementById('edit-form').__x.$data.open = true;
}

function toggleStatus(id, isActive) {
    fetch('/admin/shipping-methods/' + id + '/toggle', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    }).then(r => r.json()).then(res => {
        if (res.success) {
            // Toggle visual state
            let toggle = document.getElementById('toggle-' + id);
            let container = toggle.previousElementSibling;
            let dot = container.querySelector('div');
            if (res.is_active) {
                container.className = 'relative w-11 h-6 rounded-full transition-colors bg-success';
                dot.className = 'absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform dark:bg-white-dark !translate-x-5';
                toggle.checked = true;
            } else {
                container.className = 'relative w-11 h-6 rounded-full transition-colors bg-gray-200 dark:bg-gray-700';
                dot.className = 'absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform dark:bg-white-dark';
                toggle.checked = false;
            }
            showToast(res.is_active ? 'Metode pengiriman diaktifkan!' : 'Metode pengiriman dinonaktifkan!', 'success');
        }
    });
}

function updateSort(id, value) {
    fetch('/admin/shipping-methods/' + id, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            _method: 'PUT',
            sort_order: value,
            name: '', courier: '', is_active: true
        })
    }).then(() => showToast('Urutan disimpan.', 'success'));
}

function showToast(msg, type) {
    const el = document.createElement('div');
    el.className = 'flex items-center p-3.5 rounded text-white ' + (type === 'success' ? 'bg-success' : 'bg-danger') + ' mb-4 fixed top-4 right-4 z-[99999] shadow-lg';
    el.innerHTML = '<span class="ltr:mr-2 rtl:ml-2 font-semibold">' + (type === 'success' ? '✓' : '✗') + '</span><span>' + msg + '</span>';
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 4000);
}

function syncKomerce() {
    const btn = document.getElementById('syncBtn');
    const status = document.getElementById('syncStatus');
    btn.disabled = true;
    btn.innerHTML = '⏳ Menyinkronkan...';
    status.className = 'mb-4 p-4 rounded-lg border text-sm bg-blue-50 border-blue-200 text-blue-700';
    status.textContent = 'Sedang menyinkronkan data kurir dari Komerce...';

    fetch('{{ route('admin.shipping-methods.sync') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    }).then(r => r.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = '🔄 Sync dari Komerce';
        if (res.success) {
            status.className = 'mb-4 p-4 rounded-lg border text-sm bg-green-50 border-green-200 text-green-700';
            status.innerHTML = '✅ <strong>Sinkronisasi berhasil!</strong><br>' + res.message + '<br><a href="" class="underline">Klik di sini untuk refresh halaman</a>';
            showToast(res.message, 'success');
        } else {
            status.className = 'mb-4 p-4 rounded-lg border text-sm bg-red-50 border-red-200 text-red-700';
            status.textContent = '❌ Gagal: ' + res.message;
            showToast(res.message, 'error');
        }
    })
    .catch(e => {
        btn.disabled = false;
        btn.innerHTML = '🔄 Sync dari Komerce';
        status.className = 'mb-4 p-4 rounded-lg border text-sm bg-red-50 border-red-200 text-red-700';
        status.textContent = '❌ Error koneksi. Pastikan server aktif.';
        showToast('Error koneksi.', 'error');
    });
}
</script>

@endsection
