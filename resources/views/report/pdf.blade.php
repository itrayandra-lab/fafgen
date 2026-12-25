<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Komisi FAFGEN</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 0; }
  h1 { font-size: 20px; margin: 0 0 2px; color: #be123c; }
  .muted { color: #6b7280; }
  .box { border: 1px solid #e5e7eb; border-radius: 6px; padding: 14px; margin-top: 16px; }
  .total { background: #be123c; color: #fff; border-radius: 6px; padding: 16px; margin-top: 16px; }
  .total .n { font-size: 26px; font-weight: bold; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 7px 0; border-bottom: 1px solid #f3f4f6; }
  td.r { text-align: right; font-weight: bold; }
  .foot { margin-top: 24px; font-size: 10px; color: #9ca3af; }
</style>
</head>
<body>
  <h1>Laporan Komisi FAFGEN</h1>
  <div class="muted">{{ $affiliate->user->name }} · {{ $affiliate->tier === 'distributor' ? 'Distributor' : 'Affiliate' }} · kode {{ $affiliate->referral_code }}</div>
  <div class="muted">Periode {{ $period->label() }} {{ $closed ? '' : '(belum tutup buku, angka sementara)' }}</div>

  <div class="total">
    <div>{{ $closed ? 'Total komisi' : 'Perkiraan komisi' }}</div>
    <div class="n">{{ formatRupiah($total) }}</div>
    <div>Status: {{ $statusLabel }}</div>
  </div>

  <div class="box">
    <table>
      <tr><td>Penjualan lewat kamu ({{ $directCount }} pesanan)</td><td class="r">{{ formatRupiah($directSales) }}</td></tr>
      <tr><td>Komisi dari penjualanmu</td><td class="r">{{ formatRupiah($direct) }}</td></tr>
      @if($affiliate->tier === 'distributor' || $override > 0)
      <tr><td>Penjualan tim (dasar override)</td><td class="r">{{ formatRupiah($overrideSales) }}</td></tr>
      <tr><td>Override dari tim</td><td class="r">{{ formatRupiah($override) }}</td></tr>
      @endif
      @if($adjustment != 0)
      <tr><td>Penyesuaian (pesanan dibatalkan/refund)</td><td class="r">{{ formatRupiah($adjustment) }}</td></tr>
      @endif
      <tr><td><strong>Total</strong></td><td class="r">{{ formatRupiah($total) }}</td></tr>
    </table>
  </div>

  <div class="foot">Dibuat {{ $generatedAt }}. Angka sama dengan hasil tutup buku; komisi yang dibatalkan tidak dihitung.</div>
</body>
</html>
