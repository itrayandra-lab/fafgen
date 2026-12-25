@extends('admin.layouts.app')
@section('title', 'Kelola Voucher')
@section('content')
<div x-data="{
    showModal: {{ isset($voucher) ? 'true' : 'false' }},
    editMode: {{ isset($voucher) ? 'true' : 'false' }},
    form: {
        code: '{{ isset($voucher) ? $voucher->code : '' }}',
        name: '{{ isset($voucher) ? $voucher->name : '' }}',
        description: '{{ isset($voucher) ? $voucher->description : '' }}',
        type: '{{ isset($voucher) ? $voucher->type : 'percentage' }}',
        scope: '{{ isset($voucher) ? $voucher->scope : 'product' }}',
        value: '{{ isset($voucher) ? $voucher->value : '' }}',
        min_purchase: '{{ isset($voucher) ? $voucher->min_purchase : '' }}',
        max_discount: '{{ isset($voucher) ? $voucher->max_discount : '' }}',
        usage_limit: '{{ isset($voucher) ? $voucher->usage_limit : '' }}',
        usage_limit_per_user: '{{ isset($voucher) ? $voucher->usage_limit_per_user : '' }}',
        is_active: {{ isset($voucher) ? ($voucher->is_active ? 'true' : 'false') : 'true' }},
        valid_from: '{{ isset($voucher) ? $voucher->valid_from?->format('Y-m-d\TH:i') : '' }}',
        valid_until: '{{ isset($voucher) ? $voucher->valid_until?->format('Y-m-d\TH:i') : '' }}',
    },
    editId: '{{ isset($voucher) ? $voucher->id : '' }}',
    resetForm() {
        this.form = { code:'', name:'', description:'', type:'percentage', scope:'product', value:'', min_purchase:'', max_discount:'', usage_limit:'', usage_limit_per_user:'', is_active:true, valid_from:'', valid_until:'' };
        this.editMode = false;
        this.editId = '';
    },
    openCreate() { this.resetForm(); this.showModal = true; },
    openEdit(v) {
        this.editMode = true;
        this.editId = v.id;
        this.form = {
            code: v.code, name: v.name, description: v.description || '',
            type: v.type, scope: v.scope || 'product', value: v.value, min_purchase: v.min_purchase || '',
            max_discount: v.max_discount || '', usage_limit: v.usage_limit || '',
            usage_limit_per_user: v.usage_limit_per_user || '',
            is_active: v.is_active ? true : false,
            valid_from: v.valid_from ? v.valid_from.substring(0,16) : '',
            valid_until: v.valid_until ? v.valid_until.substring(0,16) : '',
        };
        this.showModal = true;
    }
}">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center p-3.5 rounded text-success bg-success-light dark:bg-success-dark-light mb-4">
        <span class="ltr:pr-2 rtl:pl-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="currentColor"/></svg></span>
        <span><strong class="ltr:mr-1 rtl:ml-1">{{ __('messages.success') }}!</strong>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="flex items-center p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light mb-4">
        <span class="ltr:pr-2 rtl:pl-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" fill="currentColor"/></svg></span>
        <span><strong class="ltr:mr-1 rtl:ml-1">{{ __('messages.error') }}!</strong>{{ $errors->first() }}</span>
    </div>
    @endif

    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Daftar Voucher</h5>
            <button type="button" class="btn btn-primary" @click="openCreate()">
                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                Tambah Voucher
            </button>
        </div>

        <div class="table-responsive">
            <table class="table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Scope</th>
                        <th>Value</th>
                        <th>Usage</th>
                        <th>Status</th>
                        <th>Valid Period</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $v)
                    <tr>
                        <td><span class="font-mono font-bold text-primary">{{ $v->code }}</span></td>
                        <td>{{ $v->name }}</td>
                        <td>
                            <span class="badge {{ $v->type === 'percentage' ? 'badge-outline-info' : 'badge-outline-success' }}">
                                {{ $v->type === 'percentage' ? 'Persentase' : 'Nominal' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $v->scope === 'shipping' ? 'badge-outline-warning' : 'badge-outline-primary' }}">
                                {{ $v->scope === 'shipping' ? '🚚 Ongkir' : '📦 Produk' }}
                            </span>
                        </td>
                        <td>{{ $v->type === 'percentage' ? $v->value . '%' : 'Rp ' . number_format($v->value, 0, ',', '.') }}</td>
                        <td>{{ $v->usage_count }}/{{ $v->usage_limit ?? '∞' }}</td>
                        <td>
                            @if($v->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-xs">
                            {{ $v->valid_from?->format('d M Y') ?? '-' }} <br> s/d {{ $v->valid_until?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="text-center">
                            <div class="flex gap-2 items-center justify-center">
                                <button type="button" class="btn btn-sm btn-outline-primary" @click="openEdit({
                                    id: {{ $v->id }},
                                    code: '{{ $v->code }}',
                                    name: '{{ addslashes($v->name) }}',
                                    description: '{{ addslashes($v->description) }}',
                                    type: '{{ $v->type }}',
                                    scope: '{{ $v->scope }}',
                                    value: '{{ $v->value }}',
                                    min_purchase: '{{ $v->min_purchase }}',
                                    max_discount: '{{ $v->max_discount }}',
                                    usage_limit: '{{ $v->usage_limit }}',
                                    usage_limit_per_user: '{{ $v->usage_limit_per_user }}',
                                    is_active: {{ $v->is_active ? 'true' : 'false' }},
                                    valid_from: '{{ $v->valid_from?->format('Y-m-d\TH:i') }}',
                                    valid_until: '{{ $v->valid_until?->format('Y-m-d\TH:i') }}'
                                })">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M15.2869 3.15178L14.3601 4.07866L5.83882 12.5999L5.83881 12.5999C5.26166 13.1771 4.97308 13.4656 4.7249 13.7838C4.43213 14.1592 4.18114 14.5653 3.97634 14.995C3.80273 15.3593 3.67368 15.7465 3.41556 16.5208L2.32181 19.8021L2.05445 20.6042C1.92743 20.9852 2.0266 21.4053 2.31063 21.6894C2.59466 21.9734 3.01478 22.0726 3.39584 21.9456L4.19792 21.6782L7.47918 20.5844C8.25351 20.3263 8.6407 20.1973 9.00498 20.0237C9.43469 19.8189 9.84082 19.5679 10.2162 19.2751C10.5344 19.0269 10.8229 18.7383 11.4001 18.1612L11.4001 18.1612L19.9213 9.63993L20.8482 8.71306C22.3839 7.17735 22.3839 4.68748 20.8482 3.15178C19.3125 1.61607 16.8226 1.61607 15.2869 3.15178Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M14.36 4.07812C14.36 4.07812 14.4759 6.04774 16.2138 7.78564C17.9517 9.52354 19.9213 9.6394 19.9213 9.6394" stroke="currentColor" stroke-width="1.5"/></svg>
                                </button>
                                <form action="{{ route('admin.vouchers.destroy', $v) }}" method="POST" onsubmit="return confirm('Hapus voucher ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.8332 8.5L18.3732 15.3991C18.1962 18.054 18.1077 19.3815 17.2427 20.1907C16.3777 21 15.0473 21 12.3865 21H11.6132C8.95235 21 7.62195 21 6.75694 20.1907C5.89194 19.3815 5.80344 18.054 5.62644 15.3991L5.16644 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path opacity="0.5" d="M9.5 11L10 16M14.5 11L14 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571C8.65431 4.03708 8.69575 3.91276 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697C15.5433 4.62992 15.5522 4.65651 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6" stroke="currentColor" stroke-width="1.5"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-gray-400">{{ __('messages.no_vouchers') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $vouchers->links() }}
        </div>
    </div>

    {{-- Modal Create/Edit --}}
    <div class="fixed inset-0 bg-[black]/60 z-[999] overflow-y-auto" x-show="showModal" x-cloak x-transition>
        <div class="flex items-start justify-center min-h-screen px-4 py-8">
            <div class="panel border-0 p-0 rounded-lg overflow-hidden w-full max-w-2xl" @click.outside="showModal = false">
                <div class="flex items-center justify-between bg-[#fbfbfb] dark:bg-[#121c2c] px-5 py-3">
                    <h5 class="font-bold text-lg" x-text="editMode ? {{ __('messages.admin_edit') }} + ' Voucher' : {{ __('messages.admin_add') }} + ' Voucher'"></h5>
                    <button type="button" class="text-white-dark hover:text-dark" @click="showModal = false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
                <div class="p-5">
                    <form :action="editMode ? '{{ url('admin/vouchers') }}/' + editId : '{{ route('admin.vouchers.store') }}'" method="POST">
                        @csrf
                        <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Kode Voucher <span class="text-danger">*</span></label>
                                <input type="text" name="code" x-model="form.code" class="form-input" placeholder="DISC20" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="name" x-model="form.name" class="form-input" placeholder="Diskon 20%" required>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                                <textarea name="description" x-model="form.description" class="form-textarea" rows="2"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Tipe <span class="text-danger">*</span></label>
                                <select name="type" x-model="form.type" class="form-select" required>
                                    <option value="percentage">Persentase (%)</option>
                                    <option value="fixed">Nominal (Rp)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Berlaku Untuk <span class="text-danger">*</span></label>
                                <select name="scope" x-model="form.scope" class="form-select" required>
                                    <option value="product">📦 Produk (potong subtotal)</option>
                                    <option value="shipping">🚚 Ongkir (potong biaya kirim)</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Customer bisa pakai maksimal 1 voucher produk + 1 voucher ongkir sekaligus.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Nilai <span class="text-danger">*</span></label>
                                <input type="number" name="value" x-model="form.value" class="form-input" step="0.01" min="0" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Min. Pembelian</label>
                                <input type="number" name="min_purchase" x-model="form.min_purchase" class="form-input" step="0.01" min="0" placeholder="0">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan atau 0 = tanpa minimum belanja</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Maks. Diskon</label>
                                <input type="number" name="max_discount" x-model="form.max_discount" class="form-input" step="0.01" min="0" placeholder="Tanpa batas">
                                <p class="text-xs text-gray-500 mt-1">Hanya untuk tipe Persentase (cap nominal)</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Batas Penggunaan</label>
                                <input type="number" name="usage_limit" x-model="form.usage_limit" class="form-input" min="0" placeholder="∞ unlimited">
                                <p class="text-xs text-gray-500 mt-1">Total klaim oleh semua user</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Batas Per User</label>
                                <input type="number" name="usage_limit_per_user" x-model="form.usage_limit_per_user" class="form-input" min="0" placeholder="1">
                                <p class="text-xs text-gray-500 mt-1">Default 1 (1× per user). Kosongkan = 1× saja.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Berlaku Dari</label>
                                <input type="datetime-local" name="valid_from" x-model="form.valid_from" class="form-input">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Berlaku Sampai</label>
                                <input type="datetime-local" name="valid_until" x-model="form.valid_until" class="form-input">
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="w-12 h-6 relative">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="custom_switch absolute w-full h-full opacity-0 z-10 cursor-pointer peer" :checked="form.is_active">
                                    <span class="bg-[#ebedf2] dark:bg-dark block h-full rounded-full before:absolute before:left-1 before:bg-white dark:before:bg-white-dark before:bottom-1 before:w-4 before:h-4 before:rounded-full peer-checked:before:left-7 peer-checked:bg-primary before:transition-all before:duration-300"></span>
                                </label>
                                <span class="text-sm">Aktif</span>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-6">
                            <button type="button" style="background:#ffc0cb;color:#c2185b;border:1px solid #ffb3c1;padding:12px 32px;border-radius:12px;font-weight:600;cursor:pointer;transition:all 0.2s;" @click="showModal = false" onmouseover="this.style.background='#ffb3c1'" onmouseout="this.style.background='#ffc0cb'">{{ __('messages.cancel') }}</button>
                            <button type="submit" style="background:#765717;color:#fff;border:1px solid #765717;padding:12px 32px;border-radius:12px;font-weight:600;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#765717'">
                                <span x-show="!editMode">{{ __('messages.admin_add') }} Voucher</span>
                                <span x-show="editMode">{{ __('messages.save_changes') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
