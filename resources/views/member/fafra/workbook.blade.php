@extends('member.fafra.layout')
@section('title', 'Buku Kerja')
@section('mitra')
<p class="muted" style="margin:-8px 0 16px">Panduan 20 hari kerja pertama. <button type="button" class="btn sm outline" onclick="window.print()">Cetak</button></p>
@if($errors->any())<p class="alert error">{{ $errors->first() }}</p>@endif

<div class="card wb-cover">
  <span class="sec-tag">FAFGEN · Work Book</span>
  <dl>
    <dt>Nama</dt><dd>{{ $user->name }}</dd>
    <dt>ID</dt><dd>{{ $user->affiliate->referral_code }}</dd>
    <dt>Tanggal bergabung</dt><dd>{{ $user->created_at->format('d/m/Y') }}</dd>
    <dt>Peringkat sekarang</dt><dd>{{ $rank }}</dd>
    <dt>No. HP</dt><dd>{{ $user->phone ?: '—' }}</dd>
    <dt>Upline sponsor</dt><dd>{{ $sponsor ?: '—' }}</dd>
  </dl>
</div>

<h2>Agenda 20 hari kerja</h2>
<p class="muted">Tiap hari: catat {{ config('workbook.daily_prospects') }} prospek dan hubungi {{ config('workbook.daily_follow_ups') }} orang. Angka terisi otomatis dari halaman <a href="{{ route('fafra.training.prospects') }}"><u>Daftar Kontak</u></a>.</p>
<div class="wb-days">
  @foreach($days as $i => $d)
    @php($done = $d['added'] >= config('workbook.daily_prospects') && $d['contacted'] >= config('workbook.daily_follow_ups'))
    <div @class(['wb-day', 'done' => $done, 'today' => $d['date']->isToday()])>
      <b>Hari {{ $i + 1 }}{{ $done ? ' ✓' : '' }}</b><small>{{ $d['date']->format('d/m') }}</small>
      <span>{{ $d['added'] }}/{{ config('workbook.daily_prospects') }} prospek</span>
      <span>{{ $d['contacted'] }}/{{ config('workbook.daily_follow_ups') }} dihubungi</span>
    </div>
  @endforeach
</div>

<h2>Siapa saja yang kamu kenal?</h2>
<p class="muted">Ketuk satu lingkaran, lalu catat nama yang teringat.</p>
<div class="card">
  @foreach(config('workbook.circles') as $group => $items)
    <p style="margin:8px 0 2px"><strong>{{ $group }}</strong></p>
    <div class="chips" style="margin:6px 0">@foreach($items as $item)<a class="chip" href="{{ route('fafra.training.prospects', ['lingkar' => $item]) }}">{{ $item }}</a>@endforeach</div>
  @endforeach
</div>

<h2>Total prospek yang dihubungi</h2>
<div class="table-scroll"><table>
  <thead><tr><th>Nama</th><th class="num">Prospek</th><th class="num">Dihubungi</th><th class="num">Ya</th><th class="num">Tidak</th></tr></thead>
  <tbody>
    <tr><td><strong>Saya</strong></td><td class="num">{{ $own['total'] ?? 0 }}</td><td class="num">{{ $own['contacted'] ?? 0 }}</td><td class="num">{{ $own['yes'] ?? 0 }}</td><td class="num">{{ $own['no'] ?? 0 }}</td></tr>
    @foreach($team as $r)<tr><td>{{ $r['name'] }}</td><td class="num">{{ $r['total'] }}</td><td class="num">{{ $r['contacted'] }}</td><td class="num">{{ $r['yes'] }}</td><td class="num">{{ $r['no'] }}</td></tr>@endforeach
  </tbody>
</table></div>

<form method="POST" action="{{ route('fafra.training.workbook.save') }}" class="form">@csrf @method('PUT')
  <h2>Skenario mengundang prospek</h2>
  <p class="note">{{ config('workbook.scripts.hint') }}</p>
  <ul class="muted" style="padding-left:20px">@foreach(config('workbook.scripts.tips') as $tip)<li>{{ $tip }}</li>@endforeach</ul>
  @foreach(config('workbook.scripts.fields') as $key => $label)
    <label>{{ $label }}<textarea name="{{ $key }}" rows="5" maxlength="3000">{{ old($key, $entries[$key] ?? '') }}</textarea></label>
  @endforeach

  <h2>Cerita andalan saya</h2>
  <p class="note">{{ config('workbook.story.hint') }}</p>
  @foreach(config('workbook.story.fields') as $key => $label)
    <label>{{ $label }}<textarea name="{{ $key }}" rows="3" maxlength="3000">{{ old($key, $entries[$key] ?? '') }}</textarea></label>
  @endforeach

  <h2>Rencana mencapai peringkat</h2>
  <p class="muted">Lihat jaringanmu di <a href="{{ route('fafra.rank') }}"><u>Peringkat &amp; Tim</u></a>.</p>
  @foreach(config('workbook.plan.fields') as $key => $label)
    <label>{{ $label }}<input name="{{ $key }}" maxlength="3000" value="{{ old($key, $entries[$key] ?? '') }}"></label>
  @endforeach
  <div><button class="btn">Simpan buku kerja</button></div>
</form>
@endsection
