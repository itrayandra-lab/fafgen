<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Komisi Affiliate</title>
<style>
body{font-family:sans-serif;font-size:11px;color:#333;margin:20px}
h1{font-size:18px;margin-bottom:4px;color:#17140f}
.meta{color:#666;font-size:10px;margin-bottom:20px}
table{width:100%;border-collapse:collapse;margin-top:10px}
th{background:#17140f;color:#fff;padding:8px 6px;text-align:left;font-size:10px}
td{padding:6px;border-bottom:1px solid #eee;font-size:10px}
.total-row{background:#f8f9fa;font-weight:bold}
.badge{padding:2px 6px;border-radius:3px;font-size:9px;font-weight:bold}
.badge-pending{background:#fef3c7;color:#d97706}
.badge-approved{background:#dbeafe;color:#765717}
.badge-paid{background:#d1fae5;color:#765717}
.summary{margin-bottom:16px;padding:12px;background:#f8f9fa;border-radius:4px}
.summary span{margin-right:20px}
</style>
</head>
<body>
<h1>Laporan Komisi Affiliate — FAFGEN</h1>
<div class="meta">Dicetak: {{ $stats['generated_at'] }} | Total: {{ $stats['count'] }} transaksi</div>

<div class="summary">
<span><strong>Total Komisi:</strong> Rp {{ number_format($stats['total'], 0, ',', '.') }}</span>
</div>

<table>
<thead>
<tr><th>No</th><th>Affiliate</th><th>Order</th><th>Tipe</th><th>Base (Rp)</th><th>%</th><th>Komisi (Rp)</th><th>Status</th><th>Tanggal</th></tr>
</thead>
<tbody>
@foreach($commissions as $i => $c)
<tr>
<td>{{ $i + 1 }}</td>
<td>{{ $c->affiliate?->user?->name ?? '-' }}</td>
<td>{{ $c->order?->order_number ?? '-' }}</td>
<td>{{ ucfirst($c->commission_type ?? 'direct') }}</td>
<td>{{ number_format($c->order_total, 0, ',', '.') }}</td>
<td>{{ $c->commission_percent }}%</td>
<td>{{ number_format($c->commission_amount, 0, ',', '.') }}</td>
<td><span class="badge badge-{{ $c->status }}">{{ statusLabel($c->status) }}</span></td>
<td>{{ $c->created_at->format('d/m/Y') }}</td>
</tr>
@endforeach
</tbody>
</table>

<div style="margin-top:30px;text-align:center;color:#999;font-size:9px;">
&copy; {{ date('Y') }} FAFGEN Partner System — Confidential
</div>
</body>
</html>
