@extends('layouts.store')
@section('title', $product->name)
@php
  $data = require database_path('data/mirani_detail.php');
  $d = $data['products'][$product->slug] ?? [];
  $lineSlugs = $data['lines'][$d['line'] ?? ''] ?? [];
  $lineItems = $lineSlugs ? \App\Models\Ecommerce\Product::published()->whereIn('slug', $lineSlugs)->get()->keyBy('slug') : collect();
  $routine = collect($lineSlugs)->map(fn ($slug) => $lineItems->get($slug));
  $contents = collect($d['contains'] ?? [])->map(fn ($i) => $routine->get($i))->filter();
  preg_match('/Notifikasi BPOM:\s*([A-Z0-9]+)/', (string) $product->description, $bpom);
  $summary = trim(explode("\n", (string) $product->description)[0] ?? '');
  $sale = $product->discount_price && $product->discount_price < $product->price;
  $normal = $contents->sum('price');
  $affiliate = auth()->user()?->affiliate;
  $link = route('product.show', $product->slug).($affiliate ? '?ref='.$affiliate->referral_code : '');
  $wa = 'https://wa.me/?text='.urlencode($product->name.' — '.formatRupiah($product->effective_price).' '.$link);
@endphp
@section('canonical', route('product.show', $product->slug))
@section('og_type', 'product')
@section('og_image', $product->image_url)
@section('meta_description', $d['tagline'] ?? $summary)
@section('content')
<div class="pg pd2">
<div class="pg-wrap">
  <nav class="ph-crumb" aria-label="Jejak"><a href="{{ url('/store') }}">Beranda</a><span>/</span><a href="{{ route('shop.catalog') }}">Katalog</a>@if($product->category)<span>/</span><a href="{{ route('shop.catalog', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a>@endif</nav>

  <div class="pd2-top">
    <div class="pd2-gallery">
      <div class="pd2-main">@if($sale)<em>Hemat {{ round(100 - $product->discount_price / $product->price * 100) }}%</em>@endif<img id="pdMain" src="{{ $product->image_url }}" alt="{{ $product->name }}" fetchpriority="high"></div>
      @php $shots = collect([$product->image_url])->merge(($contents->isNotEmpty() ? $contents : $routine->filter())->pluck('image_url'))->unique()->take(6); @endphp
      @if($shots->count() > 1)
      <div class="pd2-thumbs">@foreach($shots as $src)<button type="button" data-src="{{ $src }}" @class(['on' => $loop->first]) aria-label="Foto {{ $loop->iteration }}"><img src="{{ $src }}" alt="" loading="lazy"></button>@endforeach</div>
      @endif
    </div>

    <div class="pd2-info">
      <div class="pd2-chips"><span>{{ $product->category?->name }}</span>@isset($d['step'])<span>{{ $d['step'] }}</span>@endisset</div>
      <h1>{{ $product->name }}</h1>
      <p class="pd2-tag">{{ $d['tagline'] ?? $summary }}</p>

      <div class="pd2-price">
        @if(hasDiscountPrice())
          <b>{{ formatPriceForMode($product->price) }}</b><s>{{ $product->price_formatted }}</s><small>{{ getModeLabel() }}</small>
        @else
          <b>{{ formatRupiah($product->effective_price) }}</b>@if($sale)<s>{{ formatRupiah($product->price) }}</s>@endif
        @endif
        @if($contents->isNotEmpty() && $normal > $product->effective_price)<small>Beli satuan {{ formatRupiah($normal) }}, hemat {{ formatRupiah($normal - $product->effective_price) }}</small>@endif
      </div>

      <dl class="pd2-facts">
        @isset($d['size'])<div><dt>Isi bersih</dt><dd>{{ $d['size'] }}</dd></div>@endisset
        @if($contents->isNotEmpty())<div><dt>Isi paket</dt><dd>{{ $contents->count() }} produk</dd></div>@endif
        @isset($d['when'])<div><dt>Dipakai</dt><dd>{{ implode(' · ', $d['when']) }}</dd></div>@endisset
        @isset($d['skin'])<div><dt>Untuk kulit</dt><dd>{{ implode(', ', $d['skin']) }}</dd></div>@endisset
        @if($bpom)<div><dt>Notifikasi BPOM</dt><dd>{{ $bpom[1] }}</dd></div>@endif
        <div><dt>Stok</dt><dd>{{ $product->stock > 0 ? 'Tersedia' : (config('brands.'.$product->brand.'.ready', true) ? 'Habis' : 'Segera hadir') }}</dd></div>
      </dl>

      @if(! empty($d['benefits']))<ul class="pd2-checks">@foreach($d['benefits'] as $b)<li>{{ $b }}</li>@endforeach</ul>@endif

      @if($product->stock > 0)
      <form action="{{ route('cart.add') }}" method="POST" class="pd2-buy">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="pd2-qty"><button type="button" data-step="-1" aria-label="Kurangi">−</button><input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="Jumlah"><button type="button" data-step="1" aria-label="Tambah">+</button></div>
        <button type="submit" class="btn-fa">Tambah ke Keranjang</button>
      </form>
      @else
      <p class="pd2-out">{{ config('brands.'.$product->brand.'.ready', true) ? 'Stok sedang habis.' : 'Segera hadir. Harga masih rencana dan produk belum bisa dibeli.' }}</p>
      @endif
      <div class="pd2-share">
        <a href="{{ $wa }}" target="_blank" rel="noopener">Bagikan ke WhatsApp</a>
        <button type="button" id="pdCopy" data-link="{{ $link }}">Salin tautan</button>
        @if($affiliate)<small>Tautan ini membawa kodemu, pembeliannya tercatat atas namamu.</small>@else<small><a href="{{ route('partner.affiliate.register') }}">Jadi mitra</a> dan dapatkan komisi dari tautanmu.</small>@endif
      </div>
      <div class="pd2-trust"><div><b>Pembayaran aman</b>Diproses lewat Midtrans</div><div><b>Kurir pilihanmu</b>Ongkir dihitung saat checkout</div><div><b>Konsultasi</b><a href="{{ route('finder') }}">Cari mitra di kotamu</a></div></div>
    </div>
  </div>

  <nav class="pd2-tabs" aria-label="Bagian halaman">
    @if($contents->isNotEmpty())<a href="#isi">Isi paket</a>@endif
    <a href="#tentang">Tentang</a>
    @if(! empty($d['ingredients']))<a href="#kandungan">Kandungan</a>@endif
    <a href="#cara">Cara pakai</a>
    @if($routine->filter()->count() > 1)<a href="#rutinitas">Rutinitas</a>@endif
    <a href="#tanya">Tanya jawab</a>
  </nav>

  @if($contents->isNotEmpty())
  <section id="isi"><h2 class="pg-h">Isi <i>paket.</i></h2>
    <div class="pd2-routine">@foreach($contents as $item)<a href="{{ route('product.show', $item->slug) }}"><img src="{{ $item->image_url }}" alt="" loading="lazy"><small>Produk {{ $loop->iteration }}</small><b>{{ $item->name }}</b><span>{{ formatRupiah($item->price) }}</span></a>@endforeach</div>
  </section>
  @endif

  <section id="tentang" class="pd2-about">
    <div><h2 class="pg-h">Tentang <i>produk.</i></h2><p>{{ $summary }}</p>@if(! empty($d['skin']))<p>Disarankan untuk kulit {{ mb_strtolower(implode(', ', $d['skin'])) }}. Bila kamu ragu dengan jenis kulitmu, tanyakan ke mitra di kotamu sebelum membeli.</p>@endif
      <p class="pd2-note">Baca label pada kemasan sebelum dipakai. Uji dulu di area kecil. Hentikan pemakaian bila timbul iritasi, dan tanyakan ke tenaga kesehatan bila berlanjut. Hasil tiap orang bisa berbeda.</p></div>
    <img src="{{ asset('img/fafra/'.(($d['line'] ?? '') === 'acne' ? 'cuci' : 'sunscreen').'.webp') }}" alt="" loading="lazy">
  </section>

  @if(! empty($d['ingredients']))
  <section id="kandungan"><h2 class="pg-h">Kandungan <i>utama.</i></h2>
    <div class="pd2-ing">@foreach($d['ingredients'] as [$name, $role])<div><i>{{ mb_substr($name, 0, 1) }}</i><h3>{{ $name }}</h3><p>{{ $role }}</p></div>@endforeach</div>
    <p class="pd2-note center">Daftar komposisi lengkap tertera pada kemasan.</p>
  </section>
  @endif

  <section id="cara"><h2 class="pg-h">Cara <i>pakai.</i></h2>
    @if(! empty($d['how']))
    <ol class="pg-steps">@foreach($d['how'] as $text)<li><h3>Langkah {{ $loop->iteration }}</h3><p>{{ $text }}</p></li>@endforeach</ol>
    @elseif($contents->isNotEmpty())
    <ol class="pg-steps">@foreach($contents as $item)<li><h3>{{ \Illuminate\Support\Str::of($item->name)->replace('Mirani ', '') }}</h3><p>{{ ($data['products'][$item->slug]['how'][0] ?? '').' '.($data['products'][$item->slug]['how'][1] ?? '') }}</p></li>@endforeach</ol>
    @else
    <p class="center">Ikuti petunjuk pada kemasan.</p>
    @endif
  </section>

  @if($routine->filter()->count() > 1)
  <section id="rutinitas"><h2 class="pg-h">Lengkapi <i>rutinitasmu.</i></h2>
    <div class="pd2-routine">@foreach($routine->filter() as $item)<a href="{{ route('product.show', $item->slug) }}" @class(['on' => $item->id === $product->id])><img src="{{ $item->image_url }}" alt="" loading="lazy"><small>{{ $data['products'][$item->slug]['step'] ?? '' }}</small><b>{{ $item->name }}</b><span>{{ formatRupiah($item->effective_price) }}</span></a>@endforeach</div>
  </section>
  @endif

  <section id="tanya"><h2 class="pg-h">Tanya <i>jawab.</i></h2>
    <div class="pg-faq">
      <details open><summary>Apakah produk ini terdaftar di BPOM?</summary><p>{{ $bpom ? 'Ya. Nomor notifikasinya '.$bpom[1].', bisa dicek di cekbpom.pom.go.id.' : 'Nomor notifikasi tertera pada kemasan. Hubungi kami bila ingin memastikan.' }}</p></details>
      <details><summary>Bolehkah dipakai ibu hamil atau menyusui?</summary><p>Konsultasikan dulu dengan dokter yang menanganimu sebelum memakai produk perawatan apa pun.</p></details>
      <details><summary>Bagaimana cara memesan?</summary><p>Tambahkan ke keranjang, isi alamat, pilih kurir, lalu bayar dalam 24 jam. Status pesanan bisa dilihat di akunmu.</p></details>
      <details><summary>Bisa dapat potongan?</summary><p>Mitra FAFGEN mendapat potongan sesuai peringkat, dihitung otomatis di keranjang. <a href="{{ route('opportunity') }}">Lihat jenjang peringkat</a>.</p></details>
    </div>
  </section>

  @if($relatedProducts->isNotEmpty())
  <h2 class="pg-h">Produk <i>lainnya.</i></h2>
  <div class="pk-grid">@foreach($relatedProducts as $product)@include('fafra.product-card')@endforeach</div>
  @endif
</div>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.pd2-thumbs button').forEach(function (b) { b.onclick = function () { document.getElementById('pdMain').src = b.dataset.src; document.querySelectorAll('.pd2-thumbs button').forEach(function (x) { x.classList.toggle('on', x === b); }); }; });
document.querySelectorAll('.pd2-qty button').forEach(function (b) { b.onclick = function () { var i = b.parentNode.querySelector('input'); i.value = Math.min(+i.max, Math.max(1, +i.value + +b.dataset.step)); }; });
var copy = document.getElementById('pdCopy');
if (copy) { copy.onclick = function () { navigator.clipboard.writeText(copy.dataset.link).then(function () { copy.textContent = 'Tautan tersalin'; }); }; }
</script>
@endpush
