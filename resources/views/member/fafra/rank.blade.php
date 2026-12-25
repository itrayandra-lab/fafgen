@extends('member.fafra.layout')
@section('title', 'Peringkat & Tim')
@section('mitra')
<div class="mb-rank">
  <div><small>Peringkatmu sekarang</small><h2>{{ $current->code }} · {{ $current->name }}</h2><p>Komisi dan potongan harga belanjamu {{ $current->discount }}%.</p></div>
  <ol>@foreach($tiers as $t)<li @class(['done' => $t->level < $current->level, 'on' => $t->level === $current->level]) style="--h:{{ 26 + $loop->index * 12 }}px"><b>{{ $t->discount }}%</b><i></i><span>{{ $t->code }}</span></li>@endforeach</ol>
</div>
<div class="grid">
  <div class="card stat"><span>TP terkumpul</span><b>{{ number_format($stat['points'], 0, ',', '.') }}</b></div>
  <div class="card stat"><span>Penjualan grup</span><b>{{ formatRupiah($stat['group_sales']) }}</b></div>
  <div class="card stat"><span>Penjualan pribadi</span><b>{{ formatRupiah($stat['sales']) }}</b></div>
  <div class="card stat"><span>Rekrut langsung</span><b>{{ $team->count() }}</b></div>
</div>
@if($next)
  <div class="card">
    <h2>Menuju {{ $next->name }}</h2>
    <p>Syarat: {{ $next->requirement($tiers) }}</p>
    @if($next->min_points && ! $next->leg_count)
      <progress max="{{ $next->min_points }}" value="{{ min($stat['points'], $next->min_points) }}"></progress>
    @endif
    @if($next->leg_count)<p class="muted">Kaki yang sudah memenuhi: {{ count(array_filter($stat['legs'], fn ($best) => $best >= $next->leg_level)) }} dari {{ $next->leg_count }}.</p>@endif
  </div>
@endif
<div class="card">
  <h2>Tautan ajak mitra</h2>
  <p class="muted">Yang mendaftar lewat tautan ini menjadi tim langsungmu.</p>
  <input readonly onclick="this.select()" value="{{ route('partner.affiliate.register', ['ref' => $affiliate->referral_code]) }}">
  <p class="muted">Tautan belanja untuk pelanggan: <b>{{ route('referral.redirect', $affiliate->referral_code) }}</b></p>
</div>
<div class="card">
  <h2>Tampil di Cari Mitra</h2>
  <form method="POST" action="{{ route('fafra.listing') }}">@csrf @method('PUT')
    <label>Kota<input name="city" maxlength="80" value="{{ old('city', $affiliate->city) }}"></label>
    <label><input type="checkbox" name="listed" value="1" @checked($affiliate->listed_in_finder)> Tampilkan nama, kota, dan peringkat saya kepada calon pelanggan</label>
    <button class="btn sm">Simpan</button>
  </form>
</div>
<h2>Tim langsung</h2>
<div class="table-scroll"><table><thead><tr><th>Nama</th><th>Peringkat</th></tr></thead><tbody>
  @forelse($team as $m)<tr><td>{{ $m->user?->name }}</td><td>{{ $tiers[$m->rank_level]->name ?? '—' }}</td></tr>
  @empty<tr><td colspan="2" class="muted">Belum ada.</td></tr>@endforelse
</tbody></table></div>
<h2>Jenjang peringkat</h2>
<div class="table-scroll"><table><thead><tr><th>Kode</th><th>Peringkat</th><th>Komisi</th><th>Syarat</th></tr></thead><tbody>
  @foreach($tiers as $t)<tr @class(['now' => $t->level === $current->level])><td>{{ $t->code }}</td><td>{{ $t->name }}</td><td>{{ $t->discount }}%</td><td>{{ $t->requirement($tiers) }}</td></tr>@endforeach
</tbody></table></div>
<p class="note">Merekrut tidak menghasilkan uang. Komisi hanya berasal dari penjualan produk, dan penghasilan tidak dijamin.</p>
@endsection
