@extends('admin.layouts.app')
@section('title', 'Pesan Masuk')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Pesan Masuk</span></li>
    </ul>

    <div class="panel">
        <h5 class="font-semibold text-lg dark:text-white-light mb-5">Pesan Masuk</h5>
        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr class="{{ !$msg->is_read ? 'font-semibold bg-blue-50 dark:bg-blue-900/10' : '' }}">
                        <td>
                            <div>{{ $msg->name }}</div>
                            <div class="text-xs text-gray-400">{{ $msg->email }}</div>
                        </td>
                        <td>{{ $msg->subject }}</td>
                        <td>
                            <span class="badge {{ $msg->is_read ? 'badge-outline-secondary' : 'badge-outline-primary' }}">
                                {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </td>
                        <td class="text-sm text-gray-400">{{ $msg->created_at->format('d M Y H:i') }}</td>
                        <td class="text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.contacts.show', $msg) }}" class="btn btn-sm btn-outline-primary">Baca</a>
                                <form action="{{ route('admin.contacts.destroy', $msg) }}" method="POST" onsubmit="return confirm({{ __('messages.admin_confirm_delete') }})">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-gray-400 py-8">{{ __('messages.no_messages') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $messages->links('vendor.pagination.tailwind') }}</div>
    </div>
</div>
@endsection
