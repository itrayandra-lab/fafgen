<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Profil') — FAFGEN</title>
<link rel="icon" type="image/svg" href="/admin-assets/images/favicon.svg"/>
<link rel="shortcut icon" href="/favicon.ico">
<link rel="apple-touch-icon" href="/img/fafgen/icon-180.png"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
:root {
  --primary: #a57c36;
  --primary-dark: #765717;
  --primary-light: #f8f1de;
  --accent: #a57c36;
  --accent-light: #f8f1de;
  --bg: #f8fafc;
  --surface: #ffffff;
  --text: #0f172a;
  --text-soft: #64748b;
  --border: #e2e8f0;
  --shadow: 0 1px 3px rgba(0,0,0,0.06);
  --shadow-lg: 0 4px 20px rgba(0,0,0,0.08);
  --radius: 16px;
  --radius-sm: 10px;
  --nav-h: 60px;
}
html, body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); height: 100%; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
a { text-decoration: none; color: inherit; }
h1,h2,h3,h4,h5 { font-family: 'Space Grotesk', sans-serif; letter-spacing: -0.02em; }

/* TOP NAVBAR */
.topnav {
  position: fixed;
  top: 0; left: 0; right: 0;
  height: var(--nav-h);
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 16px;
  z-index: 1000;
}
.topnav-brand {
  display: flex;
  align-items: center;
  gap: 10px;
}
.topnav-brand .logo-icon {
  width: 36px; height: 36px;
  background: linear-gradient(135deg, var(--primary), #d9b56b);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  color: #fff;
}
.topnav-brand .logo-text {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 800;
  font-size: 18px;
  letter-spacing: -0.03em;
  color: var(--text);
}
.topnav-brand .logo-text span { color: var(--primary); }
.topnav-back {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 12px;
  border-radius: var(--radius-sm);
  font-size: 14px;
  font-weight: 600;
  color: var(--text-soft);
  transition: all 0.2s;
}
.topnav-back:hover { background: var(--bg); color: var(--text); }
.topnav-back i { font-size: 20px; }

/* PAGE CONTENT */
.page-content {
  padding-top: calc(var(--nav-h) + 16px);
  padding-bottom: 40px;
  padding-left: 16px;
  padding-right: 16px;
  max-width: 600px;
  margin: 0 auto;
}

/* SECTION */
.section { margin-bottom: 16px; }
.section-title {
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text-soft);
  margin-bottom: 8px;
  padding-left: 4px;
}

/* CARD */
.card {
  background: var(--surface);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
}
.card-item {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 16px;
  border-bottom: 1px solid var(--border);
  transition: background 0.15s;
}
.card-item:last-child { border-bottom: none; }
.card-item:hover { background: var(--bg); }
.card-item .icon-wrap {
  width: 40px; height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}
.card-item .text { flex: 1; }
.card-item .title { font-weight: 600; font-size: 14px; }
.card-item .subtitle { font-size: 12px; color: var(--text-soft); margin-top: 2px; }
.card-item .arrow { color: var(--text-soft); font-size: 20px; }

/* FORM */
.form-group { margin-bottom: 16px; }
.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--text);
  margin-bottom: 6px;
}
.form-input {
  width: 100%;
  padding: 12px 14px;
  font-size: 14px;
  font-family: inherit;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  background: var(--surface);
  color: var(--text);
  transition: border-color 0.2s;
  outline: none;
}
.form-input:focus { border-color: var(--primary); }
.form-input::placeholder { color: #c5c4d4; }

/* BUTTON */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 20px;
  font-size: 14px;
  font-weight: 600;
  font-family: inherit;
  border-radius: var(--radius-sm);
  cursor: pointer;
  transition: all 0.2s;
  border: none;
}
.btn-primary {
  background: linear-gradient(135deg, var(--primary), #d9b56b);
  color: #fff;
  box-shadow: 0 4px 12px rgba(165,124,54,0.3);
}
.btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(165,124,54,0.4); }
.btn-primary:active { transform: translateY(0); }
.btn-block { width: 100%; }

/* DANGER BUTTON */
.btn-danger {
  background: var(--accent-light);
  color: var(--accent);
}

/* DIVIDER */
.divider { height: 1px; background: var(--border); margin: 16px 0; }

/* TOAST */
.toast {
  position: fixed;
  bottom: 24px;
  left: 50%;
  transform: translateX(-50%) translateY(100px);
  background: var(--text);
  color: #fff;
  padding: 12px 20px;
  border-radius: var(--radius-sm);
  font-size: 14px;
  font-weight: 500;
  opacity: 0;
  transition: all 0.3s;
  z-index: 9999;
  white-space: nowrap;
}
.toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

/* SUCCESS/ERROR/WARNING ALERT */
.alert {
  padding: 12px 16px;
  border-radius: var(--radius-sm);
  font-size: 13px;
  margin-bottom: 16px;
}
.alert-success { background: var(--primary-light); color: var(--primary-dark); border: 1px solid rgba(165,124,54,0.2); }
.alert-error { background: var(--accent-light); color: var(--accent); border: 1px solid rgba(244,63,94,0.2); }
.alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-weight: 600; }

/* WARNING TOAST */
.toast.toast-warning {
  background: linear-gradient(135deg, #f59e0b, #d97706);
}
</style>
@stack('styles')
@if(\App\Services\Fafra\Plan::enabled())
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
<link href="{{ asset('css/fafra-theme.css') }}?v={{ filemtime(public_path('css/fafra-theme.css')) }}" rel="stylesheet">
<link href="{{ asset('css/fafra-member.css') }}?v={{ filemtime(public_path('css/fafra-member.css')) }}" rel="stylesheet">
@endif
</head>
<body @class(['has-side' => \App\Services\Fafra\Plan::enabled() && auth()->check()])>
@if(\App\Services\Fafra\Plan::enabled() && auth()->check())
@include('partials.member-side')
@endif

<!-- TOP NAVBAR -->
<nav class="topnav">
  <a href="{{ url()->previous() }}" class="topnav-back">
    <i class="ri-arrow-left-s-line"></i>
    <span>Kembali</span>
  </a>
  <div class="topnav-brand">
    @include('fafra.logo', ['size' => 19, 'dark' => false])
  </div>
  <div style="width:70px;"></div>
</nav>

<!-- PAGE CONTENT -->
<div class="page-content">
  @yield('content')
</div>

<!-- TOAST -->
<div class="toast" id="globalToast"></div>

@stack('scripts')
<script>
// Toast helper
function showToast(msg, duration = 3000) {
  var t = document.getElementById('globalToast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(function() { t.classList.remove('show'); }, duration);
}

// Show success/error/warning from session
@if(session('success'))
showToast('{{ session('success') }}');
@endif
@if(session('error'))
showToast('{{ session('error') }}', 4000);
@endif
@if(session('warning'))
showToast('{{ session('warning') }}', 6000);
var toast = document.getElementById('globalToast');
if (toast) toast.classList.add('toast-warning');
@endif
</script>

</body>
</html>
