<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="{{ $page->display_name }} — {{ $page->tagline }}">
<title>{{ $page->display_name }} — FAFGEN</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@if($page->font === 'poppins')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@elseif($page->font === 'playfair')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
@elseif($page->font === 'inter')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endif
<style>
:root {
  --accent: {{ $page->accent_color }};
  --bg: {{ $page->bg_color }};
  --text: {{ $page->template === 'light' ? '#17140f' : '#ffffff' }};
  --text-muted: {{ $page->template === 'light' ? '#666' : '#b8a090' }};
  --card-bg: {{ $page->template === 'light' ? 'rgba(0,0,0,0.04)' : 'rgba(255,255,255,0.06)' }};
  --card-border: {{ $page->template === 'light' ? 'rgba(0,0,0,0.08)' : 'rgba(255,220,180,0.18)' }};
  --card-hover: {{ $page->template === 'light' ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.11)' }};
}
*{margin:0;padding:0;box-sizing:border-box}
body{
  font-family: {{ match($page->font) { 'poppins' => "'Poppins'", 'playfair' => "'Playfair Display'", 'inter' => "'Inter'", default => '-apple-system' } }}, sans-serif;
  min-height:100vh;
  background:var(--bg);
  color:var(--text);
  display:flex;align-items:flex-start;justify-content:center;
  -webkit-font-smoothing:antialiased;
}
.frame{width:100%;max-width:480px;padding:40px 22px 60px;min-height:100vh}
@media(min-width:520px){
  body{padding:32px 16px 48px}
  .frame{border-radius:28px;min-height:unset;box-shadow:0 8px 48px rgba(0,0,0,0.3);
    @if($page->template === 'light') background:#fff; @endif
  }
}
.header{display:flex;flex-direction:column;align-items:center;text-align:center;animation:fadeUp .7s ease}
.avatar{width:100px;height:100px;border-radius:50%;object-fit:cover;margin-bottom:16px;border:3px solid var(--accent);box-shadow:0 4px 20px rgba(0,0,0,0.3)}
.name{font-size:24px;font-weight:700;margin-bottom:4px}
.tagline{font-size:12px;color:var(--text-muted);letter-spacing:2px;text-transform:uppercase;margin-bottom:20px}
.social-row{display:flex;gap:10px;margin-bottom:30px}
.social-icon{width:40px;height:40px;border-radius:50%;background:var(--card-bg);border:1px solid var(--card-border);display:flex;align-items:center;justify-content:center;color:var(--text);font-size:16px;text-decoration:none;transition:all .3s}
.social-icon:hover{background:var(--accent);border-color:var(--accent);transform:translateY(-2px);color:#fff}
.section-title{text-align:center;font-size:10px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--text-muted);margin:24px 0 12px}
.links{display:flex;flex-direction:column;gap:10px}
.link-card{display:flex;align-items:center;gap:12px;padding:13px 16px;background:var(--card-bg);border:1px solid var(--card-border);border-radius:14px;text-decoration:none;color:var(--text);transition:all .3s;backdrop-filter:blur(12px)}
.link-card:hover{background:var(--card-hover);border-color:var(--accent);transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,0.15)}
.link-card.featured{border:1.5px solid var(--accent);background:rgba(200,149,108,0.1);box-shadow:0 0 18px rgba(200,149,108,0.15)}
.link-icon{width:38px;height:38px;min-width:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;color:#fff}
.link-content{flex:1;min-width:0}
.link-title{font-size:14px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.link-sub{font-size:11px;color:var(--text-muted);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.link-arrow{color:var(--text-muted);font-size:12px;transition:transform .3s}
.link-card:hover .link-arrow{color:var(--accent);transform:translateX(3px)}
.footer{margin-top:36px;text-align:center}
.footer-brand{font-size:10px;font-weight:700;letter-spacing:3px;color:var(--text-muted)}
.footer-text{font-size:9px;color:var(--text-muted);margin-top:4px}
@keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
.link-card:nth-child(1){animation:fadeUp .6s ease .2s backwards}
.link-card:nth-child(2){animation:fadeUp .6s ease .3s backwards}
.link-card:nth-child(3){animation:fadeUp .6s ease .4s backwards}
.link-card:nth-child(4){animation:fadeUp .6s ease .5s backwards}
.link-card:nth-child(5){animation:fadeUp .6s ease .6s backwards}
</style>
</head>
<body>
<div class="frame">
  <header class="header">
    <img src="{{ $page->avatar_url }}" alt="{{ $page->display_name }}" class="avatar">
    <div class="name">{{ $page->display_name }}</div>
    <div class="tagline">{{ $page->tagline }}</div>

    @if($page->social_links)
    <div class="social-row">
      @if($page->social_links['instagram'] ?? null)
      <a href="{{ $page->social_links['instagram'] }}" class="social-icon" target="_blank"><i class="fa-brands fa-instagram"></i></a>
      @endif
      @if($page->social_links['tiktok'] ?? null)
      <a href="{{ $page->social_links['tiktok'] }}" class="social-icon" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
      @endif
      @if($page->social_links['youtube'] ?? null)
      <a href="{{ $page->social_links['youtube'] }}" class="social-icon" target="_blank"><i class="fa-brands fa-youtube"></i></a>
      @endif
      @if($page->social_links['whatsapp'] ?? null)
      <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $page->social_links['whatsapp']) }}" class="social-icon" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
      @endif
    </div>
    @endif
  </header>

  @php
    $featured = $page->activeLinks->where('is_featured', true);
    $regular = $page->activeLinks->where('is_featured', false);
  @endphp

  @if($featured->isNotEmpty())
  <div class="section-title">{{ __('messages.featured_recommendation') }}</div>
  <div class="links">
    @foreach($featured as $link)
    <a href="{{ $link->tracked_url }}" class="link-card featured" target="_blank" rel="noopener">
      <div class="link-icon" style="background:{{ $link->icon_color }};">
        <i class="fa-solid {{ $link->icon }}"></i>
      </div>
      <div class="link-content">
        <div class="link-title">{{ $link->title }}</div>
        @if($link->subtitle)<div class="link-sub">{{ $link->subtitle }}</div>@endif
      </div>
      <i class="fa-solid fa-arrow-right link-arrow"></i>
    </a>
    @endforeach
  </div>
  @endif

  @if($regular->isNotEmpty())
  <div class="section-title">Links</div>
  <div class="links">
    @foreach($regular as $link)
    <a href="{{ $link->tracked_url }}" class="link-card" target="_blank" rel="noopener">
      <div class="link-icon" style="background:{{ $link->icon_color }};">
        <i class="fa-solid {{ $link->icon }}"></i>
      </div>
      <div class="link-content">
        <div class="link-title">{{ $link->title }}</div>
        @if($link->subtitle)<div class="link-sub">{{ $link->subtitle }}</div>@endif
      </div>
      <i class="fa-solid fa-arrow-right link-arrow"></i>
    </a>
    @endforeach
  </div>
  @endif

  <footer class="footer">
    <div class="footer-brand">RAYLIFE</div>
    <div class="footer-text">&copy; {{ date('Y') }} &middot; Powered by FAFGEN</div>
  </footer>
</div>
</body>
</html>
