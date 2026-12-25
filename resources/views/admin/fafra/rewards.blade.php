@extends('admin.layouts.app')
@section('title', 'Hadiah Poin')
@section('content')
@if(session('success'))<div class="p-3.5 mb-4 rounded text-success bg-success-light">{{ session('success') }}</div>@endif
@if($errors->any())<div class="p-3.5 mb-4 rounded text-danger bg-danger-light">{{ $errors->first() }}</div>@endif
<div class="panel mb-5">
  <h5 class="font-semibold text-lg mb-3">Daftar hadiah</h5>
  @foreach($rewards as $r)
    <form method="POST" action="{{ route('admin.point-rewards.update', $r) }}" class="flex flex-wrap gap-2 mb-2 items-center">@csrf @method('PUT')
      <input class="form-input w-64" name="name" value="{{ $r->name }}" required>
      <input class="form-input w-28" type="number" name="points" value="{{ $r->points }}" min="1" required title="Poin">
      <input class="form-input w-24" type="number" name="stock" value="{{ $r->stock }}" min="0" required title="Stok">
      <label class="m-0"><input type="checkbox" name="is_active" value="1" class="form-checkbox" @checked($r->is_active)> Aktif</label>
      <button class="btn btn-outline-primary btn-sm">Simpan</button>
    </form>
  @endforeach
  <form method="POST" action="{{ route('admin.point-rewards.store') }}" class="flex flex-wrap gap-2 mt-4">@csrf
    <input class="form-input w-64" name="name" placeholder="Nama hadiah" required>
    <input class="form-input w-28" type="number" name="points" placeholder="Poin" min="1" required>
    <input class="form-input w-24" type="number" name="stock" placeholder="Stok" min="0" required>
    <button class="btn btn-primary btn-sm">Tambah</button>
  </form>
</div>
<div class="panel">
  <h5 class="font-semibold text-lg mb-3">Penukaran</h5>
  <div class="table-responsive"><table><tbody>
    @forelse($redemptions as $x)
      <tr><td>{{ $x->created_at->format('d/m/Y') }}</td><td>{{ $x->user?->name }}</td><td>{{ $x->reward?->name }}</td><td>{{ $x->points }} poin</td>
        <td>@if($x->status === 'pending')
          <form method="POST" action="{{ route('admin.point-rewards.decide', $x) }}" class="flex gap-2">@csrf @method('PUT')
            <button name="status" value="sent" class="btn btn-success btn-sm">Terkirim</button>
            <button name="status" value="rejected" class="btn btn-outline-danger btn-sm">Tolak</button>
          </form>
        @else {{ \App\Models\Fafra\PointRedemption::STATUSES[$x->status] }} @endif</td></tr>
    @empty<tr><td>Belum ada penukaran.</td></tr>@endforelse
  </tbody></table></div>
  {{ $redemptions->links() }}
</div>
@endsection
