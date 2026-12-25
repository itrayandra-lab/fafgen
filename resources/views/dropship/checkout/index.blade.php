@extends('layouts.store')

@section('title', 'Checkout Dropshipper')
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>Checkout Dropshipper</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('dropship.dashboard') }}">Dashboard</a></li>
        <li class="active">Checkout</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">

      <div class="row">
        <div class="col-md-8">

          <!-- Upload Resi Section -->
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="mb-0">
                <i class="fa fa-upload"></i> Upload Resi dari TikTok/Shopee
              </h5>
            </div>
            <div class="card-body">
              <p class="text-muted">
                Upload screenshot/struk bukti order dari platform TikTok, Shopee, atau platform lainnya.
                <br>Resi ini berisi informasi alamat pengiriman yang akan kami gunakan.
              </p>

              <form method="POST" action="{{ route('dropship.checkout.store') }}" enctype="multipart/form-data" id="checkout-form">
                @csrf

                <div class="mb-3">
                  <label class="form-label">Platform Source</label>
                  <select name="platform_source" class="form-control">
                    <option value="">Pilih Platform</option>
                    <option value="tiktok">TikTok</option>
                    <option value="shopee">Shopee</option>
                    <option value="instagram">Instagram</option>
                    <option value="lainnya">Lainnya</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">Order ID External (Opsional)</label>
                  <input type="text" name="external_order_id" class="form-control" placeholder="Masukkan Order ID dari platform">
                  <small class="text-muted">Contoh: dari TikTok order ID</small>
                </div>

                <div class="mb-3">
                  <label class="form-label">Upload Resi/Struk *</label>
                  <div class="upload-area" id="upload-area" onclick="document.getElementById('resi-input').click()">
                    <div id="preview-container" style="display: none;">
                      <img id="preview-image" src="" alt="Preview" style="max-width: 100%; max-height: 300px;">
                    </div>
                    <div id="upload-placeholder">
                      <i class="fa fa-cloud-upload" style="font-size: 48px; color: #ccc;"></i>
                      <p>Klik untuk upload resi/ struk</p>
                      <small class="text-muted">Format: JPG, PNG, WEBP (Max 2MB)</small>
                    </div>
                  </div>
                  <input type="file" id="resi-input" name="resi" accept="image/*" required style="display: none;" onchange="previewImage(this)">
                  @error('resi')
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>
              </form>
            </div>
          </div>

        </div>

        <div class="col-md-4">
          <!-- Order Summary -->
          <div class="card sticky-top">
            <div class="card-header">
              <h5 class="mb-0">Ringkasan Pesanan</h5>
            </div>
            <div class="card-body">
              @if(empty($items))
                <p class="text-muted text-center">Keranjang kosong</p>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-block">
                  Lihat Keranjang
                </a>
              @else
                <ul class="list-unstyled">
                  @foreach($items as $item)
                  <li class="mb-2 pb-2 border-bottom">
                    <div class="d-flex justify-content-between">
                      <div>
                        <strong>{{ $item['name'] }}</strong><br>
                        <small>{{ $item['quantity'] }} x {{ formatRupiah($item['dropship_price']) }}</small>
                      </div>
                      <strong>{{ formatRupiah($item['subtotal']) }}</strong>
                    </div>
                  </li>
                  @endforeach
                </ul>

                <hr>

                <div class="d-flex justify-content-between mb-2">
                  <span>Subtotal</span>
                  <strong>{{ formatRupiah($subtotal) }}</strong>
                </div>

                @if($discountAmount > 0)
                <div class="d-flex justify-content-between mb-2 text-success">
                  <span>Diskon ({{ $dropshipper->discount_percent }}%)</span>
                  <span>-{{ formatRupiah($discountAmount) }}</span>
                </div>
                @endif

                <hr>

                <div class="d-flex justify-content-between">
                  <span><strong>TOTAL</strong></span>
                  <strong class="text-success">{{ formatRupiah($subtotal) }}</strong>
                </div>

                <div class="alert alert-warning mt-3">
                  <small>
                    <strong>Transfer ke:</strong><br>
                    {{ config('dropship.payment_rekening.bank') }}<br>
                    {{ config('dropship.payment_rekening.account') }}<br>
                    a.n. {{ config('dropship.payment_rekening.name') }}
                  </small>
                </div>

                <button type="submit" form="checkout-form" class="btn btn-dark btn-lg btn-block" {{ empty($items) ? 'disabled' : '' }}>
                  CHECKOUT
                </button>
              @endif
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('preview-container').style.display = 'block';
            document.getElementById('upload-placeholder').style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
