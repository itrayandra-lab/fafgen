@extends('layouts.store')
@section('title', 'Beranda')

@push('head')
@if($storeBanners->isNotEmpty())
<link rel="preload" as="image" href="{{ $storeBanners->first()->image_url }}" fetchpriority="high">
@endif
@php
// Di dalam @php agar kunci seperti "@context" tidak dibaca Blade sebagai directive
$ld = [
  '@context' => 'https://schema.org',
  '@graph' => [
    array_filter([
      '@type' => 'Organization',
      '@id' => url('/') . '#organization',
      'name' => 'FAFGEN',
      'url' => route('shop.index'),
      'logo' => setting('store_logo_image') ? asset('storage/' . setting('store_logo_image')) : null,
      'sameAs' => array_values(array_filter([setting('store_social_instagram'), setting('store_social_facebook'), setting('store_social_tiktok')])) ?: null,
    ]),
    [
      '@type' => 'WebSite',
      'name' => 'FAFGEN',
      'url' => route('shop.index'),
      'publisher' => ['@id' => url('/') . '#organization'],
      'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => route('shop.catalog') . '?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
      ],
    ],
  ],
];
@endphp
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('styles')
<style>
/* ═══ HERO BANNER SLIDER — Shopee-style, mobile-first ═══ */
.rl-hero{position:relative;width:100%;max-width:100vw;background:#17140f;overflow:hidden;user-select:none;}
.rl-hero::before{content:'';position:absolute;inset:0;background:rgba(0,0,0,0.2);z-index:1;pointer-events:none}
.rl-hero-track{display:flex;transition:transform .45s cubic-bezier(.4,0,.2,1);will-change:transform;width:100%}
.rl-hero-slide{width:100%;flex:0 0 100%;position:relative;overflow:hidden}
.rl-hero-slide a{display:block;line-height:0;width:100%}
.rl-hero-slide img{width:100%;height:auto;display:block;}

/* nav arrows */
.rl-hero-prev,.rl-hero-next{
  position:absolute;top:50%;transform:translateY(-50%);
  width:40px;height:40px;border-radius:50%;
  background:rgba(255,255,255,0.92);border:none;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  box-shadow:0 2px 10px rgba(0,0,0,0.15);
  transition:all .2s;z-index:10;padding:0;
}
.rl-hero-prev{left:14px}.rl-hero-next{right:14px}
.rl-hero-prev:hover,.rl-hero-next:hover{background:#fff;box-shadow:0 4px 18px rgba(0,0,0,0.2);transform:translateY(-50%) scale(1.06)}

/* dots */
.rl-hero-dots{
  position:absolute;bottom:12px;left:50%;transform:translateX(-50%);
  display:flex;gap:6px;z-index:10;
}
.rl-dot{
  width:8px;height:8px;border-radius:50%;border:none;padding:0;cursor:pointer;
  background:rgba(255,255,255,0.55);transition:all .3s;
}
.rl-dot.active{width:24px;border-radius:4px;background:#fff}

/* ═══ TRUST BAR ═══ */
.rl-trust{background:#fff;border-bottom:1px solid #eee;padding:0}
.rl-trust-inner{
  display:flex;align-items:stretch;overflow-x:auto;
  scrollbar-width:none;-webkit-overflow-scrolling:touch;
}
.rl-trust-inner::-webkit-scrollbar{display:none}
.rl-trust-item{
  display:flex;align-items:center;gap:7px;
  padding:12px 18px;white-space:nowrap;
  font-size:12.5px;color:#444;font-weight:500;
  border-right:1px solid #eee;flex:1;justify-content:center;
  min-width:140px;
}
.rl-trust-item:last-child{border-right:none}
.rl-trust-item svg{flex:none;color:#a57c36}

@media(max-width:767px){
  .rl-hero-prev,.rl-hero-next{display:none}
  .rl-trust-item{padding:10px 14px;font-size:11.5px;min-width:120px}
  .rl-trust-inner{flex-wrap:nowrap;overflow-x:auto}
}
@media(min-width:992px){
  .rl-hero-slide img{max-height:500px;width:100%;object-fit:cover;object-position:center;}
}
/* Brand marquee animation */
@keyframes marquee {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
.brand-marquee-inner {
  animation: marquee 20s linear infinite !important;
  will-change: transform;
}

/* ═══ Affiliate + Dropship CTA Bar ═══ */
.rl-cta-bar {
  display: flex;
  border-top: 1px solid #e5e7eb;
  border-bottom: 1px solid #e5e7eb;
}
.rl-cta-item {
  flex: 1;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  text-decoration: none;
  color: #1f2937;
  transition: opacity .2s;
}
.rl-cta-item:hover { opacity: .85; color: #1f2937; text-decoration: none; }
.rl-cta-affiliate { background: #fffbeb; border-right: 1px solid #e5e7eb; }
.rl-cta-dropship  { background: #f8f1de; }
.rl-cta-icon { font-size: 22px; flex-shrink: 0; }
.rl-cta-text { flex: 1; }
.rl-cta-text strong { display: block; font-size: 13px; font-weight: 700; line-height: 1.3; }
.rl-cta-text small  { font-size: 11px; color: #6b7280; }
.rl-cta-btn {
  font-size: 11px; font-weight: 700; white-space: nowrap;
  padding: 5px 10px; border-radius: 6px; flex-shrink: 0;
}
.rl-cta-affiliate .rl-cta-btn { background: #d97706; color: #fff; }
.rl-cta-dropship  .rl-cta-btn { background: #a57c36; color: #fff; }

/* Mobile: stack jadi 2 baris */
@media(max-width: 767px) {
  .rl-cta-bar { flex-direction: column; }
  .rl-cta-affiliate { border-right: none; border-bottom: 1px solid #e5e7eb; }
  .rl-cta-item { padding: 10px 14px; gap: 10px; }
  .rl-cta-icon { font-size: 20px; }
  .rl-cta-text strong { font-size: 13px; }
  .rl-cta-text small  { font-size: 11px; }
  .rl-cta-btn { font-size: 11px; padding: 6px 12px; }
}

/* Desktop: tetap horizontal, sedikit lebih besar */
@media(min-width: 768px) {
  .rl-cta-item { padding: 14px 24px; gap: 14px; }
  .rl-cta-icon { font-size: 26px; }
  .rl-cta-text strong { font-size: 14px; }
  .rl-cta-text small  { font-size: 12px; }
  .rl-cta-btn { font-size: 12px; padding: 7px 14px; }
}

/* ═══ Fix gambar broken di arrival-block ═══ */
.arrival-block .img-ser img.img-error { opacity: 0 !important; }
.arrival-block .img-ser .no-img-placeholder {
  display: none; position: absolute; inset: 0;
  align-items: center; justify-content: center;
  font-size: 13px; color: #aaa; background: #f8f9fa; z-index: 1;
}
.arrival-block .img-ser .no-img-placeholder.show { display: flex !important; }

/* ═══ Popular block slider — hanya fix gambar broken ═══ */
.papular-block .item-img {
  position: relative;
  overflow: hidden;
  background: #1e2a3a;
}
.papular-block .item-img img.img-error { opacity: 0 !important; }
</style>
@endpush

@section('content')

  <!-- ═══ HERO BANNER ═══ -->
  @if($storeBanners->isNotEmpty())
  <div class="rl-hero" id="rlHero">
    <div class="rl-hero-track" id="rlTrack">
      @foreach($storeBanners as $banner)
      <div class="rl-hero-slide">
        <a href="{{ $banner->link }}">
          <img src="{{ $banner->image_url }}" alt="{{ $banner->label }}" @if($loop->first) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
        </a>
      </div>
      @endforeach
    </div>

    @if($storeBanners->count() > 1)
    <button class="rl-hero-prev" id="rlPrev" aria-label="Sebelumnya">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="rl-hero-next" id="rlNext" aria-label="Berikutnya">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
    </button>
    <div class="rl-hero-dots" id="rlDots">
      @foreach($storeBanners as $i => $banner)
      <button class="rl-dot {{ $loop->first ? 'active' : '' }}" data-i="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }}"></button>
      @endforeach
    </div>
    @endif
  </div>
  @endif

  <!-- ═══ TRUST BAR ═══ -->
  <div class="rl-trust">
    <div class="rl-trust-inner">
        <div class="rl-trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          {{ __('messages.clinically_tested') }}
        </div>
        <div class="rl-trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          {{ __('messages.free_ongkir_min') }}
        </div>
        <div class="rl-trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          {{ __('messages.secure_payment') }}
        </div>
        <div class="rl-trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          {{ __('messages.guaranteed_original') }}
        </div>
    </div>
  </div>

  {{-- BANNER: Affiliate + Dropshipper CTA --}}
  @php
    $showAffiliate = !auth()->check() || (!auth()->user()->isAffiliate() && !in_array(auth()->user()->role, ['admin', 'super_admin']));
    $showDropship  = feature('dropship') && (!auth()->check() || (!auth()->user()->isDropshipper() && !in_array(auth()->user()->role, ['admin', 'super_admin'])));
  @endphp
  @if($showAffiliate || $showDropship)
  <div class="rl-cta-bar">
    @if($showAffiliate)
    <a href="{{ route('partner.affiliate.register') }}" class="rl-cta-item rl-cta-affiliate">
      <span class="rl-cta-icon">💰</span>
      <span class="rl-cta-text">
        <strong>{{ __('messages.earn_commission') }}</strong>
        <small>{!! __('messages.affiliate_commission_up_to_15') !!}</small>
      </span>
      <span class="rl-cta-btn">{{ __('messages.affiliate_join_btn') }}</span>
    </a>
    @endif
    @if($showDropship)
    @guest
    <a href="{{ route('dropship.daftar') }}" class="rl-cta-item rl-cta-dropship">
    @else
    <a href="{{ route('dropship.upgrade') }}" class="rl-cta-item rl-cta-dropship">
    @endguest
      <span class="rl-cta-icon">🛍️</span>
      <span class="rl-cta-text">
        <strong>{{ __('messages.dropship_sell_no_stock') }}</strong>
        <small>{!! __('messages.dropship_discount_info_bar') !!}</small>
      </span>
      <span class="rl-cta-btn">{{ __('messages.dropship_register_btn') }}</span>
    </a>
    @endif
  </div>
  @endif

  <div id="content">

    <!-- ═══ PRODUK TABS ═══ -->
    <section class="padding-top-100 padding-bottom-100">
      <div class="container-full">
        <div class="heading text-center">
          <h4>{{ __('messages.newest_collection') }}</h4>
          <hr>
          <span>{{ __('messages.products_trusted') }}</span>
        </div>

        <div class="arrival-block">
          <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="active" data-toggle="tab" href="#bst-sell" role="tab">{{ __('messages.best_sellers') }}</a></li>
            <li class="nav-item"><a data-toggle="tab" href="#new-arr" role="tab">{{ __('messages.newest') }}</a></li>
            <li class="nav-item"><a data-toggle="tab" href="#on-sale" role="tab">{{ __('messages.promo') }} <span class="top-tgs">{{ __('messages.hot') }}</span></a></li>
          </ul>
          <div class="tab-content" id="arrival-tab">

            <!-- Terlaris -->
            <div class="tab-pane fade show active" id="bst-sell" role="tabpanel">
              @foreach($featuredProducts as $product)
              <div class="item">
                @if($product->discount_price)<div class="on-sale">Sale</div>@endif
                <div class="img-ser">
                  <img class="img-1" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async"
                       onerror="this.classList.add('img-error');this.nextElementSibling.classList.add('img-error');this.parentElement.querySelector('.no-img-placeholder').classList.add('show')">
                  <img class="img-2" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async">
                  <span class="no-img-placeholder">No Image</span>
                  <div class="overlay">
                    <div class="position-center-center"><a href="{{ route('shop.product.show', $product->slug) }}"><i class="icon-eye"></i></a></div>
                    <div class="add-crt" style="display:flex;gap:8px;">
                      @if(auth()->check() && (auth()->user()->isInAffiliateMode() || auth()->user()->isInDistributorMode()) && auth()->user()->affiliate)
                        <button type="button" onclick="copyShareProductLink('{{ $product->slug }}', this, event)" class="cart-quick-btn" style="flex:1;">
                          <i class="fa fa-share-alt margin-right-5"></i> {{ __('messages.share_product') }}
                        </button>
                      @else
                        <a href="{{ route('shop.product.show', $product->slug) }}" class="cart-quick-btn" style="flex:1;background:#cfa95e;color:#17140f;border:none;padding:10px 8px;border-radius:4px;text-align:center;font-size:11px;font-weight:600;">
                          <i class="icon-eye margin-right-5"></i> {{ __('messages.view_details') }}
                        </a>
                      @endif
                      <button type="button" onclick="quickAddToCart({{ $product->id }}, this, event)" class="cart-quick-btn" style="flex:1;">
                        <i class="icon-basket margin-right-5"></i> {{ __('messages.my_cart') }}
                      </button>
                    </div>
                  </div>
                </div>
                  <div class="item-name">
                    <a href="{{ route('shop.product.show', $product->slug) }}" class="i-tittle">{{ $product->name }}</a>
                    @if(hasDiscountPrice())
                      <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ formatPriceForMode($product->price) }}</strong> <small style="background:#17140f;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">{{ getModeLabel() }}</small></span>
                    @elseif($product->discount_price)
                      <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ $product->discount_price_formatted }}</strong></span>
                    @else
                      <span class="price">{{ $product->price_formatted }}</span>
                    @endif
                  </div>
              </div>
              @endforeach
            </div>

            <!-- Terbaru -->
            <div class="tab-pane animated fadeInDown" id="new-arr" role="tabpanel">
              @php $newProducts = \App\Models\Ecommerce\Product::published()->with('category')->latest()->take(8)->get(); @endphp
              @foreach($newProducts as $product)
              <div class="item">
                @if($product->discount_price)<div class="on-sale">Sale</div>@endif
                <div class="img-ser">
                  <img class="img-1" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async"
                       onerror="this.classList.add('img-error');this.nextElementSibling.classList.add('img-error');this.parentElement.querySelector('.no-img-placeholder').classList.add('show')">
                  <img class="img-2" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async">
                  <span class="no-img-placeholder">No Image</span>
                  <div class="overlay">
                    <div class="position-center-center"><a href="{{ route('shop.product.show', $product->slug) }}"><i class="icon-eye"></i></a></div>
                    <div class="add-crt" style="display:flex;gap:8px;">
                      @if(auth()->check() && (auth()->user()->isInAffiliateMode() || auth()->user()->isInDistributorMode()) && auth()->user()->affiliate)
                        <button type="button" onclick="copyShareProductLink('{{ $product->slug }}', this, event)" class="cart-quick-btn" style="flex:1;">
                          <i class="fa fa-share-alt margin-right-5"></i> {{ __('messages.share_product') }}
                        </button>
                      @else
                        <a href="{{ route('shop.product.show', $product->slug) }}" class="cart-quick-btn" style="flex:1;background:#cfa95e;color:#17140f;border:none;padding:10px 8px;border-radius:4px;text-align:center;font-size:11px;font-weight:600;">
                          <i class="icon-eye margin-right-5"></i> {{ __('messages.view_details') }}
                        </a>
                      @endif
                      <button type="button" onclick="quickAddToCart({{ $product->id }}, this, event)" class="cart-quick-btn" style="flex:1;">
                        <i class="icon-basket margin-right-5"></i> {{ __('messages.my_cart') }}
                      </button>
                    </div>
                  </div>
                </div>
                  <div class="item-name">
                    <a href="{{ route('shop.product.show', $product->slug) }}" class="i-tittle">{{ $product->name }}</a>
                    @if(hasDiscountPrice())
                      <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ formatPriceForMode($product->price) }}</strong> <small style="background:#17140f;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">{{ getModeLabel() }}</small></span>
                    @else
                      <span class="price">{{ $product->discount_price_formatted ?? $product->price_formatted }}</span>
                    @endif
                  </div>
              </div>
              @endforeach
            </div>

            <!-- Promo -->
            <div class="tab-pane animated fadeInDown" id="on-sale" role="tabpanel">
              @php $saleProducts = \App\Models\Ecommerce\Product::published()->whereNotNull('discount_price')->with('category')->take(8)->get(); @endphp
              @foreach($saleProducts as $product)
              <div class="item">
                <div class="on-sale">Sale</div>
                <div class="img-ser">
                  <img class="img-1" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async"
                       onerror="this.classList.add('img-error');this.nextElementSibling.classList.add('img-error');this.parentElement.querySelector('.no-img-placeholder').classList.add('show')">
                  <img class="img-2" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async">
                  <span class="no-img-placeholder">No Image</span>
                  <div class="overlay">
                    <div class="position-center-center"><a href="{{ route('shop.product.show', $product->slug) }}"><i class="icon-eye"></i></a></div>
                    <div class="add-crt" style="display:flex;gap:8px;">
                      @if(auth()->check() && (auth()->user()->isInAffiliateMode() || auth()->user()->isInDistributorMode()) && auth()->user()->affiliate)
                        <button type="button" onclick="copyShareProductLink('{{ $product->slug }}', this, event)" class="cart-quick-btn" style="flex:1;">
                          <i class="fa fa-share-alt margin-right-5"></i> {{ __('messages.share_product') }}
                        </button>
                      @else
                        <a href="{{ route('shop.product.show', $product->slug) }}" class="cart-quick-btn" style="flex:1;background:#cfa95e;color:#17140f;border:none;padding:10px 8px;border-radius:4px;text-align:center;font-size:11px;font-weight:600;">
                          <i class="icon-eye margin-right-5"></i> {{ __('messages.view_details') }}
                        </a>
                      @endif
                      <button type="button" onclick="quickAddToCart({{ $product->id }}, this, event)" class="cart-quick-btn" style="flex:1;">
                        <i class="icon-basket margin-right-5"></i> {{ __('messages.my_cart') }}
                      </button>
                    </div>
                  </div>
                </div>
                <div class="item-name">
                  <a href="{{ route('shop.product.show', $product->slug) }}" class="i-tittle">{{ $product->name }}</a>
                  @if(hasDiscountPrice())
                    {{-- Employee: diskon dari HET (abaikan promo price) --}}
                    <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ formatPriceForMode($product->price) }}</strong> <small style="background:#17140f;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">{{ getModeLabel() }}</small></span>
                  @else
                    <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ $product->discount_price_formatted }}</strong></span>
                  @endif
                </div>
              </div>
              @endforeach
              @if($saleProducts->isEmpty())
              <div style="padding:60px;text-align:center;color:#999;width:100%;">{{ __('messages.no_promo_products') }}</div>
              @endif
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- ═══ PANDUAN AI: dari memahami ke produk (selaras dengan landing FAFGEN) ═══ -->
    <style>
      .aig{padding:56px 0;background:linear-gradient(135deg,#f8f1de,#f8f1de);}
      .aig-head{max-width:640px;margin:0 auto 28px;text-align:center;}
      .aig-head h4{font-size:26px;font-weight:700;color:#1f2937;margin:0 0 10px;}
      .aig-head p{font-size:15px;line-height:1.7;color:#4b5563;margin:0;}
      .aig-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;max-width:960px;margin:0 auto;}
      .aig-card{display:flex;flex-direction:column;align-items:flex-start;gap:6px;background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:20px;text-decoration:none;color:inherit;text-align:left;cursor:pointer;font:inherit;transition:transform .15s,box-shadow .15s,border-color .15s;}
      .aig-card:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(0,0,0,.08);border-color:#a57c36;text-decoration:none;color:inherit;}
      .aig-ico{font-size:28px;line-height:1;margin-bottom:4px;}
      .aig-card strong{font-size:15px;color:#1f2937;}
      .aig-card span{font-size:13px;line-height:1.5;color:#6b7280;}
      .aig-card em{margin-top:auto;padding-top:8px;font-style:normal;font-size:13px;font-weight:600;color:#765717;}
      .aig-note{max-width:640px;margin:20px auto 0;text-align:center;font-size:12px;line-height:1.6;color:#6b7280;}
      @media(max-width:900px){.aig-grid{grid-template-columns:repeat(2,1fr);}}
      @media(max-width:480px){.aig-grid{grid-template-columns:1fr;}.aig-head h4{font-size:22px;}}
    </style>
@unless(\App\Services\Fafra\Plan::enabled())
    <section class="aig">
      <div class="container">
        <div class="aig-head">
          <h4>{{ __('messages.curated_title') }}</h4>
          <p>{{ __('messages.curated_desc') }}</p>
        </div>
        <div class="aig-grid">
          <a href="https://girl-skinai.raymaizing.com/" target="_blank" rel="noopener" class="aig-card">
            <div class="aig-ico">👩</div><strong>{{ __('messages.curated_skin_women') }}</strong><span>{{ __('messages.curated_skin_hint') }}</span><em>{{ __('messages.curated_try') }} →</em>
          </a>
          <a href="https://man-skinai.raymaizing.com/" target="_blank" rel="noopener" class="aig-card">
            <div class="aig-ico">👨</div><strong>{{ __('messages.curated_skin_men') }}</strong><span>{{ __('messages.curated_skin_hint') }}</span><em>{{ __('messages.curated_try') }} →</em>
          </a>
          <a href="https://wellness.cantik.ai/wellness" target="_blank" rel="noopener" class="aig-card">
            <div class="aig-ico">🌿</div><strong>{{ __('messages.curated_wellness') }}</strong><span>{{ __('messages.curated_wellness_hint') }}</span><em>{{ __('messages.curated_try') }} →</em>
          </a>
          <button type="button" class="aig-card" onclick="document.getElementById('rbFab')?.click()">
            <div class="aig-ico">💬</div><strong>{{ __('messages.curated_ask_raybot') }}</strong><span>{{ __('messages.curated_raybot_hint') }}</span><em>{{ __('messages.curated_chat') }} →</em>
          </button>
        </div>
        <p class="aig-note">{{ __('messages.curated_note') }}</p>
      </div>
    </section>
@endunless
    <!-- ═══ PRODUK POPULER SLIDER (dark bg) ═══ -->
    <section class="dark-bg padding-top-150 padding-bottom-150">
      <div class="container-full">
        <div class="heading text-center">
          <h4>{{ __('messages.popular_products') }}</h4>
          <span>{{ __('messages.popular_products_desc') }}</span>
        </div>
        <div class="papular-block block-slide">
          @php $popularProducts = \App\Models\Ecommerce\Product::published()->with('category')->inRandomOrder()->take(8)->get(); @endphp
          @foreach($popularProducts as $product)
          <div class="item">
            <div class="item-img">
              <img class="img-1" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async"
                   onerror="this.classList.add('img-error');this.nextElementSibling.classList.add('img-error')">
              <img class="img-2" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400" loading="lazy" decoding="async">
              <div class="overlay">
                <div class="position-bottom">
                  <div class="inn">
                    <a href="{{ route('shop.product.show', $product->slug) }}"><i class="icon-eye"></i></a>
                    <button type="button" onclick="quickAddToCart({{ $product->id }}, this, event)" style="background:rgba(255,255,255,0.9) !important;color:#17140f !important;border:none !important;border-radius:50% !important;width:40px !important;height:40px !important;line-height:40px !important;display:inline-flex !important;align-items:center !important;justify-content:center !important;margin:0 4px !important;cursor:pointer;" title="{{ __('messages.add_to_cart') }}"><i class="icon-basket"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="item-name">
              <a href="{{ route('shop.product.show', $product->slug) }}">{{ Str::limit($product->name, 30) }}</a>
              @if($product->category)<p>{{ $product->category->name }}</p>@endif
              @if(hasDiscountPrice())
                <span class="price"><span class="line-through">{{ $product->price_formatted }}</span><strong class="price-final">{{ formatPriceForMode($product->price) }}</strong> <small style="background:#17140f;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">{{ getModeLabel() }}</small></span>
              @else
                <span class="price">{{ $product->discount_price_formatted ?? $product->price_formatted }}</span>
              @endif
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ═══ KEUNGGULAN LAYANAN (Shipment bar) ═══ -->
    <section class="shipment">
      <div class="container">
        <ul>
          <li><i class="flaticon-shipped"></i><h4>{{ __('messages.free_shipping_service') }}</h4></li>
          <li><i class="flaticon-support-1"></i><h4>{{ __('messages.support_247') }}</h4></li>
          <li><i class="flaticon-credit-card"></i><h4>{{ __('messages.safe_payment') }}</h4></li>
          <li><i class="flaticon-box"></i><h4>{{ __('messages.ship_indonesia') }}</h4></li>
        </ul>
      </div>
    </section>

    <!-- ═══ BRAND SLIDER ═══ -->
    @if($categories->isNotEmpty())
    <section class="clients light-gray-bg padding-top-60 padding-bottom-60">
      <div class="container-full">
        <div class="heading text-center" style="margin-bottom:30px;">
          <h4>{{ __('messages.our_brands') }}</h4>
          <hr>
        </div>
        <div class="brand-marquee" style="overflow:hidden;width:100%;">
          <div class="brand-marquee-inner" style="display:flex;width:max-content;animation:marquee 20s linear infinite;will-change:transform;">
            @foreach($categories as $cat)
            <a href="{{ route('shop.catalog', ['kategori' => $cat->slug]) }}" style="display:inline-flex;align-items:center;justify-content:center;padding:15px 30px;height:60px;text-decoration:none;flex-shrink:0;">
              @if($cat->image)
                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" style="max-height:40px;max-width:120px;object-fit:contain;">
              @else
                <span style="font-size:14px;font-weight:700;color:#17140f;letter-spacing:2px;text-transform:uppercase;white-space:nowrap;">{{ $cat->name }}</span>
              @endif
            </a>
            @endforeach
            @foreach($categories as $cat)
            <a href="{{ route('shop.catalog', ['kategori' => $cat->slug]) }}" style="display:inline-flex;align-items:center;justify-content:center;padding:15px 30px;height:60px;text-decoration:none;flex-shrink:0;">
              @if($cat->image)
                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" style="max-height:40px;max-width:120px;object-fit:contain;">
              @else
                <span style="font-size:14px;font-weight:700;color:#17140f;letter-spacing:2px;text-transform:uppercase;white-space:nowrap;">{{ $cat->name }}</span>
              @endif
            </a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
    @endif

  </div>{{-- end #content --}}

@push('scripts')
<script>
// ── HERO BANNER SLIDER (pure JS, no dependency) ──
(function(){
  var hero  = document.getElementById('rlHero');
  if (!hero) return;
  var track = document.getElementById('rlTrack');
  var dots  = document.querySelectorAll('#rlDots .rl-dot');
  var slides = track ? track.children.length : 0;
  if (slides <= 1) return;

  var cur = 0, timer, startX = 0, isDrag = false;

  function goTo(n) {
    cur = (n + slides) % slides;
    var slideW = hero.offsetWidth;
    track.style.transform = 'translateX(-' + (cur * slideW) + 'px)';
    dots.forEach(function(d, i){ d.classList.toggle('active', i === cur); });
  }

  // auto-play
  function startAuto(){ timer = setInterval(function(){ goTo(cur + 1); }, 5000); }
  function stopAuto(){ clearInterval(timer); }
  startAuto();
  hero.addEventListener('mouseenter', stopAuto);
  hero.addEventListener('mouseleave', startAuto);

  // arrows
  var prev = document.getElementById('rlPrev');
  var next = document.getElementById('rlNext');
  if (prev) prev.addEventListener('click', function(){ stopAuto(); goTo(cur - 1); startAuto(); });
  if (next) next.addEventListener('click', function(){ stopAuto(); goTo(cur + 1); startAuto(); });

  // dots
  dots.forEach(function(d){ d.addEventListener('click', function(){ stopAuto(); goTo(+d.dataset.i); startAuto(); }); });

  // swipe touch
  track.addEventListener('touchstart', function(e){ startX = e.touches[0].clientX; isDrag = true; }, {passive:true});
  track.addEventListener('touchend', function(e){
    if (!isDrag) return; isDrag = false;
    var dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 40){ stopAuto(); goTo(dx < 0 ? cur + 1 : cur - 1); startAuto(); }
  }, {passive:true});

  // resize: recalculate position
  window.addEventListener('resize', function(){ goTo(cur); });
})();

// ── QUICK ADD TO CART ──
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
        // Handle unauthenticated (401) — redirect to login
        if (response.status === 401) {
            window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname);
            return null;
        }
        // Parse JSON explicitly, never treat as page reload
        return response.json().catch(function() {
            return { success: false, message: 'Terjadi kesalahan' };
        });
    })
    .then(function(data) {
        if (data && data.success) {
            var cartBadge = document.getElementById('cart-count');
            if (cartBadge) {
                cartBadge.textContent = data.count;
            }
            showToast('Produk ditambahkan ke keranjang!', 'success');
        } else if (data && data.message) {
            showToast(data.message, data.success === false ? 'error' : 'success');
        }
        if (button) {
            button.disabled = false;
            button.innerHTML = '<i class="icon-basket margin-right-5"></i> {{ __('messages.my_cart') }}';
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
        if (button) {
            button.disabled = false;
            button.innerHTML = '<i class="icon-basket margin-right-5"></i> {{ __('messages.my_cart') }}';
        }
    });
};

// ── SHARE PRODUCT LINK ──
window.copyShareProductLink = function(slug, btn, e) {
    if (e) { e.preventDefault(); e.stopPropagation(); }
    var referralCode = "{{ auth()->check() && auth()->user()->affiliate ? auth()->user()->affiliate->referral_code : '' }}";
    var shareUrl = '{{ url("/store/produk/") }}/' + slug + (referralCode ? '?ref=' + referralCode : '');
    var button = btn && btn instanceof Element ? btn : (event && event.currentTarget ? event.currentTarget : null);
    if (!button) return;
    var originalHTML = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin margin-right-5"></i>...';

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(shareUrl).then(function() {
            showToast('{{ __("messages.toast_share_product_link_copied") }}', 'success');
            button.disabled = false;
            button.innerHTML = originalHTML;
        }).catch(function() {
            fallbackCopy(shareUrl, button, originalHTML);
        });
    } else {
        fallbackCopy(shareUrl, button, originalHTML);
    }
};

function fallbackCopy(text, button, originalHTML) {
    var textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try { document.execCommand('copy'); } catch(e) {}
    document.body.removeChild(textarea);
    showToast('{{ __("messages.toast_share_product_link_copied") }}', 'success');
    button.disabled = false;
    button.innerHTML = originalHTML;
}

function showToast(message, type) {
    var existingToast = document.querySelector('.quick-toast');
    if (existingToast) existingToast.remove();

    var toast = document.createElement('div');
    toast.className = 'quick-toast';
    toast.style.cssText = 'position:fixed;bottom:20px;right:20px;background:' + (type === 'success' ? '#8a6620' : '#e74c3c') + ';color:#fff;padding:15px 25px;border-radius:8px;z-index:9999;font-size:14px;box-shadow:0 4px 15px rgba(0,0,0,0.2);animation:slideInRight 0.3s ease';
    toast.innerHTML = '<i class="icon-basket margin-right-10"></i>' + message;
    document.body.appendChild(toast);

    setTimeout(function() {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(function() { toast.remove(); }, 300);
    }, 3000);
}
</script>
<style>
@keyframes slideInRight {
    from { transform: translateX(100px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes slideOutRight {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100px); opacity: 0; }
}
.cart-quick-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-align: center;
    white-space: nowrap;
}
.cart-quick-btn:hover { opacity: 0.9; }
.cart-quick-btn:disabled { opacity: 0.7; cursor: not-allowed; }
/* Toast mobile fix */
.quick-toast {
    position: fixed !important;
    bottom: 70px !important;
    right: 10px !important;
    left: 10px !important;
    max-width: 400px;
    margin: 0 auto;
    text-align: center;
}
@media (min-width: 768px) {
    .quick-toast {
        left: auto !important;
        right: 20px !important;
        max-width: 350px;
    }
}
</style>
@endpush

@endsection

@push('scripts')
@include('partials.tour-assets')
<script>
RLTour.auto('home', [
  { popover: { title: 'Selamat datang di FAFGEN', description: 'Kami tunjukkan beberapa hal penting dalam 30 detik. Anda bisa menutup tur kapan saja.' } },
  { element: '#siteHeader .nav-right .search-open', popover: { title: 'Cari produk', description: 'Ketik nama produk yang Anda cari di sini.', side: 'bottom' } },
  { element: '#siteHeader .nav-right .navbar-right li:nth-child(2) a', popover: { title: 'Keranjang', description: 'Produk yang Anda pilih berkumpul di sini sebelum dibayar.', side: 'bottom' } },
  { element: '#siteHeader .nav-right .navbar-right li:nth-child(1) a', popover: { title: 'Akun saya', description: 'Masuk atau daftar di sini. Setelah masuk, Anda bisa melihat pesanan dan mengatur profil.', side: 'bottom' } },
  { element: '#mobileNavToggle', popover: { title: 'Menu', description: 'Buka menu untuk melihat Koleksi, Panduan, Kontak, dan Gabung Mitra, serta pilihan bahasa.', side: 'bottom' } },
  { element: '#desktopNavMenu', popover: { title: 'Menu utama', description: 'Koleksi produk, Panduan, Kontak, dan Gabung Mitra (Dropshipper atau Affiliate) ada di sini.', side: 'bottom' } },
  { element: '#rbFab', popover: { title: 'Tanya Raybot', description: 'Bingung memilih produk atau cara memakai situs? Tanya asisten kami kapan saja.', side: 'left' } },
  { popover: { title: 'Selesai', description: 'Untuk panduan lengkap, buka menu Panduan. Selamat berbelanja!' } }
]);
</script>
@endpush
