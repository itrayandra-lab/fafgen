<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#ffffff">
<meta name="description" content="FAFGEN — platform AI untuk cosmetic & wellness. Skin Analyzer, Wellness AI, Product Concept, dan lebih banyak lagi. Pahami dirimu, rawat dengan cerdas.">
<title>FAFGEN — AI Platform untuk Cosmetic & Wellness</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --bg:#ffffff;
  --surface:#f6f7fb;
  --surface2:#eef0f7;
  --ink:#14141f;
  --ink-soft:#36364a;
  --muted:#5f5e72;            /* darkened from #76738a → passes WCAG AA on white */
  --line:#e7e8f1;
  --green:#a57c36;
  --green-d:#8a6620;
  --pink:#c9a45c;
  --pink-d:#f0407f;
  --blue:#3b9eff;
  --violet:#a57c36;
  /* tri-tone signature: wellness green → tech violet → cosmetic pink */
  --grad:linear-gradient(110deg,#a57c36 0%,#3b9eff 38%,#a57c36 68%,#c9a45c 100%);
  --grad-cool:linear-gradient(120deg,#a57c36,#3b9eff);
  --grad-warm:linear-gradient(120deg,#a57c36,#c9a45c);
  --r:22px;--r-sm:14px;--r-lg:30px;
}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--ink);overflow-x:hidden;-webkit-font-smoothing:antialiased;line-height:1.55}
a{text-decoration:none;color:inherit;-webkit-tap-highlight-color:transparent}
img{max-width:100%;display:block}
.wrap{max-width:1200px;margin:0 auto;padding:0 22px}
h1,h2,h3,h4{font-family:'Space Grotesk',sans-serif;letter-spacing:-0.025em;color:var(--ink)}
.grad-txt{background:var(--grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.skip{position:absolute;left:-999px;top:0;background:var(--ink);color:#fff;padding:10px 18px;border-radius:0 0 10px 0;z-index:200;font-size:14px}
.skip:focus{left:0}

/* NAV */
.nav{position:sticky;top:0;z-index:100;background:rgba(255,255,255,0.82);backdrop-filter:blur(18px);border-bottom:1px solid var(--line)}
.nav-inner{display:flex;align-items:center;justify-content:space-between;height:66px}
.logo{font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:21px;letter-spacing:-0.04em;display:flex;align-items:center;gap:9px}
.logo .dot{width:10px;height:10px;border-radius:50%;background:var(--grad);box-shadow:0 0 14px rgba(165,124,54,0.5)}
.nav-links{display:flex;gap:30px;align-items:center}
.nav-links a{font-size:14px;color:var(--muted);font-weight:500;transition:color .2s}
.nav-links a:hover{color:var(--ink)}
.nav-cta{background:var(--ink);color:#fff;padding:10px 20px;border-radius:var(--r-lg);font-size:13px;font-weight:600;transition:transform .2s,box-shadow .2s,opacity .2s}
.nav-cta:hover{transform:translateY(-1px);box-shadow:0 8px 22px rgba(20,20,31,0.18)}
.nav-cta:active{opacity:.85}
.nav-burger{display:none;background:none;border:0;cursor:pointer;flex-direction:column;gap:5px;padding:8px}
.nav-burger span{width:22px;height:2px;background:var(--ink);border-radius:2px;transition:.25s}
@media(max-width:860px){
  .nav-links{position:absolute;top:66px;left:0;right:0;flex-direction:column;gap:0;background:#fff;border-bottom:1px solid var(--line);padding:8px 0;transform:translateY(-12px);opacity:0;pointer-events:none;transition:.25s}
  .nav-links.open{transform:translateY(0);opacity:1;pointer-events:auto}
  .nav-links a{padding:13px 22px;width:100%;font-size:15px}
  .nav-links .nav-cta{margin:8px 22px;text-align:center}
  .nav-burger{display:flex}
}

/* shared buttons */
.btn-primary{background:var(--grad);background-size:160% 160%;color:#fff;padding:15px 30px;border-radius:var(--r-lg);font-size:15px;font-weight:600;transition:transform .2s,box-shadow .2s,background-position .5s,opacity .2s;box-shadow:0 10px 30px rgba(165,124,54,0.28);display:inline-flex;align-items:center;gap:9px;border:0;cursor:pointer}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 14px 40px rgba(165,124,54,0.4);background-position:100% 0}
.btn-primary:active{transform:translateY(0);opacity:.9}
.btn-ghost{background:#fff;border:1px solid var(--line);color:var(--ink);padding:15px 26px;border-radius:var(--r-lg);font-size:15px;font-weight:600;transition:all .2s;cursor:pointer}
.btn-ghost:hover{border-color:#cfd0e0;transform:translateY(-2px)}
.btn-ghost:active{background:var(--surface);transform:translateY(0)}

/* ===== HERO — light, green-white-pink ===== */
.hero{position:relative;overflow:hidden;background:#ffffff}
.hero::before{content:"";position:absolute;inset:0;background:
   radial-gradient(800px 500px at 90% -10%,rgba(165,124,54,0.12),transparent),
   radial-gradient(600px 400px at 100% 80%,rgba(255,92,157,0.10),transparent),
   radial-gradient(700px 400px at -5% 60%,rgba(165,124,54,0.08),transparent);
   pointer-events:none}
.hero::after{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(165,124,54,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(165,124,54,0.05) 1px,transparent 1px);background-size:46px 46px;mask-image:radial-gradient(900px 600px at 60% 30%,#000,transparent);pointer-events:none}
.hero-inner{position:relative;z-index:2;display:grid;grid-template-columns:1.02fr 1.05fr;gap:46px;align-items:center;padding:72px 0 88px}
.hero-eyebrow{display:inline-flex;align-items:center;gap:9px;background:rgba(165,124,54,0.08);border:1px solid rgba(165,124,54,0.25);padding:7px 15px;border-radius:var(--r-lg);font-size:12.5px;font-weight:600;color:var(--green-d);backdrop-filter:blur(8px)}
.hero-eyebrow .live{width:7px;height:7px;border-radius:50%;background:var(--green);box-shadow:0 0 9px var(--green);animation:pulse 1.8s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.35;transform:scale(.7)}}
.hero h1{font-size:clamp(38px,5.4vw,60px);font-weight:700;line-height:1.05;margin:22px 0 18px;color:var(--ink);letter-spacing:-0.03em}
.hero h1 .rot{display:inline-block;position:relative;min-width:4ch}
.hero h1 .rot b{background:var(--grad);background-size:200% 100%;-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;font-weight:700;animation:hue 12s linear infinite}
@keyframes hue{to{background-position:200% 0}}
.hero p.lead{font-size:clamp(15.5px,1.9vw,18px);color:var(--muted);max-width:500px;line-height:1.65;margin-bottom:30px}
.hero-btns{display:flex;gap:13px;flex-wrap:wrap;margin-bottom:28px}
.hero .btn-ghost{background:#fff;border-color:var(--line);color:var(--ink)}
.hero .btn-ghost:hover{border-color:#b8e8d6;background:#f8f1de}
.hero-trust{display:flex;gap:22px;flex-wrap:wrap}
.hero-trust .t{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);font-weight:500}
.hero-trust .t svg{width:16px;height:16px;flex:none}

/* hero visual — floating dashboard cluster */
.hero-stage{position:relative;min-height:440px}
.glass{position:absolute;background:#fff;border:1px solid var(--line);border-radius:18px;backdrop-filter:blur(14px);box-shadow:0 12px 40px rgba(165,124,54,0.10),0 2px 12px rgba(0,0,0,0.07);color:var(--ink)}
.gcard-main{top:40px;left:6%;width:62%;padding:20px;z-index:3;animation:bobA 6s ease-in-out infinite}
.gcard-well{top:0;right:2%;width:46%;padding:16px;z-index:4;animation:bobB 6.6s ease-in-out infinite .4s}
.gcard-form{bottom:6px;right:8%;width:50%;padding:15px 16px;z-index:5;animation:bobA 7.2s ease-in-out infinite .8s}
@keyframes bobA{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
@keyframes bobB{0%,100%{transform:translateY(0)}50%{transform:translateY(-16px)}}
.gc-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:13px}
.gc-tag{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--ink)}
.gc-ic{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex:none}
.gc-ic.pink{background:linear-gradient(135deg,#c9a45c,#ff7eb3)}
.gc-ic.green{background:linear-gradient(135deg,#a57c36,#34d9a5)}
.gc-ic.violet{background:linear-gradient(135deg,#a57c36,#3b9eff)}
.gc-pill{font-size:10.5px;font-weight:700;letter-spacing:.5px;padding:4px 9px;border-radius:20px;background:var(--surface);color:var(--muted)}
.gc-score{display:flex;align-items:flex-end;gap:9px;margin-bottom:4px}
.gc-score .big{font-family:'Space Grotesk';font-size:46px;font-weight:700;line-height:1;letter-spacing:-0.04em;color:var(--ink)}
.gc-up{font-size:11px;font-weight:600;color:var(--green-d);display:flex;align-items:center;gap:3px;margin-bottom:7px}
.gc-sub{font-size:11.5px;color:var(--muted);margin-bottom:14px}
.scanline{position:absolute;left:0;right:0;height:40px;background:linear-gradient(180deg,transparent,rgba(255,92,157,0.09),transparent);animation:scan 3.6s ease-in-out infinite;pointer-events:none;border-radius:18px}
@keyframes scan{0%{top:-40px}100%{top:100%}}
.gc-bars{display:flex;flex-direction:column;gap:9px}
.gc-bar .bl{display:flex;justify-content:space-between;font-size:11px;margin-bottom:4px;color:var(--muted);font-weight:500;align-items:center}
.gc-bar .badge-ok{font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;background:#f8f1de;color:#a57c36;border:1px solid rgba(165,124,54,0.3)}
.gc-bar .badge-warn{font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;background:#fffbeb;color:#d97706;border:1px solid rgba(245,158,11,0.3)}
.gc-bar .track{height:6px;background:var(--surface2);border-radius:8px;overflow:hidden}
.gc-bar .fill{height:100%;border-radius:8px;width:0;animation:grow 1.4s cubic-bezier(.2,.8,.2,1) forwards}
.gc-bar:nth-child(1) .fill{background:linear-gradient(90deg,#c9a45c,#ff9d5c)}
.gc-bar:nth-child(2) .fill{background:linear-gradient(90deg,#a57c36,#3b9eff);animation-delay:.15s}
.gc-bar:nth-child(3) .fill{background:linear-gradient(90deg,#a57c36,#5cffce);animation-delay:.3s}
@keyframes grow{to{width:var(--w)}}
/* wellness ring */
.ring{display:flex;align-items:center;gap:14px}
.ring svg{flex:none}
.ring .rval{font-family:'Space Grotesk';font-size:24px;font-weight:700;color:var(--ink)}
.ring .rlbl{font-size:11px;color:var(--muted)}
.wd-list{margin-top:11px;display:flex;flex-direction:column;gap:7px}
.wd-list span{display:flex;align-items:center;gap:7px;font-size:11.5px;color:var(--muted)}
.wd-list span i{width:6px;height:6px;border-radius:50%;background:var(--green);font-style:normal}
/* chat chip */
.gc-form .ftxt{font-size:11.5px;color:var(--muted);line-height:1.45}
.gc-form b{color:var(--ink);font-size:13px;display:block;margin-bottom:5px}
.fbar{margin-top:10px;height:6px;border-radius:8px;background:var(--surface2);overflow:hidden}
.fbar i{display:block;height:100%;width:84%;border-radius:8px;background:linear-gradient(90deg,#a57c36,#c9a45c)}
@media(max-width:920px){
  .hero-inner{grid-template-columns:1fr;gap:48px;padding:54px 0 64px;text-align:center}
  .hero p.lead{margin-left:auto;margin-right:auto}
  .hero-btns,.hero-trust{justify-content:center}
  .hero-stage{max-width:480px;margin:0 auto;width:100%;min-height:400px}
  .gcard-main{left:0;width:70%}.gcard-well{right:0;width:52%}.gcard-form{right:4%;width:56%}
}
@media(max-width:480px){
  .hero-stage{min-height:430px}
  .gcard-main{width:80%;left:0}.gcard-well{width:62%;right:0}.gcard-form{width:66%;right:0}
}

/* SECTIONS */
.sec{padding:84px 0}
.sec-head{max-width:660px;margin:0 auto 50px;text-align:center}
.sec-tag{display:inline-block;font-size:12px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:var(--green-d);margin-bottom:14px}
.sec-head h2{font-size:clamp(28px,4.2vw,42px);font-weight:700;line-height:1.14;margin-bottom:15px}
.sec-head p{font-size:15.5px;color:var(--muted);line-height:1.65}
.center-cta{text-align:center;margin-top:44px}

/* ===== AI TOOLS — ecosystem, not skin-only ===== */
.tools{background:var(--surface)}
.tools-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.tool{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:30px;transition:transform .25s,box-shadow .25s,border-color .25s;display:flex;flex-direction:column;overflow:hidden}
.tool:hover{transform:translateY(-4px);box-shadow:0 22px 50px rgba(50,45,90,0.11);border-color:#dcdded}
.tool:active{transform:translateY(-1px)}
.tool .badge{position:absolute;top:18px;right:18px;font-size:10.5px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#fff;background:var(--grad-warm);padding:5px 11px;border-radius:20px}
.tool .ic{width:50px;height:50px;border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:18px;flex:none}
.tool h3{font-size:21px;font-weight:600;margin-bottom:9px}
.tool p{font-size:14px;color:var(--muted);line-height:1.6;margin-bottom:20px;flex:1}
.tool-cta{font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:7px;transition:gap .2s}
.tool:hover .tool-cta{gap:11px}
.tool-feat{display:flex;flex-direction:row;gap:9px;margin-bottom:4px}
.tool-feat a{display:flex;align-items:center;justify-content:space-between;flex:1;background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:12px 15px;font-size:14px;font-weight:500;transition:all .2s}
.tool-feat a:hover{background:#fff;border-color:var(--pink);color:var(--pink-d)}
.tool-feat a:active{background:var(--surface2)}
.tool-feat a span{display:flex;align-items:center;gap:9px}
.tool.t-hero{grid-column:1 / -1;flex-direction:row;gap:32px;align-items:flex-start;background:linear-gradient(168deg,#fff,#fdf3f8 120%)}
.tool.t-hero .ic{background:var(--grad-warm);box-shadow:0 8px 22px rgba(255,92,157,0.28);margin-bottom:0;flex-shrink:0}
.tool.t-hero .t-hero-body{flex:1}
.tool.t-hero h3{font-size:25px}
.tool.t-hero p{margin-bottom:16px}
.tool.t-hero .tool-cta{color:var(--pink-d)}
.ic-blue{background:linear-gradient(135deg,#e3f0ff,#d7e9ff)}
.ic-green{background:linear-gradient(135deg,#dcfaef,#c9f6e2)}
.ic-violet{background:linear-gradient(135deg,#ece6ff,#e2d9ff)}
.tool.t-blue .tool-cta{color:var(--blue)}
.tool.t-green .tool-cta{color:var(--green-d)}
.tool.t-violet .tool-cta{color:var(--violet)}
/* responsive grid */
@media(max-width:1024px) and (min-width:861px){
  .tools-grid{grid-template-columns:1fr 1fr;gap:16px}
  .tool.t-hero{flex-direction:row;gap:26px;align-items:center}
  .tool.t-hero .t-hero-body{flex:1}
  .tool.t-hero p{margin-bottom:16px}
}
@media(max-width:860px){.tools-grid{grid-template-columns:1fr}.tool.t-hero{flex-direction:column;align-items:flex-start;gap:16px}.tool.t-hero .ic{margin-bottom:0}}

/* SOCIAL PROOF */
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.stat{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:34px 28px;text-align:center;transition:transform .25s,box-shadow .25s}
.stat:hover{transform:translateY(-4px);box-shadow:0 22px 50px rgba(50,45,90,0.1)}
.stat .num{font-family:'Space Grotesk';font-size:clamp(34px,5vw,46px);font-weight:700;line-height:1;background:var(--grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.stat .lbl{font-size:14px;color:var(--muted);margin-top:10px;font-weight:500}
@media(max-width:680px){.stats{grid-template-columns:1fr;gap:14px}}

/* HOW IT WORKS */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.step{position:relative;padding:28px 22px;border-radius:var(--r);background:#fff;border:1px solid var(--line)}
.step .n{font-family:'Space Grotesk';font-size:13px;font-weight:700;letter-spacing:1px}
.step:nth-child(1) .n{color:var(--pink-d)}.step:nth-child(2) .n{color:var(--blue)}.step:nth-child(3) .n{color:var(--violet)}.step:nth-child(4) .n{color:var(--green-d)}
.step h4{font-size:17px;font-weight:600;margin:14px 0 8px}
.step p{font-size:13.5px;color:var(--muted);line-height:1.55}
.step .ic{width:40px;height:40px;border-radius:11px;background:var(--surface);border:1px solid var(--line);display:flex;align-items:center;justify-content:center;margin-top:16px}
@media(max-width:860px){.steps{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.steps{grid-template-columns:1fr}}

/* PRODUCTS */
.prod-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.prod{background:#fff;border:1px solid var(--line);border-radius:var(--r);overflow:hidden;transition:transform .25s,box-shadow .25s}
.prod:hover{transform:translateY(-4px);box-shadow:0 22px 50px rgba(50,45,90,0.1)}
.prod:active{transform:translateY(-1px)}
.prod-img{aspect-ratio:4/3;background:var(--surface);overflow:hidden;position:relative}
.prod-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s;display:block}
.prod-img img.img-error{opacity:0}
.prod-img .no-img{position:absolute;inset:0;display:none;align-items:center;justify-content:center;font-size:13px;color:var(--muted);font-weight:500;background:var(--surface)}
.prod-img .no-img.show{display:flex}
.prod:hover .prod-img img{transform:scale(1.04)}
.prod-body{padding:20px}
.prod-cat{font-size:11.5px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--green-d);margin-bottom:8px;display:block}
.prod-body h4{font-size:16.5px;font-weight:600;line-height:1.35;margin-bottom:12px}
.prod-foot{display:flex;align-items:center;justify-content:space-between}
.prod-price{font-family:'Space Grotesk';font-size:16px;font-weight:600;color:var(--ink)}
.prod-link{font-size:13px;font-weight:600;color:var(--violet);display:inline-flex;align-items:center;gap:6px;transition:gap .2s}
.prod:hover .prod-link{gap:9px}
@media(max-width:860px){.prod-grid{grid-template-columns:1fr 1fr;gap:16px}}
@media(max-width:520px){.prod-grid{grid-template-columns:1fr}}

/* TESTIMONIALS */
.tcarousel{position:relative;max-width:760px;margin:0 auto;overflow:hidden}
.ttrack{display:flex;transition:transform .5s cubic-bezier(.4,0,.2,1)}
.tslide{min-width:100%;padding:6px}
.tcard{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:34px;text-align:center;box-shadow:0 14px 40px rgba(50,45,90,0.06)}
.tstars{color:var(--pink);font-size:16px;letter-spacing:2px;margin-bottom:16px}
.tquote{font-size:17px;line-height:1.6;color:var(--ink-soft);margin-bottom:22px;font-weight:500}
.tperson{display:flex;align-items:center;justify-content:center;gap:12px}
.tav{width:46px;height:46px;border-radius:50%;background:var(--grad);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-family:'Space Grotesk';font-size:15px}
.tperson b{display:block;font-size:14.5px}
.tperson small{color:var(--muted);font-size:12.5px}
.tdots{display:flex;gap:8px;justify-content:center;margin-top:24px}
.tdots button{width:9px;height:9px;border-radius:50%;border:0;background:var(--surface2);cursor:pointer;padding:0;transition:.2s}
.tdots button.on{width:26px;border-radius:6px;background:var(--grad)}

/* FAQ */
.faq{max-width:760px;margin:0 auto}
.faq-item{background:#fff;border:1px solid var(--line);border-radius:var(--r-sm);margin-bottom:12px;overflow:hidden;transition:border-color .2s}
.faq-item:hover{border-color:#dcdded}
.faq-q{width:100%;background:none;border:0;padding:20px 22px;display:flex;align-items:center;justify-content:space-between;gap:16px;cursor:pointer;font-size:15.5px;font-weight:600;color:var(--ink);text-align:left;font-family:inherit}
.faq-q .chev{flex:none;transition:transform .3s;color:var(--violet)}
.faq-item.open .chev{transform:rotate(180deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .35s ease}
.faq-a p{padding:0 22px 20px;font-size:14.5px;color:var(--muted);line-height:1.65}

/* ARTICLES */
.art-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.art{background:#fff;border:1px solid var(--line);border-radius:var(--r);overflow:hidden;transition:transform .25s,box-shadow .25s}
.art:hover{transform:translateY(-4px);box-shadow:0 22px 50px rgba(50,45,90,0.1)}
.art:active{transform:translateY(-1px)}
.art-img{aspect-ratio:16/10;background:var(--surface);overflow:hidden}
.art-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.art:hover .art-img img{transform:scale(1.05)}
.art-body{padding:18px}
.art-cat{display:inline-block;font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--violet);background:#ece6ff;padding:4px 10px;border-radius:20px;margin-bottom:11px}
.art-body h4{font-size:15.5px;font-weight:600;line-height:1.4;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.art-date{font-size:12.5px;color:var(--muted)}
@media(max-width:920px){.art-grid{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.art-grid{grid-template-columns:1fr}}

/* ABOUT */
.about{background:var(--surface)}
.about-grid{display:grid;grid-template-columns:0.85fr 1.15fr;gap:54px;align-items:center}
.about h2{font-size:clamp(26px,3.8vw,38px);font-weight:700;line-height:1.16}
.about-points{display:flex;flex-direction:column;gap:22px}
.about-point{display:flex;gap:16px}
.about-point .ic{width:44px;height:44px;border-radius:12px;background:#fff;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;flex:none}
.about-point b{font-size:16px;font-weight:600;display:block;margin-bottom:4px}
.about-point p{font-size:14px;color:var(--muted);line-height:1.6}
@media(max-width:860px){.about-grid{grid-template-columns:1fr;gap:36px}}

/* FINAL CTA */
.final{padding:0 0 90px}
.final-card{position:relative;background:var(--grad);background-size:160% 160%;border-radius:32px;padding:64px 40px;text-align:center;overflow:hidden;box-shadow:0 30px 70px rgba(165,124,54,0.26);animation:hue 14s linear infinite}
.final-card::before{content:"";position:absolute;inset:0;background:radial-gradient(500px 250px at 18% 0%,rgba(255,255,255,0.22),transparent),radial-gradient(500px 300px at 92% 100%,rgba(255,255,255,0.16),transparent)}
.final-card>*{position:relative;z-index:1}
.final-card h2{color:#fff;font-size:clamp(26px,4vw,40px);font-weight:700;line-height:1.15;margin-bottom:14px;max-width:620px;margin-left:auto;margin-right:auto}
.final-card p{color:rgba(255,255,255,0.92);font-size:16px;max-width:480px;margin:0 auto 30px}
.btn-white{background:#fff;color:var(--ink);padding:16px 36px;border-radius:var(--r-lg);font-size:15px;font-weight:600;display:inline-flex;align-items:center;gap:9px;transition:transform .2s,box-shadow .2s,opacity .2s}
.btn-white:hover{transform:translateY(-2px);box-shadow:0 14px 36px rgba(0,0,0,0.18)}
.btn-white:active{opacity:.9;transform:translateY(0)}

/* FOOTER */
.footer{border-top:1px solid var(--line);padding:58px 0 34px}
.footer-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr;gap:36px;margin-bottom:44px}
.footer .logo{margin-bottom:14px}
.footer-about{font-size:14px;color:var(--muted);line-height:1.65;max-width:300px}
.footer-col h5{font-size:13px;font-weight:600;letter-spacing:.5px;margin-bottom:16px;color:var(--ink)}
.footer-col a{display:block;font-size:14px;color:var(--muted);margin-bottom:11px;transition:color .2s}
.footer-col a:hover{color:var(--violet)}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;padding-top:26px;border-top:1px solid var(--line);flex-wrap:wrap;gap:14px}
.footer-bottom small{font-size:13px;color:var(--muted)}
.footer-social{display:flex;gap:10px}
.footer-social a{width:36px;height:36px;border-radius:10px;background:var(--surface);display:flex;align-items:center;justify-content:center;transition:all .2s}
.footer-social a:hover{background:var(--grad)}
.footer-social a:hover svg{stroke:#fff}
@media(max-width:860px){.footer-grid{grid-template-columns:1fr 1fr}.footer-about{grid-column:1/-1}}
@media(max-width:480px){.footer-grid{grid-template-columns:1fr}}

/* reveal */
.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s cubic-bezier(.2,.8,.2,1),transform .7s cubic-bezier(.2,.8,.2,1)}
.reveal.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){
  .reveal{opacity:1;transform:none;transition:none}
  .scanline,.glass,.hero-eyebrow .live,.gc-bar .fill,.hero h1 .rot b,.final-card{animation:none!important}
  .gc-bar .fill{width:var(--w)}
}
:focus-visible{outline:2px solid var(--violet);outline-offset:3px;border-radius:4px}
</style>
</head>
<body>
<a href="#main" class="skip">Lewati ke konten</a>

<!-- NAV -->
<nav class="nav">
  <div class="wrap nav-inner">
    <a href="{{ url('/') }}" class="logo">@include('fafra.logo', ['size' => 22, 'dark' => false])</a>
    <div class="nav-links" id="navLinks">
      <a href="#tools">AI Tools</a>
      <a href="#products">{{ __('messages.products') }}</a>
      <a href="#faq">FAQ</a>
      <a href="{{ url('/store') }}" class="nav-cta">{{ __('messages.explore_catalog') }}</a>
    </div>
    <button class="nav-burger" id="burger" aria-label="{{ __('messages.open_menu') }}" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- HERO -->
<header class="hero">
  <div class="wrap hero-inner">
    <div class="hero-copy reveal in">
      <span class="hero-eyebrow"><span class="live"></span>{{ __('messages.home_ecosystem_tagline') }}</span>
      <h1>{!! __('messages.home_hero_title') !!}</h1>
      <p class="lead">{{ __('messages.home_hero_description') }}</p>
      <div class="hero-btns">
        <a href="#tools" class="btn-primary">
          {{ __('messages.explore_ai_tools') }}
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="#products" class="btn-ghost">{{ __('messages.view_products') }}</a>
      </div>
      <div class="hero-trust">
        <span class="t"><svg viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>5 AI specialist</span>
        <span class="t"><svg viewBox="0 0 24 24" fill="none" stroke="#3b9eff" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>Analisis 30 detik</span>
        <span class="t"><svg viewBox="0 0 24 24" fill="none" stroke="#c9a45c" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>Gratis tanpa login</span>
      </div>
    </div>

    <div class="hero-stage reveal in" aria-hidden="true">
      <!-- Skin card (main) -->
      <div class="glass gcard-main">
        <div class="scanline"></div>
        <div class="gc-top">
          <span class="gc-tag"><span class="gc-ic pink"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/></svg></span>{{ __('messages.skin_analyzer') }}</span>
          <span class="gc-pill">{{ __('messages.analysis_complete') }}</span>
        </div>
        <div class="gc-score" style="margin-bottom:12px;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#f8f1de" stroke="#a57c36" stroke-width="1.5"/><path d="M9 12l2 2 4-4" stroke="#a57c36" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <span class="big" style="font-size:24px;">{{ __('messages.analysis_complete') }}</span>
        </div>
        <p class="gc-sub" style="margin-bottom:14px;">{{ __('messages.ai_understands_your_skin') }}</p>
        <div class="gc-bars">
          <div class="gc-bar"><div class="bl"><span>🔬 {{ __('messages.hydration') }}</span><span class="badge-ok">{{ __('messages.good') }}</span></div><div class="track"><div class="fill" style="--w:85%;background:linear-gradient(90deg,#a57c36,#5cffce)"></div></div></div>
          <div class="gc-bar"><div class="bl"><span>🛡️ {{ __('messages.barrier') }}</span><span class="badge-warn">{{ __('messages.needs_attention') }}</span></div><div class="track"><div class="fill" style="--w:60%;background:linear-gradient(90deg,#f59e0b,#fbbf24)"></div></div></div>
          <div class="gc-bar"><div class="bl"><span>✨ {{ __('messages.texture') }}</span><span class="badge-ok">{{ __('messages.good') }}</span></div><div class="track"><div class="fill" style="--w:80%;background:linear-gradient(90deg,#a57c36,#5cffce)"></div></div></div>
        </div>
      </div>
      <!-- Wellness card -->
      <div class="glass gcard-well">
        <div class="gc-top">
          <span class="gc-tag"><span class="gc-ic green"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg></span>{{ __('messages.wellness_ai') }}</span>
        </div>
        <div class="ring" style="margin-bottom:12px;">
          <svg width="58" height="58" viewBox="0 0 58 58"><circle cx="29" cy="29" r="24" fill="none" stroke="#e7e8f1" stroke-width="6"/><circle cx="29" cy="29" r="24" fill="none" stroke="#a57c36" stroke-width="6" stroke-linecap="round" stroke-dasharray="151" stroke-dashoffset="20" transform="rotate(-90 29 29)"/></svg>
          <div><div class="rval" style="font-size:18px;font-family:'Space Grotesk';font-weight:700;color:#a57c36;">{{ __('messages.balanced') }}</div><div class="rlbl">{{ __('messages.wellness_status') }}</div></div>
        </div>
        <div class="wd-list">
          <span><i></i>{{ __('messages.body_hydration_good') }}</span>
          <span><i></i>{{ __('messages.sleep_routine_needs_care') }}</span>
          <span><i></i>{{ __('messages.regular_exercise') }}</span>
        </div>
      </div>
      <!-- AI Chat card -->
      <div class="glass gcard-form">
        <div class="gc-top">
          <span class="gc-tag"><span class="gc-ic violet"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>AI Chatbot</span>
          <span class="gc-pill">Online</span>
        </div>
        <div class="ftxt"><b>{{ __('messages.hello_can_help') }}</b>{{ __('messages.tell_skin_concerns') }}</div>
        <div class="fbar" style="margin-top:10px;height:6px;border-radius:8px;background:rgba(255,255,255,0.12);overflow:hidden"><i style="display:block;height:100%;width:84%;border-radius:8px;background:linear-gradient(90deg,#a57c36,#3b9eff)"></i></div>
      </div>
    </div>
  </div>
</header>

<main id="main">

<!-- AI TOOLS -->
<section class="sec tools" id="tools">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="sec-tag">{{ __('messages.raylife_ai_ecosystem') }}</span>
      <h2>{!! __('messages.four_ais_understand') !!}</h2>
      <p>{{ __('messages.from_skin_to_formulation') }}</p>
    </div>
    <div class="tools-grid">
      <div class="tool t-hero reveal">
        <span class="badge">{{ __('messages.most_popular') }}</span>
        <div class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3.2"/></svg></div>
        <div class="t-hero-body">
          <h3>{{ __('messages.skin_analyzer') }}</h3>
          <p>{{ __('messages.upload_photo_get_analysis') }}</p>
          <div class="tool-feat">
            <a href="https://girl-skinai.raymaizing.com/" target="_blank" rel="noopener"><span>{{ __('messages.for_women') }}</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
            <a href="https://man-skinai.raymaizing.com/" target="_blank" rel="noopener"><span>{{ __('messages.for_men') }}</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
          </div>
        </div>
      </div>
      <a href="https://wellness.cantik.ai/wellness" target="_blank" rel="noopener" class="tool t-green reveal">
        <div class="ic ic-green"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg></div>
        <h3>{{ __('messages.wellness_ai') }}</h3>
        <p>{{ __('messages.answer_5_questions') }}</p>
        <span class="tool-cta">{{ __('messages.check_now') }} <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </a>
      <a href="https://cantik.ai" target="_blank" rel="noopener" class="tool t-violet reveal">
        <div class="ic ic-violet"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><rect x="4" y="8" width="16" height="12" rx="3"/><path d="M12 8V5M9 13h.01M15 13h.01"/><path d="M2 13h2M20 13h2"/></svg></div>
        <h3>{{ __('messages.ninety_nine_ai_specialists') }}</h3>
        <p>{{ __('messages.ai_beauty_team_desc') }}</p>
        <span class="tool-cta">{{ __('messages.start_chatting') }} <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </a>
      <a href="https://product-concept.lunaray.id/simulator" target="_blank" rel="noopener" class="tool t-blue reveal">
        <div class="ic ic-blue"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3b9eff" stroke-width="2"><path d="M9 2h6M10 2v5.5L5.5 16a3 3 0 0 0 2.7 4.5h7.6a3 3 0 0 0 2.7-4.5L14 7.5V2"/><path d="M7 14h10"/></svg></div>
        <h3>{{ __('messages.product_concept') }}</h3>
        <p>{{ __('messages.for_brand_builder_desc') }}</p>
        <span class="tool-cta">{{ __('messages.try_simulator') }} <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </a>
    </div>
  </div>
</section>

<!-- SOCIAL PROOF -->
<section class="sec" id="proof">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="sec-tag">{{ __('messages.trusted') }}</span>
      <h2>{!! __('messages.numbers_keep_growing') !!}</h2>
    </div>
    <div class="stats">
      <div class="stat reveal"><div class="num" data-count="50000" data-suffix="K+">0</div><div class="lbl">{{ __('messages.active_users') }}</div></div>
      <div class="stat reveal"><div class="num" data-count="100000" data-suffix="K+">0</div><div class="lbl">{{ __('messages.scans_completed') }}</div></div>
      <div class="stat reveal"><div class="num" data-count="97" data-suffix="%">0</div><div class="lbl">{{ __('messages.satisfaction_rate') }}</div></div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="sec tools" id="how">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="sec-tag">{{ __('messages.the_flow') }}</span>
      <h2>{!! __('messages.from_understanding_to_solution') !!}</h2>
      <p>{{ __('messages.four_simple_steps') }}</p>
    </div>
    <div class="steps">
      <div class="step reveal"><span class="n">{{ __('messages.step_01') }}</span><h4>{{ __('messages.step_01_title') }}</h4><p>{{ __('messages.step_01_desc') }}</p><div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#c9a45c" stroke-width="2"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3.5"/></svg></div></div>
      <div class="step reveal"><span class="n">{{ __('messages.step_02') }}</span><h4>{{ __('messages.step_02_title') }}</h4><p>{{ __('messages.step_02_desc') }}</p><div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3b9eff" stroke-width="2"><circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg></div></div>
      <div class="step reveal"><span class="n">{{ __('messages.step_03') }}</span><h4>{{ __('messages.step_03_title') }}</h4><p>{{ __('messages.step_03_desc') }}</p><div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.1h6c0-.8.4-1.6 1-2.1A7 7 0 0 0 12 2z"/></svg></div></div>
      <div class="step reveal"><span class="n">{{ __('messages.step_04') }}</span><h4>{{ __('messages.step_04_title') }}</h4><p>{{ __('messages.step_04_desc') }}</p><div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a57c36" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg></div></div>
    </div>
  </div>
</section>

<!-- PRODUCTS -->
@if(isset($featuredProducts) && $featuredProducts->isNotEmpty())
<section class="sec" id="products">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="sec-tag">{{ __('messages.curated_selection') }}</span>
      <h2>{!! __('messages.ai_recommended_products_title') !!}</h2>
      <p>{{ __('messages.not_just_showcase') }}</p>
    </div>
    <div class="prod-grid">
      @foreach($featuredProducts as $product)
      <a href="{{ route('shop.product.show', $product->slug) }}" class="prod reveal">
        <div class="prod-img">
          <img src="{{ $product->image_url }}" alt="{{ $product->name ?? $product->nama ?? 'Produk FAFGEN' }}" loading="lazy" onerror="this.classList.add('img-error');this.nextElementSibling.classList.add('show')">
          <span class="no-img">No Image</span>
        </div>
        <div class="prod-body">
          @if($product->category)<span class="prod-cat">{{ $product->category->name }}</span>@endif
          <h4>{{ $product->name ?? $product->nama ?? 'Produk' }}</h4>
          <div class="prod-foot">
            @if(!empty($product->price) || !empty($product->harga))<span class="prod-price">Rp{{ number_format($product->price ?? $product->harga, 0, ',', '.') }}</span>@else<span></span>@endif
            <span class="prod-link">Lihat detail <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </div>
        </div>
      </a>
      @endforeach
    </div>
    <div class="center-cta reveal"><a href="{{ url('/store') }}" class="btn-ghost">{{ __('messages.view_all_products') }}</a></div>
  </div>
</section>
@endif

<!-- TESTIMONIALS -->
<section class="sec tools" id="testimonials">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="sec-tag">{{ __('messages.from_raylife_users') }}</span>
      <h2>{!! __('messages.real_stories') !!}</h2>
    </div>
    <div class="tcarousel reveal">
      <div class="ttrack" id="ttrack">
        <div class="tslide"><div class="tcard"><div class="tstars">★★★★★</div><p class="tquote">{{ __('messages.home_testimonial_1') }}</p><div class="tperson"><span class="tav">SR</span><div><b>{{ __('messages.home_testimonial_1_author') }}</b><small>{{ __('messages.home_testimonial_1_location') }}</small></div></div></div></div>
        <div class="tslide"><div class="tcard"><div class="tstars">★★★★★</div><p class="tquote">{{ __('messages.home_testimonial_2') }}</p><div class="tperson"><span class="tav">DA</span><div><b>{{ __('messages.home_testimonial_2_author') }}</b><small>{{ __('messages.home_testimonial_2_location') }}</small></div></div></div></div>
        <div class="tslide"><div class="tcard"><div class="tstars">★★★★★</div><p class="tquote">{{ __('messages.home_testimonial_3') }}</p><div class="tperson"><span class="tav">NP</span><div><b>{{ __('messages.home_testimonial_3_author') }}</b><small>{{ __('messages.home_testimonial_3_location') }}</small></div></div></div></div>
      </div>
      <div class="tdots" id="tdots"></div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="sec tools" id="faq">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="sec-tag">Pertanyaan Umum</span>
      <h2>Yang sering <span class="grad-txt">ditanyakan</span></h2>
    </div>
    <div class="faq reveal">
      <div class="faq-item"><button class="faq-q" aria-expanded="false">{{ __('messages.faq_skin_analyzer_diff') }}<svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg></button><div class="faq-a"><p>{{ __('messages.faq_skin_analyzer_answer') }}</p></div></div>
      <div class="faq-item"><button class="faq-q" aria-expanded="false">{{ __('messages.faq_no_buy_pressure') }}<svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg></button><div class="faq-a"><p>{{ __('messages.faq_no_buy_pressure_answer') }}</p></div></div>
      <div class="faq-item"><button class="faq-q" aria-expanded="false">{{ __('messages.faq_scan_duration') }}<svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg></button><div class="faq-a"><p>{{ __('messages.faq_scan_duration_answer') }}</p></div></div>
      <div class="faq-item"><button class="faq-q" aria-expanded="false">{{ __('messages.faq_all_skin_types') }}<svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg></button><div class="faq-a"><p>{{ __('messages.faq_all_skin_types_answer') }}</p></div></div>
      <div class="faq-item"><button class="faq-q" aria-expanded="false">{{ __('messages.faq_privacy_data') }}<svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg></button><div class="faq-a"><p>{{ __('messages.faq_privacy_answer') }}</p></div></div>
    </div>
  </div>
</section>

/* ABOUT (image-text alternating) */
.about-img-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;margin-top:0}
.about-img-grid.reverse{grid-template-columns:1fr 1fr;direction:rtl}
.about-img-grid.reverse>*{direction:ltr}
.about-img-grid .about-img-wrap{position:relative;border-radius:20px;overflow:hidden;aspect-ratio:4/3;background:var(--surface2)}
.about-img-grid .about-img-wrap img{width:100%;height:100%;object-fit:cover}
.about-img-grid .about-img-wrap::after{content:'';position:absolute;inset:0;border:1.5px solid var(--line);border-radius:20px;pointer-events:none}
.about-img-grid .about-img-badge{position:absolute;bottom:16px;right:16px;background:#fff;border-radius:12px;padding:10px 14px;box-shadow:0 4px 16px rgba(0,0,0,0.1);font-size:12px;font-weight:700;color:var(--ink);display:flex;align-items:center;gap:6px}
.about-img-text h3{font-family:'Space Grotesk',sans-serif;font-size:clamp(22px,2.5vw,30px);font-weight:700;line-height:1.15;margin-bottom:12px;color:var(--ink)}
.about-img-text p{font-size:15px;color:var(--muted);line-height:1.7;margin-bottom:20px}
.about-img-list{list-style:none;display:flex;flex-direction:column;gap:10px}
.about-img-list li{display:flex;align-items:flex-start;gap:10px;font-size:14px;color:var(--ink-soft)}
.about-img-list li .aic{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex:none;margin-top:1px}
@media(max-width:768px){.about-img-grid{grid-template-columns:1fr;gap:32px}.about-img-grid.reverse{direction:ltr}.about-img-text h3{font-size:22px}}

<!-- ABOUT SECTION -->
<section class="sec" id="about" style="padding-top:80px;padding-bottom:80px;">
  <div class="wrap">
    <div class="sec-head reveal" style="margin-bottom:48px;">
      <span class="sec-tag">{{ __('messages.why_raylife') }}</span>
      <h2>{!! __('messages.more_than_marketplace') !!}</h2>
      <p style="color:var(--muted);font-size:15px;margin-top:10px;max-width:560px;margin-left:auto;margin-right:auto;text-align:center">{{ __('messages.raylife_more_desc') }}</p>
    </div>

    <!-- About Blok 1: Gambar Kiri, Teks Kanan -->
    <div class="about-img-grid reveal" style="margin-bottom:72px;">
      <div class="about-img-wrap">
        <img src="https://picsum.photos/seed/raylife-team/600/450" alt="Tim FAFGEN AI">
        <div class="about-img-badge">
          <span style="font-size:18px;">🤖</span>
          {{ __('messages.ai_powered') }}
        </div>
      </div>
      <div class="about-img-text">
        <h3>{!! __('messages.ai_helps_not_replaces') !!}</h3>
        <p>{{ __('messages.ai_full_desc') }}</p>
        <ul class="about-img-list">
          <li>
            <span class="aic" style="background:#f8f1de;color:#a57c36;">✓</span>
            <span>{{ __('messages.about_feature_1') }}</span>
          </li>
          <li>
            <span class="aic" style="background:#f8f1de;color:#3b9eff;">✓</span>
            <span>{{ __('messages.about_feature_2') }}</span>
          </li>
          <li>
            <span class="aic" style="background:#fff0f8;color:#c9a45c;">✓</span>
            <span>{{ __('messages.about_feature_3') }}</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- About Blok 2: Teks Kiri, Gambar Kanan -->
    <div class="about-img-grid reverse reveal">
      <div class="about-img-wrap">
        <img src="https://picsum.photos/seed/raylife-community/600/450" alt="Komunitas FAFGEN">
        <div class="about-img-badge">
          <span style="font-size:18px;">🌿</span>
          {{ __('messages.science_backed') }}
        </div>
      </div>
      <div class="about-img-text">
        <h3>{!! __('messages.science_transparent') !!}</h3>
        <p>{{ __('messages.science_desc') }}</p>
        <ul class="about-img-list">
          <li>
            <span class="aic" style="background:#f8f1de;color:#a57c36;">✓</span>
            <span>{{ __('messages.about_feature_4') }}</span>
          </li>
          <li>
            <span class="aic" style="background:#f8f1de;color:#3b9eff;">✓</span>
            <span>{{ __('messages.about_feature_5') }}</span>
          </li>
          <li>
            <span class="aic" style="background:#fff0f8;color:#c9a45c;">✓</span>
            <span>{{ __('messages.about_feature_6') }}</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="final">
  <div class="wrap">
    <div class="final-card reveal">
      <h2>{{ __('messages.ready_know_skin_wellness') }}</h2>
      <p>{{ __('messages.start_understanding') }}</p>
      <a href="#tools" class="btn-white">{{ __('messages.explore_ai_tools') }} <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </div>
</section>

</main>

<!-- FOOTER -->
<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a href="{{ url('/') }}" class="logo">@include('fafra.logo', ['size' => 22, 'dark' => false])</a>
        <p class="footer-about">{{ __('messages.footer_raylife_description') }}</p>
      </div>
      <div class="footer-col">
        <h5>{{ __('messages.footer_ai_tools') }}</h5>
        <a href="https://girl-skinai.raymaizing.com/" target="_blank" rel="noopener">{{ __('messages.footer_skin_analyzer_women') }}</a>
        <a href="https://man-skinai.raymaizing.com/" target="_blank" rel="noopener">{{ __('messages.footer_skin_analyzer_men') }}</a>
        <a href="https://wellness.cantik.ai/wellness" target="_blank" rel="noopener">{{ __('messages.footer_wellness_ai') }}</a>
        <a href="https://product-concept.lunaray.id/simulator" target="_blank" rel="noopener">{{ __('messages.footer_product_concept') }}</a>
      </div>
      <div class="footer-col">
        <h5>{{ __('messages.footer_explore') }}</h5>
        <a href="{{ url('/store') }}">{{ __('messages.footer_product_catalog') }}</a>
        <a href="#about">{{ __('messages.footer_about_raylife') }}</a>
        <a href="#faq">FAQ</a>
      </div>
      <div class="footer-col">
        <h5>{{ __('messages.footer_help') }}</h5>
        <a href="{{ route('contact.index') }}">{{ __('messages.footer_contact') }}</a>
        <a href="#">{{ __('messages.footer_privacy_policy') }}</a>
      </div>
    </div>
    <div class="footer-bottom">
      <small>{{ __('messages.footer_copyright', ['year' => date('Y')]) }}</small>
      <div class="footer-social">
        <a href="#" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5f5e72" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="#5f5e72" stroke="none"/></svg></a>
        <a href="#" aria-label="TikTok"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5f5e72" stroke-width="2"><path d="M9 12a4 4 0 1 0 4 4V4c.5 2.5 2.5 4 5 4"/></svg></a>
        <a href="#" aria-label="WhatsApp"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5f5e72" stroke-width="2"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5z"/></svg></a>
      </div>
    </div>
  </div>
</footer>

<script>
// mobile nav
(function(){var b=document.getElementById('burger'),l=document.getElementById('navLinks');
if(b&&l){b.addEventListener('click',function(){var o=l.classList.toggle('open');b.setAttribute('aria-expanded',o);});
l.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){l.classList.remove('open');b.setAttribute('aria-expanded',false);});});}})();

// rotating hero word — reinforces "whole ecosystem, not skin-only"
(function(){var words=['kulitmu','wellness-mu','rutinitasmu','formulamu'],i=0,el=document.getElementById('rotword');
if(el){setInterval(function(){i=(i+1)%words.length;el.style.opacity=0;setTimeout(function(){el.textContent=words[i];el.style.opacity=1;},250);},2600);el.style.transition='opacity .25s';}})();

// reveal on scroll
(function(){var els=document.querySelectorAll('.reveal');
if(!('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in');});return;}
var io=new IntersectionObserver(function(en){en.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:0.12,rootMargin:'0px 0px -40px 0px'});
els.forEach(function(e){if(!e.classList.contains('in'))io.observe(e);});})();

// count-up stats
(function(){var done=new WeakSet();var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function fmt(n,s){if(s==='K+'){return Math.round(n/1000)+'K+';}return n+(s||'');}
function run(el){var target=+el.dataset.count,suf=el.dataset.suffix||'';if(reduce){el.textContent=fmt(target,suf);return;}
var start=0,t0=null,dur=1400;function step(ts){if(!t0)t0=ts;var p=Math.min((ts-t0)/dur,1);var e=1-Math.pow(1-p,3);el.textContent=fmt(Math.round(target*e),suf);if(p<1)requestAnimationFrame(step);}requestAnimationFrame(step);}
var io=new IntersectionObserver(function(en){en.forEach(function(e){if(e.isIntersecting&&!done.has(e.target)){done.add(e.target);run(e.target);io.unobserve(e.target);}});},{threshold:0.5});
document.querySelectorAll('.num[data-count]').forEach(function(e){io.observe(e);});})();

// FAQ accordion
(function(){document.querySelectorAll('.faq-item').forEach(function(item){var q=item.querySelector('.faq-q'),a=item.querySelector('.faq-a');
q.addEventListener('click',function(){var open=item.classList.toggle('open');q.setAttribute('aria-expanded',open);a.style.maxHeight=open?a.scrollHeight+'px':null;});});})();

// testimonials carousel
(function(){var track=document.getElementById('ttrack'),dotsWrap=document.getElementById('tdots');
if(!track)return;var n=track.children.length,cur=0,timer;
for(var k=0;k<n;k++){(function(idx){var d=document.createElement('button');d.setAttribute('aria-label','Testimoni '+(idx+1));if(idx===0)d.className='on';d.addEventListener('click',function(){go(idx);reset();});dotsWrap.appendChild(d);})(k);}
function go(i){cur=(i+n)%n;track.style.transform='translateX(-'+(cur*100)+'%)';Array.prototype.forEach.call(dotsWrap.children,function(d,j){d.className=j===cur?'on':'';});}
function reset(){clearInterval(timer);timer=setInterval(function(){go(cur+1);},5000);}
// swipe
var x0=null;track.addEventListener('touchstart',function(e){x0=e.touches[0].clientX;},{passive:true});
track.addEventListener('touchend',function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>40){go(cur+(dx<0?1:-1));reset();}x0=null;},{passive:true});
reset();})();
</script>
</body>
</html>