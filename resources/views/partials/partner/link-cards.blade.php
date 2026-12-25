{{--
  Kartu link untuk dibagikan.
  Variabel: $links (shop, product_pattern, code, invite), $products (name, slug).
  Link belanja = pelanggan membeli, tercatat sebagai penjualanmu. Link undangan (distributor) = calon anggota tim.
--}}
<div class="dx-card" id="tour-link">
  <div class="dx-title">🛒 Link Belanja</div>
  <p class="dx-hint">Bagikan ke pelanggan yang mau membeli. Semua pembelian lewat link ini tercatat sebagai penjualanmu selama 30 hari sejak link diklik.</p>

  <div class="dx-copy">
    <input type="text" id="dxShopLink" value="{{ $links['shop'] }}" readonly onclick="this.select()">
    <button type="button" class="dx-btn" onclick="dxCopy('dxShopLink')">Salin</button>
    <button type="button" class="dx-btn wa" onclick="dxWhatsApp('dxShopLink', 'Halo! Belanja produk FAFGEN lewat link ini ya:')">WhatsApp</button>
  </div>

  <div class="dx-sub">Mau mempromosikan satu produk saja?</div>
  <select class="dx-select" id="dxProductPick" onchange="dxProductLink()">
    <option value="">— Pilih produk —</option>
    @foreach($products as $p)
    <option value="{{ $p['slug'] }}" data-name="{{ $p['name'] }}">{{ $p['name'] }}</option>
    @endforeach
  </select>
  <div class="dx-copy" id="dxProductBox" style="display:none;">
    <input type="text" id="dxProductLink" readonly onclick="this.select()">
    <button type="button" class="dx-btn" onclick="dxCopy('dxProductLink')">Salin</button>
    <button type="button" class="dx-btn wa" onclick="dxWhatsApp('dxProductLink', dxProductText())">WhatsApp</button>
  </div>
</div>

@if(!empty($links['invite']))
<div class="dx-card invite" id="tour-invite">
  <div class="dx-title">👥 Link Undangan Tim</div>
  <p class="dx-hint">
    Link ini <strong>berbeda</strong> dari link belanja. Kirim ke orang yang ingin kamu ajak menjadi affiliate. Setelah mereka daftar lewat link ini,
    mereka otomatis masuk ke timmu dan kamu mendapat override dari penjualan mereka.
  </p>
  <div class="dx-copy">
    <input type="text" id="dxInviteLink" value="{{ $links['invite'] }}" readonly onclick="this.select()">
    <button type="button" class="dx-btn" onclick="dxCopy('dxInviteLink')">Salin</button>
    <button type="button" class="dx-btn wa" onclick="dxWhatsApp('dxInviteLink', 'Halo! Yuk gabung jadi affiliate FAFGEN bersama saya, daftar lewat link ini:')">WhatsApp</button>
  </div>
  <p class="dx-hint" style="margin-top:8px;">
    Kalau calon anggota tidak memakai link, mereka bisa mengisi <strong>Kode Undangan Tim</strong> kamu:
    <strong>{{ \Illuminate\Support\Str::afterLast($links['invite'], '/') }}</strong>
  </p>
</div>
@endif

<script>
const DX_PRODUCT_PATTERN = @json($links['product_pattern']);

function dxCopy(id) {
  const el = document.getElementById(id);
  if (!el || !el.value) return;
  el.select();
  const done = () => showToast('Link berhasil disalin', 'success');
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(el.value).then(done, () => { document.execCommand('copy'); done(); });
  } else {
    document.execCommand('copy');
    done();
  }
}

function dxWhatsApp(id, text) {
  const el = document.getElementById(id);
  if (!el || !el.value) return;
  window.open('https://wa.me/?text=' + encodeURIComponent(text + ' ' + el.value), '_blank', 'noopener');
}

function dxProductLink() {
  const select = document.getElementById('dxProductPick');
  const box = document.getElementById('dxProductBox');
  if (!select.value) { box.style.display = 'none'; return; }
  document.getElementById('dxProductLink').value = DX_PRODUCT_PATTERN.replace('__SLUG__', encodeURIComponent(select.value));
  box.style.display = 'flex';
}

function dxProductText() {
  const select = document.getElementById('dxProductPick');
  const name = select.options[select.selectedIndex]?.dataset.name || 'produk FAFGEN';
  return 'Halo! Lihat ' + name + ' di FAFGEN lewat link ini ya:';
}
</script>
