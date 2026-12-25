@extends('member.fafra.layout')
@section('title', 'Hadiah Poin')
@section('mitra')
<p class="muted">Poin dihitung dari produk terjual pada pesanan lunas.</p>
<div class="card stat"><span>Poin tersedia</span><b>{{ number_format($balance, 0, ',', '.') }}</b></div>
<div class="grid">
  @forelse($rewards as $r)
    <div class="card"><h2>{{ $r->name }}</h2><p>{{ number_format($r->points, 0, ',', '.') }} poin · sisa {{ $r->stock }}</p>
      <form method="POST" action="{{ route('fafra.rewards.redeem', $r) }}" onsubmit="return confirm('Tukar poin untuk hadiah ini?')">@csrf<button class="btn" @disabled($balance < $r->points || $r->stock < 1)>Tukar</button></form>
    </div>
  @empty<p class="muted">Belum ada hadiah.</p>@endforelse
</div>
@if($history->isNotEmpty())
  <h2>Riwayat</h2>
  <div class="table-scroll"><table><tbody>@foreach($history as $h)<tr><td>{{ $h->created_at->format('d/m/Y') }}</td><td>{{ $h->reward?->name }}</td><td>{{ $h->points }} poin</td><td>{{ \App\Models\Fafra\PointRedemption::STATUSES[$h->status] }}</td></tr>@endforeach</tbody></table></div>
@endif
@endsection
