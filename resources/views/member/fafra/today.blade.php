@extends('member.fafra.layout')
@section('title', 'Tugas Hari Ini')
@section('mitra')
@if($followUps->isNotEmpty())<p class="note" style="margin-bottom:14px"><strong>Pengingat:</strong> {{ $followUps->count() }} prospek jatuh tempo follow up hari ini.</p>@endif
<div class="card">
  <div class="task {{ $added >= $target ? 'done' : '' }}"><strong>Catat {{ $target }} prospek baru</strong><span>{{ $added }} / {{ $target }} <a class="btn sm outline" href="{{ route('fafra.training.prospects') }}">Catat</a></span></div>
  <div class="task {{ $added >= $target && $waiting === 0 ? 'done' : '' }}"><strong>Hubungi prospek</strong><span>{{ $contacted }} dihubungi · {{ $waiting }} belum <a class="btn sm outline" href="{{ route('fafra.training.prospects', ['status' => 'new']) }}">Lihat</a></span></div>
</div>
<h2>Follow up</h2>
<div class="card">
  @forelse($followUps as $p)
    <div class="task"><span><strong>{{ $p->name }}</strong> <span class="muted">{{ $p->follow_up_on->format('d/m') }} · {{ $p->note }}</span></span>
      <span class="inline">@if($p->waLink())<a class="btn sm outline" href="{{ $p->waLink() }}" target="_blank" rel="noopener">WhatsApp</a>@endif
      <form method="POST" action="{{ route('fafra.training.prospects.update', $p) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="contacted"><button class="btn sm">Sudah dihubungi</button></form></span></div>
  @empty<p class="muted">Tidak ada yang jatuh tempo.</p>@endforelse
</div>
<h2>Tugas saya</h2>
<div class="card">
  <form method="POST" action="{{ route('fafra.training.tasks.store') }}" class="inline">@csrf
    <input name="title" placeholder="Tugas baru" required maxlength="160" style="flex:1">
    <input type="date" name="due_on" value="{{ today()->toDateString() }}" min="{{ today()->toDateString() }}" required aria-label="Tanggal">
    <button class="btn sm">Tambah</button>
  </form>
  @foreach($tasks as $t)
    <div class="task {{ $t->done_at ? 'done' : '' }}"><span><strong>{{ $t->title }}</strong> <span class="muted">{{ $t->due_on->format('d/m') }}{{ ! $t->done_at && $t->due_on->lt(today()) ? ' · terlambat' : '' }}</span></span>
      <span class="inline">
        <form method="POST" action="{{ route('fafra.training.tasks.toggle', $t) }}">@csrf @method('PATCH')<button class="btn sm {{ $t->done_at ? 'outline' : '' }}">{{ $t->done_at ? 'Batalkan' : 'Selesai' }}</button></form>
        <form method="POST" action="{{ route('fafra.training.tasks.destroy', $t) }}" onsubmit="return confirm('Hapus tugas?')">@csrf @method('DELETE')<button class="btn sm outline">Hapus</button></form>
      </span></div>
  @endforeach
</div>
@endsection
