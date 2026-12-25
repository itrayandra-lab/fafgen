@extends('layouts.store')
@section('title', __('messages.contact_us'))

@section('content')

  <!-- Sub Banner -->
  <section class="sub-bnr" data-stellar-background-ratio="0.5">
    <div class="position-center-center">
      <div class="container">
        <h4>{{ __('messages.contact_us') }}</h4>
        <ol class="breadcrumb">
          <li><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
          <li class="active">{{ __('messages.contact') }}</li>
        </ol>
      </div>
    </div>
  </section>

  <!-- INFO CARDS -->
  <section style="padding:50px 0 0;">
    <div class="container">
      <div class="row">
        <!-- Admin -->
        <div class="col-md-4 col-sm-6 mb-4">
          @if(config('fafra.contact_whatsapp'))<a href="https://wa.me/{{ config('fafra.contact_whatsapp') }}" target="_blank" style="display:block;background:#fff;border:2px solid #eee;border-radius:12px;padding:28px 24px;text-decoration:none;color:#17140f;text-align:center;transition:all .2s;"
             onmouseover="this.style.borderColor='#25d366';this.style.boxShadow='0 6px 24px rgba(37,211,102,0.15)'"
             onmouseout="this.style.borderColor='#eee';this.style.boxShadow='none'">
            <div style="width:56px;height:56px;background:#25d366;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="#fff"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.198 5.077 4.927.71.426 1.264 1.088 1.462 1.405.198.317.396.354.67.212.273-.149 1.155-.53 2.067-1.55.697-.781 1.167-1.73 1.303-2.025.134-.297.066-.437-.09-.582z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.11.548 4.103 1.508 5.822L.789 23.392l6.204-1.83A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm5.894 17.573c-.23.647-1.355.523-1.766.384-.41-.14-1.47-.687-1.698-.764-.23-.076-.396-.114-.563-.114-.166 0-.43.038-.656.19-.227.152-.368.38-.45.593-.082.213-.11.441.08.712.147.207.328.523.564.698.238.175.476.2.655.074.179-.126.414-.47.555-.792.14-.323.277-.266.587-.16.31.106.61.198.992.198.382 0 .764-.076 1.066-.153.31-.076.563-.127.64-.25.076-.122.076-.716-.178-1.414z"/></svg>
            </div>
            <h4 style="font-weight:700;margin-bottom:6px;">{{ __('messages.admin') }}</h4>
            <p style="font-size:13px;color:#666;margin:0;">{{ __('messages.chat_admin') }}</p>
            <p style="font-size:14px;color:#25d366;font-weight:600;margin-top:8px;">+{{ config('fafra.contact_whatsapp') }}</p>
          </a>@endif
        </div>
        <!-- Email -->
        <div class="col-md-4 col-sm-6 mb-4">
          <a href="mailto:{{ config('fafra.contact_email') }}" style="display:block;background:#fff;border:2px solid #eee;border-radius:12px;padding:28px 24px;text-decoration:none;color:#17140f;text-align:center;transition:all .2s;"
             onmouseover="this.style.borderColor='#a57c36';this.style.boxShadow='0 6px 24px rgba(165,124,54,0.15)'"
             onmouseout="this.style.borderColor='#eee';this.style.boxShadow='none'">
            <div style="width:56px;height:56px;background:#a57c36;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <h4 style="font-weight:700;margin-bottom:6px;">Email</h4>
            <p style="font-size:13px;color:#666;margin:0;">{{ __('messages.send_email') }}</p>
            <p style="font-size:14px;color:#a57c36;font-weight:600;margin-top:8px;">{{ config('fafra.contact_email') }}</p>
          </a>
        </div>
        <!-- Sosial Media -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div style="display:block;background:#fff;border:2px solid #eee;border-radius:12px;padding:28px 24px;text-align:center;height:100%;">
            <div style="width:56px;height:56px;background:linear-gradient(135deg,#f58529,#dd2a7b,#8134af);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="#fff"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </div>
            <h4 style="font-weight:700;margin-bottom:6px;">{{ __('messages.social_media') }}</h4>
            <p style="font-size:13px;color:#666;margin:0 0 14px;">{{ __('messages.follow_social') }}</p>
            <div style="display:flex;gap:12px;justify-content:center;">
              <a href="https://instagram.com/raylife" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:12px;font-weight:600;color:#fff;text-decoration:none;background:linear-gradient(135deg,#f58529,#dd2a7b,#8134af);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#fff"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                Instagram
              </a>
              <a href="https://tiktok.com/@raylife" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:12px;font-weight:600;color:#fff;text-decoration:none;background:#000;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#fff"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                TikTok
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @unless(\App\Services\Fafra\Plan::enabled())
  <!-- OFFLINE STORES -->
  <section style="padding:50px 0 0;">
    <div class="container">
      <div style="text-align:center;margin-bottom:36px;">
        <h4 style="font-weight:700;margin-bottom:6px;">{{ __('messages.offline_store') }}</h4>
        <p style="font-size:13px;color:#888;margin:0;">{{ __('messages.offline_store_desc') }}</p>
      </div>
      <div class="row">
        <!-- Beautylatory -->
        <div class="col-md-6 col-sm-6 mb-4">
          <a href="https://www.google.com/maps/dir/?api=1&destination=Beautylatory+Kota+Baru+Parahyangan+Padalarang+Bandung+Barat" target="_blank" style="display:block;background:#fff;border:2px solid #eee;border-radius:12px;padding:28px 24px;text-decoration:none;color:#17140f;text-align:center;transition:all .2s;height:100%;"
             onmouseover="this.style.borderColor='#a57c36';this.style.boxShadow='0 6px 24px rgba(165,124,54,0.15)'"
             onmouseout="this.style.borderColor='#eee';this.style.boxShadow='none'">
            <div style="width:56px;height:56px;background:#a57c36;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="#fff"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            </div>
            <h4 style="font-weight:700;margin-bottom:6px;font-size:15px;">{{ __('messages.store_beautylatory') }}</h4>
            <p style="font-size:13px;color:#666;margin:0;">{{ __('messages.store_beautylatory_address') }}</p>
            <div style="display:inline-flex;align-items:center;gap:6px;margin-top:12px;padding:8px 18px;background:#a57c36;color:#fff;border-radius:8px;font-size:12px;font-weight:600;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 11l19-9-9 19-2-8-8-2z"/></svg>
              {{ __('messages.get_directions') }}
            </div>
          </a>
        </div>
        <!-- Apotek Parahyangan Suites -->
        <div class="col-md-6 col-sm-6 mb-4">
          <a href="https://www.google.com/maps/dir/?api=1&destination=Apotek+Parahyangan+Suites+Karang+Tinggal+Cipedes+Sukajadi+Bandung" target="_blank" style="display:block;background:#fff;border:2px solid #eee;border-radius:12px;padding:28px 24px;text-decoration:none;color:#17140f;text-align:center;transition:all .2s;height:100%;"
             onmouseover="this.style.borderColor='#a57c36';this.style.boxShadow='0 6px 24px rgba(165,124,54,0.15)'"
             onmouseout="this.style.borderColor='#eee';this.style.boxShadow='none'">
            <div style="width:56px;height:56px;background:#a57c36;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="#fff"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
            </div>
            <h4 style="font-weight:700;margin-bottom:6px;font-size:15px;">{{ __('messages.store_apotek_parahyangan') }}</h4>
            <p style="font-size:13px;color:#666;margin:0;">{{ __('messages.store_apotek_parahyangan_address') }}</p>
            <div style="display:inline-flex;align-items:center;gap:6px;margin-top:12px;padding:8px 18px;background:#a57c36;color:#fff;border-radius:8px;font-size:12px;font-weight:600;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 11l19-9-9 19-2-8-8-2z"/></svg>
              {{ __('messages.get_directions') }}
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  @endunless

  <!-- MAPS + FORM -->
  <section style="padding:50px 0 80px;">
    <div class="container">
      <div class="row">

        @if(config('fafra.contact_address'))
        <!-- Maps -->
        <div class="col-lg-6 mb-4">
          <div style="background:#fff;border:2px solid #eee;border-radius:12px;overflow:hidden;height:100%;">
            <iframe
              src="https://www.google.com/maps?q={{ urlencode(config('fafra.contact_address')) }}&output=embed"
              width="100%" height="350" style="border:0;display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            <div style="padding:24px;">
              <h5 style="font-weight:700;margin-bottom:12px;">{{ __('messages.raylife_hq') }}</h5>
              <p style="font-size:13px;color:#666;line-height:1.7;margin-bottom:12px;">
                <i class="icon-pointer" style="color:#a57c36;margin-right:6px;"></i> {{ config('fafra.contact_address') }}
              </p>
              
              <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode(config('fafra.contact_address')) }}" target="_blank"
                 style="display:inline-flex;align-items:center;gap:8px;margin-top:14px;padding:10px 22px;background:#a57c36;color:#fff;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L8 6h3v4H8l4 4 4-4h-3V6h3L12 2z"/><line x1="3" y1="12" x2="21" y2="12"/><path d="M5 12l2 2 4-4"/></svg>
                {{ __('messages.get_directions') }}
              </a>
            </div>
          </div>
        </div>

        @endif
        <!-- Form -->
        <div class="col-lg-6">
          <div style="background:#fff;border:2px solid #eee;border-radius:12px;padding:32px;">
            <h4 style="font-weight:700;margin-bottom:6px;">{{ __('messages.send_message') }}</h4>
            <p style="font-size:13px;color:#888;margin-bottom:24px;">{{ __('messages.usually_respond') }}</p>

            @if(session('success'))
            <div class="alert alert-success" style="border-radius:8px;padding:14px 18px;font-size:13px;">{{ session('success') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger" style="border-radius:8px;padding:14px 18px;font-size:13px;">
              @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
              @csrf
              <div class="row">
                <div class="col-sm-6">
                  <div style="margin-bottom:18px;">
                    <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:6px;">{{ __('messages.your_name') }} *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="{{ __('messages.your_name') }}"
                           style="border-radius:8px;padding:11px 14px;font-size:13px;border:1.5px solid #e5e7eb;">
                  </div>
                </div>
                <div class="col-sm-6">
                  <div style="margin-bottom:18px;">
                    <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:6px;">{{ __('messages.email') }} *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="{{ __('messages.your_email') }}"
                           style="border-radius:8px;padding:11px 14px;font-size:13px;border:1.5px solid #e5e7eb;">
                  </div>
                </div>
                <div class="col-12">
                  <div style="margin-bottom:18px;">
                    <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:6px;">{{ __('messages.subject') }} *</label>
                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required placeholder="{{ __('messages.topic') }}"
                           style="border-radius:8px;padding:11px 14px;font-size:13px;border:1.5px solid #e5e7eb;">
                  </div>
                </div>
                <div class="col-12">
                  <div style="margin-bottom:24px;">
                    <label style="font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:6px;">{{ __('messages.message') }} *</label>
                    <textarea name="message" class="form-control" rows="5" required placeholder="{{ __('messages.write_message') }}"
                              style="border-radius:8px;padding:11px 14px;font-size:13px;border:1.5px solid #e5e7eb;resize:vertical;">{{ old('message') }}</textarea>
                  </div>
                </div>
              </div>
              <button type="submit" class="btn btn-inverse" style="padding:14px 40px;border-radius:8px;font-weight:600;background:#17140f;color:#fff;border:none;width:100%;">
                {{ __('messages.send') }}
              </button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>

@endsection
