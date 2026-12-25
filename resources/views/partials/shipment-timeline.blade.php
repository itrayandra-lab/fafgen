{{-- Perjalanan paket otomatis. Variabel: $order, $trackUrl. Dimuat setelah halaman tampil agar tidak memperlambat. --}}
@php $boxId = 'trackBox' . $order->id; @endphp
<div id="{{ $boxId }}" style="margin-top:15px;padding:16px;background:#f8f1de;border-radius:12px;border:1px solid #bbf7d0;">
  <div style="font-size:13px;font-weight:700;color:#166534;margin-bottom:8px;">📦 Perjalanan paketmu</div>

  <div style="background:#fff;padding:12px;border-radius:10px;margin-bottom:10px;">
    <div style="font-size:12px;color:#6b7280;">Nomor resi · {{ strtoupper($order->shipping_courier) }} {{ $order->shipping_service }}</div>
    <div style="font-family:monospace;font-size:16px;font-weight:800;color:#166534;word-break:break-all;">{{ $order->shipping_awb }}</div>
  </div>

  <div data-role="status" style="font-size:15px;font-weight:800;color:#14532d;">Mengecek posisi paket…</div>
  <div data-role="note" style="font-size:12px;color:#6b7280;margin:4px 0 8px;"></div>
  <ol data-role="events" style="list-style:none;margin:0;padding:0;"></ol>

  @if($order->tracking_url)
  <a href="{{ $order->tracking_url }}" target="_blank" rel="noopener" style="display:block;text-align:center;margin-top:10px;padding:10px;border-radius:10px;background:#16a34a;color:#fff;font-weight:700;font-size:13px;text-decoration:none;">Cek di situs kurir</a>
  @endif
</div>

<script>
(function () {
  var box = document.getElementById(@json($boxId));
  if (!box) return;
  var status = box.querySelector('[data-role=status]');
  var note = box.querySelector('[data-role=note]');
  var list = box.querySelector('[data-role=events]');

  fetch(@json($trackUrl), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
    .then(function (r) { return r.json(); })
    .then(function (d) {
      if (!d.ok) {
        status.textContent = 'Info perjalanan belum tersedia';
        note.textContent = d.message || '';
        return;
      }
      status.textContent = (d.delivered ? '✅ ' : '🚚 ') + d.status;
      note.textContent = d.receiver ? 'Diterima oleh: ' + d.receiver : '';
      list.innerHTML = '';
      (d.events || []).slice(0, 12).forEach(function (e, i) {
        var li = document.createElement('li');
        li.style.cssText = 'padding:8px 0 8px 18px;border-left:2px solid ' + (i === 0 ? '#16a34a' : '#d1d5db') + ';position:relative;font-size:13px;line-height:1.5;';
        var dot = document.createElement('span');
        dot.style.cssText = 'position:absolute;left:-6px;top:12px;width:10px;height:10px;border-radius:50%;background:' + (i === 0 ? '#16a34a' : '#9ca3af') + ';';
        var t = document.createElement('div');
        t.style.cssText = 'font-weight:' + (i === 0 ? '700' : '500') + ';color:#111827;';
        t.textContent = e.description;
        var m = document.createElement('div');
        m.style.cssText = 'font-size:11px;color:#6b7280;';
        m.textContent = [e.date, e.time, e.city].filter(Boolean).join(' · ');
        li.appendChild(dot); li.appendChild(t); li.appendChild(m);
        list.appendChild(li);
      });
    })
    .catch(function () {
      status.textContent = 'Info perjalanan belum tersedia';
      note.textContent = 'Coba muat ulang halaman ini sebentar lagi.';
    });
})();
</script>
