<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lupa Password — FAFGEN</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
@include('auth.partials.simple-style')
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
</head>
<body>
<div class="box">
  <a href="{{ url('/') }}" class="logo">@include('fafra.logo', ['size' => 22, 'dark' => false])</a>
  <h2>Lupa password?</h2>
  <p class="sub">Masukkan username, email, atau NIK Anda. Kami kirim tautan reset ke email akun tersebut.</p>

  @if($errors->any())
  <div class="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
  @endif
  @if(session('success'))
  <div class="alert success">{{ session('success') }}</div>
  @endif

  <form action="{{ route('password.email') }}" method="POST">
    @csrf
    <div class="field">
      <label for="login">Username / Email / NIK</label>
      <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="Masukkan username, email, atau NIK" required autofocus>
    </div>
    <button type="submit" class="btn-submit">Kirim tautan reset</button>
  </form>

  <p class="back"><a href="{{ route('login') }}">&larr; Kembali ke halaman masuk</a></p>
  <p class="hint">Karyawan tanpa email di akunnya: minta admin mereset password Anda.</p>
</div>
</body>
</html>
