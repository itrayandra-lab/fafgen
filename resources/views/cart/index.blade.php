@extends('layouts.store')
@section('title', __('messages.cart'))
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>{{ __('messages.cart') }}</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('shop.index') }}">{{ __('messages.shop_home') }}</a></li>
        <li class="active">{{ __('messages.cart') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
@include('partials.employee-quota')
  <section style="padding:40px 0 80px;">
    <div class="container">

      @if(!empty($cartItems))
      <div class="row">
        <div class="col-md-8">
          <div class="cart-items-wrapper">
            @foreach($cartItems as $item)
            <div class="cart-item" data-item-id="{{ $item['id'] }}">
              <input type="checkbox" class="item-checkbox" data-item-id="{{ $item['id'] }}" {{ $item['is_selected'] ? 'checked' : '' }} style="width:20px;height:20px;cursor:pointer;margin-right:8px;">
              <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="cart-item-img">
              <div class="cart-item-info">
                <a href="{{ route('product.show', $item['product']->slug) }}" class="cart-item-name">{{ $item['product']->name }}</a>
                @if($item['product']->category)
                  <span class="cart-item-cat">{{ $item['product']->category->name }}</span>
                @endif
                @php
                  $activeMode = auth()->check() ? (auth()->user()->active_mode ?? 'customer') : 'customer';
                  $showModeBadge = in_array($activeMode, ['dropshipper', 'employee']);
                @endphp
                <span class="cart-item-price">
                  @if($showModeBadge)
                    <span class="mode-price-badge">{{ $activeMode === 'dropshipper' ? 'Harga Dropshipper' : 'Harga Karyawan' }}</span>
                  @endif
                  {{ formatRupiah($item['unit_price'] ?? $item['product']->effective_price) }}
                </span>
              </div>
              <div class="cart-item-actions">
                <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="cart-qty-form">
                  @csrf @method('PATCH')
                  <div class="cart-qty">
                    <button type="button" class="qty-btn minus" onclick="changeQty(this, -1)">−</button>
                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" class="qty-input" onchange="this.form.submit()">
                    <button type="button" class="qty-btn plus" onclick="changeQty(this, 1)">+</button>
                  </div>
                </form>
                <span class="cart-item-subtotal">{{ formatRupiah($item['subtotal']) }}</span>
                <form action="{{ route('cart.remove', $item['id']) }}" method="POST" style="margin:0;">
                  @csrf @method('DELETE')
                  <button type="submit" class="cart-remove-btn" title="{{ __('messages.remove') }}">🗑️</button>
                </form>
              </div>
            </div>
            @endforeach
          </div>
          <a href="{{ route('catalog') }}" style="display:inline-flex;align-items:center;gap:6px;margin-top:20px;color:#17140f;font-weight:600;font-size:14px;text-decoration:none;">← {{ __('messages.continue_shopping_link') }}</a>
        </div>

        <div class="col-md-4">
          <div class="cart-summary">
            <h5>{{ __('messages.order_summary') }}</h5>
            <div class="cart-summary-row">
              <span>{{ __('messages.subtotal') }} (<span id="selected-count">{{ count($cartItems) }}</span>)</span>
              <strong id="selected-subtotal">{{ formatRupiah($subtotal) }}</strong>
            </div>
            <div class="cart-summary-row">
              <span>{{ __('messages.shipping_cost_label') }}</span>
              <span style="color:#888;font-size:13px;">{{ __('messages.shipping_calculated') }}</span>
            </div>
            <div class="cart-summary-total">
              <span>{{ __('messages.total') }}</span>
              <span id="selected-total">{{ formatRupiah($subtotal) }}</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn-checkout">{{ strtoupper(__('messages.continue_to_checkout')) }}</a>
          </div>
        </div>
      </div>

      @else
      <div style="text-align:center;padding:80px 20px;">
        <div style="font-size:64px;margin-bottom:15px;">🛒</div>
        <h4 style="color:#555;margin-bottom:8px;">{{ __('messages.empty_cart') }}</h4>
        <p style="color:#999;margin-bottom:25px;">{{ __('messages.empty_cart_desc') }}</p>
        <a href="{{ route('catalog') }}" class="btn-checkout" style="display:inline-block;width:auto;padding:14px 40px;">{{ strtoupper(__('messages.start_shopping')) }}</a>
      </div>
      @endif

    </div>
  </section>
</div>

<style>
.cart-items-wrapper { display:flex; flex-direction:column; gap:12px; }
.cart-item { display:flex; align-items:center; gap:16px; background:#fff; padding:18px 20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
.cart-item-img { width:70px; height:70px; object-fit:cover; border-radius:8px; flex-shrink:0; }
.cart-item-info { flex:1; min-width:0; }
.cart-item-name { display:block; font-size:14px; font-weight:600; color:#17140f; text-decoration:none; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.cart-item-name:hover { color:#555; }
.cart-item-cat { display:block; font-size:11px; color:#999; margin-bottom:4px; }
.cart-item-price { display:flex; flex-direction:column; gap:2px; font-size:14px; font-weight:700; color:#17140f; }
.mode-price-badge { font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; padding:2px 6px; border-radius:4px; display:inline-block; margin-bottom:2px; }
.mode-price-badge { background:#fff3e0; color:#e65100; }

.cart-item-actions { display:flex; align-items:center; gap:16px; flex-shrink:0; }
.cart-item-subtotal { font-size:15px; font-weight:700; color:#17140f; min-width:90px; text-align:right; }

.cart-qty { display:inline-flex; align-items:center; border:1px solid #e0e0e0; border-radius:8px; overflow:hidden; }
.qty-btn { width:32px; height:32px; border:none; background:#f5f5f5; cursor:pointer; font-size:16px; font-weight:700; color:#555; transition:background 0.2s; }
.qty-btn:hover { background:#e0e0e0; }
.qty-input { width:40px; height:32px; border:none; text-align:center; font-size:14px; font-weight:600; outline:none; }
.qty-input::-webkit-inner-spin-button { -webkit-appearance:none; }

.cart-remove-btn { background:none; border:none; font-size:18px; cursor:pointer; opacity:0.6; transition:opacity 0.2s; padding:4px; }
.cart-remove-btn:hover { opacity:1; }

.cart-summary { background:#f9f9f9; padding:28px; border-radius:10px; position:sticky; top:20px; }
.cart-summary h5 { margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #cfa95e; font-size:16px; }
.cart-summary-row { display:flex; justify-content:space-between; margin-bottom:10px; font-size:14px; }
.cart-summary-total { display:flex; justify-content:space-between; padding-top:14px; margin-top:10px; border-top:2px solid #17140f; font-weight:700; font-size:17px; }

.btn-checkout { display:block; width:100%; padding:14px; background:#17140f; color:#fff; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; margin-top:20px; text-align:center; text-decoration:none; transition:background 0.2s; }
.btn-checkout:hover { background:#1a2530; color:#fff; }

/* Mobile */
@media (max-width: 768px) {
  .cart-item {
    flex-wrap: wrap !important;
    padding: 12px !important;
    gap: 10px !important;
    position: relative !important;
  }
  .cart-item-img {
    width: 72px !important;
    height: 72px !important;
  }
  .cart-item-info {
    flex: 1 !important;
    min-width: 0 !important;
  }
  .cart-item-name {
    font-size: 13px !important;
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: unset !important;
    -webkit-line-clamp: 2 !important;
    display: -webkit-box !important;
    -webkit-box-orient: vertical !important;
  }
  .cart-item-actions {
    width: 100% !important;
    justify-content: space-between !important;
    padding-top: 10px !important;
    border-top: 1px solid #f0f0f0 !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
  }
  .cart-item-subtotal {
    min-width: auto !important;
    font-size: 14px !important;
  }
  .cart-remove-btn {
    position: absolute !important;
    top: 8px !important;
    right: 8px !important;
  }
  .cart-summary {
    position: static !important;
    margin-top: 20px !important;
    padding: 16px !important;
    border-radius: 12px 12px 0 0 !important;
    background: #fff !important;
    box-shadow: 0 -4px 20px rgba(0,0,0,0.1) !important;
  }
  .cart-summary .btn-checkout {
    margin-top: 14px !important;
  }
  .row [class*="col-md-8"] {
    padding: 0 !important;
  }
  .row [class*="col-md-4"] {
    padding: 0 !important;
  }
}
</style>

<script>
document.querySelectorAll('.item-checkbox').forEach(checkbox => {
  checkbox.addEventListener('change', function() {
    const itemId = this.dataset.itemId;
    const isChecked = this.checked;

    fetch(`{{ url('/keranjang') }}/${itemId}/toggle`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify({ is_selected: isChecked })
    }).then(() => {
      updateCartSummary();
    });
  });
});

function updateCartSummary() {
  let selectedCount = document.querySelectorAll('.item-checkbox:checked').length;
  let selectedSubtotal = 0;

  document.querySelectorAll('.cart-item').forEach(item => {
    const checkbox = item.querySelector('.item-checkbox');
    if (checkbox.checked) {
      const subtotalText = item.querySelector('.cart-item-subtotal').textContent.replace(/[^\d]/g, '');
      selectedSubtotal += parseInt(subtotalText) || 0;
    }
  });

  document.getElementById('selected-count').textContent = selectedCount;
  document.getElementById('selected-subtotal').textContent = formatRupiah(selectedSubtotal);
  document.getElementById('selected-total').textContent = formatRupiah(selectedSubtotal);
}

function formatRupiah(num) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(num);
}
</script>

@endsection

@push('scripts')
<script>
function changeQty(btn, delta) {
    const input = btn.parentElement.querySelector('.qty-input');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 99) val = 99;
    input.value = val;
    input.form.submit();
}
</script>
@endpush

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('cart-v1', [
  { element: '.cart-item', popover: { title: 'Pilih yang dibeli', description: 'Beri tanda centang pada produk yang ingin dibeli sekarang. Yang tidak dicentang tetap tersimpan di keranjang.', side: 'bottom' } },
  { element: '.cart-qty', popover: { title: 'Ubah jumlah', description: 'Ketuk tanda plus atau minus untuk mengubah jumlah.', side: 'top' } },
  { element: '.cart-summary', popover: { title: 'Ringkasan', description: 'Total belanja Anda. Ongkos kirim dihitung di langkah berikutnya.', side: 'top' } },
  { element: '.btn-checkout', popover: { title: 'Lanjut ke Checkout', description: 'Ketuk untuk mengisi alamat dan memilih kurir.', side: 'top' } }
]);
</script>
@endpush
