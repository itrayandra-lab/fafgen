<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ __('messages.my_addresses') ?? 'My Addresses' }} - FAFGEN</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    * { box-sizing: border-box; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
    .container-custom { max-width: 800px; margin: 0 auto; padding: 20px; }
    .page-title { font-size: 20px; font-weight: 700; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    .btn-add { background: #ee4d2d; color: #fff; padding: 10px 24px; border-radius: 4px; text-decoration: none; font-weight: 600; font-size: 14px; border: none; cursor: pointer; }
    .btn-add:hover { background: #dd3d1d; color: #fff; text-decoration: none; }
    .address-card { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 15px; position: relative; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .badge-default { position: absolute; top: 15px; right: 15px; background: #ee4d2d; color: #fff; font-size: 11px; padding: 4px 12px; border-radius: 20px; font-weight: 600; }
    .address-info { flex: 1; }
    .address-name { font-size: 16px; font-weight: 600; margin-bottom: 5px; }
    .address-phone { color: #666; margin-bottom: 8px; }
    .address-text { color: #444; line-height: 1.6; margin-bottom: 10px; }
    .address-meta { font-size: 12px; color: #888; }
    .address-actions { margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; display: flex; gap: 10px; flex-wrap: wrap; }
    .btn-sm { padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 13px; border: 1px solid #ddd; background: #fff; }
    .btn-sm:hover { background: #f5f5f5; }
    .btn-sm.btn-default { color: #666; }
    .btn-sm.btn-edit { color: #333; }
    .btn-sm.btn-delete { color: #c62828; }
    .btn-sm.btn-default.active { background: #ee4d2d; color: #fff; border-color: #ee4d2d; }
    .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px; color: #2e7d32; font-weight: 600; }
    .empty-state { background: #fff; border-radius: 8px; padding: 60px; text-align: center; }
    .empty-state img { width: 100px; opacity: 0.5; margin-bottom: 20px; }
    .empty-state h3 { font-size: 18px; color: #333; margin-bottom: 10px; }
    .empty-state p { color: #888; margin-bottom: 20px; }
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; }
    .modal-content { background: #fff; width: 95%; max-width: 600px; max-height: 90vh; overflow-y: auto; border-radius: 8px; }
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .modal-title { font-size: 18px; font-weight: 700; margin: 0; }
    .modal-close { background: none; border: none; font-size: 24px; cursor: pointer; color: #888; }
    .modal-body { padding: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
    .form-control { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
    .form-control:focus { outline: none; border-color: #ee4d2d; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .btn-group { display: flex; gap: 12px; margin-top: 20px; }
    .btn-cancel { flex: 1; padding: 14px; background: #fff; border: 1px solid #ddd; color: #333; border-radius: 4px; cursor: pointer; font-weight: 600; }
    .btn-save { flex: 1; padding: 14px; background: #ee4d2d; border: none; color: #fff; border-radius: 4px; cursor: pointer; font-weight: 600; }
    .btn-cancel:hover { background: #f5f5f5; }
    .btn-save:hover { background: #dd3d1d; }
    .checkbox-label { display: flex; align-items: center; gap: 10px; cursor: pointer; }
    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
      .page-title { flex-direction: column; align-items: flex-start; gap: 10px; }
    }
  </style>
@if(\App\Services\Fafra\Plan::enabled())
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500;1,600&family=Nunito:wght@300..900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
  <link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
  <link href="{{ asset('css/fafra-member.css') }}?v={{ filemtime(public_path('css/fafra-member.css')) }}" rel="stylesheet">
@endif
</head>
<body @if(\App\Services\Fafra\Plan::enabled()) class="has-side" @endif>
@if(\App\Services\Fafra\Plan::enabled())
  @include('partials.member-side')
@endif

<div class="container-custom">
  @include('fafra.member-banner', ['photo' => 'flatlay', 'group' => 'Akun', 'first' => 'Alamat', 'second' => 'Kirim', 'intro' => 'Simpan alamat supaya checkout lebih cepat.'])
  <div style="margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
    <a href="{{ route('checkout.index') }}" style="color:#666;text-decoration:none;font-size:14px;">← {{ __('messages.back_to_checkout') ?? 'Back to Checkout' }}</a>
    <a href="{{ route('profile.index') }}" style="color:#666;text-decoration:none;font-size:14px;">{{ __('messages.profile') }} →</a>
  </div>

  @if(session('success'))
  <div class="alert-success">
    {{ session('success') }}
  </div>
  @endif

  @if(session('error'))
  <div class="alert-success" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5;">{{ session('error') }}</div>
  @endif
  @if($errors->any())
  <div class="alert-success" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5;">{{ $errors->first() }}</div>
  @endif

  <div class="page-title">
    <span>{{ __('messages.address_list') ?? 'Address List' }} ({{ $addresses->count() }} dari {{ $max }})</span>
    @if($addresses->count() < $max)
    <button class="btn-add" onclick="openAddModal()">+ {{ __('messages.add_address') ?? 'Add Address' }}</button>
    @else
    <span style="font-size:13px;color:#92400e;">Sudah penuh. Ubah atau hapus salah satu untuk menambah.</span>
    @endif
  </div>

  @if($addresses->isEmpty())
  <div class="empty-state">
    <img src="https://deo.shopeemobile.com/shopee/upload-fms/2022/04/15/9d2783e79950416516f9e3f16a63b4571.png" alt="">
    <h3>{{ __('messages.no_addresses') }}</h3>
    <p>{{ __('messages.add_address_desc') ?? 'Add a new address for faster checkout' }}</p>
    <button class="btn-add" onclick="openAddModal()">+ {{ __('messages.add_address') ?? 'Add Address' }}</button>
  </div>
  @else
  @foreach($addresses as $addr)
  <div class="address-card">
    @if($addr->is_default)
    <span class="badge-default">{{ __('messages.default') ?? 'Default' }}</span>
    @endif

    <div class="address-info">
      <div class="address-name">{{ $addr->recipient_name }}</div>
      <div class="address-phone">{{ $addr->phone }}</div>
      <div class="address-text">
        {{ $addr->street ?: $addr->address }}@if($addr->street && $addr->address) <em style="color:#888;">(patokan: {{ $addr->address }})</em>@endif<br>
        @if($addr->village){{ __('messages.address_kel') ?? 'Kel.' }} {{ $addr->village }}, @endif
        @if($addr->district){{ __('messages.address_kec') ?? 'Kec.' }} {{ $addr->district }}, @endif
        {{ $addr->city_name ?? $addr->city ?? '' }}, {{ $addr->province_name ?? $addr->province ?? '' }} {{ $addr->postal_code ?? '' }}
      </div>
      @if($addr->notes)
      <div class="address-meta"><em>{{ __('messages.address_notes') }} {{ $addr->notes }}</em></div>
      @endif
    </div>

    <div class="address-actions">
      @if(!$addr->is_default)
      <form action="{{ route('profile.addresses.set-default', $addr->id) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn-sm btn-default">{{ __('messages.set_as_default') ?? 'Set as Default' }}</button>
      </form>
      @endif
      <button onclick="openEditModal({{ $addr->id }})" class="btn-sm btn-edit">{{ __('messages.admin_edit') }}</button>
      <form action="{{ route('profile.addresses.delete', $addr->id) }}" method="POST" style="display:inline;" onsubmit='return confirm(@json(__('messages.address_confirm_delete')))'>
        @csrf
        @method('DELETE')
          <button type="submit" class="btn-sm btn-delete">{{ __('messages.admin_delete') }}</button>
      </form>
    </div>
  </div>
  @endforeach
  @endif
</div>

<!-- Modal Add/Edit -->
<div class="modal-overlay" id="addressModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title" id="modalTitle">{{ __('messages.add_address') ?? 'Add Address' }}</h3>
      <button class="modal-close" onclick="closeModal()">&times;</button>
    </div>
    <form id="addressForm" method="POST" action="{{ route('profile.addresses.store') }}">
      @csrf
      <input type="hidden" name="_method" id="formMethod" value="POST">

      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">{{ __('messages.address_label') ?? 'Address Label' }}</label>
          <select name="label" id="labelSelect" class="form-control" required>
            <option value="Rumah">{{ __('messages.address_label_home') }}</option>
            <option value="Kantor">{{ __('messages.address_label_office') }}</option>
            <option value="Apartemen">{{ __('messages.address_label_apartment') }}</option>
            <option value="Lainnya">{{ __('messages.address_label_other') }}</option>
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">{{ __('messages.recipient_name') ?? 'Recipient Name' }} *</label>
            <input type="text" name="recipient_name" id="recipient_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">{{ __('messages.phone') ?? 'Phone Number' }} *</label>
            <input type="text" name="phone" id="phone" class="form-control" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">{{ __('messages.province') }} *</label>
          <select name="province" id="province-select-modal" class="form-control" required>
            <option value="">{{ __('messages.select_province') }}</option>
          </select>
          <input type="hidden" name="province_name" id="province-name-modal" value="">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">{{ __('messages.city') }} / {{ __('messages.district') ?? 'Kabupaten' }} *</label>
            <select name="city" id="city-select-modal" class="form-control" required disabled>
              <option value="">{{ __('messages.select_city') }}</option>
            </select>
            <input type="hidden" name="city_name" id="city-name-modal" value="">
          </div>
          <div class="form-group">
            <label class="form-label">{{ __('messages.district') ?? 'Kecamatan' }} *</label>
            <select name="district" id="district-select-modal" class="form-control" required disabled>
              <option value="">{{ __('messages.select_district') }}</option>
            </select>
            <input type="hidden" name="district_name" id="district-name-modal" value="">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">{{ __('messages.village') ?? 'Village' }} / {{ __('messages.district') ?? 'Desa' }}</label>
            <select name="village" id="village-select-modal" class="form-control" disabled>
              <option value="">{{ __('messages.select_village') ?? 'Select Village' }}</option>
            </select>
            <input type="hidden" name="village_name" id="village-name-modal" value="">
          </div>
          <div class="form-group">
            <label class="form-label">{{ __('messages.postal_code') }}</label>
            <input type="text" name="postal_code" id="postal-code-modal" class="form-control" readonly>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Alamat jalan *</label>
          <textarea name="street" id="street-text" rows="2" class="form-control" placeholder="Nama jalan, nomor rumah, RT/RW" required></textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Patokan (boleh dikosongkan)</label>
          <input type="text" name="address" id="address-text" class="form-control" maxlength="255" placeholder="Contoh: dekat masjid, pagar hijau">
        </div>

        <div class="form-group">
          <label class="form-label">{{ __('messages.courier_note') ?? 'Note for Courier' }}</label>
          <input type="text" name="notes" id="notes" class="form-control" placeholder="{{ __('messages.landmark_placeholder') ?? 'Example: Near traffic light' }}">
        </div>

        <div class="form-group">
          <label class="checkbox-label">
            <input type="checkbox" name="is_default" id="is_default" value="1">
            <span>{{ __('messages.set_as_default_address') ?? 'Set as default address' }}</span>
          </label>
        </div>

        <div class="btn-group">
          <button type="button" class="btn-cancel" onclick="closeModal()">{{ __('messages.cancel') }}</button>
          <button type="submit" class="btn-save">{{ __('messages.save') }}</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
var modalAddresses = @json($addresses);
var provincesData = []; // Store provinces for edit
var editMode = false;

var i18n = {
    selectProvince: "{{ __('messages.shipping_select_province') }}",
    selectCity: "{{ __('messages.shipping_select_city') }}",
    selectDistrict: "{{ __('messages.shipping_select_district') }}",
    selectVillage: "{{ __('messages.shipping_select_kelurahan') }}",
    loading: "{{ __('messages.shipping_loading') }}",
    addAddress: "{{ __('messages.address_add') }}",
    editAddress: "{{ __('messages.address_edit') }}",
};

// Strip prefixes for matching
function stripPrefix(text) {
    return (text || '').toLowerCase()
        .replace(/\b(kabupaten|kota|kab|kot)\b/gi, '')
        .replace(/\s+/g, ' ')
        .trim();
}

function findOptionMatch(options, searchText) {
    if (!searchText) return null;
    var stripped = stripPrefix(searchText);
    for (var i = 0; i < options.length; i++) {
        var optStripped = stripPrefix(options[i].text || options[i].label);
        // Check if text matches
        if (options[i].text === searchText || options[i].label === searchText) {
            return options[i];
        }
        // Fuzzy match
        if (optStripped.includes(stripped) || stripped.includes(optStripped)) {
            return options[i];
        }
    }
    return null;
}

// Load provinces and store for later use
fetch('{{ route("shipping.provinces") }}')
    .then(r => r.json())
    .then(data => {
        provincesData = data;
        var provSelect = document.getElementById('province-select-modal');
        provSelect.innerHTML = '<option value="">' + i18n.selectProvince + '</option>';
        data.forEach(p => {
            provSelect.innerHTML += '<option value="' + p.province_id + '">' + p.province + '</option>';
        });

        // If in edit mode, fill the cascade
        if (editMode && window.currentEditAddr) {
            fillAddressCascade(window.currentEditAddr);
        }
    });

document.getElementById('province-select-modal').addEventListener('change', function() {
    var citySelect = document.getElementById('city-select-modal');
    var districtSelect = document.getElementById('district-select-modal');
    var villageSelect = document.getElementById('village-select-modal');

    // Set hidden province name
    document.getElementById('province-name-modal').value = this.options[this.selectedIndex].text;

    citySelect.innerHTML = '<option value="">' + i18n.loading + '</option>';
    citySelect.disabled = true;
    document.getElementById('city-name-modal').value = '';
    districtSelect.innerHTML = '<option value="">' + i18n.selectDistrict + '</option>';
    districtSelect.disabled = true;
    document.getElementById('district-name-modal').value = '';
    villageSelect.innerHTML = '<option value="">' + i18n.selectVillage + '</option>';
    villageSelect.disabled = true;
    document.getElementById('village-name-modal').value = '';
    document.getElementById('postal-code-modal').value = '';

    if (!this.value) {
        citySelect.innerHTML = '<option value="">' + i18n.selectCity + '</option>';
        return;
    }

    fetch('{{ route("shipping.cities") }}?province_id=' + this.value)
        .then(r => r.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">' + i18n.selectCity + '</option>';
            data.forEach(c => {
                citySelect.innerHTML += '<option value="' + c.city_id + '">' + (c.type ? c.type + ' ' : '') + c.city_name + '</option>';
            });
            citySelect.disabled = false;

            // Auto-select city if editing
            if (editMode && window.currentEditCity) {
                var cityFound = false;
                var searchLower = window.currentEditCity.toLowerCase().trim();
                for (var i = 0; i < citySelect.options.length; i++) {
                    var optLower = citySelect.options[i].text.toLowerCase().trim();
                    if (optLower === searchLower || optLower.includes(searchLower) || searchLower.includes(optLower)) {
                        citySelect.value = citySelect.options[i].value;
                        citySelect.dispatchEvent(new Event('change'));
                        cityFound = true;
                        break;
                    }
                }
                if (!cityFound) {
                    window.currentEditCity = null;
                }
            }
        });
});

document.getElementById('city-select-modal').addEventListener('change', function() {
    var districtSelect = document.getElementById('district-select-modal');
    var villageSelect = document.getElementById('village-select-modal');

    // Set hidden city name
    document.getElementById('city-name-modal').value = this.options[this.selectedIndex].text;

    districtSelect.innerHTML = '<option value="">' + i18n.loading + '</option>';
    districtSelect.disabled = true;
    document.getElementById('district-name-modal').value = '';
    villageSelect.innerHTML = '<option value="">' + i18n.selectVillage + '</option>';
    villageSelect.disabled = true;
    document.getElementById('village-name-modal').value = '';
    document.getElementById('postal-code-modal').value = '';

    if (!this.value) {
        districtSelect.innerHTML = '<option value="">' + i18n.selectDistrict + '</option>';
        return;
    }

    fetch('{{ route("shipping.districts") }}?city_id=' + this.value)
        .then(r => r.json())
        .then(data => {
                districtSelect.innerHTML = '<option value="">' + i18n.selectDistrict + '</option>';
                data.forEach(d => {
                    districtSelect.innerHTML += '<option value="' + d.id + '">' + d.name + '</option>';
                });
                districtSelect.disabled = false;

            // Auto-select district if editing
            if (editMode && window.currentEditDistrict) {
                var distFound = false;
                var searchLower = window.currentEditDistrict.toLowerCase().trim();
                for (var i = 0; i < districtSelect.options.length; i++) {
                    var optLower = districtSelect.options[i].text.toLowerCase().trim();
                    if (optLower === searchLower || optLower.includes(searchLower) || searchLower.includes(optLower)) {
                        districtSelect.value = districtSelect.options[i].value;
                        districtSelect.dispatchEvent(new Event('change'));
                        distFound = true;
                        break;
                    }
                }
                if (!distFound) {
                    window.currentEditDistrict = null;
                }
            }
        });
});

document.getElementById('district-select-modal').addEventListener('change', function() {
    var villageSelect = document.getElementById('village-select-modal');

    // Set hidden district name
    document.getElementById('district-name-modal').value = this.options[this.selectedIndex].text;

    villageSelect.innerHTML = '<option value="">' + i18n.loading + '</option>';
    villageSelect.disabled = true;
    document.getElementById('village-name-modal').value = '';
    document.getElementById('postal-code-modal').value = '';

    if (!this.value) {
        villageSelect.innerHTML = '<option value="">' + i18n.selectVillage + '</option>';
        return;
    }

    fetch('{{ route("shipping.villages") }}?district_id=' + this.value)
        .then(r => r.json())
        .then(data => {
            villageSelect.innerHTML = '<option value="">' + i18n.selectVillage + '</option>';
            data.forEach(v => {
                villageSelect.innerHTML += '<option value="' + v.id + '" data-pos="' + (v.postal_code || '') + '">' + v.name + '</option>';
            });
            villageSelect.disabled = false;

            // Auto-select village if editing
            if (editMode && window.currentEditVillage) {
                var searchLower = window.currentEditVillage.toLowerCase().trim();
                for (var i = 0; i < villageSelect.options.length; i++) {
                    var optLower = villageSelect.options[i].text.toLowerCase().trim();
                    if (optLower === searchLower || optLower.includes(searchLower) || searchLower.includes(optLower)) {
                        villageSelect.value = villageSelect.options[i].value;
                        var pos = villageSelect.options[i].dataset.pos;
                        if (pos) document.getElementById('postal-code-modal').value = pos;
                        break;
                    }
                }
                window.currentEditVillage = null;
            }
        });
});

document.getElementById('village-select-modal').addEventListener('change', function() {
    var sel = this.options[this.selectedIndex];
    // Set hidden village name
    document.getElementById('village-name-modal').value = sel ? sel.text : '';
    if (sel && sel.dataset.pos) {
        document.getElementById('postal-code-modal').value = sel.dataset.pos;
    }
});

function openAddModal() {
    editMode = false;
    window.currentEditAddr = null;
    window.currentEditCity = null;
    window.currentEditDistrict = null;
    window.currentEditVillage = null;

    document.getElementById('modalTitle').textContent = i18n.addAddress;
    document.getElementById('addressForm').action = '{{ route("profile.addresses.store") }}';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('addressForm').reset();

    // Reset selects
    document.getElementById('province-select-modal').value = '';
    document.getElementById('province-name-modal').value = '';
    document.getElementById('city-select-modal').innerHTML = '<option value="">' + i18n.selectCity + '</option>';
    document.getElementById('city-select-modal').disabled = true;
    document.getElementById('city-name-modal').value = '';
    document.getElementById('district-select-modal').innerHTML = '<option value="">' + i18n.selectDistrict + '</option>';
    document.getElementById('district-select-modal').disabled = true;
    document.getElementById('district-name-modal').value = '';
    document.getElementById('village-select-modal').innerHTML = '<option value="">' + i18n.selectVillage + '</option>';
    document.getElementById('village-select-modal').disabled = true;
    document.getElementById('village-name-modal').value = '';
    document.getElementById('postal-code-modal').value = '';

    document.getElementById('addressModal').style.display = 'flex';
}

function fillAddressCascade(addr) {
    // Find and select province - use simple contains match first
    var provSelect = document.getElementById('province-select-modal');
    var provName = (addr.province_name || addr.province || '').toLowerCase().trim();
    var found = false;

    if (provName) {
        for (var i = 0; i < provSelect.options.length; i++) {
            var optText = provSelect.options[i].text.toLowerCase().trim();
            // Simple contains match
            if (optText.includes(provName) || provName.includes(optText)) {
                provSelect.value = provSelect.options[i].value;
                // Trigger change to load cities
                setTimeout(function() {
                    provSelect.dispatchEvent(new Event('change'));
                }, 100);
                found = true;
                break;
            }
        }
    }

    // Store values to auto-select after cascade loads
    window.currentEditCity = addr.city_name || addr.city || '';
    window.currentEditDistrict = addr.district || '';
    window.currentEditVillage = addr.village || '';

    if (!found && provName) {
    }
}

function openEditModal(id) {
    var addr = modalAddresses.find(a => a.id === id);
    if (!addr) return;

    editMode = true;
    window.currentEditAddr = addr;

    document.getElementById('modalTitle').textContent = i18n.editAddress;
    document.getElementById('addressForm').action = '/profil/alamat/' + id;
    document.getElementById('formMethod').value = 'PUT';

    document.getElementById('labelSelect').value = addr.label || 'Rumah';
    document.getElementById('recipient_name').value = addr.recipient_name || '';
    document.getElementById('phone').value = addr.phone || '';
    document.getElementById('street-text').value = addr.street || '';
    document.getElementById('address-text').value = addr.address || '';
    document.getElementById('postal-code-modal').value = addr.postal_code || '';
    document.getElementById('notes').value = addr.notes || '';
    document.getElementById('is_default').checked = addr.is_default;

    // Try to fill cascade - depends on whether provinces are loaded
    if (provincesData.length > 0) {
        // Provinces already loaded
        fillAddressCascade(addr);
    } else {
        // Wait for provinces to load (handled in the fetch callback above)
        window.currentEditCity = addr.city_name || addr.city || '';
        window.currentEditDistrict = addr.district || '';
        window.currentEditVillage = addr.village || '';
    }

    document.getElementById('addressModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('addressModal').style.display = 'none';
    editMode = false;
    window.currentEditAddr = null;
}

document.getElementById('addressModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

@include('partials.tour-assets')
<script>
RLTour.auto('addresses-v1', [
  { element: '.page-title', popover: { title: 'Alamat tersimpan', description: 'Simpan sampai 5 alamat supaya checkout lebih cepat. Ketuk Tambah Alamat untuk menambah.', side: 'bottom' } },
  { element: '.address-card', popover: { title: 'Satu alamat', description: 'Alamat utama dipakai otomatis saat checkout. Ubah atau hapus lewat tombol di bawahnya.', side: 'top' } },
  { element: '.address-card .btn-edit', popover: { title: 'Ubah alamat', description: 'Salah ketik atau pindah rumah? Ketuk Ubah, lalu simpan.', side: 'top' } }
]);
</script>
</body>
</html>
