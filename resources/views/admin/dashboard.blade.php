@extends('admin.layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
/* Dashboard memakai CSS sendiri agar jarak antarkartu pasti ada (tidak bergantung pada kelas utilitas template) */
.dsh{padding:4px 2px 30px;color:#1f2937}
.dsh *{box-sizing:border-box}
.dsh-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.dsh-head h1{font-size:22px;font-weight:800;margin:0}
.dsh-head p{margin:4px 0 0;font-size:13px;color:#6b7280}
.dsh-date{font-size:13px;color:#9ca3af}
.dsh-grid{display:grid;gap:20px;margin-bottom:22px}
.dsh-g4{grid-template-columns:repeat(4,minmax(0,1fr))}
.dsh-g2{grid-template-columns:minmax(0,3fr) minmax(0,2fr)}
.dsh-g21{grid-template-columns:minmax(0,2fr) minmax(0,1fr)}
.dsh-eq{grid-template-columns:repeat(2,minmax(0,1fr))}
@media(max-width:1100px){.dsh-g4{grid-template-columns:repeat(2,minmax(0,1fr))}.dsh-g2,.dsh-g21,.dsh-eq{grid-template-columns:1fr}}
@media(max-width:560px){.dsh-g4{grid-template-columns:1fr}}
.dsh-card{background:#fff;border:1px solid #eceff3;border-radius:14px;padding:22px;box-shadow:0 1px 3px rgba(15,23,42,.04)}
.dsh-card h2{font-size:15px;font-weight:800;margin:0 0 4px}
.dsh-sub{font-size:12px;color:#9ca3af;margin:0 0 16px}
.dsh-stat{display:flex;gap:14px;align-items:center}
.dsh-stat .ic{flex:none;width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px}
.dsh-stat .v{font-size:22px;font-weight:800;line-height:1.1}
.dsh-stat .l{font-size:12px;color:#6b7280;margin-top:3px}

/* Papan tugas */
.dsh-board{border:1px solid #e0e7ff;background:linear-gradient(180deg,#f8faff,#fff)}
.dsh-board-top{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:18px}
.dsh-pill{display:inline-block;padding:7px 14px;border-radius:30px;font-size:13px;font-weight:800}
.dsh-pill.bad{background:#fff1f2;color:#be123c}
.dsh-pill.ok{background:#f8f1de;color:#047857}
.dsh-groups{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
@media(max-width:1000px){.dsh-groups{grid-template-columns:1fr}}
.dsh-group{background:#fff;border:1px solid #eef0f4;border-radius:12px;padding:16px 16px 6px}
.dsh-group h3{font-size:13px;font-weight:800;margin:0 0 8px;color:#374151}
.dsh-row{display:flex;gap:12px;align-items:center;padding:11px 8px;border-radius:10px;text-decoration:none;color:inherit;border-top:1px solid #f3f4f6}
.dsh-row:first-of-type{border-top:0}
.dsh-row:hover{background:#f5f7ff;text-decoration:none}
.dsh-row .ico{flex:none;width:34px;height:34px;border-radius:10px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:17px}
.dsh-row .txt{flex:1;min-width:0}
.dsh-row .t{font-size:13px;font-weight:700;color:#111827}
.dsh-row .h{font-size:11.5px;color:#9ca3af;margin-top:1px;line-height:1.4}
.dsh-badge{flex:none;min-width:34px;text-align:center;padding:4px 10px;border-radius:30px;font-size:13px;font-weight:800}
.dsh-badge.urgent{background:#fee2e2;color:#b91c1c}
.dsh-badge.info{background:#e0e7ff;color:#3730a3}
.dsh-badge.zero{background:#f3f4f6;color:#9ca3af;font-weight:600;font-size:12px}
.dsh-row.zero .t{color:#6b7280;font-weight:600}

/* Kabar terbaru */
.dsh-news{display:flex;gap:12px;padding:11px 0;border-top:1px solid #f3f4f6;text-decoration:none;color:inherit}
.dsh-news:first-of-type{border-top:0}
.dsh-news:hover{text-decoration:none}
.dsh-news .dot{flex:none;width:9px;height:9px;border-radius:50%;margin-top:6px;background:#d1d5db}
.dsh-news.new .dot{background:#ef4444}
.dsh-news .t{font-size:13px;font-weight:700;color:#111827}
.dsh-news .m{font-size:12px;color:#6b7280;line-height:1.5;margin-top:2px}
.dsh-news .w{font-size:11px;color:#9ca3af;margin-top:3px}
.dsh-link{font-size:12px;font-weight:700;color:#a57c36;text-decoration:none}

/* Daftar */
.dsh-li{display:flex;gap:12px;align-items:center;padding:11px 0;border-top:1px solid #f3f4f6;text-decoration:none;color:inherit}
.dsh-li:first-of-type{border-top:0}
.dsh-li .dotc{flex:none;width:10px;height:10px;border-radius:50%}
.dsh-li .main{flex:1;min-width:0}
.dsh-li .a{font-size:13px;font-weight:700;color:#111827}
.dsh-li .b{font-size:12px;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.dsh-li .r{text-align:right;flex:none}
.dsh-li .r .n{font-size:13px;font-weight:800}
.dsh-li .r .s{font-size:11px;color:#9ca3af}
.dsh-li img{flex:none;width:40px;height:40px;border-radius:8px;object-fit:cover;background:#f3f4f6}
.dsh-empty{text-align:center;color:#9ca3af;font-size:13px;padding:26px 0}
</style>
@endpush

@section('content')
<div class="dsh">

    <div class="dsh-head">
        <div>
            <h1>Selamat datang, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} 👋</h1>
            <p>Ini ringkasan toko dan hal-hal yang perlu kamu urus hari ini.</p>
        </div>
        <div class="dsh-date">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</div>
    </div>

    {{-- ═════ PAPAN TUGAS ═════ --}}
    <div class="dsh-card dsh-board" style="margin-bottom:22px;">
        <div class="dsh-board-top">
            <div>
                <h2 style="font-size:17px;">📋 Papan tugas</h2>
                <p class="dsh-sub" style="margin:2px 0 0;">Semua yang belum diurus ada di sini. Klik baris untuk langsung membukanya.</p>
            </div>
            @if($pendingTotal > 0)
                <span class="dsh-pill bad">{{ $pendingTotal }} hal perlu diurus</span>
            @else
                <span class="dsh-pill ok">✓ Semua beres</span>
            @endif
        </div>

        <div class="dsh-groups">
            @foreach($groups as $group)
            <div class="dsh-group">
                <h3>{{ $group['icon'] }} {{ $group['title'] }}</h3>
                @foreach($group['items'] as $item)
                <a href="{{ $item['url'] }}" class="dsh-row {{ $item['count'] === 0 ? 'zero' : '' }}">
                    <div class="ico">{{ $item['icon'] }}</div>
                    <div class="txt">
                        <div class="t">{{ $item['title'] }}</div>
                        <div class="h">{{ $item['count'] === 0 && $item['tone'] === 'urgent' ? 'Tidak ada yang perlu diurus.' : $item['hint'] }}</div>
                    </div>
                    @if($item['count'] === 0)
                        <span class="dsh-badge zero">✓ beres</span>
                    @else
                        <span class="dsh-badge {{ $item['tone'] }}">{{ $item['count'] }}</span>
                    @endif
                </a>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>

    {{-- ═════ ANGKA UTAMA ═════ --}}
    <div class="dsh-grid dsh-g4">
        <div class="dsh-card"><div class="dsh-stat"><div class="ic" style="background:#eef2ff;">💰</div><div><div class="v">{{ formatRupiah($stats['revenue']) }}</div><div class="l">Pendapatan (pesanan lunas)</div></div></div></div>
        <div class="dsh-card"><div class="dsh-stat"><div class="ic" style="background:#f8f1de;">🧾</div><div><div class="v">{{ number_format($stats['paid_orders']) }}</div><div class="l">Pesanan lunas · {{ number_format($stats['total_orders']) }} semua pesanan</div></div></div></div>
        <div class="dsh-card"><div class="dsh-stat"><div class="ic" style="background:#fff7ed;">🛍️</div><div><div class="v">{{ number_format($stats['active_products']) }}</div><div class="l">Produk aktif</div></div></div></div>
        <div class="dsh-card"><div class="dsh-stat"><div class="ic" style="background:#fdf2f8;">👥</div><div><div class="v">{{ number_format($stats['total_users']) }}</div><div class="l">Pengguna terdaftar</div></div></div></div>
    </div>

    {{-- ═════ KABAR TERBARU + PESANAN TERBARU ═════ --}}
    <div class="dsh-grid dsh-eq">
        <div class="dsh-card">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h2>🔔 Kabar terbaru @if($unreadNews > 0)<span class="dsh-badge urgent" style="font-size:11px;padding:2px 8px;">{{ $unreadNews }} baru</span>@endif</h2>
                <a href="{{ route('admin.notifications.index') }}" class="dsh-link">Buka Kotak Update →</a>
            </div>
            <p class="dsh-sub">Konten baru karyawan, pengajuan sampel, verifikasi, dan peringatan pembayaran.</p>
            @forelse($latestNews as $n)
            <a href="{{ $n->data['url'] ?? route('admin.notifications.index') }}" class="dsh-news {{ is_null($n->read_at) ? 'new' : '' }}">
                <span class="dot"></span>
                <div>
                    <div class="t">{{ $n->data['title'] ?? 'Kabar' }}</div>
                    <div class="m">{{ \Illuminate\Support\Str::limit($n->data['message'] ?? $n->data['body'] ?? '', 110) }}</div>
                    <div class="w">{{ $n->created_at->diffForHumans() }}</div>
                </div>
            </a>
            @empty
            <div class="dsh-empty">Belum ada kabar. Kalau ada yang baru, muncul di sini.</div>
            @endforelse
        </div>

        <div class="dsh-card">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h2>🧾 Pesanan terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="dsh-link">Semua pesanan →</a>
            </div>
            <p class="dsh-sub">Enam pesanan terakhir.</p>
            @php $dot = ['pending_payment' => '#f59e0b', 'confirmed' => '#06b6d4', 'processing' => '#a57c36', 'shipped' => '#a57c36', 'delivered' => '#a57c36', 'cancelled' => '#ef4444']; @endphp
            @forelse($recentOrders as $o)
            <a href="{{ route('admin.orders.show', $o) }}" class="dsh-li">
                <span class="dotc" style="background:{{ $dot[$o->status] ?? '#9ca3af' }}"></span>
                <div class="main">
                    <div class="a">#{{ $o->order_number }}</div>
                    <div class="b">{{ $o->user?->name ?? 'Tamu' }} · {{ $o->created_at->diffForHumans() }}</div>
                </div>
                <div class="r"><div class="n">{{ formatRupiah($o->total) }}</div><div class="s">{{ $o->status_label }}</div></div>
            </a>
            @empty
            <div class="dsh-empty">Belum ada pesanan.</div>
            @endforelse
        </div>
    </div>

    {{-- ═════ GRAFIK ═════ --}}
    <div class="dsh-grid dsh-g2">
        <div class="dsh-card">
            <h2>Pendapatan 6 bulan terakhir</h2>
            <p class="dsh-sub">Hanya pesanan lunas yang tidak dibatalkan.</p>
            <div id="revenueChart"></div>
        </div>
        <div class="dsh-card">
            <h2>Pesanan harian</h2>
            <p class="dsh-sub">30 hari terakhir.</p>
            <div id="ordersChart"></div>
        </div>
    </div>

    {{-- ═════ PRODUK TERLARIS ═════ --}}
    <div class="dsh-card">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2>⭐ Produk terlaris</h2>
            <a href="{{ route('admin.products.index') }}" class="dsh-link">Semua produk →</a>
        </div>
        <p class="dsh-sub">Berdasarkan jumlah barang terjual.</p>
        @forelse($topProducts as $i => $p)
        <div class="dsh-li">
            <span style="width:22px;font-weight:800;color:#9ca3af;">{{ $i + 1 }}</span>
            <img src="{{ $p->image_url }}" alt="" loading="lazy">
            <div class="main"><div class="a">{{ $p->name }}</div><div class="b">{{ $p->price_formatted }}</div></div>
            <div class="r"><div class="n">{{ $p->order_items_count }}</div><div class="s">terjual</div></div>
        </div>
        @empty
        <div class="dsh-empty">Belum ada data penjualan.</div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.0"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new ApexCharts(document.querySelector('#revenueChart'), {
        chart: { type: 'area', height: 260, toolbar: { show: false }, fontFamily: 'Nunito, sans-serif' },
        series: [{ name: 'Pendapatan', data: {!! json_encode($revenuePerMonth->pluck('total')->map(fn ($v) => (float) $v)->toArray()) !!} }],
        xaxis: { categories: {!! json_encode($revenuePerMonth->pluck('month')->toArray()) !!}, labels: { style: { fontSize: '11px', colors: '#888' } } },
        yaxis: { labels: { style: { fontSize: '11px', colors: '#888' }, formatter: function (v) { return 'Rp ' + (v / 1000).toFixed(0) + 'k'; } } },
        colors: ['#a57c36'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.03, stops: [0, 95, 100] } },
        stroke: { width: 2.5, curve: 'smooth' },
        grid: { borderColor: '#f1f1f1', strokeDashArray: 3 },
        tooltip: { y: { formatter: function (v) { return 'Rp ' + v.toLocaleString('id-ID'); } } },
        dataLabels: { enabled: false }
    }).render();

    new ApexCharts(document.querySelector('#ordersChart'), {
        chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'Nunito, sans-serif' },
        series: [{ name: 'Pesanan', data: {!! json_encode($ordersPerDay->pluck('count')->toArray()) !!} }],
        xaxis: { categories: {!! json_encode($ordersPerDay->pluck('date')->toArray()) !!}, labels: { show: false } },
        yaxis: { labels: { style: { fontSize: '10px', colors: '#888' } }, forceNiceScale: true, min: 0 },
        colors: ['#805dca'],
        plotOptions: { bar: { borderRadius: 3, columnWidth: '60%' } },
        grid: { borderColor: '#f1f1f1', strokeDashArray: 3 },
        dataLabels: { enabled: false }
    }).render();
});
</script>
@endpush
