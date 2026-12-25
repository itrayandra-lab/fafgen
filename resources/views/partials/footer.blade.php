@if(\App\Services\Fafra\Plan::enabled())
@include('fafra.footer')
@else
@php
  // Data asli dari pengaturan admin & database (tidak ada data contoh)
  $ftEmail = setting('store_header_email');
  $ftPhone = setting('store_header_phone');
  $ftWa    = setting('store_header_wa_link');
  $ftSocial = array_filter([
      'instagram' => ['Instagram', 'fa-instagram', setting('store_social_instagram')],
      'facebook'  => ['Facebook',  'fa-facebook',  setting('store_social_facebook')],
      'tiktok'    => ['TikTok',    'fa-music',     setting('store_social_tiktok')],
  ], fn ($s) => !empty($s[2]));
  try {
      $ftCouriers = \Illuminate\Support\Facades\Cache::remember('footer_couriers', 3600, function () {
          $labels = ['jne' => 'JNE', 'jnt' => 'J&T', 'sicepat' => 'SiCepat', 'anteraja' => 'AnterAja', 'tiki' => 'TIKI', 'pos' => 'POS Indonesia', 'ninja' => 'Ninja Xpress', 'lion' => 'Lion Parcel', 'sap' => 'SAP', 'idx' => 'IDExpress'];
          return collect(\App\Models\ShippingMethod::activeCourierGroups())
              ->map(fn ($g) => $labels[strtolower($g['courier'])] ?? strtoupper($g['courier']))
              ->filter()->unique()->values()->all();
      });
  } catch (\Throwable $e) {
      $ftCouriers = [];
  }
@endphp
<style>
.rf{background:#17140f;color:#aeb7c4;font-family:'Poppins','Inter',system-ui,sans-serif;margin:0;padding:0}
.rf a{color:#aeb7c4;text-decoration:none;transition:color .18s}
.rf a:hover{color:#cfa95e}
.rf-wrap{max-width:1180px;margin:0 auto;padding:0 20px}

/* baris kepercayaan */
.rf-trust{background:rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.07)}
.rf-trust .rf-wrap{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;padding-top:22px;padding-bottom:22px}
.rf-t{display:flex;align-items:center;gap:12px}
.rf-t i{flex:none;width:42px;height:42px;border-radius:50%;background:#cfa95e;color:#17140f;display:flex;align-items:center;justify-content:center;font-size:18px}
.rf-t b{display:block;color:#fff;font-size:13px;font-weight:600;line-height:1.35}
.rf-t span{display:block;font-size:11.5px;line-height:1.5;color:#8f9aa9}

/* kolom utama */
.rf-main{display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr 1.15fr;gap:34px;padding-top:40px;padding-bottom:34px}
.rf-logo{display:inline-block;font-size:22px;font-weight:800;color:#fff !important;letter-spacing:-.4px;margin-bottom:10px}
.rf-desc{font-size:12.5px;line-height:1.8;color:#8f9aa9;margin:0 0 14px;max-width:340px}
.rf-info{list-style:none;margin:0 0 14px;padding:0}
.rf-info li{display:flex;gap:10px;align-items:flex-start;font-size:12.5px;line-height:1.7;color:#aeb7c4;margin:6px 0;word-break:break-word}
.rf-info i{flex:none;width:16px;margin-top:3px;color:#cfa95e;text-align:center}
.rf-soc{display:flex;gap:8px;flex-wrap:wrap}
.rf-soc a{width:36px;height:36px;border-radius:50%;border:1px solid rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px}
.rf-soc a:hover{background:#cfa95e;border-color:#cfa95e;color:#17140f}
.rf h6{position:relative;color:#fff;font-size:12px;font-weight:700;letter-spacing:.9px;text-transform:uppercase;margin:0 0 18px;padding-bottom:10px}
.rf h6::after{content:'';position:absolute;left:0;bottom:0;width:26px;height:3px;border-radius:3px;background:#cfa95e}
.rf-links{list-style:none;margin:0;padding:0}
.rf-links li{margin:0}
.rf-links a{display:inline-block;font-size:13px;line-height:2.15}
.rf-pay{font-size:12.5px;line-height:1.75;color:#8f9aa9;margin:0}
.rf-pay i{color:#cfa95e;margin-right:6px}
.rf-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.rf-chips span{background:rgba(255,255,255,.09);padding:5px 12px;border-radius:999px;color:#dfe4ea;font-size:11.5px;font-weight:500}
.rf-sub{margin-top:20px}

/* baris bawah */
.rf-bottom{background:rgba(0,0,0,.22)}
.rf-bottom .rf-wrap{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px 20px;padding-top:16px;padding-bottom:16px}
.rf-bottom p{margin:0;font-size:12px;color:#8f9aa9}
.rf-legal{display:flex;flex-wrap:wrap;gap:4px 18px}
.rf-legal a{font-size:12px;color:#aeb7c4}

@media(max-width:991px){
  .rf-trust .rf-wrap{grid-template-columns:1fr 1fr}
  .rf-main{grid-template-columns:1fr 1fr 1fr;gap:28px}
  .rf-brand{grid-column:1 / -1}
}
@media(max-width:600px){
  .rf-main{grid-template-columns:1fr 1fr;gap:26px 18px;padding-top:30px}
  .rf-pay-col{grid-column:1 / -1}
  .rf-t{align-items:flex-start}
  .rf-bottom .rf-wrap{flex-direction:column;align-items:flex-start;padding-bottom:84px}
}
</style>

<footer class="rf">


  {{-- Baris kepercayaan --}}
  <div class="rf-trust">
    <div class="rf-wrap">
      <div class="rf-t"><i class="fa fa-lock"></i><div><b>Pembayaran Aman</b><span>Diproses lewat Midtrans</span></div></div>
      <div class="rf-t"><i class="fa fa-truck"></i><div><b>Pengiriman Terpercaya</b><span>Pilih kurir saat checkout</span></div></div>
      <div class="rf-t"><i class="fa fa-book"></i><div><b>Panduan Lengkap</b><span>Langkah mudah untuk semua</span></div></div>
      <div class="rf-t"><i class="fa fa-comments-o"></i><div><b>Bantuan Cepat</b><span>Tanya Raybot atau hubungi tim</span></div></div>
    </div>
  </div>

  {{-- Kolom utama --}}
  <div class="rf-wrap rf-main">

    <div class="rf-brand">
      <a href="{{ url('/store') }}" class="rf-logo">@include('fafra.logo', ['size' => 26, 'dark' => false])</a>
      <p class="rf-desc">{{ __('messages.raystore_desc') }}</p>
      <ul class="rf-info">
        @if(config('fafra.contact_address'))<li><i class="fa fa-map-marker"></i><span>{{ config('fafra.contact_address') }}</span></li>@endif
        @if($ftWa)<li><i class="fa fa-whatsapp"></i><a href="{{ $ftWa }}" target="_blank" rel="noopener">WhatsApp</a></li>@endif
        @if($ftEmail)<li><i class="fa fa-envelope"></i><a href="mailto:{{ $ftEmail }}">{{ $ftEmail }}</a></li>@endif
        @if($ftPhone)<li><i class="fa fa-phone"></i><a href="tel:{{ $ftPhone }}">{{ $ftPhone }}</a></li>@endif
      </ul>
      @if(!empty($ftSocial))
      <div class="rf-soc">
        @foreach($ftSocial as $s)
        <a href="{{ $s[2] }}" target="_blank" rel="noopener" aria-label="{{ $s[0] }}" title="{{ $s[0] }}"><i class="fa {{ $s[1] }}"></i></a>
        @endforeach
      </div>
      @endif
    </div>

    <div>
      <h6>{{ __('messages.customer_service') }}</h6>
      <ul class="rf-links">
        <li><a href="{{ route('guide.index') }}">Pusat Bantuan</a></li>
        <li><a href="{{ route('guide.index') }}#belanja">{{ __('messages.how_to_order') }}</a></li>
        <li><a href="{{ route('legal.shipping') }}">Pengiriman &amp; Pembayaran</a></li>
        <li><a href="{{ route('legal.returns') }}">Pengembalian &amp; Penukaran</a></li>
        <li><a href="{{ route('contact.index') }}">{{ __('messages.contact_us_footer') }}</a></li>
      </ul>
    </div>

    <div>
      <h6>Tentang FAFGEN</h6>
      <ul class="rf-links">
        <li><a href="{{ url('/store') }}">{{ __('messages.shop_home') }}</a></li>
        <li><a href="{{ route('shop.catalog') }}">{{ __('messages.product_catalog') }}</a></li>
        <li><a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a></li>
        <li><a href="{{ route('legal.terms') }}">Syarat &amp; Ketentuan</a></li>
      </ul>
    </div>

    <div>
      <h6>Kemitraan</h6>
      <ul class="rf-links">
        @if(feature('dropship'))
        <li><a href="{{ route('dropship.register') }}">{{ __('messages.join_dropshipper') }}</a></li>
        @else
        <li><span style="opacity:.6;">Dropshipper · segera hadir</span></li>
        @endif
        <li><a href="{{ route('partner.affiliate.register') }}">{{ __('messages.join_affiliate') }}</a></li>
        <li><a href="{{ route('guide.index') }}#affiliate">Panduan Affiliate</a></li>
        @if(feature('dropship'))
        <li><a href="{{ route('guide.index') }}#dropshipper">Panduan Dropshipper</a></li>
        @endif
        <li><a href="{{ route('guide.index') }}#karyawan">Panduan Karyawan</a></li>
      </ul>
    </div>

    <div class="rf-pay-col">
      <h6>{{ __('messages.footer_payment') }}</h6>
      <p class="rf-pay"><i class="fa fa-lock"></i>Diproses aman lewat Midtrans. Pilih cara bayar yang tersedia saat checkout.</p>
      @if(!empty($ftCouriers))
      <div class="rf-sub">
        <h6>{{ __('messages.footer_couriers') }}</h6>
        <div class="rf-chips">
          @foreach($ftCouriers as $courier)<span>{{ $courier }}</span>@endforeach
        </div>
      </div>
      @endif
    </div>

  </div>

  {{-- Baris bawah --}}
  <div class="rf-bottom">
    <div class="rf-wrap">
      <p>&copy; {{ date('Y') }} FAFGEN. {{ __('messages.copyright_protected') }}.</p>
      <div class="rf-legal">
        <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
        <a href="{{ route('legal.terms') }}">Syarat &amp; Ketentuan</a>
        <a href="{{ route('legal.returns') }}">Pengembalian</a>
        <a href="{{ route('guide.index') }}">Panduan</a>
      </div>
      <p>{{ __('messages.powered_by') }}</p>
    </div>
  </div>
</footer>
@endif
