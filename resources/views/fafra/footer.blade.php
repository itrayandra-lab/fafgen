@php
  $wa = setting('store_header_wa_link');
  $email = setting('store_header_email') ?: config('fafra.contact_email');
  $phone = setting('store_header_phone');
  $social = array_filter(['instagram' => setting('store_social_instagram'), 'facebook' => setting('store_social_facebook'), 'tiktok' => setting('store_social_tiktok')]);
  $columns = [
      'Belanja' => [[route('shop.catalog'), 'Semua produk'], [route('promo'), 'Promo'], [route('bundles'), 'Paket hemat'], [route('catalogue'), 'E-Katalog'], [route('orders.index'), 'Pesanan saya']],
      'Kemitraan' => array_values(array_filter([[route('join'), 'Gabung mitra'], [route('opportunity'), 'Peluang & peringkat'], [route('finder'), 'Cari mitra'], feature('dropship') ? [route('dropship.register'), 'Jadi dropshipper'] : null, [route('guide.index'), 'Panduan']])),
      'Tentang' => [[route('info', 'tentang'), 'Tentang FAFGEN'], [route('articles.index'), 'Artikel'], [route('info', 'kode-etik'), 'Kode etik'], [route('identity'), 'Identitas visual']],
      'Bantuan' => [[route('contact.index'), 'Hubungi kami'], [route('info', 'faq'), 'Pertanyaan umum'], [route('legal.shipping'), 'Pengiriman & pembayaran'], [route('legal.returns'), 'Pengembalian & penukaran']],
  ];
@endphp
<div class="fw" role="contentinfo">
  <section class="fw-band">
    <div class="fw-copy">
      <p class="fw-eyebrow">FAFGEN · Business &amp; Personal Growth</p>
      <h2>Grow together,<i>prosper with purpose.</i></h2>
      <div><a class="fw-btn" href="{{ route('join') }}">Gabung Mitra</a><a class="fw-btn ghost" href="{{ route('shop.catalog') }}">Belanja Produk</a></div>
    </div>
  </section>

  <div class="fw-body">
    <ul class="fw-trust">
      <li><b>Pembayaran aman</b><span>Diproses lewat Midtrans</span></li>
      <li><b>Kurir pilihanmu</b><span>Dipilih saat checkout</span></li>
      <li><b>Daftar mitra gratis</b><span>Tanpa wajib beli</span></li>
      <li><b>Bantuan</b><span>Tanya Raybot atau hubungi tim</span></li>
    </ul>

    <div class="fw-cols">
      <div class="fw-brand">
        <a href="{{ url('/store') }}" class="fw-logo">@include('fafra.logo', ['size' => 30, 'dark' => true])</a>
        <p>Produk perawatan pilihan dan peluang usaha yang jujur: komisi hanya dari produk yang benar-benar terjual.</p>
        <p class="fw-contact">
          @if($wa)<a href="{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif
          @if($email)<a href="mailto:{{ $email }}">{{ $email }}</a>@endif
          @if($phone)<a href="tel:{{ $phone }}">{{ $phone }}</a>@endif
          @foreach($social as $name => $url)<a href="{{ $url }}" target="_blank" rel="noopener">{{ ucfirst($name) }}</a>@endforeach
          @if(config('fafra.contact_address'))<span>{{ config('fafra.contact_address') }}</span>@endif
        </p>
      </div>
      @foreach($columns as $title => $links)
      <nav aria-label="{{ $title }}">
        <h3>{{ $title }}</h3>
        @foreach($links as [$url, $label])<a href="{{ $url }}">{{ $label }}</a>@endforeach
      </nav>
      @endforeach
    </div>

    <div class="fw-mark" aria-hidden="true">FAFGEN</div>

    <div class="fw-bottom">
      <span>&copy; {{ date('Y') }} FAFGEN. {{ __('messages.copyright_protected') }}.</span>
      <span><a href="{{ route('legal.privacy') }}">Kebijakan privasi</a><a href="{{ route('legal.terms') }}">Syarat &amp; ketentuan</a></span>
    </div>
  </div>
</div>
