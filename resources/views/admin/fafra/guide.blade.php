@extends('admin.layouts.app')
@section('title', 'Buku Panduan')
@section('content')
@if($errors->any())<div class="p-3.5 mb-4 rounded text-danger bg-danger-light">{{ $errors->first() }}</div>@endif
<div class="panel max-w-3xl">
  <h5 class="font-semibold text-lg mb-2">Buku panduan</h5>
  <p class="text-gray-500 mb-4">Member bertanya, jawabannya diambil dari bagian-bagian ini. Bila kunci AI diisi di Pengaturan AI, jawabannya dirangkum otomatis.</p>
  <form method="POST" action="{{ route('admin.guide.save') }}" class="flex gap-3 mb-5">@csrf @method('PUT')
    <input name="dibales_url" class="form-input" value="{{ $dibales }}" placeholder="Tautan asisten dibales.ai (opsional, https://...)">
    <button class="btn btn-outline-primary">Simpan</button>
  </form>
  <form method="POST" action="{{ route('admin.guide.store') }}" class="space-y-3">@csrf
    <input name="title" class="form-input" placeholder="Judul bagian" required>
    <textarea name="body" rows="4" class="form-textarea" placeholder="Isi" required></textarea>
    <input name="sort" type="number" min="0" class="form-input w-32" value="{{ $sections->max('sort') + 1 }}" required aria-label="Urutan">
    <button class="btn btn-primary">Tambah bagian</button>
  </form>
</div>
@foreach($sections as $s)
  <div class="panel max-w-3xl mt-4">
    <form method="POST" action="{{ route('admin.guide.update', $s) }}" class="space-y-3">@csrf @method('PUT')
      <input name="title" class="form-input" value="{{ $s->title }}" required>
      <textarea name="body" rows="4" class="form-textarea" required>{{ $s->body }}</textarea>
      <input name="sort" type="number" min="0" class="form-input w-32" value="{{ $s->sort }}" required aria-label="Urutan">
      <button class="btn btn-sm btn-primary">Simpan</button>
    </form>
    <form method="POST" action="{{ route('admin.guide.destroy', $s) }}" onsubmit="return confirm('Hapus bagian ini?')" class="mt-2">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
  </div>
@endforeach
@endsection
