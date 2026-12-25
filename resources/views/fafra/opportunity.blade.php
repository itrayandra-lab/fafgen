@extends('layouts.store')
@section('title', 'Peluang Usaha & Peringkat Mitra')
@section('content')
<div class="fx gl-page"><div class="wrap">
<div class="gl-head photo p-tangga"><span class="sec-tag">Rencana Pemasaran</span><h1>Peringkat mitra, satu sumber penghasilan: penjualan produk</h1>
<p>Merekrut tidak menghasilkan uang. Pendaftaran gratis, tanpa wajib beli, dan penghasilan tidak dijamin.</p></div>
<div class="gl gl-table"><table><thead><tr><th>Kode</th><th>Peringkat</th><th>Komisi</th><th>Syarat</th></tr></thead><tbody>
@foreach($tiers as $t)<tr><td><span class="code">{{ $t->code }}</span></td><td>{{ $t->name }}</td><td>{{ $t->discount }}%</td><td>{{ $t->requirement($tiers) }}</td></tr>@endforeach
</tbody></table></div>
<div class="cards light">
  <div><h3>Harga mitra</h3><p>Belanjamu dipotong sebesar komisi peringkatmu.</p></div>
  <div><h3>Komisi pelanggan</h3><p>Penjualan lewat tautanmu dibayar sebesar persen peringkatmu.</p></div>
  <div><h3>@if(\App\Services\Fafra\Plan::isMargin()) Bonus penjualan @else Selisih tim @endif</h3><p>@if(\App\Services\Fafra\Plan::isMargin()) {{ \App\Services\Fafra\Plan::int('bonus_personal_rate') }}% dari margin perusahaan setelah penjualanmu mencapai {{ number_format(\App\Services\Fafra\Plan::int('bonus_personal_target'), 0, ',', '.') }} pcs. @else Kamu mendapat selisih persen peringkatmu dengan peringkat di bawahmu. @endif</p></div>
</div>
<p class="foot-note">Periode komisi tanggal 26 sampai 25. Peringkat naik saat tutup buku, turun paling banyak satu tingkat per periode. TP tidak hangus.</p>
<p class="more"><a class="btn-gold" href="{{ route('partner.affiliate.register') }}">Daftar gratis</a></p>
</div></div>
@endsection
