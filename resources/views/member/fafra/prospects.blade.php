@extends('member.fafra.layout')
@section('title', 'Prospek')
@section('mitra')
@if($errors->any())<p class="alert error">{{ $errors->first() }}</p>@endif
<div class="card">
  <form method="POST" action="{{ route('fafra.training.prospects.store') }}" class="form">@csrf
    <div class="row"><label>Nama<input name="name" required maxlength="120" value="{{ old('name') }}"></label><label>No. WhatsApp<input name="phone" inputmode="tel" value="{{ old('phone') }}"></label></div>
    <div class="row"><label>Email<input name="email" type="email" maxlength="120" value="{{ old('email') }}"></label><label>Media sosial<input name="social" maxlength="120" value="{{ old('social') }}"></label></div>
    <div class="row"><label>Kenal dari<input name="circle" maxlength="60" value="{{ old('circle', is_string(request()->query('lingkar')) ? request()->query('lingkar') : '') }}"></label><label>Catatan<input name="note" maxlength="500" value="{{ old('note') }}"></label></div>
    <div><button class="btn">Catat prospek</button></div>
  </form>
</div>
<div class="chips">
  <a class="chip {{ $status ? '' : 'active' }}" href="{{ route('fafra.training.prospects') }}">Semua</a>
  @foreach(\App\Models\Fafra\Prospect::STATUSES as $key => $label)<a class="chip {{ $status === $key ? 'active' : '' }}" href="{{ route('fafra.training.prospects', ['status' => $key]) }}">{{ $label }}</a>@endforeach
</div>
<div class="card">
  @forelse($prospects as $p)
    <div class="task">
      <span><strong>{{ $p->name }}</strong> <span class="badge">{{ \App\Models\Fafra\Prospect::STATUSES[$p->status] }}</span><br>
        <span class="muted">{{ collect([$p->phone, $p->email, $p->social, $p->circle, $p->note])->filter()->implode(' · ') }}{{ $p->follow_up_on ? ' · follow up '.$p->follow_up_on->format('d/m/Y') : '' }}</span></span>
      <span class="inline">
        @if($p->waLink())<a class="btn sm outline" href="{{ $p->waLink() }}" target="_blank" rel="noopener">WhatsApp</a>@endif
        <form method="POST" action="{{ route('fafra.training.prospects.update', $p) }}" class="inline">@csrf @method('PATCH')
          <select name="status" aria-label="Status {{ $p->name }}">@foreach(\App\Models\Fafra\Prospect::STATUSES as $key => $label)<option value="{{ $key }}" @selected($p->status === $key)>{{ $label }}</option>@endforeach</select>
          <input type="date" name="follow_up_on" value="{{ $p->follow_up_on?->toDateString() }}" min="{{ today()->toDateString() }}" aria-label="Tanggal follow up">
          <button class="btn sm">Simpan</button>
        </form>
        <form method="POST" action="{{ route('fafra.training.prospects.destroy', $p) }}" onsubmit="return confirm('Hapus prospek ini?')">@csrf @method('DELETE')<button class="btn sm outline">Hapus</button></form>
      </span>
    </div>
  @empty<p class="muted">Belum ada prospek.</p>@endforelse
</div>
{{ $prospects->links('pagination::tailwind') }}
@endsection
