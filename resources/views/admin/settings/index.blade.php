@extends('admin.layouts.app')
@section('title', 'Pengaturan Toko')
@section('content')

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center p-3.5 rounded text-success bg-success-light dark:bg-success-dark-light mb-4">
        <span class="ltr:pr-2 rtl:pl-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="currentColor"/></svg></span>
        <span><strong class="ltr:mr-1 rtl:ml-1">{{ __('messages.success') }}!</strong>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="flex items-center p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light mb-4">
        <span class="ltr:pr-2 rtl:pl-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" fill="currentColor"/></svg></span>
        <span><strong class="ltr:mr-1 rtl:ml-1">{{ __('messages.error') }}!</strong>{{ $errors->first() }}</span>
    </div>
    @endif

    @php
        $sfLogoType    = addslashes(setting('store_logo_type', 'text'));
        $sfLogoText    = addslashes(setting('store_logo_text', 'FAFGEN'));
        $sfLogoUrl     = addslashes(setting('store_logo_url', '/store'));
        $sfLogoImage   = setting('store_logo_image') ? addslashes(asset('storage/' . setting('store_logo_image'))) : '';
        $sfTopBarShow  = setting('store_top_bar_show', '1') === '1' ? 'true' : 'false';
        $sfTopBarEmail = addslashes(setting('store_header_email', ''));
        $sfTopBarPhone = addslashes(setting('store_header_phone', ''));
        $sfTopBarWa    = addslashes(setting('store_header_wa_link', ''));
        $sfAboutLeftPreview = setting('store_about_image_left') ? addslashes(asset('storage/' . setting('store_about_image_left'))) : '';
        $sfAboutLeftHas = $sfAboutLeftPreview ? 'true' : 'false';
        $sfAboutRightPreview = setting('store_about_image_right') ? addslashes(asset('storage/' . setting('store_about_image_right'))) : '';
        $sfAboutRightHas = $sfAboutRightPreview ? 'true' : 'false';
        $navVisibilityJson = $navVisibilityJson ?? '{}';
        $customLinksJson = $customLinksJson ?? '[]';
    @endphp

    <div x-data="{
        logoType: '{{ $sfLogoType }}',
        logoText: '{{ $sfLogoText }}',
        logoUrl: '{{ $sfLogoUrl }}',
        topBarShow: {{ $sfTopBarShow }},
        topBarEmail: '{{ $sfTopBarEmail }}',
        topBarPhone: '{{ $sfTopBarPhone }}',
        topBarWa: '{{ $sfTopBarWa }}',
        navVisibility: {{ $navVisibilityJson }},
        customLinks: {{ $customLinksJson }},
        logoPreview: '{{ $sfLogoImage }}',
        logoHasImage: {{ $sfLogoImage ? 'true' : 'false' }},
        aboutLeftPreview: '{{ $sfAboutLeftPreview }}',
        aboutLeftHas: {{ $sfAboutLeftHas }},
        aboutRightPreview: '{{ $sfAboutRightPreview }}',
        aboutRightHas: {{ $sfAboutRightHas }},
        editingLink: null,
        editingChildren: [],

        saveTopBar() {
            const formData = new FormData();
            formData.append('settings', JSON.stringify([
                { key: 'store_logo_type', value: this.logoType, group: 'storefront' },
                { key: 'store_logo_text', value: this.logoText, group: 'storefront' },
                { key: 'store_logo_url', value: this.logoUrl, group: 'storefront' },
                { key: 'store_top_bar_show', value: this.topBarShow ? '1' : '0', group: 'storefront' },
                { key: 'store_header_email', value: this.topBarEmail, group: 'storefront' },
                { key: 'store_header_phone', value: this.topBarPhone, group: 'storefront' },
                { key: 'store_header_wa_link', value: this.topBarWa, group: 'storefront' },
            ]));
            formData.append('_token', document.querySelector('meta[name=csrf-token]').content);
            fetch('{{ route('admin.settings.update') }}', {
                method: 'PUT', body: formData,
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
            }).then(r => r.json()).then(res => {
                showToast('Logo & Top Bar berhasil disimpan!', 'success');
            }).catch(e => { console.error(e); showToast('Gagal menyimpan.', 'error'); });
        },

        saveNavVisibility() {
            const formData = new FormData();
            formData.append('visibility', JSON.stringify(this.navVisibility));
            formData.append('_token', document.querySelector('meta[name=csrf-token]').content);
            fetch('{{ route('admin.settings.nav-visibility') }}', {
                method: 'POST', body: formData,
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            }).then(r => r.json()).then(res => {
                if (res.success) showToast('Navigasi berhasil disimpan!', 'success');
            }).catch(() => showToast('Gagal menyimpan navigasi', 'error'));
        },

        addLink() {
            this.editingLink = { label: '', url: '', position: this.customLinks.length + 1, icon: '', active: true, children: [] };
            this.editingChildren = [];
        },

        editLink(link) {
            this.editingLink = { ...link };
            this.editingChildren = link.children ? [...link.children] : [];
        },

        saveLink() {
            if (!this.editingLink.label || !this.editingLink.url) { alert('Label dan URL wajib diisi'); return; }
            this.editingLink.children = this.editingChildren.filter(c => c.label && c.url);
            const idx = this.editingLink.idx;
            if (idx !== undefined) { this.customLinks[idx] = { ...this.editingLink }; }
            else { this.customLinks.push({ ...this.editingLink }); }
            this.saveLinks();
            this.editingLink = null;
            this.editingChildren = [];
        },

        removeLink(idx) { this.customLinks.splice(idx, 1); this.saveLinks(); },

        saveLinks() {
            const formData = new FormData();
            formData.append('links', JSON.stringify(this.customLinks));
            formData.append('_token', document.querySelector('meta[name=csrf-token]').content);
            fetch('{{ route('admin.settings.custom-links') }}', {
                method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: formData
            }).then(r => r.json()).then(res => {
                if (res.success) showToast('Custom links berhasil disimpan!', 'success');
            }).catch(() => showToast('Gagal menyimpan links', 'error'));
        },

        addChild() { this.editingChildren.push({ label: '', url: '' }); },
        removeChild(idx) { this.editingChildren.splice(idx, 1); }
    }">

        <div class="panel">
            <h5 class="font-semibold text-lg dark:text-white-light mb-5">Pengaturan Toko</h5>

            {{-- ===== SECTION: LOGO HEADER ===== --}}
            <div class="mb-8">
                <h4 class="font-bold text-base dark:text-white mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center text-sm">🖼</span>
                    Logo Header
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tipe Logo</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" x-model="logoType" value="text" class="accent-purple-600"> Teks
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" x-model="logoType" value="image" class="accent-purple-600"> Gambar
                            </label>
                        </div>
                    </div>
                    <div x-show="logoType === 'text'">
                        <label class="block text-sm font-medium mb-1">Nama Toko (Teks)</label>
                        <input type="text" x-model="logoText" class="form-input" placeholder="FAFGEN">
                    </div>
                </div>

                <div x-show="logoType === 'text'" class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <p class="text-xs text-gray-400 mb-2">Preview:</p>
                    <span class="text-xl font-extrabold tracking-wider" style="font-family:'Poppins',sans-serif;" x-text="logoText"></span>
                </div>

                <div x-show="logoType === 'image'">
                    <template x-if="logoHasImage">
                        <div class="relative mb-3 inline-block">
                            <img :src="logoPreview" class="h-16 max-w-[200px] object-contain rounded border">
                            <button type="button" @click="deleteImage('store_logo_image', 'logoPreview', 'logoHasImage')"
                                class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold hover:bg-red-600">×</button>
                        </div>
                    </template>
                    <template x-if="!logoHasImage">
                        <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center cursor-pointer hover:border-purple-500 transition-colors"
                             onclick="document.getElementById('logo-upload').click()">
                            <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-sm text-gray-400">Klik untuk upload logo</p>
                        </div>
                    </template>
                    <input type="file" id="logo-upload" class="hidden" accept="image/*"
                        @change="uploadImage($event, 'store_logo_image', 'logoPreview', 'logoHasImage')">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — maks 2MB</p>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium mb-1">Link Logo (URL)</label>
                    <input type="text" x-model="logoUrl" class="form-input" placeholder="/store">
                </div>
            </div>

            <hr class="border-[#ebedf2] dark:border-[#191e3a] my-6">

            {{-- ===== SECTION: TOP BAR ===== --}}
            <div class="mb-8">
                <h4 class="font-bold text-base dark:text-white mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center text-sm">📞</span>
                    Top Bar (Baris Atas)
                </h4>

                <div class="mb-4 flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="topBarShow" class="w-4 h-4 accent-blue-600"> Tampilkan Top Bar
                    </label>
                </div>

                <div x-show="topBarShow" class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" x-model="topBarEmail" class="form-input" placeholder="nama@domain.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">No. Telepon</label>
                        <input type="text" x-model="topBarPhone" class="form-input" placeholder="08xxxxxxxxxx">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Link WhatsApp</label>
                        <input type="url" x-model="topBarWa" class="form-input" placeholder="https://wa.me/628...">
                    </div>
                </div>

                <button type="button" @click="saveTopBar()" class="btn btn-primary btn-sm">
                    💾 Simpan Logo & Top Bar
                </button>
            </div>

            <hr class="border-[#ebedf2] dark:border-[#191e3a] my-6">

            {{-- ===== SECTION: ABOUT IMAGES ===== --}}
            <div class="mb-8">
                <h4 class="font-bold text-base dark:text-white mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-600 flex items-center justify-center text-sm">🖼</span>
                    Gambar Homepage (About Section)
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="border border-[#ebedf2] dark:border-[#191e3a] rounded-lg p-4">
                        <label class="block text-sm font-semibold mb-1">Gambar About (Kiri)</label>
                        <p class="text-xs text-gray-400 mb-3">Gambar di kiri, teks di kanan</p>
                        <template x-if="aboutLeftHas">
                            <div class="relative mb-3">
                                <img :src="aboutLeftPreview" class="w-full h-40 object-cover rounded-lg border">
                                <button type="button" @click="deleteImage('store_about_image_left', 'aboutLeftPreview', 'aboutLeftHas')"
                                    class="absolute top-2 right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold hover:bg-red-600">×</button>
                            </div>
                        </template>
                        <template x-if="!aboutLeftHas">
                            <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-green-500 transition-colors"
                                 onclick="document.getElementById('about-left-upload').click()">
                                <p class="text-sm text-gray-400">Klik upload</p>
                            </div>
                        </template>
                        <input type="file" id="about-left-upload" class="hidden" accept="image/*"
                            @change="uploadImage($event, 'store_about_image_left', 'aboutLeftPreview', 'aboutLeftHas')">
                    </div>

                    <div class="border border-[#ebedf2] dark:border-[#191e3a] rounded-lg p-4">
                        <label class="block text-sm font-semibold mb-1">Gambar About (Kanan)</label>
                        <p class="text-xs text-gray-400 mb-3">Teks di kiri, gambar di kanan</p>
                        <template x-if="aboutRightHas">
                            <div class="relative mb-3">
                                <img :src="aboutRightPreview" class="w-full h-40 object-cover rounded-lg border">
                                <button type="button" @click="deleteImage('store_about_image_right', 'aboutRightPreview', 'aboutRightHas')"
                                    class="absolute top-2 right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold hover:bg-red-600">×</button>
                            </div>
                        </template>
                        <template x-if="!aboutRightHas">
                            <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-green-500 transition-colors"
                                 onclick="document.getElementById('about-right-upload').click()">
                                <p class="text-sm text-gray-400">Klik upload</p>
                            </div>
                        </template>
                        <input type="file" id="about-right-upload" class="hidden" accept="image/*"
                            @change="uploadImage($event, 'store_about_image_right', 'aboutRightPreview', 'aboutRightHas')">
                    </div>
                </div>
            </div>

            <hr class="border-[#ebedf2] dark:border-[#191e3a] my-6">

            {{-- ===== SECTION: HEADER NAVIGATION ===== --}}
            <div class="mb-8">
                <h4 class="font-bold text-base dark:text-white mb-2 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 flex items-center justify-center text-sm">☰</span>
                    Header Navigation
                </h4>
                <p class="text-sm text-gray-500 mb-4">Pilih menu yang tampil di bagian atas toko. Menu yang dimatikan disembunyikan.</p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-4">
                    @foreach([
                        ['key' => 'home', 'label' => 'Beranda', 'icon' => '🏠'],
                        ['key' => 'koleksi', 'label' => 'Koleksi', 'icon' => '📦'],
                        ['key' => 'kontak', 'label' => 'Kontak', 'icon' => '📞'],
                        ['key' => 'jual_sekarang', 'label' => 'Gabung Dropshipper', 'icon' => '🛒'],
                        ['key' => 'join_affiliate', 'label' => 'Join Affiliate', 'icon' => '💰'],
                        ['key' => 'back_raylife', 'label' => '← FAFGEN AI', 'icon' => '🔗'],
                    ] as $navItem)
                    <label class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-[#ebedf2] dark:border-[#191e3a] cursor-pointer hover:border-indigo-400 transition-colors">
                        <input type="checkbox" x-model="navVisibility['{{ $navItem['key'] }}']" class="w-4 h-4 accent-indigo-600">
                        <span class="text-lg">{{ $navItem['icon'] }}</span>
                        <span class="flex-1 text-sm font-medium dark:text-white">{{ $navItem['label'] }}</span>
                    </label>
                    @endforeach
                </div>

                <button type="button" @click="saveNavVisibility()" class="btn btn-primary btn-sm">
                    💾 Simpan Navigasi
                </button>
            </div>

            <hr class="border-[#ebedf2] dark:border-[#191e3a] my-6">

            {{-- ===== SECTION: CUSTOM NAV LINKS ===== --}}
            <div>
                <h4 class="font-bold text-base dark:text-white mb-2 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/30 text-orange-600 flex items-center justify-center text-sm">🔗</span>
                    Custom Navigation Links
                </h4>
                <p class="text-sm text-gray-500 mb-4">Tambah link sendiri di menu utama toko.</p>

                <div class="space-y-2 mb-4" x-show="customLinks.length > 0">
                    <template x-for="(link, idx) in customLinks" :key="idx">
                        <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-[#ebedf2] dark:border-[#191e3a]">
                            <span class="text-lg" x-text="link.icon || '🔗'"></span>
                            <div class="flex-1">
                                <span class="font-semibold text-sm" x-text="link.label"></span>
                                <span class="text-xs text-gray-400 ml-2" x-text="link.url"></span>
                                <span x-show="link.children && link.children.length > 0" class="ml-2 text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full" x-text="link.children.length + ' sub'"></span>
                            </div>
                            <span class="text-xs text-gray-400">#<span x-text="link.position"></span></span>
                            <span x-show="!link.active" class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded">Nonaktif</span>
                            <button type="button" @click="editLink({...link, idx})" class="text-blue-500 hover:text-blue-700 text-xs font-medium px-2">✏️</button>
                            <button type="button" @click="removeLink(idx)" class="text-red-500 hover:text-red-700 text-xs font-medium px-2">🗑️</button>
                        </div>
                    </template>
                </div>

                <div x-show="customLinks.length === 0" class="text-center py-8 text-gray-400 text-sm border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-lg mb-4">
                    Belum ada custom link. Klik tombol "+ Tambah Link" di bawah.
                </div>

                <button type="button" @click="addLink()" class="btn btn-outline-primary btn-sm mb-4">
                    + Tambah Link
                </button>

                {{-- Add/Edit Modal --}}
                <div x-show="editingLink !== null" x-cloak class="fixed inset-0 bg-black/40 z-[9999] flex items-center justify-center p-4"
                     @click.self="editingLink = null">
                    <div class="bg-white dark:bg-[#1e2533] rounded-xl shadow-2xl w-full max-w-lg p-6" @click.stop>
                        <h3 class="font-bold text-lg mb-4" x-text="editingLink && editingLink.idx !== undefined ? '✏️ Edit Link' : '➕ Tambah Link'"></h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-3 gap-3">
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium mb-1">Label <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="editingLink.label" class="form-input" placeholder="Nama Link">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Icon</label>
                                    <select x-model="editingLink.icon" class="form-input text-lg">
                                        <option value="">—</option>
                                        @foreach(['🎁'=>'Promo','📖'=>'Artikel','🏷️'=>'Diskon','📦'=>'Produk','⭐'=>'Favorit','💡'=>'Tips','🛡️'=>'Garansi','🚚'=>'Pengiriman','💬'=>'Review','📱'=>'Apps','🏪'=>'Outlet','📰'=>'News','🔔'=>'Promo','❤️'=>'Brand','✨'=>'New'] as $icon => $label)
                                        <option value="{{ $icon }}">{{ $icon }} {{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">URL <span class="text-red-500">*</span></label>
                                <input type="text" x-model="editingLink.url" class="form-input" placeholder="/page atau https://...">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Posisi</label>
                                    <input type="number" x-model="editingLink.position" class="form-input" min="1" placeholder="1">
                                </div>
                                <div class="flex items-center gap-2 pt-6">
                                    <input type="checkbox" x-model="editingLink.active" id="linkActiveToggle" class="w-4 h-4 accent-green-600">
                                    <label for="linkActiveToggle" class="text-sm cursor-pointer">Aktif</label>
                                </div>
                            </div>

                            {{-- Sub-links --}}
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="text-sm font-medium">Sub-links (Dropdown)</label>
                                    <button type="button" @click="addChild()" class="text-xs text-blue-500 hover:text-blue-700 font-semibold">+ Tambah Sub</button>
                                </div>
                                <template x-for="(child, cIdx) in editingChildren" :key="cIdx">
                                    <div class="flex items-center gap-2 mb-2">
                                        <input type="text" x-model="child.label" class="form-input flex-1 text-sm" placeholder="Label sub">
                                        <input type="text" x-model="child.url" class="form-input flex-1 text-sm" placeholder="URL sub">
                                        <button type="button" @click="removeChild(cIdx)" class="text-red-400 hover:text-red-600 text-xs">×</button>
                                    </div>
                                </template>
                                <p x-show="editingChildren.length === 0" class="text-xs text-gray-400">Klik "+ Tambah Sub" untuk bikin dropdown</p>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <button type="button" @click="editingLink = null" class="btn btn-outline-secondary">Batal</button>
                            <button type="button" @click="saveLink()" class="btn btn-primary">💾 Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function showToast(msg, type) {
            const el = document.createElement('div');
            el.className = 'flex items-center p-3.5 rounded text-white fixed top-4 right-4 z-[99999] shadow-lg ' + (type === 'success' ? 'bg-green-500' : 'bg-red-500');
            el.innerHTML = '<span class="ltr:mr-2 rtl:ml-2 font-semibold">' + (type === 'success' ? '✓' : '✗') + '</span><span>' + msg + '</span>';
            document.body.appendChild(el);
            setTimeout(() => el.remove(), 4000);
        }

        function uploadImage(event, key, previewVar, hasImageVar) {
            const file = event.target.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('key', key);
            formData.append('image', file);
            formData.append('_token', document.querySelector('meta[name=csrf-token]').content);
            fetch('{{ route('admin.settings.upload-image') }}', {
                method: 'POST', body: formData,
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            }).then(r => r.json()).then(res => {
                if (res.success) {
                    const alpine = document.querySelector('[x-data]').__x.$data;
                    alpine[previewVar] = res.url;
                    alpine[hasImageVar] = true;
                    showToast('Gambar berhasil diupload!', 'success');
                }
            }).catch(e => showToast('Gagal upload gambar.', 'error'));
        }

        function deleteImage(key, previewVar, hasImageVar) {
            if (!confirm('Hapus gambar ini?')) return;
            const formData = new FormData();
            formData.append('key', key);
            formData.append('_token', document.querySelector('meta[name=csrf-token]').content);
            fetch('{{ route('admin.settings.delete-image') }}', {
                method: 'POST', body: formData,
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            }).then(r => r.json()).then(() => {
                const alpine = document.querySelector('[x-data]').__x.$data;
                alpine[previewVar] = '';
                alpine[hasImageVar] = false;
                showToast('Gambar dihapus.', 'success');
            }).catch(() => showToast('Gagal hapus gambar.', 'error'));
        }
        </script>

    </div>
@endsection
