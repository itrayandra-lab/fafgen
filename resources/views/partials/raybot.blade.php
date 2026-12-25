{{-- Raybot — AI Chatbot Widget --}}
<style>
/* Raybot — satu palet: navy #17140f (utama) + kuning #cfa95e (aksen) + netral */
.rb-fab,.rb-win{font-family:'Poppins','Inter',system-ui,sans-serif}

/* ── FAB ── */
.rb-fab{
  position:fixed;bottom:24px;right:24px;z-index:9999;
  width:56px;height:56px;border-radius:50%;border:none;cursor:pointer;padding:0;
  background:#17140f;
  box-shadow:0 6px 20px rgba(23,20,15,.35);
  display:flex;align-items:center;justify-content:center;
  transition:transform .25s,box-shadow .25s;
}
.rb-fab:hover{transform:translateY(-2px);box-shadow:0 10px 26px rgba(23,20,15,.4)}
.rb-fab:active{transform:scale(.96)}
.rb-fab.open svg.ico-chat{display:none}
.rb-fab.open svg.ico-close{display:block!important}
.rb-badge{
  position:absolute;top:-2px;right:-2px;
  background:#cfa95e;color:#17140f;font-size:10px;font-weight:700;
  width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  border:2px solid #fff;animation:rbPulse 3s infinite;
}
@keyframes rbPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}

/* ── WINDOW ── */
.rb-win{
  position:fixed;bottom:92px;right:24px;
  width:380px;max-width:calc(100vw - 32px);
  height:580px;max-height:calc(100vh - 116px);
  background:#fff;border-radius:22px;
  box-shadow:0 20px 60px rgba(20,28,40,.22),0 2px 8px rgba(20,28,40,.08);
  z-index:9998;display:flex;flex-direction:column;overflow:hidden;
  transform:scale(.94) translateY(16px);opacity:0;pointer-events:none;
  transition:transform .28s cubic-bezier(.34,1.4,.64,1),opacity .22s;
  transform-origin:bottom right;
}
.rb-win.open{transform:none;opacity:1;pointer-events:auto}

/* header */
.rb-head{
  padding:16px 16px 15px;
  background:linear-gradient(160deg,#17140f,#1f2a38);
  display:flex;align-items:center;gap:12px;flex-shrink:0;
}
.rb-avatar{
  width:40px;height:40px;border-radius:50%;flex:none;
  background:#cfa95e;color:#17140f;
  display:flex;align-items:center;justify-content:center;
}
.rb-head-info{flex:1;min-width:0}
.rb-head-info strong{display:block;font-size:14.5px;font-weight:700;color:#fff;letter-spacing:.1px}
.rb-head-info span{font-size:11.5px;color:rgba(255,255,255,.72);display:block;position:relative;padding-left:12px;margin-top:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rb-head-info span::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:6px;height:6px;border-radius:50%;background:#cfa95e}
.rb-close,.rb-new-chat{background:rgba(255,255,255,.1);border:none;cursor:pointer;padding:7px;border-radius:10px;color:rgba(255,255,255,.85);transition:background .2s;display:flex}
.rb-close:hover,.rb-new-chat:hover{background:rgba(255,255,255,.2);color:#fff}

/* messages */
.rb-msgs{
  flex:1;overflow-y:auto;padding:16px;
  display:flex;flex-direction:column;gap:12px;
  background:#f6f7f9;
  scrollbar-width:thin;scrollbar-color:#cfd4db transparent;
}
.rb-msgs::-webkit-scrollbar{width:4px}
.rb-msgs::-webkit-scrollbar-thumb{background:#cfd4db;border-radius:4px}

.rb-msg{font-size:13.5px;line-height:1.65;word-wrap:break-word;animation:rbFadeIn .25s ease}
@keyframes rbFadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
.rb-msg.bot{
  align-self:flex-start;
  background:#fff;color:#17140f;
  padding:12px 15px;border-radius:16px 16px 16px 4px;
  border:1px solid #e8eaee;
  max-width:88%;
}
.rb-msg.bot p{margin:0}
.rb-msg.bot .rb-p + .rb-p{margin-top:8px}
.rb-ul{margin:4px 0 0;padding-left:18px}
.rb-ul li{margin:3px 0;padding-left:2px}

/* tombol halaman yang disarankan bot */
.rb-links{align-self:flex-start;display:flex;flex-wrap:wrap;gap:8px;max-width:94%;animation:rbFadeIn .3s ease}
.rb-link{display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:999px;background:#17140f;color:#fff;font-size:12.5px;font-weight:600;text-decoration:none;transition:background .18s,color .18s}
.rb-link::after{content:'\2192';font-weight:700}
.rb-link:hover{background:#cfa95e;color:#17140f}
.rb-msg.bot strong{color:#17140f}
.rb-msg.user{
  align-self:flex-end;
  background:#17140f;color:#fff;
  padding:11px 15px;border-radius:16px 16px 4px 16px;
  max-width:82%;
}
.rb-msg.typing{
  align-self:flex-start;
  background:#fff;border:1px solid #e8eaee;
  padding:13px 16px;border-radius:16px 16px 16px 4px;
}
.rb-msg.typing span{display:inline-block;width:6px;height:6px;border-radius:50%;background:#aab2bd;margin:0 2px;animation:rbDot 1.3s infinite}
.rb-msg.typing span:nth-child(2){animation-delay:.18s}
.rb-msg.typing span:nth-child(3){animation-delay:.36s}
@keyframes rbDot{0%,60%,100%{opacity:.35;transform:translateY(0)}30%{opacity:1;transform:translateY(-3px)}}

/* welcome card */
.rb-welcome-title{font-size:15px;font-weight:700;color:#17140f;margin-bottom:4px}
.rb-welcome-body{color:#6b7480;font-size:13px;margin-bottom:10px}
.rb-welcome-list{display:flex;flex-direction:column;gap:7px;margin-bottom:10px}
.rb-welcome-list div{font-size:13px;color:#4a5563;line-height:1.5;padding-left:12px;position:relative}
.rb-welcome-list div::before{content:'';position:absolute;left:0;top:8px;width:5px;height:5px;border-radius:50%;background:#cfa95e;box-shadow:0 0 0 1px #17140f}
.rb-welcome-list strong{color:#17140f}
.rb-welcome-cta{color:#8a929d;font-size:12px}

/* ── PRODUCT CARDS ── */
.rb-products{
  align-self:flex-start;
  display:flex;flex-direction:column;gap:8px;
  width:100%;max-width:92%;
  animation:rbFadeIn .3s ease;
}
.rb-products-label{font-size:10.5px;color:#8a929d;font-weight:600;letter-spacing:.8px;text-transform:uppercase;padding-left:2px}
.rb-product-card{
  display:flex;align-items:center;gap:12px;
  background:#fff;border:1px solid #e8eaee;
  border-radius:14px;padding:9px 12px 9px 9px;
  text-decoration:none;transition:border-color .18s,box-shadow .18s,transform .18s;
}
.rb-product-card:hover{border-color:#17140f;box-shadow:0 6px 16px rgba(23,20,15,.12);transform:translateY(-1px)}
.rb-product-img{width:52px;height:52px;border-radius:10px;flex:none;object-fit:cover;background:#f1f3f5}
.rb-product-info{flex:1;min-width:0}
.rb-product-name{font-size:12.5px;font-weight:600;color:#17140f;line-height:1.35;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.rb-product-price{font-size:12.5px;color:#17140f;font-weight:700;margin-top:3px}
.rb-product-arrow{
  flex:none;width:26px;height:26px;border-radius:50%;
  background:#cfa95e;color:#17140f;font-size:15px;font-weight:700;
  display:flex;align-items:center;justify-content:center;line-height:1;
}

/* ── QUICK REPLIES (satu baris, bisa digeser) ── */
.rb-chips{
  display:flex;gap:7px;padding:10px 16px;background:#fff;border-top:1px solid #eef0f3;flex-shrink:0;
  overflow-x:auto;scrollbar-width:none;
}
.rb-chips::-webkit-scrollbar{display:none}
.rb-chip{
  flex:none;padding:6px 13px;border-radius:999px;font-size:12px;font-weight:500;font-family:inherit;
  background:#fff;border:1px solid #d9dde3;color:#17140f;cursor:pointer;white-space:nowrap;
  transition:background .18s,border-color .18s;
}
.rb-chip:hover{background:#cfa95e;border-color:#cfa95e}

/* ── INPUT ── */
.rb-input-wrap{
  display:flex;align-items:center;gap:8px;
  padding:10px 14px 14px;background:#fff;flex-shrink:0;
}
.rb-input-wrap input{
  flex:1;min-width:0;border:1px solid #d9dde3;border-radius:999px;
  padding:11px 16px;font-size:13.5px;font-family:inherit;
  color:#17140f;background:#f6f7f9;outline:none;
  transition:border-color .2s,background .2s;
}
.rb-input-wrap input:focus{border-color:#17140f;background:#fff}
.rb-input-wrap input::placeholder{color:#9aa2ad}
.rb-send{
  width:40px;height:40px;border-radius:50%;border:none;cursor:pointer;flex:none;
  background:#cfa95e;color:#17140f;
  display:flex;align-items:center;justify-content:center;
  transition:transform .2s,box-shadow .2s;
}
.rb-send:hover{transform:scale(1.07);box-shadow:0 4px 12px rgba(207,169,94,.55)}
.rb-send:active{transform:scale(.95)}
.rb-send:disabled{opacity:.5;cursor:not-allowed;transform:none;box-shadow:none}

@media(max-width:480px){
  .rb-win{bottom:84px;right:10px;left:10px;width:auto;max-width:none;height:calc(100vh - 110px);border-radius:20px}
  .rb-fab{bottom:18px;right:14px}
}
</style>

@php $fara = \App\Services\Fafra\Plan::enabled(); @endphp
<!-- FAB Toggle -->
<button class="rb-fab" id="rbFab" aria-label="Buka asisten" title="{{ $fara ? 'Tanya Fara' : 'Chat dengan Raybot AI' }}">
  @if($fara)<span class="rb-fab-label">Tanya <b>FARA</b></span>@endif
  @if($fara)<img class="ico-chat rb-fab-face" src="{{ asset('img/fafra/fara.webp') }}" alt="">@endif
  <svg class="ico-chat" @if($fara) style="display:none" @endif width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2">
    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
  </svg>
  <svg class="ico-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" style="display:none">
    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
  </svg>
  <span class="rb-badge" id="rbBadge">1</span>
</button>

<!-- Chat Window -->
<div class="rb-win" id="rbWin" role="dialog" aria-label="Raybot AI Chat">
  <div class="rb-head">
    @if($fara)
    <img class="rb-avatar" src="{{ asset('img/fafra/fara.webp') }}" alt="">
    @else
    <div class="rb-avatar">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="4" y="8" width="16" height="12" rx="3"/><path d="M12 8V5"/><circle cx="12" cy="4" r="1"/><circle cx="9" cy="14" r="1" fill="currentColor"/><circle cx="15" cy="14" r="1" fill="currentColor"/>
      </svg>
    </div>
    @endif
    <div class="rb-head-info">
      <strong>{{ $fara ? 'Fara' : __('messages.raybot_title') }}</strong>
      <span>{{ $fara ? 'Pemandu FAFGEN' : __('messages.raybot_subtitle') }}</span>
    </div>
    <button class="rb-new-chat" id="rbNewChat" title="{{ __('messages.raybot_history_btn') }}" onclick="rbLoadHistory()">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
        <path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/>
      </svg>
    </button>
    @if($fara)
    <button class="rb-close" type="button" title="Mulai ulang" onclick="rbNewChat()">&#8635;</button>
    @endif
    <button class="rb-close" title="{{ __('messages.raybot_close_btn') }}" onclick="rbToggle(false)">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>
  </div>

  <!-- Messages -->
  <div class="rb-msgs" id="rbMsgs"></div>

  <!-- Quick reply chips -->
  <div class="rb-chips" id="rbChips">
    <button class="rb-chip" data-msg="{{ __('messages.raybot_msg_acne') }}">{{ __('messages.raybot_chip_acne') }}</button>
    <button class="rb-chip" data-msg="{{ __('messages.raybot_msg_dry') }}">{{ __('messages.raybot_chip_dry') }}</button>
    <button class="rb-chip" data-msg="{{ __('messages.raybot_msg_wellness') }}">{{ __('messages.raybot_chip_wellness') }}</button>
    <button class="rb-chip" data-msg="{{ __('messages.raybot_msg_affiliate') }}">{{ __('messages.raybot_chip_affiliate') }}</button>
    <button class="rb-chip" data-msg="{{ __('messages.raybot_msg_promo') }}">{{ __('messages.raybot_chip_promo') }}</button>
    <button class="rb-chip" data-msg="Bagaimana cara pakai FAFGEN? Aku masih bingung.">Cara pakai</button>
  </div>

  <!-- Input -->
  <div class="rb-input-wrap">
    <input type="text" id="rbInput" placeholder="{{ __('messages.raybot_input_ph') }}" autocomplete="off" maxlength="200">
    <button class="rb-send" id="rbSend" aria-label="Kirim">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
      </svg>
    </button>
  </div>
  @if($fara)
  <p class="rb-legal">Fara adalah asisten otomatis. Jangan kirim data pribadi. <a href="{{ route('contact.index') }}">Hubungi tim</a></p>
  @endif
</div>

<script>
(function(){
  var fab     = document.getElementById('rbFab');
  var win     = document.getElementById('rbWin');
  var input   = document.getElementById('rbInput');
  var sendBtn = document.getElementById('rbSend');
  var msgs    = document.getElementById('rbMsgs');
  var badge   = document.getElementById('rbBadge');
  var chips   = document.getElementById('rbChips');

  var isOpen   = false;
  var convId   = null;
  var isTyping = false;
  var hasStarted = false;

  var CSRF = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';

  function formatPrice(price) {
    return 'Rp' + parseInt(price).toLocaleString('id-ID');
  }

  function getProductImg(product) {
    // Use actual product image if available
    if (product.image && product.image !== '') {
      return product.image;
    }
    // Fallback placeholder
    return 'https://placehold.co/80x80/f1f3f5/2d3a4b?text=P';
  }

  // ── Welcome message from blade ──────────────────────────────────
  var welcomeHtml =
    '<div class="rb-welcome-title">{{ __('messages.raybot_welcome_title') }}</div>' +
    '<div class="rb-welcome-body">{{ __('messages.raybot_welcome_body') }}</div>' +
    '<div class="rb-welcome-list">' +
      '<div>{!! __('messages.raybot_intro_skincare') !!}</div>' +
      '<div>{!! __('messages.raybot_intro_wellness') !!}</div>' +
      '<div>{!! __('messages.raybot_intro_affiliate') !!}</div>' +
    '</div>' +
    '<div class="rb-welcome-cta">{{ __('messages.raybot_intro_cta') }}</div>';
  @if($fara)
  welcomeHtml = 'Halo, aku <strong>Fara</strong>, pemandu FAFGEN. Ceritakan kulitmu atau apa yang sedang kamu cari, nanti aku bantu.';
  @endif
  @php $quickReplies = $fara ? ['Kulitku mudah berjerawat', 'Kulitku kering dan kusam', 'Urutan pemakaian yang benar', 'Ada promo apa?', 'Bagaimana jadi mitra?', 'Cek ongkir dan pesanan'] : []; @endphp
  var quick = {!! json_encode($quickReplies) !!};
  function welcome() {
    addBotMsg(welcomeHtml, [], true);
    if (!quick.length) return;
    var box = document.createElement('div');
    box.className = 'rb-quick';
    quick.forEach(function (q) {
      var b = document.createElement('button');
      b.type = 'button';
      b.textContent = q;
      b.addEventListener('click', function () { sendToAI(q); });
      box.appendChild(b);
    });
    msgs.appendChild(box);
    msgs.scrollTop = 0;
  }

  // ── Toggle window ────────────────────────────────────────────────
  window.rbToggle = function(force) {
    isOpen = force !== undefined ? force : !isOpen;
    win.classList.toggle('open', isOpen);
    fab.classList.toggle('open', isOpen);
    if (isOpen) {
      badge.style.display = 'none';
      setTimeout(function(){ input.focus(); }, 300);
    }
  };
  fab.addEventListener('click', function(){ window.rbToggle(); });
  function compact() { fab.classList.toggle('compact', window.scrollY > 240); }
  window.addEventListener('scroll', compact, { passive: true });
  compact();

  // ── Add user message ────────────────────────────────────────────
  function addUserMsg(text) {
    var d = document.createElement('div');
    d.className = 'rb-msg user';
    d.textContent = text;
    msgs.appendChild(d);
    scrollDown();
  }

  // ── Add bot message ─────────────────────────────────────────────
  // Teks AI -> HTML aman: di-escape dulu, lalu paragraf dan daftar "- " dirapikan
  function formatAnswer(text) {
    return escHtml(text).split(/\n{2,}/).map(function(block) {
      var out = '', list = '';
      block.split('\n').forEach(function(line) {
        if (/^\s*-\s+/.test(line)) {
          list += '<li>' + line.replace(/^\s*-\s+/, '') + '</li>';
        } else {
          if (list) { out += '<ul class="rb-ul">' + list + '</ul>'; list = ''; }
          out += (out && !/<\/ul>$/.test(out) ? '<br>' : '') + line;
        }
      });
      if (list) out += '<ul class="rb-ul">' + list + '</ul>';
      return '<div class="rb-p">' + out + '</div>';
    }).join('');
  }

  function addBotMsg(answer, products, trustedHtml, links) {
    var t = document.getElementById('rbTyping');
    if (t) t.remove();

    var d = document.createElement('div');
    d.className = 'rb-msg bot';
    // Pesan buatan sendiri (sambutan) boleh berisi HTML; balasan AI selalu di-escape
    d.innerHTML = trustedHtml ? answer : formatAnswer(answer);
    msgs.appendChild(d);

    if (products && products.length > 0) {
      var wrap = document.createElement('div');
      wrap.className = 'rb-products';

      var label = document.createElement('div');
      label.className = 'rb-products-label';
      label.textContent = 'Pilihan untukmu';
      wrap.appendChild(label);

      products.forEach(function(p) {
        var a = document.createElement('a');
        a.className = 'rb-product-card';
        a.href = '/store/produk/' + p.slug;
        a.innerHTML =
          '<img class="rb-product-img" src="' + getProductImg(p) + '" alt="' + escHtml(p.name) + '" loading="lazy" onerror="this.src=\'https://placehold.co/80x80/f1f3f5/2d3a4b?text=P\'">' +
          '<div class="rb-product-info">' +
            '<div class="rb-product-name">' + escHtml(p.name) + '</div>' +
            '<div class="rb-product-price">' + formatPrice(p.price) + '</div>' +
          '</div>' +
          '<span class="rb-product-arrow">\u203A</span>';
        wrap.appendChild(a);
      });
      msgs.appendChild(wrap);
    }

    if (links && links.length > 0) {
      var lw = document.createElement('div');
      lw.className = 'rb-links';
      links.forEach(function(l) {
        // hanya tautan internal yang diizinkan
        if (!l.url || l.url.indexOf(window.location.origin) !== 0 && l.url.charAt(0) !== '/') return;
        var a = document.createElement('a');
        a.className = 'rb-link';
        a.href = l.url;
        a.textContent = l.label;
        lw.appendChild(a);
      });
      if (lw.children.length) msgs.appendChild(lw);
    }

    scrollDown();
    isTyping = false;
    sendBtn.disabled = false;
  }

  // ── Typing indicator ────────────────────────────────────────────
  function showTyping() {
    var d = document.createElement('div');
    d.className = 'rb-msg typing';
    d.id = 'rbTyping';
    d.innerHTML = '<span></span><span></span><span></span>';
    msgs.appendChild(d);
    scrollDown();
    isTyping = true;
    sendBtn.disabled = true;
  }

  function scrollDown() {
    msgs.scrollTop = msgs.scrollHeight;
  }

  function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  // ── Send message ─────────────────────────────────────────────────
  function sendToAI(text) {
    if (!text || isTyping) return;

    addUserMsg(text);
    showTyping();

    var body = { message: text };
    if (convId) body.conversation_id = convId;

    fetch('/chat/send', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF
      },
      body: JSON.stringify(body)
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
      if (data.error) {
        var t = document.getElementById('rbTyping');
        if (t) t.remove();
        addBotMsg('Hmm, ada masalah nih. Tapi jaga kesehatan ya - minum air putih, tidur cukup, dan pakai sunscreen! Mau coba tanya lagi?', []);
        return;
      }
      convId = data.conversation_id;
      var am = data.assistant_message;
      addBotMsg(am.content, am.products || [], false, am.links || []);
    })
    .catch(function(){
      var t = document.getElementById('rbTyping');
      if (t) t.remove();
      addBotMsg(@json(__('messages.raybot_err_network')), []);
      isTyping = false;
      sendBtn.disabled = false;
    });
  }

  // ── Load history ─────────────────────────────────────────────────
  window.rbLoadHistory = function() {
    msgs.innerHTML = '';
    var loading = document.createElement('div');
    loading.className = 'rb-msg bot';
    loading.innerHTML = '<span style="color:#9ca3af">{{ __('messages.raybot_loading_history') }}</span>';
    msgs.appendChild(loading);

    fetch('/chat/history', {
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
      msgs.innerHTML = '';
      if (data.messages && data.messages.length > 0) {
        convId = data.conversation_id;
        hasStarted = true;
        data.messages.forEach(function(m){
          if (m.role === 'user') {
            addUserMsg(m.content);
          } else {
            addBotMsg(m.content, m.products || [], false, m.links || []);
          }
        });
      } else {
        addBotMsg('<span style="color:#9ca3af;font-size:12px">{{ __('messages.raybot_no_history') }}</span>', [], true);
        setTimeout(function(){
          msgs.innerHTML = '';
          addBotMsg(welcomeHtml, [], true);
        }, 1800);
      }
    })
    .catch(function(){
      msgs.innerHTML = '';
      addBotMsg(welcomeHtml, [], true);
    });
  };

  // ── New Chat (reset) — tidak dipakai di tombol tapi tetap tersedia ──
  window.rbNewChat = function() {
    convId = null;
    hasStarted = false;
    msgs.innerHTML = '';
    welcome();

    fetch('/chat/reset', {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    }).catch(function(){});
  };

  // ── Init — show welcome, NO history load ─────────────────────────
  // Pesan tidak persist saat refresh — tiap buka chat mulai fresh
  welcome();

  // ── Event listeners ──────────────────────────────────────────────
  sendBtn.addEventListener('click', function(){
    var v = input.value.trim();
    if (v) { sendToAI(v); input.value = ''; }
  });

  input.addEventListener('keydown', function(e){
    if (e.key === 'Enter') {
      e.preventDefault();
      var v = input.value.trim();
      if (v) { sendToAI(v); input.value = ''; }
    }
  });

  chips.querySelectorAll('.rb-chip').forEach(function(c){
    c.addEventListener('click', function(){ sendToAI(c.dataset.msg); });
  });

})();
</script>
