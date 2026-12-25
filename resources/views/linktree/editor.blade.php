@extends('layouts.store')
@section('title', 'Linktree Editor')

@push('styles')
<style>
.lt-page{padding:30px 0 60px;min-height:80vh;background:#f8f9fa}
.lt-header{text-align:center;margin-bottom:30px}
.lt-header h2{font-size:22px;font-weight:800;color:#17140f;font-family:'Poppins',sans-serif}
.lt-header p{color:#888;font-size:13px;margin-top:4px}
.lt-preview-link{display:inline-block;background:#fff;border:1px solid #e0e0e0;padding:8px 20px;border-radius:30px;font-size:13px;color:#4a90d9;font-weight:600;margin-top:12px;text-decoration:none;transition:all .2s}
.lt-preview-link:hover{background:#4a90d9;color:#fff;border-color:#4a90d9}

/* Tabs */
.lt-tabs{display:flex;justify-content:center;gap:4px;margin-bottom:28px;background:#fff;border-radius:12px;padding:4px;border:1px solid #eee;max-width:400px;margin-left:auto;margin-right:auto}
.lt-tab{flex:1;padding:10px 16px;text-align:center;font-size:13px;font-weight:600;color:#888;border-radius:8px;cursor:pointer;transition:all .2s;border:none;background:none}
.lt-tab.active{background:#17140f;color:#fff}

/* Sections */
.lt-section{display:none;max-width:600px;margin:0 auto}
.lt-section.active{display:block}
.lt-card{background:#fff;border-radius:14px;padding:24px;margin-bottom:16px;border:1px solid #eee}
.lt-card-title{font-size:14px;font-weight:700;color:#17140f;margin-bottom:16px;display:flex;align-items:center;gap:8px}

/* Form */
.lt-field{margin-bottom:14px}
.lt-field label{font-size:12px;font-weight:600;color:#555;margin-bottom:5px;display:block}
.lt-field input,.lt-field select{width:100%;padding:11px 14px;border:1px solid #e0e0e0;border-radius:8px;font-size:13px;transition:border .2s}
.lt-field input:focus,.lt-field select:focus{border-color:#4a90d9;outline:none}
.lt-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* Template Picker */
.lt-templates{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.lt-tpl{border:2px solid #e0e0e0;border-radius:12px;padding:16px;text-align:center;cursor:pointer;transition:all .2s}
.lt-tpl:hover{border-color:#4a90d9}
.lt-tpl.selected{border-color:#4a90d9;background:#f0f7ff}
.lt-tpl-preview{width:100%;height:80px;border-radius:8px;margin-bottom:8px}
.lt-tpl-name{font-size:12px;font-weight:600;color:#17140f}

/* Color Picker */
.lt-color-row{display:flex;gap:10px;align-items:center}
.lt-color-input{width:44px;height:44px;border:2px solid #e0e0e0;border-radius:10px;cursor:pointer;padding:2px;overflow:hidden}
.lt-color-input input{width:100%;height:100%;border:none;cursor:pointer;border-radius:8px}
.lt-color-label{font-size:12px;color:#666}

/* Font Picker */
.lt-fonts{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.lt-font{border:2px solid #e0e0e0;border-radius:8px;padding:12px;text-align:center;cursor:pointer;transition:all .2s}
.lt-font:hover{border-color:#4a90d9}
.lt-font.selected{border-color:#4a90d9;background:#f0f7ff}
.lt-font-sample{font-size:16px;font-weight:600;margin-bottom:2px}
.lt-font-name{font-size:10px;color:#888}

/* Links List */
.lt-link-item{display:flex;align-items:center;gap:12px;padding:12px 14px;background:#f8f9fa;border-radius:10px;margin-bottom:8px;transition:all .2s}
.lt-link-item:hover{background:#f0f4ff}
.lt-link-item.inactive{opacity:0.4}
.lt-link-icon{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;flex-shrink:0}
.lt-link-info{flex:1;min-width:0}
.lt-link-info h5{font-size:13px;font-weight:600;margin:0;color:#17140f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lt-link-info small{font-size:11px;color:#999}
.lt-link-actions form{display:inline}
.lt-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 20px;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s}
.lt-btn-primary{background:#17140f;color:#fff}
.lt-btn-primary:hover{background:#1a252f}
.lt-btn-blue{background:#4a90d9;color:#fff}
.lt-btn-blue:hover{background:#3a7bc8}
.lt-btn-sm{padding:6px 10px;font-size:11px;border-radius:6px}
.lt-btn-ghost{background:none;border:1px solid #ddd;color:#666}
.lt-btn-ghost:hover{border-color:#17140f;color:#17140f}
.lt-btn-danger{background:#fee2e2;color:#dc3545;border:none}
.lt-btn-danger:hover{background:#dc3545;color:#fff}
.lt-btn-full{width:100%}

/* Alert */
.lt-alert{padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px}
.lt-alert-success{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}

@media(max-width:600px){
  .lt-row{grid-template-columns:1fr}
  .lt-templates{grid-template-columns:1fr}
  .lt-fonts{grid-template-columns:1fr 1fr}
  .lt-tabs{max-width:100%}
}
</style>
@endpush

@section('content')
<section class="lt-page">
  <div class="container">
  @include('fafra.member-banner', ['photo' => 'komunitas', 'group' => 'Jualan', 'first' => 'Halaman', 'second' => 'Tautanku', 'intro' => 'Susun halaman tautan pribadimu, lalu bagikan ke pelanggan.'])

    <div class="lt-header">
      <h2>🌐 Linktree Kamu</h2>
      <p>Buat halaman link personal — share ke followers kamu</p>
      <a href="{{ $page->public_url }}" target="_blank" class="lt-preview-link">👁 Lihat Halaman → {{ $page->public_url }}</a>
    </div>

    @if(session('success'))
    <div class="lt-alert lt-alert-success" style="max-width:600px;margin:0 auto 20px;">✅ {{ session('success') }}</div>
    @endif

    <!-- Tabs -->
    <div class="lt-tabs">
      <button class="lt-tab active" onclick="switchTab('tampilan')">🎨 Tampilan</button>
      <button class="lt-tab" onclick="switchTab('links')">🔗 Links</button>
      <button class="lt-tab" onclick="switchTab('sosmed')">📱 Sosmed</button>
    </div>

    <!-- TAB: Tampilan -->
    <div class="lt-section active" id="tab-tampilan">
      <form action="{{ route('affiliate.linktree.settings') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Profile -->
        <div class="lt-card">
          <div class="lt-card-title">👤 Profil</div>
          <div class="lt-row">
            <div class="lt-field">
              <label>Nama Tampilan</label>
              <input type="text" name="display_name" value="{{ $page->display_name }}" required placeholder="Nama kamu">
            </div>
            <div class="lt-field">
              <label>Tagline</label>
              <input type="text" name="tagline" value="{{ $page->tagline }}" placeholder="Contoh: Beauty Enthusiast">
            </div>
          </div>
          <div class="lt-field">
            <label>Foto Profil</label>
            <input type="file" name="avatar" accept="image/*" style="padding:8px;">
          </div>
        </div>

        <!-- Template -->
        <div class="lt-card">
          <div class="lt-card-title">🖼 Pilih Template</div>
          <div class="lt-templates">
            <label class="lt-tpl {{ $page->template === 'dark' ? 'selected' : '' }}">
              <input type="radio" name="template" value="dark" {{ $page->template === 'dark' ? 'checked' : '' }} style="display:none" onchange="this.closest('.lt-templates').querySelectorAll('.lt-tpl').forEach(t=>t.classList.remove('selected'));this.closest('.lt-tpl').classList.add('selected')">
              <div class="lt-tpl-preview" style="background:linear-gradient(135deg,#1a0a2e,#2d1b4e);"></div>
              <div class="lt-tpl-name">Dark Elegant</div>
            </label>
            <label class="lt-tpl {{ $page->template === 'light' ? 'selected' : '' }}">
              <input type="radio" name="template" value="light" {{ $page->template === 'light' ? 'checked' : '' }} style="display:none" onchange="this.closest('.lt-templates').querySelectorAll('.lt-tpl').forEach(t=>t.classList.remove('selected'));this.closest('.lt-tpl').classList.add('selected')">
              <div class="lt-tpl-preview" style="background:linear-gradient(135deg,#ffffff,#f8f9fa);border:1px solid #eee;"></div>
              <div class="lt-tpl-name">Light Clean</div>
            </label>
          </div>
        </div>

        <!-- Font -->
        <div class="lt-card">
          <div class="lt-card-title">✏️ Pilih Font</div>
          <div class="lt-fonts">
            @foreach(['default' => ['System', '-apple-system'], 'poppins' => ['Poppins', 'Poppins'], 'playfair' => ['Playfair', 'serif'], 'inter' => ['Inter', 'Inter']] as $key => [$label, $family])
            <label class="lt-font {{ $page->font === $key ? 'selected' : '' }}">
              <input type="radio" name="font" value="{{ $key }}" {{ $page->font === $key ? 'checked' : '' }} style="display:none" onchange="this.closest('.lt-fonts').querySelectorAll('.lt-font').forEach(t=>t.classList.remove('selected'));this.closest('.lt-font').classList.add('selected')">
              <div class="lt-font-sample" style="font-family:{{ $family }};">Aa</div>
              <div class="lt-font-name">{{ $label }}</div>
            </label>
            @endforeach
          </div>
        </div>

        <!-- Colors -->
        <div class="lt-card">
          <div class="lt-card-title">🎨 Warna</div>
          <div class="lt-row">
            <div class="lt-color-row">
              <div class="lt-color-input"><input type="color" name="accent_color" value="{{ $page->accent_color }}"></div>
              <div class="lt-color-label">Warna Aksen<br><small style="color:#aaa;">Tombol & highlight</small></div>
            </div>
            <div class="lt-color-row">
              <div class="lt-color-input"><input type="color" name="bg_color" value="{{ $page->bg_color }}"></div>
              <div class="lt-color-label">Background<br><small style="color:#aaa;">Warna latar</small></div>
            </div>
          </div>
        </div>

        <!-- Hidden social fields (will be filled from sosmed tab but submitted here) -->
        <input type="hidden" name="social_instagram" id="h_instagram" value="{{ $page->social_links['instagram'] ?? '' }}">
        <input type="hidden" name="social_tiktok" id="h_tiktok" value="{{ $page->social_links['tiktok'] ?? '' }}">
        <input type="hidden" name="social_youtube" id="h_youtube" value="{{ $page->social_links['youtube'] ?? '' }}">
        <input type="hidden" name="social_whatsapp" id="h_whatsapp" value="{{ $page->social_links['whatsapp'] ?? '' }}">

        <button type="submit" class="lt-btn lt-btn-primary lt-btn-full" style="margin-top:8px;">💾 Simpan Tampilan</button>
      </form>
    </div>

    <!-- TAB: Links -->
    <div class="lt-section" id="tab-links">

      <!-- Add Link -->
      <div class="lt-card">
        <div class="lt-card-title">➕ Tambah Link Baru</div>
        <form action="{{ route('affiliate.linktree.add-link') }}" method="POST">
          @csrf
          <div class="lt-field">
            <label>Tipe Link</label>
            <select name="type" id="linkType" onchange="toggleProductField()">
              <option value="store">🛍 Link ke FAFGEN</option>
              <option value="product">📦 Produk FAFGEN Tertentu</option>
              <option value="custom">🔗 Link Bebas (apapun)</option>
            </select>
          </div>
          <div class="lt-row">
            <div class="lt-field">
              <label>Judul</label>
              <input type="text" name="title" placeholder="Contoh: Serum Favorit Aku" required>
            </div>
            <div class="lt-field">
              <label>Deskripsi (opsional)</label>
              <input type="text" name="subtitle" placeholder="Wajib coba!">
            </div>
          </div>
          <div class="lt-field" id="urlField">
            <label>URL</label>
            <input type="url" name="url" placeholder="https://..." value="{{ url('/store') }}">
          </div>
          <div class="lt-field" id="productField" style="display:none;">
            <label>Pilih Produk</label>
            <select name="product_id">
              <option value="">— Pilih produk —</option>
              @foreach($products as $p)
              <option value="{{ $p->id }}">{{ Str::limit($p->name, 45) }} ({{ formatRupiah($p->price) }})</option>
              @endforeach
            </select>
          </div>
          <div class="lt-row">
            <div class="lt-field">
              <label>Icon</label>
              <select name="icon">
                <option value="fa-bag-shopping">🛍 Shopping Bag</option>
                <option value="fa-link">🔗 Link</option>
                <option value="fa-store">🏪 Store</option>
                <option value="fa-globe">🌐 Globe</option>
                <option value="fa-heart">❤️ Heart</option>
                <option value="fa-star">⭐ Star</option>
                <option value="fa-gift">🎁 Gift</option>
                <option value="fa-bolt">⚡ Bolt</option>
                <option value="fa-fire">🔥 Fire</option>
                <option value="fa-sparkles">✨ Sparkle</option>
              </select>
            </div>
            <div class="lt-field">
              <label>&nbsp;</label>
              <label style="display:flex;align-items:center;gap:8px;cursor:pointer;padding:11px 0;">
                <input type="checkbox" name="is_featured" value="1"> {{ __('messages.show_as_recommendation') }}
              </label>
            </div>
          </div>
          <button type="submit" class="lt-btn lt-btn-blue lt-btn-full">Tambah Link</button>
        </form>
      </div>

      <!-- Current Links -->
      <div class="lt-card">
        <div class="lt-card-title">🔗 Link Kamu ({{ $page->links->count() }})</div>
        @forelse($page->links as $link)
        <div class="lt-link-item {{ !$link->is_active ? 'inactive' : '' }}">
          <div class="lt-link-icon" style="background:{{ $link->icon_color }};">
            <i class="fa-solid {{ $link->icon }}"></i>
          </div>
          <div class="lt-link-info">
            <h5>{{ $link->title }} @if($link->is_featured)<span style="color:#c8956c;">⭐</span>@endif</h5>
            <small>{{ $link->type === 'product' ? '📦 Produk' : ($link->type === 'store' ? '🛍 Store' : '🔗 Custom') }}</small>
          </div>
          <div class="lt-link-actions">
            <form action="{{ route('affiliate.linktree.toggle-link', $link) }}" method="POST">
              @csrf
              <button type="submit" class="lt-btn lt-btn-sm lt-btn-ghost" title="{{ $link->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                {{ $link->is_active ? '👁' : '🚫' }}
              </button>
            </form>
            <form action="{{ route('affiliate.linktree.delete-link', $link) }}" method="POST" onsubmit="return confirm('{{ __('messages.linktree_confirm_delete') }}')">
              @csrf @method('DELETE')
              <button type="submit" class="lt-btn lt-btn-sm lt-btn-danger">🗑</button>
            </form>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:30px 0;color:#999;">
          <div style="font-size:32px;margin-bottom:8px;">🔗</div>
          <p style="font-size:13px;">{{ __('messages.no_links_yet') }}</p>
        </div>
        @endforelse
      </div>
    </div>

    <!-- TAB: Sosmed -->
    <div class="lt-section" id="tab-sosmed">
      <div class="lt-card">
        <div class="lt-card-title">📱 Social Media</div>
        <p style="font-size:12px;color:#888;margin-bottom:16px;">Icon sosmed akan muncul di bagian atas linktree kamu.</p>
        <div class="lt-field">
          <label>📸 Instagram</label>
          <input type="url" id="s_instagram" placeholder="https://instagram.com/username" value="{{ $page->social_links['instagram'] ?? '' }}" onchange="document.getElementById('h_instagram').value=this.value">
        </div>
        <div class="lt-field">
          <label>🎵 TikTok</label>
          <input type="url" id="s_tiktok" placeholder="https://tiktok.com/@username" value="{{ $page->social_links['tiktok'] ?? '' }}" onchange="document.getElementById('h_tiktok').value=this.value">
        </div>
        <div class="lt-field">
          <label>▶️ YouTube</label>
          <input type="url" id="s_youtube" placeholder="https://youtube.com/@channel" value="{{ $page->social_links['youtube'] ?? '' }}" onchange="document.getElementById('h_youtube').value=this.value">
        </div>
        <div class="lt-field">
          <label>💬 WhatsApp</label>
          <input type="text" id="s_whatsapp" placeholder="628xxxxxxxxxx" value="{{ $page->social_links['whatsapp'] ?? '' }}" onchange="document.getElementById('h_whatsapp').value=this.value">
        </div>
        <p style="font-size:11px;color:#aaa;margin-top:12px;">💡 Perubahan sosmed akan tersimpan saat kamu klik "Simpan Tampilan" di tab Tampilan.</p>
      </div>
    </div>

  </div>
</section>

@push('scripts')
<script>
function switchTab(tab) {
  document.querySelectorAll('.lt-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.lt-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('tab-' + tab).classList.add('active');
  event.target.classList.add('active');
}

function toggleProductField() {
  var type = document.getElementById('linkType').value;
  document.getElementById('productField').style.display = type === 'product' ? 'block' : 'none';
  document.getElementById('urlField').style.display = type === 'product' ? 'none' : 'block';
}
</script>
@endpush
@endsection
