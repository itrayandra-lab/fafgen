@extends('admin.layouts.app')
@section('title', 'Pengaturan Komisi & Level')
@section('content')
@if(\App\Services\Fafra\Plan::enabled())
<div class="p-3.5 mb-4 rounded bg-warning-light text-black">Skema FAFGEN aktif: komisi mitra mengikuti <a class="underline font-semibold" href="{{ route('admin.ranks.index') }}">Peringkat Mitra</a>. Level di halaman ini hanya dipakai bila FAFRA_ENABLED dimatikan.</div>
@endif
@php
    $fmt = fn ($v) => \App\Services\AffiliateRates::format((float) $v);
    $rows = old('tiers');
    if (!$rows) {
        $rows = collect($tiers)->map(fn ($t) => [
            'key' => $t['key'], 'name' => $t['name'], 'min_sales' => $t['min_sales'],
            'commission_rate' => $t['rate'], 'override_rate' => $t['override'], 'is_start' => $t['is_start'],
        ])->values()->all();
        $startIndex = collect($rows)->search(fn ($r) => $r['is_start']);
        $startIndex = $startIndex === false ? 0 : $startIndex;
    } else {
        $startIndex = old('start_tier', 0);
    }
@endphp
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Pengaturan Komisi &amp; Level</span></li>
    </ul>

    @if(session('success'))
    <div class="p-3.5 rounded text-success bg-success-light dark:bg-success-dark-light mb-4"><strong>Berhasil.</strong> {{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light mb-4">
        <strong>Belum bisa disimpan:</strong>
        <ul class="list-disc ml-5 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="panel mb-5">
        <h5 class="font-semibold text-lg mb-3 dark:text-white-light">Cara kerjanya</h5>
        <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1.5 list-disc ml-5">
            <li>Level affiliate <strong>otomatis</strong> dari total penjualan satu periode (tanggal 26 sampai 25), dihitung dari harga HET × jumlah barang. Tidak perlu diubah satu per satu.</li>
            <li>Penjualan yang melewati batas sebuah level mendapat persen komisi level itu, untuk <strong>seluruh</strong> penjualan periode tersebut.</li>
            <li>Affiliate yang baru mendaftar dimulai dari <strong>level awal</strong> (pilih di tabel). Setelah tutup buku pertama, levelnya mengikuti penjualannya.</li>
            <li><strong>Override distributor</strong> adalah persen yang diterima distributor dari penjualan affiliate di bawahnya, menurut level affiliate itu.</li>
            <li>Mau memberi level khusus ke satu orang? Buka halaman detail affiliate, lalu <em>Kunci level</em>. Hanya admin yang bisa menaikkan menjadi Distributor.</li>
            <li>Komisi yang sudah <strong>disetujui atau dibayar tidak ikut berubah</strong>. Yang masih pending memakai angka baru saat tutup buku berikutnya.</li>
        </ul>
    </div>

    <form action="{{ route('admin.tiering-settings.update') }}" method="POST" id="tierForm">
        @csrf

        <div class="panel mb-5">
            <h5 class="font-semibold text-lg mb-1 dark:text-white-light">Komisi Distributor</h5>
            <p class="text-sm text-gray-500 mb-3">Persen yang diterima distributor dari penjualannya sendiri (tanpa batas minimum). Distributor internal FAFGEN tidak menerima transfer komisi.</p>
            <div class="flex items-center gap-2 max-w-xs">
                <input type="number" step="0.01" min="0" max="100" name="distributor_rate" class="form-input"
                       value="{{ old('distributor_rate', $distributorRate) }}" required>
                <span class="text-gray-500 font-medium">%</span>
            </div>
        </div>

        <div class="panel mb-5">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-1">
                <h5 class="font-semibold text-lg dark:text-white-light">Level Affiliate</h5>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addTierRow()">+ Tambah level</button>
            </div>
            <p class="text-sm text-gray-500 mb-4">Isi dari level terendah (batas Rp 0) sampai tertinggi. Urutan tabel dirapikan otomatis saat disimpan.</p>

            <div class="table-responsive">
                <table class="table-hover" id="tierTable">
                    <thead>
                        <tr>
                            <th style="width:70px;text-align:center">Level awal</th>
                            <th>Nama level</th>
                            <th>Mulai dari penjualan (Rp)</th>
                            <th>Komisi affiliate (%)</th>
                            <th>Override distributor (%)</th>
                            <th style="width:90px"></th>
                        </tr>
                    </thead>
                    <tbody id="tierBody">
                        @foreach($rows as $i => $row)
                        <tr data-row>
                            <td style="text-align:center"><input type="radio" name="start_tier" value="{{ $i }}" {{ (string) $startIndex === (string) $i ? 'checked' : '' }} required></td>
                            <td>
                                <input type="hidden" name="tiers[{{ $i }}][key]" value="{{ $row['key'] ?? '' }}">
                                <input type="text" name="tiers[{{ $i }}][name]" class="form-input" value="{{ $row['name'] ?? '' }}" maxlength="60" required placeholder="Contoh: Platinum">
                            </td>
                            <td><input type="number" name="tiers[{{ $i }}][min_sales]" class="form-input" min="0" step="1" value="{{ $row['min_sales'] ?? 0 }}" required oninput="simulate()"></td>
                            <td><input type="number" name="tiers[{{ $i }}][commission_rate]" class="form-input" min="0" max="100" step="0.01" value="{{ $row['commission_rate'] ?? 0 }}" required oninput="simulate()"></td>
                            <td><input type="number" name="tiers[{{ $i }}][override_rate]" class="form-input" min="0" max="100" step="0.01" value="{{ $row['override_rate'] ?? 0 }}" required></td>
                            <td>
                                @if(!empty($row['key']) && ($lockedCounts[$row['key']] ?? 0) > 0)
                                    <span class="text-xs text-warning" title="Level ini dikunci pada {{ $lockedCounts[$row['key']] }} affiliate">dikunci ({{ $lockedCounts[$row['key']] }})</span>
                                @else
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeTierRow(this)">Hapus</button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel mb-5">
            <h5 class="font-semibold text-lg mb-1 dark:text-white-light">Coba hitung</h5>
            <p class="text-sm text-gray-500 mb-3">Masukkan total penjualan satu periode untuk melihat level dan komisinya dengan angka di atas (sebelum disimpan).</p>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-gray-500">Rp</span>
                <input type="number" id="simSales" class="form-input" style="max-width:220px" min="0" step="100000" value="12000000" oninput="simulate()">
                <span id="simResult" class="font-semibold text-primary"></span>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>

<script>
let tierIndex = {{ count($rows) ? (max(array_map('intval', array_keys($rows))) + 1) : 0 }};

function addTierRow() {
    const i = tierIndex++;
    const tr = document.createElement('tr');
    tr.setAttribute('data-row', '');
    tr.innerHTML =
        '<td style="text-align:center"><input type="radio" name="start_tier" value="' + i + '" required></td>' +
        '<td><input type="hidden" name="tiers[' + i + '][key]" value="">' +
        '<input type="text" name="tiers[' + i + '][name]" class="form-input" maxlength="60" required placeholder="Contoh: Platinum"></td>' +
        '<td><input type="number" name="tiers[' + i + '][min_sales]" class="form-input" min="0" step="1" required oninput="simulate()"></td>' +
        '<td><input type="number" name="tiers[' + i + '][commission_rate]" class="form-input" min="0" max="100" step="0.01" required oninput="simulate()"></td>' +
        '<td><input type="number" name="tiers[' + i + '][override_rate]" class="form-input" min="0" max="100" step="0.01" required></td>' +
        '<td><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeTierRow(this)">Hapus</button></td>';
    document.getElementById('tierBody').appendChild(tr);
}

function removeTierRow(btn) {
    const rows = document.querySelectorAll('#tierBody tr[data-row]');
    if (rows.length <= 1) { alert('Harus ada minimal satu level.'); return; }
    const tr = btn.closest('tr');
    const wasStart = tr.querySelector('input[type=radio]').checked;
    tr.remove();
    if (wasStart) {
        const first = document.querySelector('#tierBody input[type=radio]');
        if (first) first.checked = true;
    }
    simulate();
}

function simulate() {
    const sales = parseFloat(document.getElementById('simSales').value) || 0;
    let best = null;
    document.querySelectorAll('#tierBody tr[data-row]').forEach(tr => {
        const name = tr.querySelector('input[name$="[name]"]').value || '(tanpa nama)';
        const min = parseFloat(tr.querySelector('input[name$="[min_sales]"]').value);
        const rate = parseFloat(tr.querySelector('input[name$="[commission_rate]"]').value);
        if (!isNaN(min) && !isNaN(rate) && sales >= min && (best === null || min >= best.min)) best = { name, min, rate };
    });
    const out = document.getElementById('simResult');
    if (!best) { out.textContent = 'Belum ada level yang cocok. Pastikan ada level dengan batas Rp 0.'; return; }
    const commission = Math.round(sales * best.rate / 100);
    out.textContent = 'Level ' + best.name + ' (' + best.rate + '%), komisi Rp ' + commission.toLocaleString('id-ID');
}
simulate();
</script>
@endsection
