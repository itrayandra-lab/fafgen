@php
  $mmCats = \App\Models\Ecommerce\Category::where('status', 'active')->orderBy('name')->get();
  $mmTiles = [['flatlay', 'Semua produk', 'Seluruh rangkaian perawatan', route('shop.catalog')], ['produk2', 'Paket hemat', 'Satu rutinitas penuh', route('bundles')], ['sunscreen', 'Promo', 'Harga khusus bulan ini', route('promo')], ['cuci', 'Tips perawatan', 'Urutan pagi dan malam', route('articles.index')]];
@endphp
<li class="fm {{ request()->is('store/katalog*') ? 'active' : '' }}">
  <a href="{{ route('shop.catalog') }}" aria-haspopup="true">{{ __('messages.collection') }}</a>
  <div class="fm-panel">
    <div class="fm-in">
      <div class="fm-col"><h4>Belanja</h4><a href="{{ route('shop.catalog') }}">{{ __('messages.all_products') }}</a><a href="{{ route('promo') }}">Promo</a><a href="{{ route('bundles') }}">Paket hemat</a><a href="{{ route('catalogue') }}">E-Katalog</a></div>
      @if($navNeeds->count())
      <div class="fm-col"><h4>Kebutuhan</h4>@foreach($navNeeds as $need)<a href="{{ route('shop.catalog', ['needs' => $need->slug]) }}">{{ $need->name }}</a>@endforeach</div>
      @endif
      <div class="fm-col"><h4>Brand</h4>@foreach(config('brands') as $key => $b)<a href="{{ route('brand.show', $key) }}">{{ $b['name'] }}</a>@endforeach</div>
      <div class="fm-col"><h4>Kategori</h4>@foreach($mmCats->reject(fn ($c) => config("brands.{$c->slug}")) as $cat)<a href="{{ route('shop.catalog', ['kategori' => $cat->slug]) }}">{{ $cat->name }}</a>@endforeach</div>
      <div class="fm-tiles">
        @foreach($mmTiles as [$photo, $title, $text, $url])
        <a href="{{ $url }}"><img src="{{ asset("img/fafra/{$photo}.webp") }}" alt="" loading="lazy"><span><b>{{ $title }}</b><small>{{ $text }}</small></span></a>
        @endforeach
      </div>
    </div>
  </div>
</li>
