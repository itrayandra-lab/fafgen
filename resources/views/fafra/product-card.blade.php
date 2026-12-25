<a class="pk" href="{{ route('product.show', $product->slug) }}">
  @if($product->discount_price && $product->discount_price < $product->price)<em>Hemat {{ round(100 - $product->discount_price / $product->price * 100) }}%</em>@endif
  <div class="pk-pic"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"></div>
  <span>{{ $product->category?->name }}</span>
  <h3>{{ $product->name }}</h3>
  <p><b>{{ formatRupiah($product->effective_price) }}</b>@if($product->discount_price && $product->discount_price < $product->price) <s>{{ formatRupiah($product->price) }}</s>@endif</p>
</a>
