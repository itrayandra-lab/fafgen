@extends('layouts.store')
@section('title', __('messages.order_detail'))
@section('content')

  <section class="sub-bnr" data-stellar-background-ratio="0.5">
    <div class="position-center-center">
      <div class="container">
        <h4>{{ __('messages.order_detail') }}</h4>
        <ol class="breadcrumb">
          <li><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
          <li><a href="{{ route('orders.index') }}">{{ __('messages.order') }}</a></li>
          <li class="active">{{ $order->order_number }}</li>
        </ol>
      </div>
    </div>
  </section>

  <div id="content">
    <section class="padding-top-100 padding-bottom-100">
      <div class="container">

        @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:25px;">{{ session('success') }}</div>
        @endif

        <div class="row">
          <div class="col-md-8">
            <div style="background:#fff;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:6px;margin-bottom:25px;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:15px;border-bottom:2px solid #cfa95e;">
                <h5 style="margin:0;">{{ __('messages.order') }} #{{ $order->order_number }}</h5>
                <span style="display:inline-block;padding:6px 14px;border-radius:4px;font-size:13px;font-weight:600;color:#fff;white-space:nowrap;background:{{ $order->status==='delivered'?'#8a6620':($order->status==='cancelled'?'#e74c3c':($order->status==='shipped'?'#2980b9':'#f39c12')) }};">
                  {{ $order->status_label }}
                </span>
              </div>
              @foreach($order->items as $item)
              <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f5f5f5;">
                <div>
                  <p style="margin:0;font-weight:600;color:#17140f;">{{ $item->product_name }}</p>
                  <small style="color:#999;">Qty: {{ $item->quantity }} × {{ formatRupiah($item->product_price) }}</small>
                </div>
                <strong>{{ formatRupiah($item->subtotal) }}</strong>
              </div>
              @endforeach
              <div style="margin-top:15px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                  <span>{{ __('messages.subtotal') }}</span><span>{{ formatRupiah($order->subtotal) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-top:12px;border-top:2px solid #17140f;font-weight:700;font-size:16px;">
                  <span>{{ __('messages.total') }}</span><span>{{ formatRupiah($order->total) }}</span>
                </div>
              </div>
            </div>

            @if($order->isPickup())
            <div style="background:#f8f1de;border:1px solid #a5d6a7;padding:25px;border-radius:6px;">
              <h6 style="margin-bottom:15px;padding-bottom:10px;border-bottom:2px solid #a5d6a7;color:#2e7d32;">🏭 {{ __('messages.delivery_option_pickup') ?? 'Ambil di Pabrik' }}</h6>
              @php $__site = \App\Models\SiteIdentity::getDefault(); @endphp
              <p style="margin:0;line-height:1.8;color:#2e7d32;">
                Pengambil: <strong>{{ $order->recipient_name ?: ($order->user->name ?? '') }}</strong> · {{ $order->phone }}<br>
                @if($order->status === 'shipped')
                  <strong style="font-size:16px;">✅ Pesananmu sudah siap diambil.</strong><br>
                @elseif($order->status === 'delivered')
                  Pesanan ini sudah diambil.<br>
                @elseif($order->payment_status === 'paid')
                  Pesananmu sedang disiapkan. Kamu akan melihat tulisan <strong>Siap diambil</strong> di sini begitu bisa diambil.<br>
                @else
                  Setelah pembayaran diterima, pesananmu disiapkan lalu bisa diambil di pabrik. Ongkos kirim Rp 0.<br>
                @endif
                @if($__site)
                  <span style="color:#166534;">📍 {{ $__site->name }} — {{ $__site->address }}{{ $__site->city_name ? ', ' . $__site->city_name : '' }}.
                  @if($__site->phone) Hubungi {{ $__site->contact_person ?: 'kami' }}: {{ $__site->phone }}.@endif</span>
                @endif
              </p>
            </div>
            @else
            <div style="background:#fff;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.07);border-radius:6px;">
              <h6 style="margin-bottom:15px;padding-bottom:10px;border-bottom:2px solid #cfa95e;">{{ __('messages.shipping_address') }}</h6>
              <p style="margin:0;line-height:1.8;color:#555;">
                <strong>{{ $order->recipient_name ?: ($order->user->name ?? '') }}</strong> · {{ $order->phone }}<br>
                @if($order->shipping_street){{ $order->shipping_street }}<br>@endif
                @if($order->shipping_village)Kel. {{ $order->shipping_village }}, @endif
                @if($order->shipping_district)Kec. {{ $order->shipping_district }}, @endif
                {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                @if($order->shipping_address)<br><span style="color:#999;">Patokan: {{ $order->shipping_address }}</span>@endif
              </p>
            </div>
            @endif
          </div>

          <div class="col-md-4">
            <!-- Tahapan pesanan -->
            @include('partials.order-steps', ['order' => $order])
            <!-- Status -->
            @php
              $statusBg = [
                'pending_payment' => ['bg' => '#fff3cd', 'border' => '#ffeeba', 'text' => '#f39c12'],
                'confirmed' => ['bg' => '#e3f2fd', 'border' => '#bbdefb', 'text' => '#3498db'],
                'processing' => ['bg' => '#e3f2fd', 'border' => '#bbdefb', 'text' => '#3498db'],
                'shipped' => ['bg' => '#e1f0fa', 'border' => '#a8d4ef', 'text' => '#2980b9'],
                'delivered' => ['bg' => '#d4edda', 'border' => '#c3e6cb', 'text' => '#8a6620'],
                'cancelled' => ['bg' => '#f8d7da', 'border' => '#f5c6cb', 'text' => '#e74c3c'],
                'expired' => ['bg' => '#eceff1', 'border' => '#cfd8dc', 'text' => '#95a5a6'],
              ];
              $s = $statusBg[$order->status] ?? $statusBg['pending_payment'];
              $statusTimestamp = match($order->status) {
                'delivered' => $order->delivered_at,
                'shipped' => $order->shipped_at,
                'cancelled' => $order->cancelled_at,
                'confirmed', 'processing' => $order->paid_at,
                default => null,
              };
            @endphp
            <div style="background:#fff;padding:20px;border-radius:6px;margin-bottom:15px;border:2px solid #cfa95e;">
              <h6 style="margin-bottom:15px;color:#17140f;font-weight:700;">{{ __('messages.order_status_section') }}</h6>

              <div style="padding:12px;border-radius:6px;background:{{ $s['bg'] }};border:1px solid {{ $s['border'] }};">
                <div style="font-size:16px;font-weight:700;color:{{ $s['text'] }};">
                  {{ $order->status_label }}
                </div>
                @if($statusTimestamp)
                  <small style="display:block;color:#666;font-weight:400;margin-top:4px;">{{ $statusTimestamp->format('d M Y H:i') }}</small>
                @endif
              </div>

              @if($order->status === 'pending_payment' && $order->payment_expired_at)
              <div style="margin-top:12px;padding:12px;border-radius:6px;background:#fff3cd;border:1px solid #ffeeba;">
                <div style="font-size:13px;font-weight:600;color:#f39c12;margin-bottom:8px;">{{ __('messages.order_payment_time_remaining') }}</div>
                <div style="font-size:18px;font-weight:700;color:#f39c12;font-family:monospace;text-align:center;padding:8px;background:#fff;border-radius:4px;" id="payment-timer">
                  {{ $order->getPaymentRemainingFormatted() }}
                </div>
                <small style="display:block;color:#856404;margin-top:8px;text-align:center;font-weight:500;">
                  {{ __('messages.order_payment_expires_24h') }}
                </small>
              </div>
              @endif
            </div>

            <div style="background:#f9f9f9;padding:25px;border-radius:6px;margin-bottom:15px;">
              <h6 style="margin-bottom:15px;padding-bottom:10px;border-bottom:2px solid #cfa95e;">{{ __('messages.order_info') }}</h6>
              <div style="font-size:13px;color:#666;line-height:2.2;">
                <div style="display:flex;justify-content:space-between;">
                  <span>{{ __('messages.date') }}</span><strong>{{ $order->created_at->format('d M Y H:i') }}</strong>
                </div>
                @if($order->shipping_courier)
                <div style="display:flex;justify-content:space-between;">
                  <span>{{ __('messages.courier') }}</span><strong>{{ $order->courier_name }} {{ $order->shipping_service }}</strong>
                </div>
                @endif

                {{-- Perjalanan paket otomatis (resi diisi tim, posisinya dicek sendiri) --}}
                @if($order->has_tracking)
                  @include('partials.shipment-timeline', ['order' => $order, 'trackUrl' => route('orders.track', $order->order_number)])
                @elseif($order->payment_status === 'paid' && !$order->isPickup() && !in_array($order->status, ['cancelled', 'delivered']))
                  <div style="margin-top:15px;padding:14px;background:#fffbeb;border-radius:12px;border:1px solid #fde68a;font-size:13px;line-height:1.6;color:#92400e;">
                    📦 Pesananmu sedang disiapkan. Nomor resi dan perjalanan paket akan muncul di sini begitu paket diserahkan ke kurir.
                  </div>
                @endif

                @if($order->shipping_cost > 0)
                <div style="display:flex;justify-content:space-between;">
                  <span>{{ __('messages.shipping_cost_label') }}</span><strong>{{ formatRupiah($order->shipping_cost) }}</strong>
                </div>
                @endif
                @if($order->voucher_discount > 0)
                <div style="display:flex;justify-content:space-between;">
                  <span>{{ __('messages.discount') }} ({{ $order->voucher_code }})</span><strong style="color:#2e7d32;">-{{ formatRupiah($order->voucher_discount) }}</strong>
                </div>
                @endif
                @if($order->shipping_voucher_discount > 0)
                <div style="display:flex;justify-content:space-between;">
                  <span>{{ __('messages.voucher_shipping_discount_label') }} ({{ $order->shipping_voucher_code }})</span><strong style="color:#2e7d32;">-{{ formatRupiah($order->shipping_voucher_discount) }}</strong>
                </div>
                @endif
              </div>
            </div>

            @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
            <a href="{{ route('payment.pay', $order->order_number) }}" class="btn btn-inverse" style="width:100%;text-align:center;padding:14px;font-size:15px;margin-bottom:10px;background:#8a6620;border-color:#8a6620;">
              💳 {{ strtoupper(__('messages.pay_now')) }}
            </a>
            @endif

            @if($order->status === 'pending_payment' && !$order->isCancelled())
            <button type="button" onclick="openCancellationModal()" class="btn btn-inverse" style="width:100%;text-align:center;padding:14px;font-size:15px;margin-bottom:10px;background:#e74c3c;border-color:#e74c3c;color:#fff;">
              ❌ {{ __('messages.cancel_order_btn') }}
            </button>
            @endif

            @if($order->isCancelled() && $order->cancellation_reason)
            <div style="background:#f8d7da;border:1px solid #f5c6cb;border-radius:6px;padding:12px;margin-bottom:10px;">
              <div style="font-size:12px;font-weight:600;color:#e74c3c;margin-bottom:6px;">📝 {{ __('messages.cancellation_reason_label') }}</div>
              <div style="font-size:13px;color:#721c24;line-height:1.6;">{{ $order->cancellation_reason }}</div>
            </div>
            @endif

            <a href="{{ route('orders.index') }}" class="btn" style="width:100%;text-align:center;margin-bottom:10px;">← {{ __('messages.back') }}</a>
            <a href="{{ route('catalog') }}" class="btn btn-inverse" style="width:100%;text-align:center;">{{ __('messages.shop_again') }}</a>
          </div>
        </div>

        {{-- Affiliate CTA after order details (bukan admin) --}}
        @if(!auth()->user()->affiliate && !in_array(auth()->user()->role, ['admin', 'super_admin']))
        <div style="background:linear-gradient(135deg,#f8f1de,#d1fae5);border:1px solid #6ee7b7;border-radius:12px;padding:20px;margin-top:24px;text-align:center;">
          <p style="font-size:14px;font-weight:600;color:#065f46;margin-bottom:10px;">💡 {{ __('messages.share_skincare') }}</p>
          <p style="font-size:12px;color:#047857;margin-bottom:14px;">{{ __('messages.join_affiliate_order') }}</p>
          <form action="{{ route('partner.join-affiliate') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit" style="background:#765717;color:#fff;border:none;padding:10px 24px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;">{{ __('messages.join_affiliate') }}</button>
          </form>
        </div>
        @endif

      </div>
    </section>
  </div>

<!-- Cancellation Modal -->
<div id="cancellationModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:8px;padding:30px;max-width:400px;width:90%;box-shadow:0 5px 25px rgba(0,0,0,0.2);">
    <h5 style="margin:0 0 15px 0;color:#17140f;">{{ __('messages.cancel_order_btn') }}</h5>
    <form action="{{ route('orders.cancel', $order->order_number) }}" method="POST" style="display:flex;flex-direction:column;gap:15px;">
      @csrf
      <div>
        <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">{{ __('messages.cancellation_reason_label') }}</label>
        <textarea name="cancellation_reason" placeholder="{{ __('messages.cancellation_reason_placeholder') }}" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;font-size:13px;font-family:inherit;resize:vertical;min-height:100px;" required></textarea>
        @error('cancellation_reason')
        <small style="color:#e74c3c;display:block;margin-top:5px;">{{ $message }}</small>
        @enderror
      </div>
      <div style="display:flex;gap:10px;">
        <button type="button" onclick="closeCancellationModal()" style="flex:1;padding:12px;background:#f0f0f0;border:none;border-radius:6px;font-weight:600;cursor:pointer;color:#666;">{{ __('messages.close') }}</button>
        <button type="submit" style="flex:1;padding:12px;background:#e74c3c;color:#fff;border:none;border-radius:6px;font-weight:600;cursor:pointer;">{{ __('messages.confirm_cancellation') }}</button>
      </div>
    </form>
  </div>
</div>

<style>
#cancellationModal[style*="display:flex"] {
  display:flex!important;
}
</style>

@endsection

@if($order->status === 'pending_payment' && $order->payment_expired_at)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const timerEl = document.getElementById('payment-timer');
  if (!timerEl) return;

  const expiredAt = new Date('{{ $order->payment_expired_at->toIso8601String() }}').getTime();

  function updateTimer() {
    const now = new Date().getTime();
    const diff = expiredAt - now;

    if (diff <= 0) {
      timerEl.textContent = 'EXPIRED';
      timerEl.style.color = '#e74c3c';
      timerEl.parentElement.style.background = '#f8d7da';
      timerEl.parentElement.style.borderColor = '#f5c6cb';
      return;
    }

    const hours = Math.floor(diff / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

    timerEl.textContent =
      String(hours).padStart(2, '0') + ':' +
      String(minutes).padStart(2, '0') + ':' +
      String(seconds).padStart(2, '0');
  }

  updateTimer();
  setInterval(updateTimer, 1000);
});

function openCancellationModal() {
  document.getElementById('cancellationModal').style.display = 'flex';
}

function closeCancellationModal() {
  document.getElementById('cancellationModal').style.display = 'none';
}
</script>
@endpush
@else
@push('scripts')
<script>
function openCancellationModal() {
  document.getElementById('cancellationModal').style.display = 'flex';
}

function closeCancellationModal() {
  document.getElementById('cancellationModal').style.display = 'none';
}
</script>
@endpush
@endif
