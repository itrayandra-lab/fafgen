@extends('member.fafra.layout')
@section('title', 'Catatan')
@section('mitra')
<div class="card">
  <form method="POST" action="{{ route('fafra.training.notes.store') }}" class="form">@csrf
    <label>Judul<input name="title" required maxlength="160"></label>
    <label>Isi<textarea name="body" rows="4" required maxlength="5000"></textarea></label>
    <div><button class="btn">Simpan</button></div>
  </form>
</div>
@foreach($notes as $n)
  <div class="card" style="margin-top:12px"><h3>{{ $n->title }}</h3><p style="white-space:pre-line">{{ $n->body }}</p>
    <form method="POST" action="{{ route('fafra.training.notes.destroy', $n) }}" onsubmit="return confirm('Hapus catatan?')" style="margin-top:8px">@csrf @method('DELETE')<button class="btn sm outline">Hapus</button></form></div>
@endforeach
{{ $notes->links('pagination::tailwind') }}
@endsection
