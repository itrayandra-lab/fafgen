{{--
  Riwayat komisi per periode yang sudah ditutup. Variabel: $history (period, amount, status, status_label), $closing (tanggal tutup buku berikutnya).
--}}
<div class="dx-card" id="tour-riwayat">
  <div class="dx-title">📒 Riwayat Komisi</div>
  <p class="dx-hint">Komisi dihitung dan ditutup tiap tanggal 26. Setelah itu admin menyetujui, lalu ditransfer ke rekeningmu.</p>

  @forelse($history as $row)
  <div class="dx-row">
    <div>
      <div style="font-weight:700;">{{ $row['period'] }}</div>
      <div class="sub">{{ formatRupiah($row['amount']) }}</div>
    </div>
    <span class="dx-badge {{ $row['status'] }}">{{ $row['status_label'] }}</span>
  </div>
  @empty
  <div class="dx-empty">
    Belum ada komisi yang ditutup.<br>
    Penutupan pertama pada <strong>{{ $closing }}</strong>. Setelah itu hasilnya muncul di sini.
  </div>
  @endforelse
</div>
