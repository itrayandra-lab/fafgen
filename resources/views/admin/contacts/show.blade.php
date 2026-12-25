@extends('admin.layouts.app')
@section('title', 'Detail Pesan')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><a href="{{ route('admin.contacts.index') }}" class="text-primary hover:underline">Pesan Masuk</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Detail</span></li>
    </ul>

    <div class="panel max-w-2xl">
        <div class="flex items-center justify-between mb-5 pb-5 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
            <h5 class="font-semibold text-lg dark:text-white-light">{{ $contact->subject }}</h5>
            <span class="badge badge-outline-success">Dibaca</span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-5 text-sm">
            <div>
                <span class="text-gray-400">Dari:</span>
                <span class="ml-2 font-semibold">{{ $contact->name }}</span>
            </div>
            <div>
                <span class="text-gray-400">Email:</span>
                <a href="mailto:{{ $contact->email }}" class="ml-2 text-primary">{{ $contact->email }}</a>
            </div>
            @if($contact->phone)
            <div>
                <span class="text-gray-400">Telepon:</span>
                <span class="ml-2">{{ $contact->phone }}</span>
            </div>
            @endif
            <div>
                <span class="text-gray-400">Tanggal:</span>
                <span class="ml-2">{{ $contact->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>

        <div class="bg-[#f4f4f4] dark:bg-[#1b2e4b] rounded p-4 text-sm leading-relaxed">
            {{ $contact->message }}
        </div>

        <div class="flex gap-3 mt-6">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="btn btn-primary">Balas via Email</a>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-primary">← Kembali</a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="ml-auto" onsubmit="return confirm({{ __('messages.admin_confirm_delete') }})">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
