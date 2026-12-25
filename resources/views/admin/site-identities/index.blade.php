@extends('admin.layouts.app')
@section('title', 'Lokasi Gudang')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Site Identity</span></li>
    </ul>

    @if(session('success'))
    <div class="alert alert-success mb-5">
        <svg class="w-4 h-4 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="panel">
        <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
            <div>
                <h5 class="font-semibold text-lg dark:text-white-light">Lokasi Pengiriman</h5>
                <p class="text-sm text-gray-400 mt-1">Kelola lokasi/gudang untuk perhitungan ongkir</p>
            </div>
            <a href="{{ route('admin.site-identities.create') }}" class="btn btn-primary gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Tambah Lokasi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Nama Lokasi</th>
                        <th>Kota</th>
                        <th>Alamat</th>
                        <th>Kontak</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siteIdentities as $site)
                    <tr>
                        <td>
                            @if($site->is_default)
                            <span class="badge bg-success">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                DEFAULT
                            </span>
                            @else
                            <span class="badge bg-secondary">Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="font-semibold">{{ $site->name }}</div>
                        </td>
                        <td>
                            <div>{{ $site->city_name }}</div>
                            @if($site->province_name)
                            <div class="text-xs text-gray-400">{{ $site->province_name }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="text-sm">{{ $site->address ?? '—' }}</div>
                            <div class="text-xs text-gray-400">City ID: {{ $site->city_id }}</div>
                        </td>
                        <td>
                            @if($site->contact_person)
                            <div class="text-sm">{{ $site->contact_person }}</div>
                            @endif
                            @if($site->phone)
                            <div class="text-xs text-gray-400">{{ $site->phone }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if(!$site->is_default)
                                <button type="button"
                                    onclick="setDefault({{ $site->id }})"
                                    class="btn btn-sm btn-outline-success"
                                    title="Jadikan Default">
                                    Set Default
                                </button>
                                @endif
                                <a href="{{ route('admin.site-identities.edit', $site) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.site-identities.destroy', $site) }}" method="POST" class="inline" onsubmit="return confirm({{ __('messages.admin_confirm_delete') }})">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-400 py-8">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            <p>{{ __('messages.no_locations') }}</p>
                            <a href="{{ route('admin.site-identities.create') }}" class="text-primary hover:underline">Tambah lokasi pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <div class="text-sm text-blue-700 dark:text-blue-300">
                    <p class="font-semibold">Tips:</p>
                    <p>Lokasi yang ditandai sebagai <strong>DEFAULT</strong> akan digunakan sebagai origin untuk perhitungan ongkir otomatis.</p>
                    <p class="mt-1">Pastikan City ID sesuai dengan data Raja Ongkir.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function setDefault(id) {
    if (!confirm('Jadikan lokasi ini sebagai default untuk pengiriman?')) return;

    fetch('{{ url('admin/site-identities') }}/' + id + '/set-default', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        }
    })
    .catch(error => {
        alert('Terjadi kesalahan: ' + error);
    });
}
</script>
@endpush
@endsection
