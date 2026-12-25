@extends('member.fafra.layout')
@section('title', 'Tanya Buku Panduan')
@section('mitra')
<div class="card">
  <form method="POST" action="{{ route('fafra.training.guide.ask') }}" class="inline">@csrf
    <input name="question" required minlength="3" maxlength="300" value="{{ $question }}" placeholder="Contoh: bagaimana cara follow up?" style="flex:1" aria-label="Pertanyaan">
    <button class="btn">Tanya</button>
  </form>
  @if($dibales)<p style="margin-top:10px"><a href="{{ $dibales }}" target="_blank" rel="noopener"><u>Tanya lewat asisten chat (dibales.ai)</u></a></p>@endif
</div>
@if($question)
  @if($answer)<div class="card" style="margin-top:14px"><h3>Jawaban</h3><p style="white-space:pre-line">{{ $answer }}</p><p class="muted" style="font-size:12.5px;margin-top:8px">Dirangkum AI dari bagian di bawah. Periksa isinya.</p></div>@endif
  @forelse($sections as $s)
    <div class="card" style="margin-top:12px"><h3>{{ $s->title }}</h3><p style="white-space:pre-line">{{ $s->body }}</p></div>
  @empty
    <p class="note" style="margin-top:14px">Belum ada di buku panduan. Tanyakan ke pembina Anda.</p>
  @endforelse
@endif
@endsection
