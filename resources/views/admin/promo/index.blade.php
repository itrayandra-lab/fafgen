@extends('admin.layouts.app')
@section('title', 'Kelola Promo')
@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Promo</span></li>
    </ul>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="panel p-5">
            <div class="flex items-center gap-3">
                <div class="text-3xl">🏷️</div>
                <div>
                    <div class="text-2xl font-bold">{{ $promoProducts->count() }}</div>
                    <div class="text-xs text-gray-500">Produk Promo Aktif</div>
                </div>
            </div>
        </div>
        <div class="panel p-5">
            <div class="flex items-center gap-3">
                <div class="text-3xl">📦</div>
                <div>
                    <div class="text-2xl font-bold">{{ $availableProducts->count() }}</div>
                    <div class="text-xs text-gray-500">Produk Tanpa Promo</div>
                </div>
            </div>
        </div>
        <div class="panel p-5">
            <div class="flex items-center gap-3">
                <div class="text-3xl">🛒</div>
                <div>
                    <div class="text-2xl font-bold">{{ $promoProducts->count() + $availableProducts->count() }}</div>
                    <div class="text-xs text-gray-500">Total Produk</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Set Promo Form --}}
    <div class="panel mb-6">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">➕ Set Promo Baru</h5>
        </div>
        <form action="{{ route('admin.promo.set') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium mb-1">Pilih Produk</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">— Pilih Produk —</option>
                        @foreach($availableProducts as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->price_formatted }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tipe Diskon</label>
                    <select name="discount_type" class="form-select" required>
                        <option value="percent">Persen (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nilai Diskon</label>
                    <input type="number" name="discount_value" class="form-input" placeholder="5" min="1" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary w-full">Set Promo</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Bulk Promo --}}
    <div class="panel mb-6">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">⚡ Promo Banyak Produk Sekaligus</h5>
        </div>
        <form action="{{ route('admin.promo.bulk') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end mb-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tipe Diskon</label>
                    <select name="discount_type" class="form-select" required>
                        <option value="percent">Persen (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nilai Diskon</label>
                    <input type="number" name="discount_value" class="form-input" placeholder="10" min="1" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-warning w-full">Set Promo untuk Produk Terpilih</button>
                </div>
            </div>
            <div class="border rounded-lg p-4 max-h-[300px] overflow-y-auto">
                <p class="text-xs text-gray-500 mb-3">Centang produk yang mau dipromo:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($availableProducts as $p)
                    <label class="flex items-center gap-2 p-2 rounded hover:bg-gray-50 cursor-pointer text-sm">
                        <input type="checkbox" name="product_ids[]" value="{{ $p->id }}" class="form-checkbox">
                        <span>{{ Str::limit($p->name, 40) }}</span>
                        <span class="text-xs text-gray-400 ml-auto">{{ $p->price_formatted }}</span>
                    </label>
                    @endforeach
                </div>
                @if($availableProducts->isEmpty())
                <p class="text-center text-gray-400 py-4">Semua produk sudah punya promo.</p>
                @endif
            </div>
        </form>
    </div>

    {{-- Active Promos --}}
    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">🏷️ Produk Promo Aktif ({{ $promoProducts->count() }})</h5>
            @if($promoProducts->isNotEmpty())
            <form action="{{ route('admin.promo.clear') }}" method="POST" onsubmit="return confirm({{ __('messages.admin_confirm_delete') }})">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Semua Promo</button>
            </form>
            @endif
        </div>

        @if($promoProducts->isNotEmpty())
        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Asli</th>
                        <th>Harga Promo</th>
                        <th>Diskon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($promoProducts as $product)
                    @php $discPercent = round((1 - $product->discount_price / $product->price) * 100); @endphp
                    <tr>
                        <td class="font-semibold">{{ Str::limit($product->name, 35) }}</td>
                        <td>{{ $product->category?->name ?? '—' }}</td>
                        <td class="text-gray-400 line-through">{{ $product->price_formatted }}</td>
                        <td class="font-bold text-success">{{ $product->discount_price_formatted }}</td>
                        <td><span class="badge bg-danger">-{{ $discPercent }}%</span></td>
                        <td class="text-center">
                            <form action="{{ route('admin.promo.remove', $product) }}" method="POST" onsubmit="return confirm('Hapus promo produk ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8 text-gray-400">
            <div class="text-4xl mb-3">🏷️</div>
            <p>{{ __('messages.no_promo_products') }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
