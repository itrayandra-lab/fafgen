@extends('layouts.store')
@section('title', __('messages.contact_us'))
@section('content')
<div class="pg">
@include('fafra.hero', ['photo' => 'p-hero1', 'crumb' => 'Kontak', 'title' => 'Hubungi', 'accent' => 'kami.', 'text' => 'Tanya soal produk, pesanan, atau kemitraan. Tim kami biasanya membalas dalam 1×24 jam kerja.'])
<div class="pg-wrap">
  <div class="ct">
    <aside>
      @foreach(array_filter([
          config('fafra.contact_email') ? ['Email', config('fafra.contact_email'), 'mailto:'.config('fafra.contact_email')] : null,
          config('fafra.contact_whatsapp') ? ['WhatsApp', config('fafra.contact_whatsapp'), 'https://wa.me/'.preg_replace('/\D+/', '', config('fafra.contact_whatsapp'))] : null,
          config('fafra.contact_address') ? ['Alamat', config('fafra.contact_address'), 'https://www.google.com/maps/search/?api=1&query='.urlencode(config('fafra.contact_address'))] : null,
          ['Cari mitra', 'Temukan mitra FAFGEN di kotamu', route('finder')],
          ['Pertanyaan umum', 'Jawaban cepat soal belanja dan kemitraan', route('info', 'faq')],
          ['Panduan', 'Cara belanja dan jadi mitra', route('guide.index')],
      ]) as [$label, $value, $url])
      <a href="{{ $url }}"><b>{{ $label }}</b><span>{{ $value }}</span></a>
      @endforeach
    </aside>
    <form class="pg-form" action="{{ route('contact.store') }}" method="POST">
      @csrf
      <h2>{{ __('messages.send_message') }}</h2>
      @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
      <div class="pg-two">
        <label>Nama lengkap<input type="text" name="name" value="{{ old('name') }}" required autocomplete="name"></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
      </div>
      <label>Subjek<input type="text" name="subject" value="{{ old('subject') }}" required></label>
      <label>Pesan<textarea name="message" rows="6" required>{{ old('message') }}</textarea></label>
      <button type="submit" class="btn-fa">{{ __('messages.send') }}</button>
    </form>
  </div>
</div>
</div>
@endsection
