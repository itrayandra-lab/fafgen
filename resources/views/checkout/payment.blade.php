@extends('layouts.store')
@section('title', __('messages.checkout') . ' - ' . __('messages.payment'))
@section('content')
<style>
.vc-all{border:1px solid #e5e7eb;border-radius:8px;background:#fafafa}
.vc-all>summary{cursor:pointer;padding:12px 16px;font-weight:700;font-size:13px;color:#17140f;list-style:none;display:flex;align-items:center;gap:8px}
.vc-all>summary::-webkit-details-marker{display:none}
.vc-all>summary::after{content:'▾';margin-left:auto;color:#888}
.vc-all[open]>summary::after{content:'▴'}
.vc-n{background:#cfa95e;color:#17140f;border-radius:999px;padding:0 8px;font-size:12px}
.vc-wrap{padding:4px 16px 14px}
.vc-sec{margin-top:10px}
.vc-title{font-size:12px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.03em;margin:0 0 8px}
</style>

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>Cek pesanan &amp; bayar</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('shop.index') }}">{{ __('messages.shop_home') }}</a></li>
        <li><a href="{{ route('checkout.index') }}">{{ __('messages.shipping') }}</a></li>
        <li class="active">{{ __('messages.payment') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
@include('partials.employee-quota')
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">

      <!-- Progress Steps -->
      <div style="display:flex;justify-content:center;margin-bottom:40px;gap:0;">
        <div style="text-align:center;flex:1;max-width:200px;">
          <div style="width:40px;height:40px;background:#8a6620;color:#fff;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;">✓</div>
          <p style="margin-top:8px;font-size:12px;font-weight:600;color:#8a6620;">{{ __('messages.shipping') }}</p>
        </div>
        <div style="flex:1;max-width:100px;display:flex;align-items:center;padding-bottom:20px;"><div style="height:2px;background:#17140f;width:100%;"></div></div>
        <div style="text-align:center;flex:1;max-width:200px;">
          <div style="width:40px;height:40px;background:#17140f;color:#fff;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;">2</div>
          <p style="margin-top:8px;font-size:12px;font-weight:600;color:#17140f;">{{ __('messages.payment') }}</p>
        </div>
      </div>

      <div class="row">
        <div class="col-md-7">
          @if($isPickup)
          <!-- Pickup Summary -->
          <div style="background:#f8f1de;border:1px solid #a5d6a7;padding:25px;border-radius:8px;margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
              <h5 style="margin:0;color:#2e7d32;">🏭 {{ __('messages.delivery_option_pickup') ?? 'Ambil di Pabrik' }}</h5>
              <a href="{{ route('checkout.index') }}" style="font-size:12px;color:#17140f;font-weight:600;">{{ __('messages.admin_edit') }}</a>
            </div>
            <div style="background:#fff;border-radius:6px;padding:15px;font-size:13px;line-height:1.8;">
              <strong>{{ $shipping['recipient_name'] }}</strong> &bull; {{ $shipping['phone'] }}<br>
              <span style="color:#2e7d32;">{{ __('messages.pickup_notice') ?? 'Pesanan tidak dikirim. Silakan ambil langsung di pabrik setelah pembayaran dikonfirmasi. Ongkos kirim Rp 0.' }}</span>
              @php $__site = \App\Models\SiteIdentity::getDefault(); @endphp
              @if($__site)<br><span style="color:#166534;">📍 {{ $__site->name }} — {{ $__site->address }}{{ $__site->city_name ? ', ' . $__site->city_name : '' }}</span>@endif
            </div>
          </div>
          @else
          <!-- Shipping Summary -->
          <div style="background:#fff;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:8px;margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
              <h5 style="margin:0;">📍 {{ __('messages.shipping_address') }}</h5>
              <a href="{{ route('checkout.index') }}" style="font-size:12px;color:#17140f;font-weight:600;">{{ __('messages.admin_edit') }}</a>
            </div>
            <div style="background:#f8f9fa;border-radius:6px;padding:15px;font-size:13px;line-height:1.8;">
              <strong>{{ $shipping['recipient_name'] }}</strong> &bull; {{ $shipping['phone'] }}<br>
              @if(!empty($shipping['shipping_street'])){{ $shipping['shipping_street'] }}<br>@endif
              @if(!empty($shipping['village'])){{ __('messages.address_kel') ?? 'Kel.' }} {{ $shipping['village'] }}, @endif
              @if(!empty($shipping['district'])){{ __('messages.address_kec') ?? 'Kec.' }} {{ $shipping['district'] }}, @endif
              {{ $shipping['city'] }}, {{ $shipping['province'] }} {{ $shipping['postal_code'] }}
              @if(!empty($shipping['address']))<br><span style="color:#999;">Patokan: {{ $shipping['address'] }}</span>@endif
            </div>
          </div>

          <!-- Courier Summary -->
          <div style="background:#fff;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:8px;margin-bottom:20px;">
            <h5 style="margin-bottom:15px;">🚚 {{ __('messages.shipping') }}</h5>
            <div style="display:flex;justify-content:space-between;align-items:center;background:#f8f9fa;border-radius:6px;padding:15px;">
              <div>
                <strong>{{ strtoupper($shipping['shipping_courier']) }} {{ $shipping['shipping_service'] }}</strong>
                @if($shipping['shipping_etd'])
                <br><small style="color:#888;">{{ __('messages.shipping_estimate') ?? 'Estimasi' }} {{ $shipping['shipping_etd'] }} {{ __('messages.shipping_estimate_days') }}</small>
                @endif
              </div>
              <strong style="font-size:15px;">{{ formatRupiah($shippingCost) }}</strong>
            </div>
          </div>
          @endif


          <!-- Voucher -->
          <div style="background:#fff;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:8px;margin-bottom:20px;">
            <h5 style="margin-bottom:15px;">🎟️ {{ __('messages.voucher') ?? 'Voucher' }}</h5>

            <form id="voucher-manual-form" style="display:flex;gap:10px;margin-bottom:16px;">
              @csrf
              <input type="text" name="voucher_code" id="voucher-code-input" class="form-control" placeholder="{{ __('messages.enter_voucher_code') }}" style="flex:1;padding:10px 14px;">
              <button type="submit" class="btn btn-inverse" style="padding:10px 24px;white-space:nowrap;">{{ __('messages.payment_use_voucher') }}</button>
            </form>
            <small id="voucher-manual-msg" style="display:none;margin:-8px 0 12px;"></small>

            @php $__vcCount = $productVouchers->count() + ($isPickup ? 0 : $shippingVouchers->count()); @endphp
            <details class="vc-all" {{ ($productVoucher || $shippingVoucher) ? 'open' : '' }}>
            <summary>🎟️ Lihat voucher yang tersedia @if($__vcCount > 0)<span class="vc-n">{{ $__vcCount }}</span>@endif</summary>
            <div class="vc-wrap">
<div class="vc-sec">
<p class="vc-title">📦 {{ __('messages.voucher_scope_product') }}</p>
<div>
                            @if($productVoucher)
                <div style="background:#e8f5e9;border:1px solid #a5d6a7;border-radius:6px;padding:12px 15px;display:flex;align-items:center;justify-content:space-between;">
                  <div>
                    <strong style="color:#2e7d32;">{{ $productVoucher->code }}</strong>
                    <small style="display:block;color:#666;">
                      @if($productVoucher->type === 'percentage')
                        {{ __('messages.payment_discount') }} {{ (int)$productVoucher->value }}% @if($productVoucher->max_discount)({{ __('messages.payment_max') }} {{ formatRupiah($productVoucher->max_discount) }})@endif
                      @else
                        {{ __('messages.payment_discount') }} {{ formatRupiah($productVoucher->value) }}
                      @endif
                    </small>
                  </div>
                  <button type="button" class="js-remove-voucher" data-scope="product" style="background:none;border:none;color:#c62828;cursor:pointer;font-size:20px;font-weight:700;">&times;</button>
                </div>
              @elseif($productVouchers->isEmpty())
                <small style="color:#aaa;">{{ __('messages.voucher_none_available') }}</small>
              @else
                <div style="display:flex;flex-direction:column;gap:8px;">
                  @foreach($productVouchers as $row)
                    @php($v = $row['voucher'])
                    <div class="js-voucher-card" data-code="{{ $v->code }}" data-eligible="{{ $row['eligible'] ? '1' : '0' }}"
                      style="border:1px dashed {{ $row['eligible'] ? '#8a6620' : '#ddd' }};border-radius:6px;padding:10px 12px;display:flex;justify-content:space-between;align-items:center;gap:10px;{{ $row['eligible'] ? 'cursor:pointer;background:#f6fdf8;' : 'opacity:.55;' }}">
                      <div>
                        <strong style="font-size:13px;color:#17140f;">{{ $v->code }}</strong>
                        <small style="display:block;color:#666;">
                          @if($v->type === 'percentage')
                            {{ __('messages.payment_discount') }} {{ (int)$v->value }}% @if($v->max_discount)({{ __('messages.payment_max') }} {{ formatRupiah($v->max_discount) }})@endif
                          @else
                            {{ __('messages.payment_discount') }} {{ formatRupiah($v->value) }}
                          @endif
                          @if($v->min_purchase)
                            &middot; {{ __('messages.voucher_min_purchase_label') }} {{ formatRupiah($v->min_purchase) }}
                          @endif
                        </small>
                        @if(!$row['eligible'])
                          <small style="display:block;color:#e67e22;">{{ __('messages.voucher_shortfall', ['amount' => formatRupiah($row['shortfall'])]) }}</small>
                        @endif
                      </div>
                      <span style="font-size:11px;font-weight:700;color:{{ $row['eligible'] ? '#8a6620' : '#aaa' }};white-space:nowrap;">
                        {{ $row['eligible'] ? __('messages.voucher_use_btn') : __('messages.voucher_locked') }}
                      </span>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
</div>
@unless($isPickup)
<div class="vc-sec">
<p class="vc-title">🚚 {{ __('messages.voucher_scope_shipping') }}</p>
<div>
                            @if($shippingVoucher)
                <div style="background:#e8f5e9;border:1px solid #a5d6a7;border-radius:6px;padding:12px 15px;display:flex;align-items:center;justify-content:space-between;">
                  <div>
                    <strong style="color:#2e7d32;">{{ $shippingVoucher->code }}</strong>
                    <small style="display:block;color:#666;">
                      @if($shippingVoucher->type === 'percentage')
                        {{ __('messages.payment_discount') }} {{ (int)$shippingVoucher->value }}% @if($shippingVoucher->max_discount)({{ __('messages.payment_max') }} {{ formatRupiah($shippingVoucher->max_discount) }})@endif
                      @else
                        {{ __('messages.payment_discount') }} {{ formatRupiah($shippingVoucher->value) }}
                      @endif
                    </small>
                  </div>
                  <button type="button" class="js-remove-voucher" data-scope="shipping" style="background:none;border:none;color:#c62828;cursor:pointer;font-size:20px;font-weight:700;">&times;</button>
                </div>
              @elseif($shippingVouchers->isEmpty())
                <small style="color:#aaa;">{{ __('messages.voucher_none_available') }}</small>
              @else
                <div style="display:flex;flex-direction:column;gap:8px;">
                  @foreach($shippingVouchers as $row)
                    @php($v = $row['voucher'])
                    <div class="js-voucher-card" data-code="{{ $v->code }}" data-eligible="{{ $row['eligible'] ? '1' : '0' }}"
                      style="border:1px dashed {{ $row['eligible'] ? '#8a6620' : '#ddd' }};border-radius:6px;padding:10px 12px;display:flex;justify-content:space-between;align-items:center;gap:10px;{{ $row['eligible'] ? 'cursor:pointer;background:#f6fdf8;' : 'opacity:.55;' }}">
                      <div>
                        <strong style="font-size:13px;color:#17140f;">{{ $v->code }}</strong>
                        <small style="display:block;color:#666;">
                          @if($v->type === 'percentage')
                            {{ __('messages.payment_discount') }} {{ (int)$v->value }}% @if($v->max_discount)({{ __('messages.payment_max') }} {{ formatRupiah($v->max_discount) }})@endif
                          @else
                            {{ __('messages.payment_discount') }} {{ formatRupiah($v->value) }}
                          @endif
                          @if($v->min_purchase)
                            &middot; {{ __('messages.voucher_min_purchase_label') }} {{ formatRupiah($v->min_purchase) }}
                          @endif
                        </small>
                        @if(!$row['eligible'])
                          <small style="display:block;color:#e67e22;">{{ __('messages.voucher_shortfall', ['amount' => formatRupiah($row['shortfall'])]) }}</small>
                        @endif
                      </div>
                      <span style="font-size:11px;font-weight:700;color:{{ $row['eligible'] ? '#8a6620' : '#aaa' }};white-space:nowrap;">
                        {{ $row['eligible'] ? __('messages.voucher_use_btn') : __('messages.voucher_locked') }}
                      </span>
                    </div>
                  @endforeach
                </div>
              @endif
</div>
</div>
@endunless
            </div>
            </details>


          </div>
        </div>

        <!-- Order Summary + Confirm -->
        <div class="col-md-5">
          <div style="background:#f9f9f9;padding:25px;border-radius:8px;position:sticky;top:20px;">
            <h5 style="margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid #cfa95e;">📋 {{ __('messages.order_summary') }}</h5>

            @foreach($cartItems as $item)
            <div style="display:flex;gap:10px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid #eee;">
              <img src="{{ $item['product']->image_url }}" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
              <div style="flex:1;min-width:0;">
                <p style="margin:0;font-size:12px;font-weight:600;color:#17140f;">{{ Str::limit($item['product']->name, 35) }}</p>
                <small style="color:#999;">{{ $item['quantity'] }}x @ {{ formatRupiah($item['unit_price'] ?? $item['product']->effective_price) }}</small>
              </div>
              <span style="font-size:12px;font-weight:600;">{{ formatRupiah($item['subtotal']) }}</span>
            </div>
            @endforeach


            <div style="margin-top:15px;font-size:14px;">
              <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span>{{ __('messages.subtotal') }}</span><span>{{ formatRupiah($subtotal) }}</span>
              </div>
              <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span>{{ __('messages.shipping_cost_label') }}</span><span>{{ formatRupiah($shippingCost) }}</span>
              </div>
              @if($voucherDiscount > 0)
              <div style="display:flex;justify-content:space-between;margin-bottom:8px;color:#2e7d32;">
                <span>{{ __('messages.discount') }} ({{ $productVoucher->code }})</span><span>-{{ formatRupiah($voucherDiscount) }}</span>
              </div>
              @endif
              @if($shippingVoucherDiscount > 0)
              <div style="display:flex;justify-content:space-between;margin-bottom:8px;color:#2e7d32;">
                <span>{{ __('messages.voucher_shipping_discount_label') }} ({{ $shippingVoucher->code }})</span><span>-{{ formatRupiah($shippingVoucherDiscount) }}</span>
              </div>
              @endif
              <div style="display:flex;justify-content:space-between;padding-top:12px;border-top:2px solid #17140f;font-weight:700;font-size:18px;">
                <span>{{ __('messages.th_total') }}</span><span>{{ formatRupiah($total) }}</span>
              </div>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST" style="margin-top:20px;">
              @csrf
              <button type="submit" class="btn btn-inverse" style="width:100%;padding:16px;font-size:15px;border-radius:6px;">
                {{ strtoupper(__('messages.place_order')) }}
              </button>
            </form>

            <p style="text-align:center;margin-top:12px;font-size:11px;color:#999;">
              {{ __('messages.checkout_redirect_midtrans') ?? 'By clicking above, you will be redirected to Midtrans payment page.' }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const msgEl = document.getElementById('voucher-manual-msg');

  function showMsg(message, ok) {
    if (!message) return;
    msgEl.textContent = message;
    msgEl.style.display = 'block';
    msgEl.style.color = ok ? '#2e7d32' : '#c62828';
  }

  function submitVoucher(code) {
    return fetch('{{ route('checkout.applyVoucher') }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify({ voucher_code: code }),
    }).then(r => r.json());
  }

  document.getElementById('voucher-manual-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const code = document.getElementById('voucher-code-input').value.trim();
    if (!code) return;
    submitVoucher(code).then(res => {
      if (res.success) {
        window.location.reload();
      } else {
        showMsg(res.message, false);
      }
    });
  });

  document.querySelectorAll('.js-voucher-card').forEach(function (card) {
    if (card.dataset.eligible !== '1') return;
    card.addEventListener('click', function () {
      submitVoucher(card.dataset.code).then(res => {
        if (res.success) {
          window.location.reload();
        } else {
          showMsg(res.message, false);
        }
      });
    });
  });

  document.querySelectorAll('.js-remove-voucher').forEach(function (btn) {
    btn.addEventListener('click', function () {
      fetch('{{ route('checkout.removeVoucher') }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: JSON.stringify({ scope: btn.dataset.scope }),
      }).then(() => window.location.reload());
    });
  });
})();
</script>
@endpush

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('checkout-pay-v1', [
  { element: '#voucher-manual-form', popover: { title: 'Punya voucher?', description: 'Ketik kodenya lalu ketuk tombol pakai, atau pilih dari daftar di bawahnya. Boleh dikosongkan.', side: 'bottom' } },
  { element: 'form[action*="checkout"][method="POST"]:last-of-type button[type="submit"], form[action*="checkout"] button.btn-inverse', popover: { title: 'Buat pesanan', description: 'Periksa pesanan Anda, lalu ketuk tombol ini. Anda akan dibawa ke halaman pembayaran. Bayar dalam 24 jam ya.', side: 'top' } }
]);
</script>
@endpush
