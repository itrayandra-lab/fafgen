@extends('admin.layouts.app')
@section('title', 'Artikel')
@section('content')
@if(session('success'))<div class="p-3.5 mb-4 rounded text-success bg-success-light">{{ session('success') }}</div>@endif
@if($errors->any())<div class="p-3.5 mb-4 rounded text-danger bg-danger-light">{{ $errors->first() }}</div>@endif
<details class="panel mb-5 ad-new" @if($edit || $errors->any()) open @endif>
  <summary><h5 class="font-semibold text-lg">{{ $edit ? 'Ubah artikel' : '+ Tulis artikel baru' }}</h5></summary>
  <form method="POST" enctype="multipart/form-data" action="{{ $edit ? route('admin.articles.update', $edit) : route('admin.articles.store') }}" class="space-y-3">@csrf @if($edit) @method('PUT') @endif
    <input class="form-input" name="title" placeholder="Judul" value="{{ old('title', $edit?->title) }}" required>
    <input class="form-input" name="category" placeholder="Kategori" value="{{ old('category', $edit?->category) }}">
    <input class="form-input" name="excerpt" placeholder="Ringkasan" value="{{ old('excerpt', $edit?->excerpt) }}">
    <textarea class="form-textarea" name="body" rows="10" placeholder="Isi artikel. Pisahkan paragraf dengan baris kosong." required>{{ old('body', $edit?->body) }}</textarea>
    <input type="file" name="image" accept="image/*" class="form-input">
    <label><input type="checkbox" name="publish" value="1" class="form-checkbox" @checked(old('publish', $edit?->published_at))> Terbitkan</label>
    <button class="btn btn-primary">Simpan</button>
  </form>
</details>
<div class="panel"><div class="table-responsive"><table><thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th></th></tr></thead><tbody>
  @forelse($articles as $a)
    <tr><td><b>{{ $a->title }}</b></td><td>{{ $a->category }}</td><td>{{ $a->published_at ? 'Terbit' : 'Draf' }}</td><td class="flex gap-2 justify-end">
      <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.articles.index', ['edit' => $a->id]) }}">Ubah</a>
      <form method="POST" action="{{ route('admin.articles.destroy', $a) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Hapus</button></form>
    </td></tr>
  @empty<tr><td>Belum ada artikel.</td></tr>@endforelse
</tbody></table></div>{{ $articles->links() }}</div>
@endsection
