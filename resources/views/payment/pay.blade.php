@extends('layouts.store')
@section('title', __('messages.payment_page_title') . ' - ' . $order->order_number)
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>{{ __('messages.payment_page_title') }}</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">{{ __('messages.home_breadcrumb') }}</a></li>
        <li><a href="{{ route('orders.index') }}">{{ __('messages.orders') }}</a></li>
        <li class="active">{{ __('messages.payment_breadcrumb') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">

          <!-- Payment Status Card -->
          <div id="payment-card" style="background:#fff;padding:40px;box-shadow:0 2px 20px rgba(0,0,0,0.08);border-radius:8px;">

            <!-- Loading State -->
            <div id="payment-loading" style="text-align:center;">
              <div style="margin-bottom:20px;">
                <i class="icon-basket-loaded" style="font-size:60px;color:#cfa95e;"></i>
              </div>
              <h4 style="margin-bottom:10px;">{{ __('messages.loading_payment') }}</h4>
              <p style="color:#888;">{{ __('messages.please_wait_preparing') }}</p>
            </div>

            <!-- Success State (Hidden initially) -->
            <div id="payment-success" style="text-align:center;display:none;">
              <div style="margin-bottom:20px;">
                <i class="icon-check" style="font-size:60px;color:#8a6620;"></i>
              </div>
              <h4 style="color:#8a6620;margin-bottom:10px;">{{ __('messages.status_paid_success') }}</h4>
              <p style="color:#666;margin-bottom:20px;">{{ __('messages.payment_being_processed') }}</p>
              <a href="{{ route('orders.show', $order->order_number) }}" class="btn btn-inverse" style="padding:12px 30px;border-radius:6px;">
                {{ __('messages.view_order_detail_btn') }}
              </a>
            </div>

            <!-- Pending State (Hidden initially) -->
            <div id="payment-pending" style="text-align:center;display:none;">
              <div style="margin-bottom:20px;">
                <i class="icon-clock" style="font-size:60px;color:#f39c12;"></i>
              </div>
              <h4 style="color:#f39c12;margin-bottom:10px;">{{ __('messages.waiting_payment_title') }}</h4>
              <p style="color:#666;margin-bottom:20px;">{{ __('messages.payment_waiting') }}</p>
              <a href="{{ route('orders.show', $order->order_number) }}" class="btn btn-inverse" style="padding:12px 30px;border-radius:6px;">
                {{ __('messages.view_order_detail_btn') }}
              </a>
            </div>

            <!-- Payment Form (Hidden initially) -->
            <div id="payment-form" style="display:none;">
              <!-- Order Info -->
              <div style="text-align:center;margin-bottom:30px;">
                <h4 style="margin-bottom:5px;">{{ __('messages.order_text') }} {{ $order->order_number }}</h4>
                <p style="color:#888;font-size:14px;">{{ __('messages.complete_payment_instruction') }}</p>
              </div>

              @if($order->payment_expired_at)
              <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:14px 16px;margin-bottom:20px;text-align:center;font-size:15px;line-height:1.6;color:#9a3412;">
                ⏰ <strong>Bayar sebelum {{ $order->payment_expired_at->locale('id')->translatedFormat('l, j F Y \p\u\k\u\l H.i') }} WIB</strong><br>
                <span style="font-size:13px;">Lewat dari itu, pesanan dibatalkan otomatis dan kamu perlu memesan ulang.</span>
              </div>
              @endif
              <div style="background:#f8f1de;border:1px solid #bbf7d0;border-radius:10px;padding:14px 16px;margin-bottom:20px;font-size:14px;line-height:1.7;color:#166534;">
                Tekan tombol hijau <strong>BAYAR SEKARANG</strong>, lalu pilih cara bayar yang paling mudah buatmu:
                transfer bank, dompet digital (GoPay, OVO, DANA, ShopeePay), kartu, atau bayar di minimarket.
                Kamu bisa menutup halaman ini dan melanjutkan nanti dari menu <strong>Pesanan Saya</strong>.
              </div>

              <!-- Summary -->
              <div style="background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:30px;">
                <table style="width:100%;font-size:14px;">
                  <tr>
                    <td style="padding:6px 0;color:#666;">{{ __('messages.th_subtotal') }}</td>
                    <td style="padding:6px 0;text-align:right;">{{ formatRupiah($order->subtotal) }}</td>
                  </tr>
                  @if($order->voucher_discount > 0)
                  <tr>
                    <td style="padding:6px 0;color:#2e7d32;">{{ __('messages.discount_label') }} ({{ $order->voucher_code }})</td>
                    <td style="padding:6px 0;text-align:right;color:#2e7d32;">-{{ formatRupiah($order->voucher_discount) }}</td>
                  </tr>
                  @endif
                  @if($order->shipping_voucher_discount > 0)
                  <tr>
                    <td style="padding:6px 0;color:#2e7d32;">{{ __('messages.voucher_shipping_discount_label') }} ({{ $order->shipping_voucher_code }})</td>
                    <td style="padding:6px 0;text-align:right;color:#2e7d32;">-{{ formatRupiah($order->shipping_voucher_discount) }}</td>
                  </tr>
                  @endif
                  <tr>
                    <td style="padding:6px 0;color:#666;">{{ __('messages.shipping_label') }} ({{ $order->shipping_courier }} {{ $order->shipping_service }})</td>
                    <td style="padding:6px 0;text-align:right;">{{ formatRupiah($order->shipping_cost) }}</td>
                  </tr>
                  <tr style="border-top:2px solid #dee2e6;">
                    <td style="padding:12px 0;font-weight:700;font-size:16px;">{{ __('messages.th_total') }}</td>
                    <td style="padding:12px 0;text-align:right;font-weight:700;font-size:18px;color:#17140f;">{{ formatRupiah($order->total) }}</td>
                  </tr>
                </table>
              </div>

              <!-- Pay Button -->
              <div style="text-align:center;">
                <button id="pay-button" class="btn btn-inverse" style="padding:16px 60px;font-size:16px;border-radius:8px;background:#8a6620;border-color:#8a6620;">
                  <i class="icon-credit-card margin-right-10"></i> {{ __('messages.pay_now_btn') }}
                </button>
                <p style="margin-top:15px;font-size:12px;color:#999;">
                  <i class="icon-lock margin-right-5"></i> {{ __('messages.payment_secure_midtrans') }}
                </p>
              </div>

              <!-- Cancel Notice -->
              <div style="margin-top:30px;padding:15px;background:#fff3cd;border-radius:8px;text-align:center;">
                <small style="color:#856404;">
                  <i class="icon-info margin-right-5"></i>
                  {{ __('messages.order_cancelled_if_not_paid_24h') }}
                </small>
              </div>
            </div>

            <!-- Error State (Hidden initially) -->
            <div id="payment-error" style="text-align:center;display:none;">
              <div style="margin-bottom:20px;">
                <i class="icon-close" style="font-size:60px;color:#e74c3c;"></i>
              </div>
              <h4 style="color:#e74c3c;margin-bottom:10px;">{{ __('messages.payment_failed') }}!</h4>
              <p style="color:#666;margin-bottom:10px;" id="error-message">{{ __('messages.payment_try_again') }}</p>
              <p style="color:#888;font-size:13px;margin-bottom:20px;">{{ __('messages.dont_worry_try_again') }}</p>
              <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <button onclick="retryPayment()" class="btn btn-inverse" style="padding:12px 30px;border-radius:6px;background:#8a6620;border-color:#8a6620;">
                  <i class="icon-refresh margin-right-5"></i> {{ __('messages.try_again_btn') }}
                </button>
                <a href="{{ route('orders.index') }}" class="btn" style="padding:12px 30px;border-radius:6px;background:#fff;border:1px solid #ddd;color:#333;">
                  {{ __('messages.view_order_list_btn') }}
                </a>
              </div>
            </div>

            <!-- Items -->
            <div style="margin-top:30px;border-top:1px solid #eee;padding-top:20px;" id="items-section">
              <h6 style="margin-bottom:15px;color:#555;">{{ __('messages.product_details_label') }}</h6>
              @foreach($order->items as $item)
              <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f5f5f5;">
                <span style="font-size:13px;">{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span style="font-size:13px;font-weight:600;">{{ formatRupiah($item->subtotal) }}</span>
              </div>
              @endforeach
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

@endsection

@push('scripts')
<script src="{{ config('midtrans.snap_script_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
var snapToken = @json($order->snap_token);
var orderUrl = @json(route('orders.show', $order->order_number));
var MSG_ERROR = @json(__('messages.payment_failed_try_again'));
var opened = false;

function showState(state, message) {
    ['loading', 'success', 'pending', 'form', 'error'].forEach(function (s) {
        document.getElementById('payment-' + s).style.display = (s === state) ? 'block' : 'none';
    });
    if (message && state === 'error') {
        document.getElementById('error-message').textContent = message;
    }
}

// Satu pintu untuk membuka pembayaran; dipakai oleh pembukaan otomatis, tombol bayar, dan coba lagi
function openPayment() {
    if (opened) return;           // cegah popup ganda bila tombol ditekan dua kali
    opened = true;
    showState('loading');
    snap.pay(snapToken, {
        onSuccess: function () {
            opened = false;
            showState('success');
            setTimeout(function () { window.location.href = orderUrl; }, 2000);
        },
        onPending: function () { opened = false; showState('pending'); },
        onError: function () { opened = false; showState('error', MSG_ERROR); },
        onClose: function () { opened = false; showState('form'); }
    });
}

function retryPayment() { openPayment(); }

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('pay-button').addEventListener('click', openPayment);
    openPayment();   // buka otomatis; kalau ditutup, tombol bayar tersedia
});
</script>
@endpush
