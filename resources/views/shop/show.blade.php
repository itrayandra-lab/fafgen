@extends('layouts.store')

@section('title', $product->name)
@php
  $pdUrl = route('shop.product.show', $product->slug);
  $pdDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $product->description))), 160);
@endphp
@section('canonical', $pdUrl)
@section('og_type', 'product')
@section('og_image', $product->image_url)
@if($pdDesc !== '')
@section('meta_description', $pdDesc)
@endif

@push('head')
<link rel="preload" as="image" href="{{ $product->image_url }}" fetchpriority="high">
@php
// Di dalam @php agar kunci seperti "@context" tidak dibaca Blade sebagai directive
$ld = [
  '@context' => 'https://schema.org',
  '@graph' => [
    array_filter([
      '@type' => 'Product',
      'name' => $product->name,
      'image' => [$product->image_url],
      'description' => $pdDesc ?: null,
      'sku' => (string) $product->id,
      'url' => $pdUrl,
      'brand' => $product->category ? ['@type' => 'Brand', 'name' => $product->category->name] : null,
      'offers' => [
        '@type' => 'Offer',
        'url' => $pdUrl,
        'priceCurrency' => 'IDR',
        'price' => (string) round((float) ($product->discount_price ?? $product->price)),
        'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'itemCondition' => 'https://schema.org/NewCondition',
      ],
    ]),
    [
      '@type' => 'BreadcrumbList',
      'itemListElement' => collect(array_filter([
        ['Beranda', route('shop.index')],
        ['Katalog', route('shop.catalog')],
        $product->category ? [$product->category->name, route('shop.catalog', ['kategori' => $product->category->slug])] : null,
        [$product->name, $pdUrl],
      ]))->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]])->all(),
    ],
  ],
];
@endphp
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('styles')
<style>
.pd-wrap{padding:40px 0 0}
.pd-img{position:sticky;top:20px}
.pd-img img{width:100%;height:auto;border-radius:12px;background:#f8f9fa;object-fit:contain;max-height:500px}
.pd-info{padding-left:30px}
.pd-cat{font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#4a90d9;margin-bottom:8px}
.pd-title{font-size:24px;font-weight:800;color:#17140f;line-height:1.3;margin-bottom:16px;font-family:'Poppins',sans-serif}
.pd-price-box{background:#f8f9fa;border-radius:10px;padding:16px 20px;margin-bottom:20px}
.pd-price{font-size:26px;font-weight:800;color:#17140f}
.pd-price-old{font-size:16px;color:#999;text-decoration:line-through;margin-right:10px}
.pd-aff-badge{display:inline-block;background:linear-gradient(135deg,#4a90d9,#a57c36);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;margin-top:8px}
.pd-meta{display:flex;gap:20px;flex-wrap:wrap;margin-bottom:20px;font-size:13px;color:#666}
.pd-meta span{display:flex;align-items:center;gap:6px}
.pd-meta i{color:#17140f}
.pd-actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:20px}
.pd-qty{display:flex;align-items:center;border:1px solid #ddd;border-radius:8px;overflow:hidden}
.pd-qty button{width:38px;height:38px;border:none;background:#f8f9fa;font-size:18px;cursor:pointer;color:#17140f;font-weight:700}
.pd-qty button:hover{background:#eee}
.pd-qty input{width:50px;height:38px;border:none;text-align:center;font-size:14px;font-weight:600;-moz-appearance:textfield}
.pd-qty input::-webkit-outer-spin-button,.pd-qty input::-webkit-inner-spin-button{-webkit-appearance:none}
.pd-btn{background:#17140f;color:#fff;padding:12px 28px;border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;transition:all 0.2s;display:inline-flex;align-items:center;gap:8px}
.pd-btn:hover{background:#1a252f;transform:translateY(-1px)}
.pd-btn.shopee{background:#ee4d2d}
.pd-btn.shopee:hover{background:#d73211}
.pd-btn:disabled{opacity:0.5;cursor:not-allowed;transform:none}

/* Detail Sections — full width below */
.pd-detail-wrap{padding:40px 0 60px}
.pd-detail-title{font-size:18px;font-weight:700;color:#17140f;margin-bottom:16px;padding-bottom:10px;border-bottom:2px solid #cfa95e;font-family:'Poppins',sans-serif}
.pd-bc{display:flex;flex-wrap:wrap;align-items:center;margin:0;padding:0;background:none;list-style:none;font-size:13px;line-height:1.5}
.pd-bc li{display:inline-flex;align-items:center;color:#6b7280;min-width:0}
.pd-bc li+li::before{content:'›';padding:0 8px;color:#9ca3af;font-size:15px}
.pd-bc a{color:#4a90d9;text-decoration:none}
.pd-bc a:hover{text-decoration:underline}
.pd-bc li.active{color:#17140f;font-weight:600}

/* Related */
.pd-related{padding:50px 0;background:#f8f9fa}
.pd-related-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.pd-rel-card{background:#fff;border-radius:10px;overflow:hidden;border:1px solid #eee;transition:transform 0.25s,box-shadow 0.25s;text-decoration:none;color:inherit}
.pd-rel-card:hover{transform:translateY(-4px);box-shadow:0 8px 24px rgba(0,0,0,0.08)}
.pd-rel-card img{width:100%;height:180px;object-fit:cover}
.pd-rel-body{padding:14px}
.pd-rel-body p{font-size:13px;font-weight:600;color:#17140f;margin:0 0 6px;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pd-rel-price{font-size:14px;font-weight:700;color:#4a90d9}

/* Share Product — Affiliate */
.pd-share-box{
  background:linear-gradient(135deg,#fbf0df,#f6ebe0);
  border:1.5px solid #a5d6a7;
  border-radius:10px;
  padding:14px 16px;
  margin-bottom:20px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
}
.pd-share-info{flex:1}
.pd-share-title{font-size:13px;font-weight:700;color:#8a5a2e;margin-bottom:2px}
.pd-share-desc{font-size:11px;color:#558b2f}
.pd-share-btn{
  background:#8a5a2e;
  color:#fff;
  border:none;
  border-radius:8px;
  padding:10px 20px;
  font-size:13px;
  font-weight:700;
  cursor:pointer;
  white-space:nowrap;
  display:inline-flex;
  align-items:center;
  gap:6px;
  transition:all 0.2s;
}
.pd-share-btn:hover{background:#6e4520;transform:translateY(-1px)}
.pd-share-copied{
  font-size:11px;
  color:#8a5a2e;
  font-weight:600;
  display:none;
  margin-top:4px;
}

@media(max-width:768px){
  .pd-info{padding-left:0;margin-top:24px}
  .pd-title{font-size:20px}
  .pd-price{font-size:22px}
  .pd-related-grid{grid-template-columns:repeat(2,1fr);gap:12px}
  .pd-actions{flex-direction:column;align-items:stretch}
  .pd-btn{justify-content:center}
  .pd-share-box{flex-direction:column;align-items:stretch;text-align:center}
  .pd-share-btn{justify-content:center}
}
</style>
@endpush

@section('content')

  <!-- Breadcrumb -->
  <div style="background:#f8f9fa;padding:14px 0;border-bottom:1px solid #eee;">
    <div class="container">
        <ol class="pd-bc">
          <li><a href="{{ url('/store') }}">{{ __('messages.shop_home') }}</a></li>
          <li><a href="{{ route('catalog') }}">{{ __('messages.catalog') }}</a></li>
        @if($product->category)
        <li><a href="{{ route('catalog', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
        @endif
        <li class="active">{{ Str::limit($product->name, 40) }}</li>
      </ol>
    </div>
  </div>

  <div id="content">

    <!-- Top Section: Image + Info + Buy -->
    <section class="pd-wrap">
      <div class="container">
        <div class="row">

          <!-- Product Image -->
          <div class="col-md-5">
            <div class="pd-img">
              <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="500" height="500" fetchpriority="high">
            </div>
          </div>

          <!-- Product Info + Actions -->
          <div class="col-md-7 pd-info">
            @if($product->category)
              <div class="pd-cat">{{ $product->category->name }}</div>
            @endif

            <h1 class="pd-title">{{ $product->name }}</h1>

            <!-- Price Box -->
            <div class="pd-price-box">
              @if(hasDiscountPrice())
                {{-- Mode-based pricing for dropshipper/employee --}}
                <span class="pd-price-old">{{ $product->price_formatted }}</span>
                <span class="pd-price" style="color:#a57c36;">{{ formatPriceForMode($product->price) }}</span>
                <div style="margin-top:6px;">
                  <small style="background:#a57c36;color:#fff;padding:3px 10px;border-radius:4px;font-size:11px;font-weight:600;">
                    {{ getModeLabel() }}
                  </small>
                  @if(auth()->check() && auth()->user()->active_mode === 'dropshipper')
                    <small style="color:#a57c36;font-size:11px;margin-left:6px;">{{ __('messages.savings_15') }}</small>
                  @elseif(auth()->check() && auth()->user()->active_mode === 'employee')
                    <small style="color:#a57c36;font-size:11px;margin-left:6px;">{{ __('messages.savings_40') }}</small>
                  @endif
                </div>
              @elseif($product->discount_price)
                <span class="pd-price-old">{{ $product->price_formatted }}</span>
                <span class="pd-price">{{ $product->discount_price_formatted }}</span>
              @else
                <span class="pd-price">{{ $product->price_formatted }}</span>
              @endif
            </div>

            <!-- Share Product — Affiliate / Distributor -->
            @if(auth()->check() && (auth()->user()->isInAffiliateMode() || auth()->user()->isInDistributorMode()) && auth()->user()->affiliate)
              @php
                $shareUrl = url()->current() . '?ref=' . auth()->user()->affiliate->referral_code;
              @endphp
              <div class="pd-share-box" id="pdShareBox">
                <div class="pd-share-info">
                  <div class="pd-share-title">🎁 Share Produk Ini</div>
                  <div class="pd-share-desc">Dapat komisi setiap pembelian via link kamu</div>
                  <div class="pd-share-copied" id="pdShareCopied">✓ Link berhasil dicopy!</div>
                </div>
                <button class="pd-share-btn" onclick="copyAffiliateLink()">
                  <i class="fa fa-link"></i> Copy Link
                </button>
              </div>
              <script>
                function copyAffiliateLink(){
                  var url = "{{ $shareUrl }}";
                  if(navigator.clipboard && navigator.clipboard.writeText){
                    navigator.clipboard.writeText(url).then(function(){
                      var el = document.getElementById('pdShareCopied');
                      el.style.display = 'block';
                      setTimeout(function(){ el.style.display = 'none'; }, 2500);
                    });
                  } else {
                    var inp = document.createElement('input');
                    inp.value = url;
                    document.body.appendChild(inp);
                    inp.select();
                    document.execCommand('copy');
                    document.body.removeChild(inp);
                    var el = document.getElementById('pdShareCopied');
                    el.style.display = 'block';
                    setTimeout(function(){ el.style.display = 'none'; }, 2500);
                  }
                }
              </script>
            @endif

            <!-- Meta -->
            <div class="pd-meta">
              @if($product->category)
              <span><i class="fa fa-tag"></i> {{ $product->category->name }}</span>
              @endif
              <span><i class="fa fa-cube"></i> {{ $product->stock > 0 ? __('messages.stock_unit', ['count' => $product->stock]) : __('messages.out_of_stock') }}</span>
              @if($product->weight)
              <span><i class="fa fa-balance-scale"></i> {{ $product->weight }}g</span>
              @endif
            </div>

            <!-- Actions -->
            @if($product->shopee_url)
              <div class="pd-actions">
                <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener" class="pd-btn shopee">
                  <i class="fa fa-shopping-bag"></i> {{ __('messages.buy_on_shopee') }}
                </a>
              </div>
              <small style="color:#999;font-size:12px;margin-top:8px;display:block;"><i class="fa fa-info-circle"></i> {{ __('messages.redirect_shopee') }}</small>
            @else
              @if($product->stock > 0)
              <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="pd-actions">
                  <div class="pd-qty">
                    <button type="button" onclick="qtyChange(-1)">−</button>
                    <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                    <button type="button" onclick="qtyChange(1)">+</button>
                  </div>
                  <button type="submit" class="pd-btn">
                    <i class="fa fa-shopping-cart"></i> {{ __('messages.add_to_cart') }}
                  </button>
                </div>
              </form>
              @else
              <div class="pd-actions">
                <button class="pd-btn" disabled>{{ __('messages.out_of_stock_btn') }}</button>
              </div>
              @endif
            @endif

          </div>
        </div>
      </div>
    </section>

    <!-- Detail Sections — Full Width Below -->
    @if($product->description)
    <section class="pd-detail-wrap">
      <div class="container">
        <h4 class="pd-detail-title">📖 {{ __('messages.product_details') }}</h4>

        @include('partials.product-description', ['blocks' => \App\Support\ProductDescription::parse($product->description)])
      </div>
    </section>
    @endif

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
    <section class="pd-related">
      <div class="container">
        <h4 style="font-size:20px;font-weight:700;color:#17140f;margin-bottom:20px;font-family:'Poppins',sans-serif;">{{ __('messages.related_products') }}</h4>
        <div class="pd-related-grid">
          @foreach($relatedProducts as $related)
          <a href="{{ route('product.show', $related->slug) }}" class="pd-rel-card">
            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" width="400" height="180" loading="lazy" decoding="async">
            <div class="pd-rel-body">
              <p>{{ $related->name }}</p>
              <span class="pd-rel-price">{{ $related->discount_price_formatted ?? $related->price_formatted }}</span>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    </section>
    @endif

  </div>

@push('scripts')
<script>
function qtyChange(delta) {
  var input = document.getElementById('qty');
  var val = parseInt(input.value) + delta;
  var max = parseInt(input.max);
  if (val < 1) val = 1;
  if (val > max) val = max;
  input.value = val;
}
</script>
@endpush

@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('shop-detail-v1', [
  { element: '.pd-qty', popover: { title: 'Jumlah', description: 'Atur berapa banyak yang ingin dibeli.', side: 'top' } },
  { element: '.pd-btn', popover: { title: 'Masukkan ke keranjang', description: 'Ketuk tombol ini. Kalau belum masuk akun, Anda akan diminta masuk dulu. Setelah itu buka ikon keranjang di bagian atas.', side: 'top' } }
]);
</script>
@endpush
