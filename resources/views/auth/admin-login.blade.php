<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FAFGEN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            padding: 48px 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .login-card h2 {
            text-align: center;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 24px;
        }
        .login-card .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 32px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #a57c36;
            box-shadow: 0 0 0 3px rgba(165,124,54,0.1);
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #64748b;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #1e293b;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: #334155;
        }
        .alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .back-link {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }
        .back-link a {
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
        }
        .back-link a:hover {
            color: #1e293b;
        }
        .flow-info{background:#f8f1de;border:1px solid rgba(165,124,54,0.3);border-radius:8px;padding:12px 16px;margin-bottom:24px;font-size:13px;color:#765717;display:flex;gap:10px;align-items:flex-start}
        .flow-info svg{flex:none;margin-top:2px}
        .flow-info p{margin:0;line-height:1.55}
        .partner-note{margin-top:16px;text-align:center;padding:12px;background:#f8f1de;border:1px solid rgba(165,124,54,0.2);border-radius:8px;font-size:12.5px;color:#166534}
        .partner-note a{color:#8a6620;font-weight:600}
    </style>
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
@endif
</head>
<body>
    <div class="login-card">
        <h2>Admin Panel</h2>
        <p class="subtitle">Masuk ke dashboard admin FAFGEN</p>

        <div class="flow-info">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          <div>
            <p><strong>Halaman ini khusus karyawan & admin FAFGEN.</strong> Jika Anda pelanggan biasa, silakan <a href="{{ route('login') }}" style="color:#765717;font-weight:600;">login di sini</a>. Jika ingin jadi affiliate atau dropshipper, silakan daftar melalui menu partner.</p>
          </div>
        </div>

        @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@raylife.com" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <label class="remember">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            <button type="submit" class="btn-login">MASUK</button>
        </form>

        <div class="back-link">
            <a href="{{ route('home') }}">← Kembali ke website</a>
        </div>

        <div class="partner-note">
            Ingin jadi affiliate? <a href="{{ route('partner.affiliate.register') }}">Daftar di sini</a>
            &nbsp;·&nbsp;
            Ingin jadi dropshipper? <a href="{{ route('dropship.register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>
