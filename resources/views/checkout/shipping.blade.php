@extends('layouts.store')
@section('title', __('messages.checkout_shipping'))
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>{{ __('messages.checkout') }}</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('shop.index') }}">{{ __('messages.shop_home') }}</a></li>
        <li><a href="{{ route('cart.index') }}">{{ __('messages.cart') }}</a></li>
        <li class="active">{{ __('messages.shipping') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
@include('partials.employee-quota')
  <section style="padding:40px 0 80px;">
    <div class="container">

      <!-- Progress -->
      <div class="checkout-steps">
        <div class="step active"><span>1</span><p>Alamat &amp; pengiriman</p></div>
        <div class="step-line"></div>
        <div class="step"><span>2</span><p>Cek &amp; bayar</p></div>
      </div>
      <p style="text-align:center;font-size:14px;color:#6b7280;margin:-6px 0 16px;">
        Langkah 1 dari 2: isi alamat lengkap dan pilih kurir. Ongkos kirim dihitung otomatis, kamu belum membayar apa pun di sini.
      </p>

      @if($errors->any())
      <div class="checkout-card" style="background:#fff3f3;border:1px solid #f5c2c2;">
        <strong style="color:#c62828;">{{ __('messages.please_fix_errors') ?? 'Mohon perbaiki kesalahan berikut:' }}</strong>
        <ul style="margin:8px 0 0 18px;color:#c62828;font-size:13px;">
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form action="{{ route('checkout.processShipping') }}" method="POST" id="shipping-form">
        @csrf
        <input type="hidden" name="shipping_cost" id="input-shipping-cost" value="0">
        <input type="hidden" name="shipping_courier" id="input-shipping-courier" value="">
        <input type="hidden" name="shipping_service" id="input-shipping-service" value="">
        <input type="hidden" name="shipping_etd" id="input-shipping-etd" value="">
        <input type="hidden" name="province_name" id="input-province-name" value="">
        <input type="hidden" name="city_name" id="input-city-name" value="">
        <input type="hidden" name="district_name" id="input-district-name" value="">
        <input type="hidden" name="village_name" id="input-village-name" value="">
        <input type="hidden" name="shipping_street" id="input-shipping-street" value="{{ old('shipping_street', $sessionShipping['shipping_street'] ?? '') }}">

        @if($showPickupOption)
        <div class="checkout-card" id="delivery-method-card">
          <h5 class="checkout-card-title">📦 {{ __('messages.delivery_method_label') ?? 'Metode Pengambilan' }}</h5>
          <div class="delivery-method-options">
            <label class="delivery-option" data-value="delivery">
              <input type="radio" name="delivery_method" value="delivery" {{ ($sessionShipping['delivery_method'] ?? 'delivery') === 'delivery' ? 'checked' : '' }}>
              <div>
                <strong>🚚 {{ __('messages.delivery_option_ship') ?? 'Dikirim' }}</strong>
                <small>{{ __('messages.delivery_option_ship_hint') ?? 'Kirim ke alamat tujuan' }}</small>
              </div>
            </label>
            <label class="delivery-option" data-value="pickup">
              <input type="radio" name="delivery_method" value="pickup" {{ ($sessionShipping['delivery_method'] ?? '') === 'pickup' ? 'checked' : '' }}>
              <div>
                <strong>🏭 {{ __('messages.delivery_option_pickup') ?? 'Ambil di Pabrik' }}</strong>
                <small>{{ __('messages.delivery_option_pickup_hint') ?? 'Ambil sendiri, gratis ongkir' }}</small>
              </div>
            </label>
          </div>
        </div>

        <div class="checkout-card" id="pickup-details-card" style="display:none;">
          <h5 class="checkout-card-title">👤 {{ __('messages.pickup_details') ?? 'Detail Pengambilan' }}</h5>
          <div class="row">
            <div class="col-md-6 col-sm-6">
              <div class="form-group checkout-field">
                <label>{{ __('messages.recipient_name') }} *</label>
                <input type="text" name="pickup_recipient_name" id="pickup-recipient-name" class="form-control" value="{{ old('pickup_recipient_name', auth()->user()->name) }}" required>
              </div>
            </div>
            <div class="col-md-6 col-sm-6">
              <div class="form-group checkout-field">
                <label>{{ __('messages.phone_number') }} *</label>
                <input type="text" name="pickup_phone" id="pickup-phone" class="form-control" placeholder="{{ __('messages.phone_placeholder') }}" required>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group checkout-field">
                <label>{{ __('messages.notes') ?? 'Catatan' }}</label>
                <textarea name="pickup_notes" id="pickup-notes" class="form-control" rows="3" placeholder="{{ __('messages.pickup_notes_placeholder') ?? 'Catatan tambahan untuk pengambilan (opsional)' }}"></textarea>
                <small style="color:#888;margin-top:4px;display:block;">{{ __('messages.pickup_notes_hint') ?? 'Contoh: jam kerja yang pas, tempat parkir, dsb.' }}</small>
              </div>
            </div>
          </div>
        </div>
        @endif

        <div class="row">
          <div class="col-md-8">

            <!-- Saved Addresses Section -->
            @if($savedAddresses->count() > 0)
            <div class="checkout-card" id="saved-addresses-card" style="{{ $sessionShipping ? 'display:none;' : '' }}">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <h5 class="checkout-card-title" style="margin:0;">📍 {{ __('messages.saved_addresses') ?? 'Saved Addresses' }}</h5>
                <a href="{{ route('profile.addresses') }}" style="font-size:12px;color:#17140f;font-weight:600;text-decoration:none;">
                  {{ __('messages.manage_addresses') ?? 'Manage Addresses' }} →
                </a>
              </div>

              <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;">
                @foreach($savedAddresses as $addr)
                <div class="saved-addr-item {{ $addr->is_default ? 'is-default' : '' }}"
                     data-id="{{ $addr->id }}"
                     data-province="{{ $addr->province_name ?? $addr->province ?? '' }}"
                     data-city="{{ $addr->city_name ?? $addr->city ?? '' }}"
                     data-district="{{ $addr->district ?? '' }}"
                     data-village="{{ $addr->village ?? '' }}"
                     data-postal="{{ $addr->postal_code ?? '' }}"
                     data-recipient="{{ $addr->recipient_name ?? '' }}"
                     data-phone="{{ $addr->phone ?? '' }}"
                     data-address="{{ $addr->address ?? '' }}"
                     data-notes="{{ $addr->notes ?? '' }}"
                     onclick="selectSavedAddress({{ $addr->id }})"
                     style="border:2px solid {{ $addr->is_default ? '#a57c36' : '#e8e8e8' }};border-radius:10px;padding:14px 16px;cursor:pointer;background:{{ $addr->is_default ? '#f8f1de' : '#fff' }};transition:all .2s;">
                  <div style="display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:20px;height:20px;border-radius:50%;border:2px solid {{ $addr->is_default ? '#a57c36' : '#ccc' }};flex:none;margin-top:2px;display:flex;align-items:center;justify-content:center;">
                      @if($addr->is_default)
                      <div style="width:10px;height:10px;border-radius:50%;background:#a57c36;"></div>
                      @endif
                    </div>
                    <div style="flex:1;">
                      <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                        <strong style="font-size:13px;">{{ $addr->recipient_name }}</strong>
                        @if($addr->is_default)
                        <span style="background:#a57c36;color:#fff;font-size:10px;padding:2px 8px;border-radius:10px;font-weight:600;">{{ __('messages.default') ?? 'Default' }}</span>
                        @endif
                      </div>
                      <div style="font-size:12px;color:#666;">{{ $addr->phone }}</div>
                      <div style="font-size:12px;color:#555;margin-top:4px;line-height:1.5;">{{ Str::limit($addr->street ?: $addr->address, 80) }}</div>
                      <div style="font-size:11px;color:#888;margin-top:4px;">
                        @if($addr->village){{ __('messages.address_kel') ?? 'Kel.' }} {{ $addr->village }}, @endif
                        @if($addr->district){{ __('messages.address_kec') ?? 'Kec.' }} {{ $addr->district }}, @endif
                        {{ $addr->city_name ?? $addr->city ?? '' }}, {{ $addr->province_name ?? $addr->province ?? '' }} {{ $addr->postal_code ?? '' }}
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>

              <button type="button" onclick="window.open('{{ route('profile.addresses') }}', '_blank')" id="btn-new-address" style="width:100%;padding:12px;border:2px dashed #ddd;border-radius:10px;background:#fafafa;color:#666;font-size:13px;font-weight:600;cursor:pointer;">
                + {{ __('messages.add_new_address') ?? 'Add New Address' }}
              </button>
              <p style="font-size:11px;color:#888;text-align:center;margin-top:8px;">
                {{ __('messages.will_open_in_new_tab') ?? 'Will open in new tab' }}
              </p>
            </div>
            @endif

            <!-- Address Form Fields -->
            <div id="address-form-card">
            <div class="checkout-card">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <h5 class="checkout-card-title" style="margin-bottom:0;">📍 {{ __('messages.shipping_address') }}</h5>
                @if($savedAddresses->count() > 0)
                <button type="button" onclick="showSavedAddresses()" id="btn-show-saved" style="background:none;border:none;color:#17140f;font-size:12px;font-weight:600;cursor:pointer;display:{{ $sessionShipping ? 'inline-block' : 'none' }};">
                  ← {{ __('messages.select_saved_address') ?? 'Select Saved Address' }}
                </button>
                @endif
              </div>
              <p style="font-size:12px;color:#888;margin-bottom:16px;">
                {{ $savedAddresses->count() > 0 && !$sessionShipping ? __('messages.or_fill_form_below') ?? 'Or fill the form below:' : __('messages.enter_shipping_address') ?? 'Enter shipping address' }}
                @if($sessionShipping)
                <span id="addr-status" style="display:block;margin-top:4px;color:#a57c36;font-size:11px;">{{ __('messages.loading_address_data') ?? 'Loading address data...' }}</span>
                <form action="{{ route('checkout.clear-session') }}" method="POST" style="margin-top:8px;">
                  @csrf
                  <button type="submit" style="background:none;border:none;color:#c62828;font-size:11px;cursor:pointer;text-decoration:underline;padding:0;">
                    {{ __('messages.start_with_saved_address') ?? 'Start with saved address' }}
                  </button>
                </form>
                @endif
              </p>
              <div class="row">
                <div class="col-md-6 col-sm-6">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.recipient_name') }} *</label>
                    <input type="text" name="recipient_name" class="form-control" value="{{ old('recipient_name', $sessionShipping['recipient_name'] ?? auth()->user()->name) }}" required>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.phone_number') }} *</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $sessionShipping['phone'] ?? $userAddress?->phone) }}" placeholder="{{ __('messages.phone_placeholder') }}" required>
                  </div>
                </div>
                <div id="address-detail-fields" style="display:contents;">
                <div class="col-md-6 col-sm-6">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.province') }} *</label>
                    <select name="province" id="province-select" class="form-control" required>
                      <option value="">{{ __('messages.select_province') }}</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.city') }} *</label>
                    <select name="city" id="city-select" class="form-control" required disabled>
                      <option value="">{{ __('messages.select_city') }}</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.district') }} *</label>
                    <select name="district" id="district-select" class="form-control" required disabled>
                      <option value="">{{ __('messages.select_district') }}</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.village') }} *</label>
                    <select name="village" id="village-select" class="form-control" required disabled>
                      <option value="">{{ __('messages.select_village') }}</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.postal_code') }}</label>
                    <input type="text" name="postal_code" id="postal-code" class="form-control" value="{{ old('postal_code', $sessionShipping['postal_code'] ?? '') }}" readonly style="background:#f8f9fa;">
                  </div>
                </div>
                <div class="col-md-8 col-sm-8">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.shipping_street') }} *</label>
                    <textarea name="shipping_street" id="shipping-street" class="form-control" rows="2" placeholder="{{ __('messages.shipping_street_placeholder') }}" required>{{ old('shipping_street', $sessionShipping['shipping_street'] ?? '') }}</textarea>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.address_landmark') }}</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $sessionShipping['address'] ?? '') }}" placeholder="{{ __('messages.landmark_placeholder') }}">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group checkout-field" style="margin-bottom:0;">
                    <label>{{ __('messages.courier_note') }}</label>
                    <input type="text" name="notes" class="form-control" value="{{ old('notes', $sessionShipping['notes'] ?? '') }}" placeholder="{{ __('messages.courier_note_placeholder') }}">
                  </div>
                </div>
                </div><!-- /#address-detail-fields -->

                <!-- Save Address Option -->
                <div class="col-md-12" id="save-address-option" style="margin-top:16px;padding-top:16px;border-top:1px solid #eee;">
                  <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:#555;">
                    <input type="checkbox" name="save_address" id="save-address-checkbox" value="1" style="width:18px;height:18px;accent-color:#a57c36;">
                    <span>{{ __('messages.address_save_for_next_time') }}</span>
                  </label>
                  <small style="display:block;margin-left:28px;color:#888;margin-top:4px;">
                    {{ __('messages.address_will_be_saved') ?? 'Address will be saved to your profile for future use' }}
                  </small>
                </div>
              </div>
            </div>
            </div>

            <!-- Ongkir -->
            <div class="checkout-card" id="ongkir-card">
              <h5 class="checkout-card-title">🚚 {{ __('messages.choose_shipping') }}</h5>
              <div class="row">
                <div class="col-md-4 col-sm-4">
                    <div class="form-group checkout-field">
                      <label>{{ __('messages.courier') }}</label>
                      <select id="courier-select" class="form-control" disabled>
                        <option value="">{{ __('messages.select_courier') }}</option>
                        @forelse($courierGroups as $group)
                          <option value="{{ $group['courier'] }}">{{ $group['name'] }}</option>
                        @empty
                          <option value="jne">JNE</option>
                        @endforelse
                      </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.weight') }}</label>
                    <input type="text" class="form-control" value="{{ number_format($totalWeight) }} {{ __('messages.grams') }}" disabled style="background:#f8f9fa;">
                  </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="form-group checkout-field">
                    <label>{{ __('messages.ship_from') }}</label>
                    <input type="text" class="form-control" value="{{ __('messages.ship_from_city') }}" disabled style="background:#f8f9fa;">
                  </div>
                </div>
              </div>

              <div id="shipping-hint" class="shipping-hint">
                {{ __('messages.select_city_first') }}
              </div>
              <div id="shipping-loading" style="display:none;text-align:center;padding:25px;">
                <div class="spinner"></div>
                <span style="color:#999;margin-left:10px;">{{ __('messages.calculating_shipping') }}</span>
              </div>
              <div id="shipping-options" style="display:none;margin-top:12px;">
                <div id="shipping-list"></div>
              </div>
            </div>

            <div class="checkout-card" id="pickup-notice-card" style="display:none;background:#f8f1de;border:1px solid #a5d6a7;">
              <h5 class="checkout-card-title" style="border-bottom-color:#a5d6a7;">🏭 {{ __('messages.delivery_option_pickup') ?? 'Ambil di Pabrik' }}</h5>
              <p style="font-size:13px;color:#2e7d32;margin:0;">
                {{ __('messages.pickup_notice') ?? 'Pesanan tidak dikirim. Silakan ambil langsung di pabrik setelah pembayaran dikonfirmasi. Ongkos kirim Rp 0.' }}
              </p>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="col-md-4">
            <div class="checkout-sidebar">
              <h6 class="checkout-sidebar-title">🛒 {{ __('messages.cart_items') }} ({{ count($cartItems) }})</h6>
              @foreach($cartItems as $item)
              <div class="checkout-sidebar-item">
                <img src="{{ $item['product']->image_url }}" alt="">
                <div class="checkout-sidebar-item-info">
                  <p>{{ Str::limit($item['product']->name, 28) }}</p>
                  <small>{{ $item['quantity'] }}x {{ formatRupiah($item['unit_price'] ?? $item['product']->effective_price) }}</small>
                </div>
                <span>{{ formatRupiah($item['subtotal']) }}</span>
              </div>
              @endforeach

              <div class="checkout-sidebar-summary">
                <div class="row-between"><span>{{ __('messages.subtotal') }}</span><strong>{{ formatRupiah($subtotal) }}</strong></div>
                <div class="row-between"><span>{{ __('messages.shipping_cost_label') }}</span><strong id="sidebar-shipping">-</strong></div>
                <div class="row-between total"><span>{{ __('messages.total') }}</span><span id="sidebar-total">{{ formatRupiah($subtotal) }}</span></div>
              </div>

              <button type="submit" id="btn-next" class="btn-checkout" disabled>
                {{ __('messages.continue_payment') }}
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>

<style>
.checkout-steps { display:flex; justify-content:center; align-items:center; margin-bottom:35px; gap:0; }
.checkout-steps .step { text-align:center; }
.checkout-steps .step span { width:38px; height:38px; background:#ddd; color:#999; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; }
.checkout-steps .step.active span { background:#17140f; color:#fff; }
.checkout-steps .step p { margin-top:6px; font-size:11px; color:#999; font-weight:600; }
.checkout-steps .step.active p { color:#17140f; }
.checkout-steps .step-line { width:60px; height:2px; background:#ddd; margin:0 12px; margin-bottom:20px; }

.checkout-card { background:#fff; padding:28px; box-shadow:0 2px 12px rgba(0,0,0,0.06); border-radius:10px; margin-bottom:20px; }
.checkout-card-title { margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #cfa95e; font-size:17px; }

.checkout-field { margin-bottom:14px; }
.checkout-field label { font-size:12px; font-weight:600; color:#555; margin-bottom:5px; display:block; }
.checkout-field .form-control { padding:10px 14px; border-radius:8px; border:1px solid #e0e0e0; font-size:14px; }
.checkout-field select.form-control { appearance:auto; }

.shipping-hint { padding:14px 18px; background:#fff8e1; border-radius:8px; font-size:13px; color:#856404; border:1px solid #ffe082; }

.delivery-method-options { display:flex; gap:12px; flex-wrap:wrap; }
.delivery-option { flex:1; min-width:200px; display:flex; align-items:flex-start; gap:10px; border:1.5px solid #e8e8e8; border-radius:10px; padding:14px 16px; cursor:pointer; transition:all .2s; }
.delivery-option:hover { border-color:#aaa; }
.delivery-option input[type="radio"] { margin-top:3px; accent-color:#17140f; width:16px; height:16px; flex:none; }
.delivery-option strong { display:block; font-size:14px; margin-bottom:2px; }
.delivery-option small { color:#888; font-size:12px; }
.delivery-option:has(input:checked) { border-color:#17140f; background:#f5f8fb; }
.delivery-option.selected { border-color:#17140f; background:#f5f8fb; }

.checkout-sidebar { background:#f9f9f9; padding:24px; border-radius:10px; position:sticky; top:20px; }
.checkout-sidebar-title { margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #cfa95e; font-size:14px; }
.checkout-sidebar-item { display:flex; gap:10px; margin-bottom:12px; padding-bottom:12px; border-bottom:1px solid #eee; align-items:center; }
.checkout-sidebar-item img { width:42px; height:42px; object-fit:cover; border-radius:6px; flex-shrink:0; }
.checkout-sidebar-item-info { flex:1; min-width:0; }
.checkout-sidebar-item-info p { margin:0; font-size:12px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.checkout-sidebar-item-info small { color:#999; font-size:11px; }
.checkout-sidebar-item > span { font-size:12px; font-weight:700; white-space:nowrap; }

.checkout-sidebar-summary { margin-top:16px; padding-top:14px; border-top:1px solid #ddd; }
.checkout-sidebar-summary .row-between { display:flex; justify-content:space-between; margin-bottom:6px; font-size:13px; }
.checkout-sidebar-summary .row-between.total { padding-top:10px; border-top:2px solid #17140f; font-weight:700; font-size:16px; margin-top:8px; }

.btn-checkout { display:block; width:100%; padding:14px; background:#17140f; color:#fff; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; margin-top:18px; text-align:center; transition:background 0.2s; }
.btn-checkout:hover { background:#1a2530; }
.btn-checkout:disabled { background:#ccc; cursor:not-allowed; }

.spinner { display:inline-block; width:18px; height:18px; border:3px solid #ddd; border-top-color:#17140f; border-radius:50%; animation:spin 0.7s linear infinite; vertical-align:middle; }
@keyframes spin { to { transform:rotate(360deg); } }

/* Shipping option cards */
.ship-option { border:1.5px solid #e8e8e8; border-radius:10px; padding:14px 18px; margin-bottom:10px; cursor:pointer; transition:all 0.2s; background:#fff; }
.ship-option:hover { border-color:#aaa; }
.ship-option.selected { border-color:#17140f; background:#f5f8fb; }
.ship-option-inner { display:flex; justify-content:space-between; align-items:center; }
.ship-option-inner strong { font-size:14px; }
.ship-option-inner .ship-price { font-size:15px; font-weight:700; color:#17140f; }
.ship-option-inner small { color:#888; }

/* Mobile */
@media (max-width: 768px) {
  .checkout-card { padding:20px 16px; }
  .checkout-sidebar { position:static; margin-top:20px; }
  .checkout-steps .step-line { width:30px; }
  .col-md-8, .col-md-4 { padding-left:10px; padding-right:10px; }
}
</style>

@endsection

@push('scripts')
<script>
(function() {
    var i18n = {
        noServices: "{{ __('messages.no_services_available') }}",
        failedLoad: "{{ __('messages.failed_load') }}",
        detecting: "{{ __('messages.detecting') }}",
        gpsUnavailable: "{{ __('messages.gps_unavailable') }}",
        locationFound: "{{ __('messages.location_found') }}",
        gpsFailed: "{{ __('messages.gps_failed') }}",
        shippingLocation: "{{ __('messages.shipping_location') }}",
        selectCity: "{{ __('messages.select_city') }}",
        selectDistrict: "{{ __('messages.select_district') }}",
        selectVillage: "{{ __('messages.select_village') }}",
        calculatingShipping: "{{ __('messages.calculating_shipping') }}",
        selectProvince: "{{ __('messages.shipping_select_province') }}",
        selectCityText: "{{ __('messages.shipping_select_city') }}",
        selectCityManual: "{{ __('messages.shipping_select_city_manual') ?? 'Silakan pilih kota secara manual di dropdown' }}",
        selectDistrictText: "{{ __('messages.shipping_select_district') }}",
        selectVillageText: "{{ __('messages.shipping_select_kelurahan') }}",
        loading: "{{ __('messages.shipping_loading') }}",
        provinceNotFound: "{{ __('messages.shipping_province_not_found') }}",
        selectProvinceManual: "{{ __('messages.shipping_select_province_manual') }}",
        addressLoaded: "{{ __('messages.shipping_address_loaded') }}",
        freePickup: "{{ __('messages.free_pickup') ?? 'Gratis' }}",
    };
    var subtotal = {{ $subtotal }};
    var totalWeight = {{ $totalWeight }};

    var savedAddresses = @json($savedAddresses->toArray() ?? []);
    var sessionShipping = @json($sessionShipping ?? null);

    var provinceSelect = document.getElementById('province-select');
    var citySelect = document.getElementById('city-select');
    var districtSelect = document.getElementById('district-select');
    var villageSelect = document.getElementById('village-select');
    var courierSelect = document.getElementById('courier-select');
    var btnNext = document.getElementById('btn-next');
    var addressFormCard = document.getElementById('address-form-card');
    var savedAddressesCard = document.getElementById('saved-addresses-card');
    var btnShowSaved = document.getElementById('btn-show-saved');
    var shippingStreetInput = document.getElementById('shipping-street');
    var shippingStreetHidden = document.getElementById('input-shipping-street');
    var deliveryRadios = document.querySelectorAll('input[name="delivery_method"]');
    var addressDetailFields = document.getElementById('address-detail-fields');
    var ongkirCard = document.getElementById('ongkir-card');
    var pickupNoticeCard = document.getElementById('pickup-notice-card');
    var pickupDetailsCard = document.getElementById('pickup-details-card');
    var saveAddressOption = document.getElementById('save-address-option');

    // Toggle between "dikirim" (full address + ongkir) and "ambil di pabrik" (skip straight to payment)
    function setDeliveryMode(mode) {
        var isPickup = mode === 'pickup';

        deliveryRadios.forEach(function(r) {
            r.closest('.delivery-option').classList.toggle('selected', r.value === mode);
        });

        if (addressDetailFields) {
            addressDetailFields.style.display = isPickup ? 'none' : 'contents';
        }

        // Hide address form and remove required validation when pickup is selected.
        // Don't disable fields — disabled fields don't get sent with form submission.
        if (addressFormCard) {
            if (isPickup) {
                // Remove required validation from all address fields when hiding
                addressFormCard.querySelectorAll('[required]').forEach(function(el) {
                    el.dataset.wasRequired = '1';
                    el.removeAttribute('required');
                });
            } else {
                // Restore required attributes when showing delivery form
                addressFormCard.querySelectorAll('[data-was-required]').forEach(function(el) {
                    el.setAttribute('required', 'required');
                    delete el.dataset.wasRequired;
                });
            }
            addressFormCard.style.display = isPickup ? 'none' : 'block';
        }
        if (savedAddressesCard) savedAddressesCard.style.display = isPickup ? 'none' : (sessionShipping ? 'none' : 'block');
        if (btnShowSaved) btnShowSaved.style.display = isPickup ? 'none' : (sessionShipping ? 'inline-block' : 'none');
        if (ongkirCard) ongkirCard.style.display = isPickup ? 'none' : 'block';
        if (pickupNoticeCard) pickupNoticeCard.style.display = isPickup ? 'block' : 'none';
        if (pickupDetailsCard) pickupDetailsCard.style.display = isPickup ? 'block' : 'none';
        if (saveAddressOption) saveAddressOption.style.display = isPickup ? 'none' : 'block';

        if (isPickup) {
            document.getElementById('input-shipping-cost').value = 0;
            document.getElementById('input-shipping-courier').value = '';
            document.getElementById('input-shipping-service').value = '';
            document.getElementById('sidebar-shipping').textContent = i18n.freePickup || 'Gratis';
            document.getElementById('sidebar-total').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            btnNext.disabled = false;
        } else {
            resetShipping();
        }
    }

    deliveryRadios.forEach(function(r) {
        r.addEventListener('change', function() { setDeliveryMode(this.value); });
    });

    // Form submit: copy pickup fields to regular fields before submit.
    // Registered as early as possible (right after setDeliveryMode/radio wiring) so that
    // even if something later in this script throws, this critical handler is still attached.
    document.getElementById('shipping-form').addEventListener('submit', function(e) {
        var checkedRadio = document.querySelector('input[name="delivery_method"]:checked');
        var isPickup = checkedRadio ? checkedRadio.value === 'pickup' : false;
        // Fallback: if no radio is checked but the pickup details card is visibly shown,
        // still treat this as a pickup submission (defensive against radio-check edge cases).
        if (!isPickup && pickupDetailsCard && pickupDetailsCard.style.display === 'block') {
            isPickup = true;
        }
        if (isPickup) {
            // Copy pickup form values to the standard form fields so they get submitted.
            // The address form fields are hidden (display:none) and have required attrs removed,
            // so they won't fail browser validation. But we still need to populate them with
            // the pickup form data before the form submits, so the server receives the values.
            var recipientNameInput = document.querySelector('input[name="recipient_name"]');
            var phoneInput = document.querySelector('input[name="phone"]');
            var notesInput = document.querySelector('textarea[name="notes"]');

            var pickupName = document.getElementById('pickup-recipient-name');
            var pickupPhone = document.getElementById('pickup-phone');
            var pickupNotes = document.getElementById('pickup-notes');

            if (recipientNameInput && pickupName) recipientNameInput.value = pickupName.value;
            if (phoneInput && pickupPhone) phoneInput.value = pickupPhone.value;
            if (notesInput && pickupNotes) notesInput.value = pickupNotes.value;

            console.log('Pickup form submit:', {
                recipient_name: recipientNameInput ? recipientNameInput.value : 'NOT_FOUND',
                phone: phoneInput ? phoneInput.value : 'NOT_FOUND',
                notes: notesInput ? notesInput.value : 'NOT_FOUND'
            });
        }
    });

    if (deliveryRadios.length) {
        var initialMode = (sessionShipping && sessionShipping.delivery_method === 'pickup') ? 'pickup' : 'delivery';
        var initialRadio = document.querySelector('input[name="delivery_method"][value="' + initialMode + '"]');
        if (initialRadio) initialRadio.checked = true;
        setDeliveryMode(initialMode);
    }

    // Sync textarea shipping_street to hidden field on change
    if (shippingStreetInput) {
        shippingStreetInput.addEventListener('input', function() {
            if (shippingStreetHidden) shippingStreetHidden.value = this.value;
        });
        // Init hidden field with current value
        if (shippingStreetHidden) shippingStreetHidden.value = shippingStreetInput.value;
    }

    // Helper functions
    function updateStatus(msg) {
        var el = document.getElementById('addr-status');
        if (el) {
            el.textContent = msg;
            el.style.color = '#a57c36';
        }
    }

    // Strip common administrative prefixes from a location name for better matching.
    // E.g. "KABUPATEN BANDUNG" → "BANDUNG", "KOTA BANDUNG" → "BANDUNG", "KEC. MARGAASIH" → "MARGAASIH"
    function stripPrefix(name) {
        if (!name) return '';
        return String(name)
            .replace(/^(KABUPATEN|KAB\.?|KOTA|KECAMATAN|KEC\.?|KELURAHAN|KEL\.?|DESA)\s+/i, '')
            .trim();
    }

    /**
     * Fuzzy match a name against a select element's options.
     * Returns {value, text} of the matched option, or null if no match.
     *
     * Matching strategy (in order):
     *  1. Exact match (case-insensitive)
     *  2. Stripped-prefix match (handles "KABUPATEN BANDUNG" vs "BANDUNG")
     *  3. Contains match (one contains the other, with reasonable length)
     */
    function fuzzyMatchSelect(selectEl, searchName) {
        if (!selectEl || !searchName) return null;
        var searchNorm = stripPrefix(searchName).toLowerCase().trim();
        var searchFull = String(searchName).toLowerCase().trim();

        // Pass 1: exact match (with or without prefix)
        for (var i = 0; i < selectEl.options.length; i++) {
            var opt = selectEl.options[i];
            if (!opt.value) continue;
            var optText = opt.text.toLowerCase().trim();
            if (optText === searchFull || optText === searchNorm) {
                return { value: opt.value, text: opt.text };
            }
        }

        // Pass 2: stripped-prefix match
        for (var i = 0; i < selectEl.options.length; i++) {
            var opt = selectEl.options[i];
            if (!opt.value) continue;
            var optStripped = stripPrefix(opt.text).toLowerCase().trim();
            if (optStripped === searchNorm) {
                return { value: opt.value, text: opt.text };
            }
        }

        // Pass 3: contains match (with length similarity check)
        for (var i = 0; i < selectEl.options.length; i++) {
            var opt = selectEl.options[i];
            if (!opt.value) continue;
            var optStripped = stripPrefix(opt.text);
            var searchStripped = stripPrefix(searchName);
            var optLower = optStripped.toLowerCase();
            var searchLower = searchStripped.toLowerCase();
            if (optLower === searchLower) continue; // already checked
            var lenDiff = Math.abs(optStripped.length - searchStripped.length);
            if (lenDiff < 15 && (optLower.includes(searchLower) || searchLower.includes(optLower))) {
                return { value: opt.value, text: opt.text };
            }
        }

        return null;
    }

    // Variable to store currently selected address for cascade
    var currentSelectedAddress = null;

    // Show saved addresses list
    window.showSavedAddresses = function() {
        currentSelectedAddress = null; // Clear selected address
        savedAddressesCard.style.display = 'block';
        if (btnShowSaved) btnShowSaved.style.display = 'none';
    };

    // Show new address form
    window.showNewAddressForm = function() {
        currentSelectedAddress = null; // Clear selected address
        addressFormCard.style.display = 'block';
        savedAddressesCard.style.display = 'none';
        if (btnShowSaved) btnShowSaved.style.display = 'inline-block';
        document.querySelector('input[name="recipient_name"]').value = '';
        document.querySelector('input[name="phone"]').value = '';
        document.querySelector('input[name="address"]').value = '';
        document.querySelector('textarea[name="shipping_street"]').value = '';
        document.getElementById('input-shipping-street').value = '';
        document.querySelector('input[name="postal_code"]').value = '';
        document.querySelector('input[name="notes"]').value = '';
        document.getElementById('input-province-name').value = '';
        document.getElementById('input-city-name').value = '';
        document.getElementById('input-district-name').value = '';
        document.getElementById('input-village-name').value = '';
        provinceSelect.value = '';
        citySelect.innerHTML = '<option value="">' + i18n.selectCityText + '</option>';
        citySelect.disabled = true;
        districtSelect.innerHTML = '<option value="">' + i18n.selectDistrictText + '</option>';
        districtSelect.disabled = true;
        villageSelect.innerHTML = '<option value="">' + i18n.selectVillageText + '</option>';
        villageSelect.disabled = true;
        courierSelect.value = '';
        courierSelect.disabled = true;
        addressFormCard.scrollIntoView({ behavior: 'smooth' });
    };

    // Select saved address - this fills form and triggers cascade
    window.selectSavedAddress = function(id) {
        var addr = savedAddresses.find(function(a) { return a.id === id; });
        if (!addr) return;

        // Store current address for cascade
        currentSelectedAddress = addr;

        // Show form
        savedAddressesCard.style.display = 'none';
        addressFormCard.style.display = 'block';
        if (btnShowSaved) btnShowSaved.style.display = 'inline-block';

        // Fill basic fields
        document.querySelector('input[name="recipient_name"]').value = addr.recipient_name || '';
        document.querySelector('input[name="phone"]').value = addr.phone || '';
        document.querySelector('textarea[name="shipping_street"]').value = addr.street || '';
        if (shippingStreetHidden) shippingStreetHidden.value = addr.street || '';
        document.querySelector('input[name="address"]').value = addr.address || '';
        document.querySelector('input[name="postal_code"]').value = addr.postal_code || '';
        document.querySelector('input[name="notes"]').value = addr.notes || '';

        // Get province name
        var province = addr.province_name || addr.province || '';
        if (!province) {
            updateStatus(i18n.selectProvinceManual);
            return;
        }

        // Find province in dropdown
        var matchedProvince = fuzzyMatchSelect(provinceSelect, province);
        if (matchedProvince) {
            provinceSelect.value = matchedProvince.value;
            document.getElementById('input-province-name').value = matchedProvince.text;
            // Trigger change to load cities
            setTimeout(function() {
                provinceSelect.dispatchEvent(new Event('change'));
            }, 100);
        } else {
            updateStatus(i18n.provinceNotFound + ' ' + province);
        }
    };

    // Load provinces on page load
    fetch('{{ route("shipping.provinces") }}')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            provinceSelect.innerHTML = '<option value="">' + i18n.selectProvince + '</option>';
            data.forEach(function(p) {
                provinceSelect.innerHTML += '<option value="' + p.province_id + '">' + p.province + '</option>';
            });

            // Pre-fill from session if available (when returning from payment page)
            if (sessionShipping && sessionShipping.province) {
                var provName = sessionShipping.province;
                var found = false;
                for (var i = 0; i < provinceSelect.options.length; i++) {
                    var optText = provinceSelect.options[i].text.toLowerCase();
                    var searchText = provName.toLowerCase();
                    if (optText.includes(searchText) || searchText.includes(optText)) {
                        provinceSelect.value = provinceSelect.options[i].value;
                        document.getElementById('input-province-name').value = provinceSelect.options[i].text;
                        found = true;
                        // Trigger to load cities
                        setTimeout(function() {
                            provinceSelect.dispatchEvent(new Event('change'));
                        }, 100);
                        break;
                    }
                }
            }
        });

    // Province change - load cities and try to auto-select
    provinceSelect.addEventListener('change', function() {
        if (!this.value) return;

        var provinceText = provinceSelect.options[provinceSelect.selectedIndex].text;
        document.getElementById('input-province-name').value = provinceText;

        // Get saved city for auto-selection from current selected address or session
        var savedCity = '';
        if (currentSelectedAddress) {
            savedCity = currentSelectedAddress.city_name || currentSelectedAddress.city || '';
        } else if (sessionShipping && sessionShipping.city) {
            savedCity = sessionShipping.city;
        }
        if (savedCity && /^\d+$/.test(savedCity)) savedCity = '';

        // Reset dependents
        citySelect.innerHTML = '<option value="">' + i18n.loading + '</option>';
        citySelect.disabled = true;
        districtSelect.innerHTML = '<option value="">' + i18n.selectDistrictText + '</option>';
        districtSelect.disabled = true;
        villageSelect.innerHTML = '<option value="">' + i18n.selectVillageText + '</option>';
        villageSelect.disabled = true;
        courierSelect.disabled = true;
        resetShipping();

        // Load cities
        fetch('{{ route("shipping.cities") }}?province_id=' + this.value)
            .then(function(r) { return r.json(); })
            .then(function(data) {
                citySelect.innerHTML = '<option value="">' + i18n.selectCityText + '</option>';
                data.forEach(function(c) {
                    citySelect.innerHTML += '<option value="' + c.city_id + '">' + (c.type ? c.type + ' ' : '') + c.city_name + '</option>';
                });
                citySelect.disabled = false;

                // Auto-select saved city (use exact match first, then contains)
                if (savedCity) {
                    var found = false;
                    var savedLower = savedCity.toLowerCase();
                    var savedLen = savedCity.length;

                    // First try exact match (case insensitive)
                    for (var i = 0; i < citySelect.options.length; i++) {
                        var opt = citySelect.options[i];
                        if (opt.text.toLowerCase() === savedLower) {
                            citySelect.value = opt.value;
                            found = true;
                            break;
                        }
                    }
                    // Then try contains match (only if lengths are similar)
                    if (!found) {
                        for (var i = 0; i < citySelect.options.length; i++) {
                            var opt = citySelect.options[i];
                            var optLower = opt.text.toLowerCase();
                            var lenDiff = Math.abs(opt.text.length - savedLen);
                            // Only match if similar length AND one contains the other
                            if (lenDiff < 15 && (optLower.includes(savedLower) || savedLower.includes(optLower))) {
                                citySelect.value = opt.value;
                                found = true;
                                break;
                            }
                        }
                    }
                    if (found) {
                        setTimeout(function() {
                            citySelect.dispatchEvent(new Event('change'));
                        }, 50);
                    }
                }
            });
    });

    // City change - load districts and try to auto-select
    citySelect.addEventListener('change', function() {
        if (!this.value) return;

        var cityText = citySelect.options[citySelect.selectedIndex].text;
        document.getElementById('input-city-name').value = cityText;

        // Get saved district from current selected address or session
        var savedDistrict = '';
        if (currentSelectedAddress) {
            savedDistrict = currentSelectedAddress.district || '';
        } else if (sessionShipping && sessionShipping.district) {
            savedDistrict = sessionShipping.district;
        }
        if (savedDistrict && /^\d+$/.test(savedDistrict)) savedDistrict = '';

        // Reset dependents
        districtSelect.innerHTML = '<option value="">' + i18n.loading + '</option>';
        districtSelect.disabled = true;
        villageSelect.innerHTML = '<option value="">' + i18n.selectVillageText + '</option>';
        villageSelect.disabled = true;
        courierSelect.disabled = true;
        document.getElementById('shipping-hint').style.display = 'block';
        resetShipping();

        // Load districts (from Komerce API - returns subdistricts/kelurahan)
        // Komerce endpoint: /v1/destination/district/{city_id} → returns subdistricts
        fetch('{{ route("shipping.districts") }}?city_id=' + this.value)
            .then(function(r) { return r.json(); })
            .then(function(data) {
                districtSelect.innerHTML = '<option value="">' + i18n.selectDistrictText + '</option>';
                data.forEach(function(d) {
                    // district_id = Komerce subdistrict ID (for cost calculation)
                    // district_name = name for display
                    districtSelect.innerHTML += '<option value="' + d.district_id + '" data-name="' + d.district_name + '">' + d.district_name + '</option>';
                });
                districtSelect.disabled = false;

                // Auto-select saved district
                if (savedDistrict) {
                    for (var i = 0; i < districtSelect.options.length; i++) {
                        var opt = districtSelect.options[i];
                        var optText = stripPrefix(opt.text);
                        var distText = stripPrefix(savedDistrict);
                        if (optText.includes(distText) || distText.includes(optText)) {
                            districtSelect.value = opt.value;
                            setTimeout(function() {
                                districtSelect.dispatchEvent(new Event('change'));
                            }, 50);
                            break;
                        }
                    }
                }
            });
    });

    // District change - load villages and try to auto-select
    districtSelect.addEventListener('change', function() {
        if (!this.value) return;

        var districtText = districtSelect.options[districtSelect.selectedIndex].text;
        document.getElementById('input-district-name').value = districtText;

        // Get saved village from current selected address or session
        var savedVillage = '';
        if (currentSelectedAddress) {
            savedVillage = currentSelectedAddress.village || '';
        } else if (sessionShipping && sessionShipping.village) {
            savedVillage = sessionShipping.village;
        }
        if (savedVillage && /^\d+$/.test(savedVillage)) savedVillage = '';

        // Reset dependent
        villageSelect.innerHTML = '<option value="">' + i18n.loading + '</option>';
        villageSelect.disabled = true;

        // Load villages (from Komerce API - sub-district endpoint)
        // Komerce endpoint: /v1/destination/sub-district/{district_id} → returns villages
        fetch('{{ route("shipping.villages") }}?district_id=' + this.value)
            .then(function(r) { return r.json(); })
            .then(function(data) {
                villageSelect.innerHTML = '<option value="">' + i18n.selectVillageText + '</option>';
                data.forEach(function(v) {
                    villageSelect.innerHTML += '<option value="' + v.id + '" data-pos="' + (v.postal_code || '') + '">' + v.name + '</option>';
                });
                villageSelect.disabled = false;

                // Auto-select saved village
                if (savedVillage) {
                    for (var i = 0; i < villageSelect.options.length; i++) {
                        var opt = villageSelect.options[i];
                        var optText = stripPrefix(opt.text);
                        var villText = stripPrefix(savedVillage);
                        if (optText.includes(villText) || villText.includes(optText)) {
                            villageSelect.value = opt.value;
                            var pos = opt.dataset.pos;
                            if (pos) document.getElementById('postal-code').value = pos;
                            document.getElementById('input-village-name').value = savedVillage;
                            // Trigger change to enable courier
                            setTimeout(function() {
                                villageSelect.dispatchEvent(new Event('change'));
                            }, 50);
                            break;
                        }
                    }
                }
            });
    });

    // Village change
    villageSelect.addEventListener('change', function() {
        if (!this.value) return;
        var sel = villageSelect.options[villageSelect.selectedIndex];
        document.getElementById('input-village-name').value = sel.text;
        var pos = sel.dataset.pos;
        if (pos) document.getElementById('postal-code').value = pos;
        courierSelect.disabled = false;
        document.getElementById('shipping-hint').style.display = 'none';
        updateStatus(i18n.addressLoaded);

        // Auto-trigger courier calculation kalau kurir sudah dipilih
        if (courierSelect.value) {
            courierSelect.dispatchEvent(new Event('change'));
        }
    });

    // Courier
    courierSelect.addEventListener('change', function() {
        if (!this.value || !districtSelect.value) return;
        var loading = document.getElementById('shipping-loading');
        var options = document.getElementById('shipping-options');
        var list = document.getElementById('shipping-list');
        loading.style.display = 'block';
        options.style.display = 'none';
        list.innerHTML = '';
        resetShipping();

        fetch('{{ route("shipping.cost") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            },
            // Server menghitung berat dari keranjang dan mengambil nama wilayah dari database,
            // jadi cukup kirim pilihan dropdown dan kurir.
            body: JSON.stringify({
                district: districtSelect.value || '',
                village: villageSelect.value || '',
                courier: this.value
            })
        })
        .then(function(r) {
            return r.json().catch(function() { return {}; }).then(function(body) {
                if (!r.ok) {
                    var err = new Error((body && body.error) || ('HTTP ' + r.status));
                    err.serverMessage = body && body.error;
                    throw err;
                }
                return body;
            });
        })
        .then(function(data) {
            loading.style.display = 'none';
            options.style.display = 'block';
            if (data && data.length && data[0].costs && data[0].costs.length) {
                data[0].costs.forEach(function(svc) {
                    svc.cost.forEach(function(cost) {
                        var div = document.createElement('div');
                        div.className = 'ship-option';
                        div.innerHTML = '<div class="ship-option-inner"><div><strong>' + data[0].name + ' ' + svc.service + '</strong><br><small>' + svc.description + (cost.etd ? ' &bull; ' + cost.etd + ' hari' : '') + '</small></div><span class="ship-price">Rp ' + cost.value.toLocaleString('id-ID') + '</span></div>';
                        div.addEventListener('click', function() {
                            var siblings = document.querySelectorAll('.ship-option');
                            for (var i = 0; i < siblings.length; i++) {
                                siblings[i].classList.remove('selected');
                            }
                            div.classList.add('selected');
                            selectShipping(cost.value, courierSelect.value, svc.service, cost.etd);
                        });
                        list.appendChild(div);
                    });
                });
            } else {
                list.innerHTML = '<p style="text-align:center;color:#999;padding:20px;">' + (i18n.noServices || 'Tidak ada layanan tersedia') + '</p>';
            }
        })
        .catch(function(err) {
            console.error('Cost fetch error', err);
            loading.style.display = 'none';
            options.style.display = 'block';
            var p = document.createElement('p');
            p.style.cssText = 'text-align:center;color:#c62828;padding:12px;';
            // Pesan dari server (mis. "Ongkir belum dapat dihitung") ditampilkan apa adanya; selain itu pesan umum.
            p.textContent = err.serverMessage || i18n.failedLoad || 'Gagal memuat';
            list.innerHTML = '';
            list.appendChild(p);
        });
    });

    function selectShipping(cost, courier, service, etd) {
        document.getElementById('input-shipping-cost').value = cost;
        document.getElementById('input-shipping-courier').value = courier.toUpperCase();
        document.getElementById('input-shipping-service').value = service;
        document.getElementById('input-shipping-etd').value = etd;
        document.getElementById('sidebar-shipping').textContent = 'Rp ' + cost.toLocaleString('id-ID');
        document.getElementById('sidebar-total').textContent = 'Rp ' + (subtotal + cost).toLocaleString('id-ID');
        btnNext.disabled = false;
    }

    function resetShipping() {
        document.getElementById('input-shipping-cost').value = 0;
        document.getElementById('input-shipping-courier').value = '';
        document.getElementById('sidebar-shipping').textContent = '-';
        document.getElementById('sidebar-total').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        btnNext.disabled = true;
    }
})();
</script>
@endpush

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('checkout-ship-v1', [
  { element: '#delivery-method-card', popover: { title: 'Kirim atau ambil sendiri', description: 'Pilih dikirim ke alamat Anda, atau ambil sendiri kalau tersedia.', side: 'bottom' } },
  { element: '#saved-addresses-card', popover: { title: 'Alamat tersimpan', description: 'Ketuk alamat yang sudah pernah Anda simpan supaya tidak perlu mengetik lagi.', side: 'top' } },
  { element: '#address-form-card', popover: { title: 'Isi alamat lengkap', description: 'Isi provinsi, kota, kecamatan, kelurahan, lalu nama jalan. Setelah itu pilih kurir dan ongkos kirim dihitung otomatis.', side: 'top' } }
]);
</script>
@endpush
