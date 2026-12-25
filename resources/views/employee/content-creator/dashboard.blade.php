@extends('layouts.dashboard')
@section('no_header_shop', '1')
@section('title', 'Dashboard Karyawan')

@push('styles')
@include('partials.partner.styles')
<style>
.emp-tabs{display:flex;gap:8px;margin-bottom:10px}
.emp-tabs label{flex:1;text-align:center;padding:12px 6px;border:1.5px solid var(--border);border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;background:var(--surface)}
.emp-tabs input{position:absolute;opacity:0;pointer-events:none}
.emp-tabs input:checked + span{color:var(--primary)}
.emp-tabs label:has(input:checked){border-color:var(--primary);background:var(--primary-light)}
.emp-input{width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;background:var(--bg);outline:none}
.emp-input:focus{border-color:var(--primary)}
.emp-label{display:block;font-size:13px;font-weight:700;margin:12px 0 6px}
.emp-btn{width:100%;padding:13px;border:0;border-radius:12px;background:var(--primary);color:#fff;font-size:15px;font-weight:800;cursor:pointer;margin-top:12px}
.emp-err{color:#dc2626;font-size:12px;margin-top:4px}
.emp-notice{padding:10px 0;border-bottom:1px solid var(--border);font-size:13px;line-height:1.5}
.emp-notice:last-child{border-bottom:0}
.emp-notice.new{background:var(--primary-light);margin:0 -8px;padding:10px 8px;border-radius:10px}
</style>
@endpush

@section('content')
@php
  $user = auth()->user();
  $profileLink = function (?string $value, string $site) {
      $value = trim((string) $value);
      if ($value === '') { return null; }
      if (preg_match('#^https?://#i', $value)) { return $value; }
      $name = ltrim($value, '@');
      return $site === 'instagram' ? "https://instagram.com/{$name}" : "https://tiktok.com/@{$name}";
  };
  $igLink = $profileLink($creator->instagram_username, 'instagram');
  $ttLink = $profileLink($creator->tiktok_username, 'tiktok');
  $statusLabel = ['pending' => ['Menunggu tim', 'pending'], 'approved' => ['Disetujui, disiapkan', 'approved'], 'shipped' => ['Sudah bisa diambil', 'paid'], 'rejected' => ['Belum bisa dipenuhi', 'failed']];
@endphp

{{-- KARTU PENGGUNA --}}
<div class="user-card">
  <div class="avatar" style="background:linear-gradient(135deg,#a57c36,#765717);">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
  <div class="info">
    <div class="name">{{ $user->name }}</div>
    <div class="email">{{ $user->email }}</div>
    <div class="badge" style="background:#f3e9cf;color:#231c12;">💼 Karyawan · Content Creator</div>
  </div>
</div>

{{-- JATAH BELANJA --}}
<div class="dx-hero" id="tour-jatah" style="background:linear-gradient(135deg,#231c12,#a57c36);">
  <div class="label">Jatah belanja dengan harga karyawan bulan ini</div>
  <div class="amount">{{ $quota['left'] }} dari {{ $quota['limit'] }} transaksi</div>
  <div class="formula">
    @if($quota['left'] > 0)
      Kamu hemat <strong>{{ 100 - ($user->employeeProfile?->employee_rate ?? 60) }}%</strong> dari harga normal. Jatah kembali penuh tiap awal bulan.
    @else
      Jatah bulan ini sudah habis. Kamu tetap bisa belanja dengan harga normal, dan jatah kembali bulan depan.
    @endif
  </div>
  <a href="{{ route('shop.catalog') }}" style="display:inline-block;margin-top:12px;background:#fff;color:#231c12;font-weight:800;font-size:14px;padding:10px 18px;border-radius:12px;text-decoration:none;">🛍 Belanja sekarang</a>
</div>

{{-- KABAR UNTUKMU --}}
<div class="dx-card" id="tour-kabar">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
    <div class="dx-title">🔔 Kabar untukmu @if($unreadNotices > 0)<span class="dx-badge pending">{{ $unreadNotices }} baru</span>@endif</div>
    @if($unreadNotices > 0)
    <form action="{{ route('employee.content-creator.notices.read') }}" method="POST" style="margin:0;">
      @csrf
      <button type="submit" class="dx-btn" style="font-size:12px;">Tandai sudah dibaca</button>
    </form>
    @endif
  </div>
  <p class="dx-hint">Di sini muncul kabar dari tim FAFGEN: sampel disetujui, hadiah, dan lain-lain.</p>
  @forelse($notices as $n)
  <div class="emp-notice {{ is_null($n->read_at) ? 'new' : '' }}">
    <strong>{{ $n->data['title'] ?? 'Kabar' }}</strong><br>
    <span style="color:var(--text-soft);">{{ $n->data['message'] ?? '' }}</span>
    <div class="sub" style="font-size:11px;color:var(--text-soft);">{{ $n->created_at->diffForHumans() }}</div>
  </div>
  @empty
  <div class="dx-empty">Belum ada kabar. Kalau ada yang baru dari tim, muncul di sini.</div>
  @endforelse
</div>

{{-- HADIAH --}}
@if($myPrizes->isNotEmpty())
<div class="dx-card" style="border:2px solid #fbbf24;">
  <div class="dx-title">🏆 Hadiah yang kamu menangkan</div>
  @foreach($myPrizes as $p)
  <div class="dx-row">
    <div>
      <div style="font-weight:700;">{{ $p->period_type === 'yearly' ? 'Hadiah tahun' : 'Hadiah bulan' }} {{ $p->period_label }}</div>
      <div class="sub">🎁 {{ $p->prize_description }}</div>
    </div>
  </div>
  @endforeach
</div>
@endif
@include('partials.employee-prize-spotlight')

{{-- TAMBAH LINK KONTEN --}}
<div class="dx-card" id="tour-konten">
  <div class="dx-title">📹 Tambah link konten</div>
  <p class="dx-hint">Sudah posting video di TikTok atau Instagram? Tempel link-nya di sini lalu simpan. Tidak perlu menunggu persetujuan; tim FAFGEN otomatis diberi tahu.</p>
  <form action="{{ route('employee.content-creator.posts.store') }}" method="POST">
    @csrf
    <div class="emp-tabs">
      <label><input type="radio" name="platform" value="tiktok" {{ old('platform', 'tiktok') === 'tiktok' ? 'checked' : '' }}><span>🎵 TikTok</span></label>
      <label><input type="radio" name="platform" value="instagram" {{ old('platform') === 'instagram' ? 'checked' : '' }}><span>📷 Instagram</span></label>
      <label><input type="radio" name="platform" value="other" {{ old('platform') === 'other' ? 'checked' : '' }}><span>🔗 Lainnya</span></label>
    </div>
    <label class="emp-label" for="video_url">Link video</label>
    <input type="url" id="video_url" name="video_url" class="emp-input" placeholder="https://..." required value="{{ old('video_url') }}">
    @error('video_url')<div class="emp-err">{{ $message }}</div>@enderror
    @error('platform')<div class="emp-err">{{ $message }}</div>@enderror
    <label class="emp-label" for="caption">Catatan (boleh dikosongkan)</label>
    <input type="text" id="caption" name="caption" class="emp-input" maxlength="500" placeholder="Contoh: review serum minggu ini" value="{{ old('caption') }}">
    <button type="submit" class="emp-btn">Simpan link</button>
  </form>
</div>

{{-- KONTEN SAYA --}}
<div class="dx-card">
  <div class="dx-title">🗂 Konten saya ({{ $posts->count() }})</div>
  @forelse($posts as $post)
  <div class="dx-row">
    <div style="min-width:0;">
      <div style="font-weight:700;">{{ ['instagram' => '📷 Instagram', 'tiktok' => '🎵 TikTok'][$post->platform] ?? '🔗 Lainnya' }}</div>
      <a href="{{ $post->video_url }}" target="_blank" rel="noopener noreferrer" class="sub" style="word-break:break-all;">{{ \Illuminate\Support\Str::limit($post->video_url, 55) }}</a>
      @if($post->caption)<div class="sub">{{ $post->caption }}</div>@endif
      <div class="sub">{{ $post->created_at->format('d M Y') }}</div>
    </div>
    <form action="{{ route('employee.content-creator.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus link konten ini?')" style="margin:0;">
      @csrf @method('DELETE')
      <button type="submit" class="dx-btn" title="Hapus">Hapus</button>
    </form>
  </div>
  @empty
  <div class="dx-empty">Belum ada link konten. Tambahkan yang pertama di atas.</div>
  @endforelse
</div>

{{-- AJUKAN SAMPEL --}}
<div class="dx-card" id="tour-sampel">
  <div class="dx-title">📦 Minta sampel produk</div>
  <p class="dx-hint">Butuh produk untuk bahan video? Pilih produknya. Kamu bisa punya sampai <strong>{{ $maxSampleRequests }}</strong> pengajuan yang sedang berjalan (terpakai: <strong>{{ $activeSampleCount }}</strong>).</p>
  @if($activeSampleCount >= $maxSampleRequests)
    <div class="dx-callout info">Sudah {{ $maxSampleRequests }} pengajuan berjalan. Tunggu salah satunya selesai atau ditolak, baru bisa minta lagi.</div>
  @else
  <form action="{{ route('employee.content-creator.sample-requests.store') }}" method="POST">
    @csrf
    <label class="emp-label" for="product_id">Produk</label>
    <select id="product_id" name="product_id" class="emp-input" required>
      <option value="">Pilih produk</option>
      @foreach($products as $product)
      <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }} {{ $product->stock < 1 ? 'disabled' : '' }}>
        {{ $product->name }}{{ $product->stock < 1 ? ' (stok habis)' : '' }}
      </option>
      @endforeach
    </select>
    @error('product_id')<div class="emp-err">{{ $message }}</div>@enderror
    <div class="emp-hint" style="font-size:13px;color:#6b7280;margin:6px 0 4px">Tiap produk dapat 1 sampel.</div>
    <label class="emp-label" for="notes">Untuk video apa? (boleh dikosongkan)</label>
    <input type="text" id="notes" name="notes" class="emp-input" maxlength="500" value="{{ old('notes') }}">
    <button type="submit" class="emp-btn">Minta sampel</button>
  </form>
  @endif
</div>

{{-- RIWAYAT SAMPEL --}}
<div class="dx-card">
  <div class="dx-title">📋 Riwayat permintaan sampel</div>
  @forelse($requests as $req)
  @php [$label, $cls] = $statusLabel[$req->status] ?? [$req->status, 'pending']; @endphp
  <div class="dx-row">
    <div>
      <div style="font-weight:700;">{{ $req->product->name ?? '-' }} <span class="sub">× {{ $req->quantity }}</span></div>
      <div class="sub">{{ $req->created_at->format('d M Y') }}@if($req->admin_notes) · Catatan tim: {{ $req->admin_notes }}@endif</div>
    </div>
    <div style="text-align:right;">
      <span class="dx-badge {{ $cls }}">{{ $label }}</span>
      @if($req->status === 'pending')
      <form action="{{ route('employee.content-creator.sample-requests.destroy', $req) }}" method="POST" onsubmit="return confirm('Batalkan permintaan ini?')" style="margin:6px 0 0;">
        @csrf @method('DELETE')
        <button type="submit" class="dx-btn" style="font-size:12px;">Batalkan</button>
      </form>
      @endif
    </div>
  </div>
  @empty
  <div class="dx-empty">Belum ada permintaan sampel.</div>
  @endforelse
</div>

{{-- PROFIL --}}
<div class="dx-card">
  <div class="dx-title">👤 Akun media sosialmu</div>
  <div class="dx-row" style="border:0;">
    @if($ttLink)<a href="{{ $ttLink }}" target="_blank" rel="noopener noreferrer" class="dx-btn">🎵 TikTok</a>@endif
    @if($igLink)<a href="{{ $igLink }}" target="_blank" rel="noopener noreferrer" class="dx-btn">📷 Instagram</a>@endif
  </div>
</div>

{{-- CARA KERJA --}}
<div class="dx-card">
  <details class="dx-how">
    <summary>❓ Cara kerja, singkatnya</summary>
    <ul>
      <li><strong>Harga karyawan</strong> hanya berlaku saat kamu ada di mode Karyawan, sebanyak {{ $quota['limit'] }} transaksi tiap bulan. Setelah itu harga normal.</li>
      <li><strong>Link konten</strong> langsung tersimpan. Tidak perlu persetujuan, tim hanya diberi tahu.</li>
      <li><strong>Sampel</strong> diperiksa tim. Kalau disetujui stoknya disiapkan; kamu akan dapat kabar di kotak "Kabar untukmu".</li>
      <li><strong>Hadiah</strong> bulanan dan tahunan dipilih tim dari konten terbaik, lalu diumumkan di sini.</li>
      <li>Punya peran lain (misalnya affiliate)? Pindah lewat menu pilih mode di bagian atas. Harga karyawan tidak ikut ke peran lain.</li>
    </ul>
  </details>
</div>
@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('emp-dash-v1', [
  { popover: { title: 'Selamat datang di dashboard Karyawan', description: 'Kami tunjukkan bagian-bagian pentingnya. Anda bisa menutup tur kapan saja.' } },
  { element: '#tour-jatah', popover: { title: 'Jatah belanja Anda', description: 'Berapa kali lagi Anda bisa belanja dengan harga karyawan bulan ini. Kalau habis, tetap bisa belanja dengan harga normal.', side: 'bottom' } },
  { element: '#tour-kabar', popover: { title: 'Kabar untuk Anda', description: 'Kabar dari tim FAFGEN muncul di sini: sampel disetujui, hadiah, dan lainnya.', side: 'top' } },
  { element: '#tour-konten', popover: { title: 'Tambah link konten', description: 'Tempel link video TikTok atau Instagram Anda lalu simpan. Tidak perlu persetujuan.', side: 'top' } },
  { element: '#tour-sampel', popover: { title: 'Minta sampel produk', description: 'Butuh produk untuk bahan video? Pilih produk dan jumlahnya, tim akan memeriksa.', side: 'top' } },
  { popover: { title: 'Siap mulai', description: 'Butuh bantuan? Buka menu Panduan di bagian atas, atau tanya Raybot.' } }
]);
</script>
@endpush
