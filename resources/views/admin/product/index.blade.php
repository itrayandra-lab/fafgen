@extends('admin.layouts.app')
@section('title', 'Produk')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
                        <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><span>{{ __('messages.products') }}</span></li>
    </ul>

    <div class="panel">
        <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
            <h5 class="font-semibold text-lg dark:text-white-light">{{ __('messages.admin_all_products') }}</h5>
            <a href="{{ route('admin.products.weights') }}" class="btn btn-outline-primary gap-2">Isi Berat Produk</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                {{ __('messages.admin_add') }} {{ __('messages.th_product') }}
            </a>
        </div>

        {{-- Bulk Action Bar --}}
        <div class="flex items-center gap-3 mb-5 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
            <form id="bulkActivateForm" action="{{ route('admin.products.bulk-activate') }}" method="POST" class="flex items-center gap-2 flex-wrap">
                @csrf
                <input type="checkbox" id="selectAll" class="form-checkbox" style="accent-color:#007bff">
                <label for="selectAll" class="text-sm font-medium cursor-pointer select-none">Pilih semua (kecuali draf)</label>
                <span class="text-gray-400">|</span>
                <span id="selectedCount" class="text-sm text-blue-600 font-semibold">0 dipilih</span>
                <button type="submit" id="bulkActivateBtn" class="btn btn-sm btn-success" disabled>
                    Aktifkan Terpilih
                </button>
            </form>
            <span class="text-gray-300">|</span>
            <form action="{{ route('admin.products.activate-all') }}" method="POST" onsubmit="return confirm('Aktifkan SEMUA produk (kecuali draft/testing)?')">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary">
                    Aktifkan Semua
                </button>
            </form>
            <span class="text-xs text-gray-400 ml-auto">
                Produk draf tidak ikut diaktifkan.
            </span>
        </div>

        {{-- Filters --}}
        <form method="GET" class="flex flex-wrap gap-3 mb-5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('messages.admin_search') }} {{ __('messages.th_product') }}..." class="form-input w-auto flex-1 min-w-[200px]">
            <select name="kategori" class="form-select w-auto">
                <option value="">{{ __('messages.admin_all') }} {{ __('messages.admin_category') ?? 'Kategori' }}</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select w-auto">
                <option value="">{{ __('messages.admin_all') }} {{ __('messages.th_status') ?? 'Status' }}</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('messages.admin_active') }}</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>{{ __('messages.admin_inactive') }}</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
            </select>
            <select name="need" class="form-select w-auto">
                <option value="">Semua Kebutuhan</option>
                @foreach($needs as $need)
                <option value="{{ $need->slug }}" {{ request('need') === $need->slug ? 'selected' : '' }}>{{ $need->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-primary">{{ __('messages.admin_filter') }}</button>
            @if(request()->hasAny(['q','kategori','status','need']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-danger">Hapus filter</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th style="width:30px"></th>
                            <th>{{ __('messages.th_product') }}</th>
                        <th>{{ __('messages.admin_category') ?? 'Kategori' }}</th>
                        <th>{{ __('messages.admin_weight') ?? 'Berat' }}</th>
                        <th>{{ __('messages.th_price') }}</th>
                        <th>{{ __('messages.admin_stock') }}</th>
                        <th>{{ __('messages.th_status') }}</th>
                        <th>{{ __('messages.admin_featured') ?? 'Featured' }}</th>
                        <th class="text-center">{{ __('messages.th_action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="{{ $product->trashed() ? 'opacity-50' : '' }}">
                        <td>
                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                class="product-checkbox form-checkbox"
                                data-status="{{ $product->status }}"
                                data-name="{{ $product->name }}"
                                {{ $product->status === 'draft' ? 'disabled title="Draft (testing) — tidak dipilih"' : '' }}>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" class="w-10 h-10 object-cover rounded" alt="">
                                <div>
                                    <div class="font-semibold text-sm">{{ $product->name }}</div>
                                    @if($product->lynk_id_link)
                                    <div class="text-xs text-primary">Shopee link ✓</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name ?? '—' }}</td>
                        <td>
                            @if($product->has_weight)
                            <span class="text-success font-medium">{{ $product->weight }} g</span>
                            @else
                            <span class="text-danger font-semibold cursor-help" title="{{ __('messages.admin_weight_required') }}">
                                ⚠️ BELUM ISI
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($product->discount_price)
                            <div class="text-xs line-through text-gray-400">{{ $product->price_formatted }}</div>
                            <div class="font-semibold text-success">{{ $product->discount_price_formatted }}</div>
                            @else
                            {{ $product->price_formatted }}
                            @endif
                        </td>
                        <td>
                            <span class="{{ $product->stock <= 5 ? 'text-danger font-semibold' : '' }}">{{ $product->stock }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $product->status === 'active' ? 'badge-outline-success' : ($product->status === 'draft' ? 'badge-outline-warning' : 'badge-outline-danger') }}">
                                {{ statusLabel($product->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($product->is_featured)
                            <span class="badge badge-outline-primary">⭐ {{ __('messages.admin_yes') }}</span>
                            @else
                            <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($product->trashed())
                            <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">{{ __('messages.admin_restore') ?? 'Pulihkan' }}</button>
                            </form>
                            @else
                            <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.admin_edit') }}</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm({{ __('messages.admin_confirm_delete') }})">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.admin_delete') }}</button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-gray-400 py-8">{{ __('messages.no_products_found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $products->links('vendor.pagination.tailwind') }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.product-checkbox:not(:disabled)');
    const selectedCount = document.getElementById('selectedCount');
    const bulkBtn = document.getElementById('bulkActivateBtn');

    function updateCount() {
        const checked = document.querySelectorAll('.product-checkbox:not(:disabled):checked').length;
        selectedCount.textContent = checked + ' dipilih';
        bulkBtn.disabled = checked === 0;
    }

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => {
            if (!cb.disabled) cb.checked = selectAll.checked;
        });
        updateCount();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            if (!this.checked) selectAll.checked = false;
            const allNonDisabled = document.querySelectorAll('.product-checkbox:not(:disabled)');
            const allChecked = [...allNonDisabled].every(c => c.checked);
            selectAll.checked = allChecked;
            updateCount();
        });
    });

    updateCount();
});
</script>
@endpush
