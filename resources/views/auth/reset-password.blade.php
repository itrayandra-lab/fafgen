<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password — FAFGEN</title>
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
  <h2>Reset password</h2>

  @if($errors->any())
  <div class="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
  @endif

  <form action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    @if($isEmployee)
      <p class="sub">Password akun karyawan akan dikembalikan ke <b>password bawaan (NIK {{ $nik }})</b>. Setelah itu masuk dengan NIK sebagai username dan password, lalu Anda diminta menggantinya.</p>
      <button type="submit" class="btn-submit">Kembalikan ke password bawaan</button>
    @else
      <p class="sub">Buat password baru untuk akun <b>{{ $email }}</b>.</p>
      <div class="field">
        <label for="new_password">Password baru</label>
        <input type="password" id="new_password" name="new_password" placeholder="Minimal 8 karakter" required minlength="8" autofocus>
      </div>
      <div class="field">
        <label for="new_password_confirmation">Ulangi password baru</label>
        <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Ketik ulang password" required minlength="8">
      </div>
      <button type="submit" class="btn-submit">Simpan password baru</button>
    @endif
  </form>
</div>
</body>
</html>
