@extends('admin.layouts.app')
@section('title', 'Berat Produk')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><a href="{{ route('admin.products.index') }}" class="text-primary hover:underline">{{ __('messages.products') }}</a></li>
        <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><span>Berat Produk</span></li>
    </ul>

    <div class="panel">
        <div class="mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Berat Produk untuk Ongkir</h5>
            <p class="text-sm text-gray-500 mt-1">
                Isi berat per kemasan dalam <strong>gram</strong>, termasuk dus dan bubble wrap. Ekspedisi menagih per kilogram (dibulatkan ke atas),
                jadi berat yang akurat membuat ongkir di checkout sesuai tagihan sebenarnya.
                Produk bertanda <span class="badge badge-outline-warning">200 g</span> masih memakai nilai bawaan, mohon diperiksa.
            </p>
        </div>

        @if($errors->any())
        <div class="mb-4 p-3 rounded border border-danger text-danger text-sm">
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.products.weights.update') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table-hover">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th style="width:200px">Berat (gram)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                {{ $product->name }}
                                @if($product->status !== 'active')
                                <span class="badge badge-outline-secondary ml-1">{{ $product->status }}</span>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="weights[{{ $product->id }}]" min="1" max="100000" required
                                           value="{{ old('weights.' . $product->id, $product->weight) }}" class="form-input">
                                    @if((int) $product->weight === 200)
                                    <span class="badge badge-outline-warning" title="Nilai bawaan, belum tentu berat asli">200 g</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Simpan Semua Berat</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
