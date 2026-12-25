@extends('layouts.store')

@section('title', $activeCategory ? $activeCategory->name : __('messages.catalog_title'))
@if($activeCategory)
@section('canonical', route('shop.catalog', ['kategori' => $activeCategory->slug]))
@section('meta_description', 'Daftar produk ' . $activeCategory->name . ' di FAFGEN beserta harga dan stoknya.')
@if($products->isNotEmpty())
@section('og_image', $products->first()->image_url)
@endif
@else
@section('canonical', route('shop.catalog'))
@endif

@push('styles')
<style>
.catalog-filter-toggle { display: none; }
.catalog-product-count { color: #888; font-size: 13px; margin-bottom: 16px; }
.catalog-filter-banner {
  margin-bottom: 16px;
  padding: 10px 15px;
  background: #fff8e1;
  border-left: 3px solid #cfa95e;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 8px;
}

/* Catalog uses arrival-block class from style.css — only override columns */
.arrival-block.catalog-grid {
  display: flex;
  flex-wrap: wrap;
}
.arrival-block.catalog-grid .item {
  width: calc(33.333% - 16px);
  margin: 8px;
  padding: 0;
}
/* Paksa tinggi gambar konsisten dengan padding-top trick */
.arrival-block.catalog-grid .img-ser {
  position: relative;
  overflow: hidden;
  width: 100%;
  padding-top: 100%; /* square = 1:1, ganti 75% untuk 4:3 */
  background: #f8f9fa;
  height: 0 !important;
}
.arrival-block.catalog-grid .img-ser img,
.arrival-block.catalog-grid .img-ser .overlay,
.arrival-block.catalog-grid .img-ser .on-sale {
  position: absolute !important;
  top: 0 !important;
  left: 0 !important;
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
}
.arrival-block.catalog-grid .img-ser img.img-error {
  opacity: 0 !important;
}
.arrival-block.catalog-grid .img-ser .no-img-placeholder {
  position: absolute;
  inset: 0;
  display: none;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  color: #aaa;
  font-weight: 500;
  background: #f8f9fa;
  z-index: 1;
}
.arrival-block.catalog-grid .img-ser .no-img-placeholder.show {
  display: flex;
}
/* Mobile: 2 kolom */
@media (max-width: 767px) {
  .arrival-block.catalog-grid .item {
    width: calc(50% - 12px) !important;
    margin: 6px !important;
  }
}
/* Mobile kecil: 2 kolom tetap */
@media (max-width: 400px) {
  .arrival-block.catalog-grid .item {
    width: calc(50% - 8px) !important;
    margin: 4px !important;
  }
}
.arrival-block.catalog-grid .item-name {
  padding: 10px 8px !important;
  text-align: left !important;
  width: 100% !important;
}
.arrival-block.catalog-grid .item-name a.i-tittle {
  text-align: left !important;
  display: block !important;
  width: 100% !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  color: #17140f !important;
  line-height: 1.4 !important;
  margin-bottom: 4px !important;
}
.arrival-block.catalog-grid .item-name .price {
  font-size: 14px !important;
  font-weight: 700 !important;
  color: #17140f;
  display: block !important;
  text-align: left !important;
  width: 100% !important;
}
.arrival-block.catalog-grid .item-name .price .line-through {
  font-size: 12px !important;
  font-weight: 400 !important;
  color: #999 !important;
  margin-right: 6px;
}
.arrival-block.catalog-grid .add-crt {
  display: flex !important;
  flex-direction: row !important;
  position: absolute !important;
  bottom: 0 !important;
  width: 100% !important;
  left: 0 !important;
  gap: 0 !important;
}
.arrival-block.catalog-grid .add-crt .cart-quick-btn {
  flex: 1 !important;
  width: auto !important;
  border-radius: 0 !important;
  line-height: 44px !important;
  height: 44px !important;
  font-size: 11px !important;
}
.on-sale {
  position: absolute;
  top: 8px;
  left: 8px;
  background: #e74c3c;
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 4px;
  z-index: 2;
}

/* Mobile (2 kolom) */
@media (max-width: 767px) {
  .arrival-block.catalog-grid {
    flex-wrap: wrap !important;
  }
  .arrival-block.catalog-grid .item {
    width: 50% !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  .arrival-block.catalog-grid .img-ser img {
    min-height: 150px !important;
  }
  .arrival-block.catalog-grid .item-name {
    padding: 8px 6px !important;
    text-align: left !important;
  }
  .arrival-block.catalog-grid .add-crt {
    display: none !important;
  }
  .arrival-block.catalog-grid .overlay {
    display: none !important;
  }
}

/* Tablet (2 kolom juga) */
@media (min-width: 768px) and (max-width: 991px) {
  .arrival-block.catalog-grid .item {
    width: 50% !important;
  }
}
</style>
@endpush

@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>{{ $activeCategory ? $activeCategory->name : __('messages.catalog_title') }}</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
        <li class="active">{{ $activeCategory ? $activeCategory->name : __('messages.catalog') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container-full">

      <!-- Sidebar toggle (tablet/mobile) -->
      <button class="catalog-filter-toggle" id="filterToggle" onclick="toggleSidebar()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="20" y2="12"/><line x1="12" y1="18" x2="20" y2="18"/></svg>
        Filter & Urutkan
      </button>

      <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 shop-sidebar" id="shopSidebar">
          <!-- Search -->
          <div class="widget" style="margin-bottom:30px;">
            <h6 class="widget-title">{{ __('messages.search_product') }}</h6>
            <form action="{{ route('catalog') }}" method="GET">
              @foreach(request()->except('q','page') as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
              @endforeach
              <div class="input-group">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('messages.search_placeholder') }}" class="form-control">
                <span class="input-group-btn">
                  <button class="btn" type="submit"><i class="fa fa-search"></i></button>
                </span>
              </div>
            </form>
          </div>

          <!-- Brand Filter -->
          <div class="widget" style="margin-bottom:30px;">
            <h6 class="widget-title">{{ __('messages.by_brand') }}</h6>
            <ul class="cat-list" style="list-style:none;padding:0;margin:0;">
              <li style="padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <a href="{{ route('catalog', array_merge(request()->except('kategori','needs','page'))) }}"
                   style="color:{{ !request('kategori') && !request('needs') ? '#cfa95e' : '#555' }};font-weight:{{ !request('kategori') && !request('needs') ? '600' : 'normal' }};">
                  {{ __('messages.all') }}
                </a>
              </li>
              @foreach($categories as $cat)
              <li style="padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <a href="{{ route('catalog', array_merge(request()->except('kategori','needs','page'), ['kategori' => $cat->slug])) }}"
                   style="color:{{ request('kategori') === $cat->slug ? '#cfa95e' : '#555' }};font-weight:{{ request('kategori') === $cat->slug ? '600' : 'normal' }};">
                  {{ $cat->name }}
                  <span style="color:#bbb;font-size:12px;">({{ $cat->products_count }})</span>
                </a>
              </li>
              @endforeach
            </ul>
          </div>

          <!-- Needs Filter -->
          <div class="widget" style="margin-bottom:30px;">
            <h6 class="widget-title">{{ __('messages.sort_by_needs') }}</h6>
            <ul class="cat-list" style="list-style:none;padding:0;margin:0;">
              <li style="padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <a href="{{ route('catalog', array_merge(request()->except('kategori','needs','page'))) }}"
                   style="color:{{ !request('kategori') && !request('needs') ? '#cfa95e' : '#555' }};font-weight:{{ !request('kategori') && !request('needs') ? '600' : 'normal' }};">
                  {{ __('messages.all') }}
                </a>
              </li>
              @foreach($needs as $need)
              <li style="padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <a href="{{ route('catalog', array_merge(request()->except('kategori','needs','page'), ['needs' => $need->slug])) }}"
                   style="color:{{ request('needs') === $need->slug ? '#cfa95e' : '#555' }};font-weight:{{ request('needs') === $need->slug ? '600' : 'normal' }};">
                  {{ $need->name }}
                </a>
              </li>
              @endforeach
            </ul>
          </div>

          <!-- Sort -->
          <div class="widget">
            <h6 class="widget-title">{{ __('messages.sort_by') }}</h6>
            <form action="{{ route('catalog') }}" method="GET" id="sort-form">
              @foreach(request()->except('sort','page') as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
              @endforeach
              <select name="sort" class="form-control" onchange="document.getElementById('sort-form').submit()">
                <option value="terbaru" {{ request('sort','terbaru')==='terbaru'?'selected':'' }}>{{ __('messages.sort_latest') }}</option>
                <option value="harga_asc" {{ request('sort')==='harga_asc'?'selected':'' }}>{{ __('messages.lowest_price') }}</option>
                <option value="harga_desc" {{ request('sort')==='harga_desc'?'selected':'' }}>{{ __('messages.highest_price') }}</option>
                <option value="nama_asc" {{ request('sort')==='nama_asc'?'selected':'' }}>{{ __('messages.name_az') }}</option>
              </select>
            </form>
          </div>
        </div>

        <!-- Products -->
        <div class="col-md-9">

          @if(request('q') || request('kategori') || request('needs'))
          <div class="catalog-filter-banner">
            <span style="font-size:13px;color:#666;">
              {{ __('messages.filter') }}
              @if(request('q')) <strong>"{{ request('q') }}"</strong> @endif
              @if(request('kategori') && $activeCategory) <strong>{{ $activeCategory->name }}</strong> @endif
              @if(request('needs'))
                <strong>
                  {{ $needs->firstWhere('slug', request('needs'))?->name ?? request('needs') }}
                </strong>
              @endif
            </span>
            <a href="{{ route('catalog') }}" style="font-size:12px;color:#e74c3c;font-weight:600;">{{ __('messages.clear_filter') }}</a>
          </div>
          @endif

          <p class="catalog-product-count">
            {{ __('messages.showing') }} {{ $products->firstItem() }}–{{ $products->lastItem() }} {{ __('messages.of') }} {{ $products->total() }} {{ __('messages.products') }}
          </p>

          @if($products->isNotEmpty())
          <div class="arrival-block catalog-grid">
            @foreach($products as $product)
            <div class="item">
              @if($product->discount_price)
                <div class="on-sale">Sale</div>
              @endif
              <div class="img-ser">
                <img class="img-1" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async"
                     onerror="this.classList.add('img-error');this.nextElementSibling.classList.add('img-error');this.parentElement.querySelector('.no-img-placeholder').classList.add('show')">
                <img class="img-2" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async">
                <span class="no-img-placeholder">No Image</span>
                <div class="overlay">
                  <div class="position-center-center">
                    <a href="{{ route('product.show', $product->slug) }}"><i class="icon-eye"></i></a>
                  </div>
                  <div class="add-crt">
                      @if(auth()->check() && (auth()->user()->isInAffiliateMode() || auth()->user()->isInDistributorMode()) && auth()->user()->affiliate)
                        <button type="button" onclick="copyShareProductLink('{{ $product->slug }}', this, event)" class="cart-quick-btn">
                          <i class="fa fa-share-alt margin-right-5"></i> {{ __('messages.share_product') }}
                        </button>
                      @else
                        <a href="{{ route('product.show', $product->slug) }}" class="cart-quick-btn">
                          <i class="icon-eye margin-right-5"></i> {{ __('messages.view_details') }}
                        </a>
                      @endif
                    <button type="button" onclick="quickAddToCart({{ $product->id }}, this, event)" class="cart-quick-btn">
                      <i class="icon-basket margin-right-5"></i> {{ __('messages.my_cart') }}
                    </button>
                  </div>
                </div>
              </div>
              <div class="item-name">
                <a class="i-tittle" href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                @if(hasDiscountPrice())
                  <span class="price">
                    <span class="line-through">{{ $product->price_formatted }}</span>
                    <strong class="price-final">{{ formatPriceForMode($product->price) }}</strong>
                    <small style="background:#a57c36;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">{{ getModeLabel() }}</small>
                  </span>
                @elseif($product->discount_price)
                  <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ $product->discount_price_formatted }}</strong></span>
                @else
                  <span class="price">{{ $product->price_formatted }}</span>
                @endif
              </div>
            </div>
            @endforeach
          </div>

          <div class="text-center" style="margin-top:30px;">
            {{ $products->links() }}
          </div>

          @else
          <div class="text-center padding-top-60 padding-bottom-60">
            <i class="icon-basket" style="font-size:60px;color:#ddd;"></i>
            <h5 style="color:#999;margin-top:20px;">{{ __('messages.no_products_found') }}</h5>
            <a href="{{ route('catalog') }}" class="btn btn-inverse" style="margin-top:20px;">{{ __('messages.view_all_products') }}</a>
          </div>
          @endif

        </div>
      </div>
    </div>
  </section>
</div>

@push('scripts')
<script>
function toggleSidebar() {
  var sidebar = document.getElementById('shopSidebar');
  if (sidebar) { sidebar.classList.toggle('active'); }
}

window.quickAddToCart = function(productId, btn, e) {
    if (e) { e.preventDefault(); e.stopPropagation(); }
    var button = btn && btn instanceof Element ? btn : (event && event.currentTarget ? event.currentTarget : null);
    if (!button) return;
    var originalHTML = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin margin-right-5"></i>...';

    var formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

    fetch('/keranjang/tambah', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(function(response) {
        if (response.redirected) {
            window.location.href = response.url;
            return null;
        }
        if (response.status === 401) {
            window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname);
            return null;
        }
        return response.json().catch(function() {
            return { success: false, message: 'Terjadi kesalahan' };
        });
    })
    .then(function(data) {
        if (data && data.success) {
            var cartBadge = document.getElementById('cart-count');
            if (cartBadge) { cartBadge.textContent = data.count; }
            showToast('Produk ditambahkan ke keranjang!', 'success');
        } else if (data && data.message) {
            showToast(data.message, data.success === false ? 'error' : 'success');
        }
        if (button) {
            button.disabled = false;
            button.innerHTML = originalHTML;
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
        if (button) {
            button.disabled = false;
            button.innerHTML = originalHTML;
        }
    });
};

function showToast(message, type) {
    var existingToast = document.querySelector('.quick-toast');
    if (existingToast) existingToast.remove();
    var toast = document.createElement('div');
    toast.className = 'quick-toast';
    toast.style.cssText = 'position:fixed;bottom:70px;left:10px;right:10px;background:' + (type === 'success' ? '#8a6620' : '#e74c3c') + ';color:#fff;padding:14px 20px;border-radius:8px;z-index:9999;font-size:14px;box-shadow:0 4px 15px rgba(0,0,0,0.2);animation:slideInUp 0.3s ease;max-width:400px;margin:0 auto;text-align:center';
    toast.innerHTML = '<i class="icon-basket margin-right-10"></i>' + message;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.animation = 'slideOutDown 0.3s ease';
        setTimeout(function() { toast.remove(); }, 300);
    }, 3000);
}
</script>
<style>
@keyframes slideInUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
@keyframes slideOutDown { from { transform: translateY(0); opacity: 1; } to { transform: translateY(20px); opacity: 0; } }
@media (min-width: 768px) {
    .quick-toast { left: auto !important; right: 20px !important; max-width: 320px !important; text-align: left !important; }
}
</style>
@endpush

@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('shop-catalog-v1', [
  { popover: { title: 'Cari produk dengan mudah', description: 'Kami tunjukkan cara memilih produk dalam 3 langkah.' } },
  { element: '#shopSidebar form', popover: { title: 'Cari nama produk', description: 'Ketik nama produk yang dicari, lalu ketuk kaca pembesar.', side: 'right' } },
  { element: '#sort-form', popover: { title: 'Urutkan', description: 'Atur urutan produk, misalnya dari yang termurah.', side: 'bottom' } },
  { popover: { title: 'Ketuk produk', description: 'Ketuk gambar produk untuk melihat keterangan dan harganya, lalu masukkan ke keranjang.' } }
]);
</script>
@endpush
