@extends('admin.layouts.app')
@section('title', 'Peringkat Mitra')
@section('content')
@if(session('success'))<div class="p-3.5 mb-4 rounded text-success bg-success-light">{{ session('success') }}</div>@endif
@if($errors->any())<div class="p-3.5 mb-4 rounded text-danger bg-danger-light">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.ranks.update') }}" onsubmit="return confirm('Simpan peringkat dan skema bonus baru?')" class="space-y-5">@csrf @method('PUT')
  <div class="panel">
    <h5 class="font-semibold text-lg mb-2">Skema bonus</h5>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <label>Mode
        <select name="plan[mode]" class="form-select">
          <option value="margin" @selected(old('plan.mode', $plan['mode']) === 'margin')>Margin (hasil rapat)</option>
          <option value="tiered" @selected(old('plan.mode', $plan['mode']) === 'tiered')>Berjenjang (selisih peringkat)</option>
        </select>
      </label>
      @foreach(['bonus_personal_rate' => 'Bonus pribadi (% margin)', 'bonus_personal_target' => 'Target pribadi (pcs)', 'bonus_group_rate' => 'Bonus grup (% margin)', 'bonus_group_target' => 'Target grup (pcs)', 'tp_value' => 'Rupiah penjualan per 1 TP', 'points_per_unit' => 'Poin hadiah per pcs', 'distributor_rate' => 'Bonus distributor (% penjualan rekrut)'] as $key => $label)
        <label>{{ $label }}<input type="number" min="0" name="plan[{{ $key }}]" value="{{ old("plan.{$key}", $plan[$key]) }}" class="form-input" required></label>
      @endforeach
    </div>
  </div>
  <div class="panel">
    <h5 class="font-semibold text-lg mb-2">Peringkat</h5>
    <p class="text-gray-500 mb-3">Komisi % juga menjadi potongan harga belanja mitra.</p>
    <div class="table-responsive"><table>
      <thead><tr>@foreach(['Lv', 'Nama', 'Komisi %', 'Selisih grup %', 'Min TP', 'Lv kaki', 'Jml kaki', 'Lv kaki 2', 'Jml kaki 2'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
      <tbody>@foreach($tiers as $t)<tr><td>{{ $t->level }}</td>
        @foreach(['name', 'discount', 'group_rate', 'min_points', 'leg_level', 'leg_count', 'leg2_level', 'leg2_count'] as $f)
          <td><input class="form-input" style="min-width:{{ $f === 'name' ? 170 : ($f === 'min_points' ? 100 : 70) }}px" name="tiers[{{ $t->level }}][{{ $f }}]" value="{{ old("tiers.{$t->level}.{$f}", $t->$f) }}" type="{{ $f === 'name' ? 'text' : 'number' }}" min="0" required></td>
        @endforeach
      </tr>@endforeach</tbody>
    </table></div>
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
