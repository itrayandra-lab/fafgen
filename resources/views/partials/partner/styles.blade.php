{{-- Gaya bersama dashboard affiliate & distributor --}}
<style>
.dx-card{background:var(--surface);border-radius:16px;padding:16px;margin-bottom:14px;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.dx-title{font-weight:800;font-size:15px;margin-bottom:4px;color:var(--text)}
.dx-hint{font-size:12px;color:var(--text-soft);line-height:1.6;margin:0 0 12px}
.dx-hero{background:linear-gradient(135deg,var(--primary),#0f766e);color:#fff;border-radius:18px;padding:18px;margin-bottom:14px}
.dx-hero .label{font-size:12px;opacity:.9}
.dx-hero .amount{font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:30px;margin:2px 0 6px;line-height:1.15}
.dx-hero .formula{font-size:12px;opacity:.95;line-height:1.6}
.dx-split{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
.dx-split>div{background:rgba(255,255,255,.14);border-radius:12px;padding:10px 12px}
.dx-split small{display:block;font-size:11px;opacity:.9;line-height:1.4}
.dx-split b{display:block;font-size:14px;margin-top:2px}
.dx-split em{display:block;font-style:normal;font-size:11px;opacity:.9;margin-top:2px}
.dx-note{font-size:11px;opacity:.9;margin-top:12px;line-height:1.6}
.dx-tiers{display:grid;grid-template-columns:repeat(auto-fit,minmax(88px,1fr));gap:8px;margin:10px 0 14px}
.dx-tier{border:2px solid var(--border);border-radius:12px;padding:10px 6px;text-align:center;background:var(--bg)}
.dx-tier.reached{border-color:#a7f3d0;background:#f8f1de}
.dx-tier.current{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(165,124,54,.18)}
.dx-tier .n{font-size:12px;font-weight:700;color:var(--text)}
.dx-tier .r{font-size:18px;font-weight:800;color:var(--primary)}
.dx-tier .m{font-size:10px;color:var(--text-soft);line-height:1.4}
.dx-tier .you{display:inline-block;margin-top:3px;font-size:10px;font-weight:700;color:#fff;background:var(--primary);border-radius:99px;padding:1px 8px}
.dx-bar{height:10px;background:var(--border);border-radius:10px;overflow:hidden}
.dx-bar>i{display:block;height:100%;background:linear-gradient(90deg,#fbbf24,#a57c36);border-radius:10px}
.dx-callout{border-radius:12px;padding:12px 14px;font-size:13px;line-height:1.6;margin-top:12px}
.dx-callout.info{background:#f8f1de;color:#1e3a8a}
.dx-callout.good{background:#f8f1de;color:#065f46}
.dx-callout.warn{background:#fffbeb;color:#92400e}
.dx-row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px}
.dx-row:last-child{border-bottom:none}
.dx-row .sub{font-size:11px;color:var(--text-soft)}
.dx-badge{display:inline-block;font-size:11px;font-weight:700;padding:3px 9px;border-radius:99px;white-space:nowrap}
.dx-badge.pending{background:#fef3c7;color:#92400e}
.dx-badge.approved{background:#f3e9cf;color:#765717}
.dx-badge.paid{background:#dcfce7;color:#166534}
.dx-badge.failed{background:#fee2e2;color:#991b1b}
.dx-copy{display:flex;gap:8px;flex-wrap:wrap}
.dx-copy input{flex:1;min-width:140px;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;background:var(--bg);color:var(--text);outline:none}
.dx-btn{padding:10px 14px;border:none;border-radius:10px;font-weight:700;font-size:13px;cursor:pointer;color:#fff;background:var(--primary);white-space:nowrap}
.dx-btn.wa{background:#25d366}
.dx-select{width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;background:var(--bg);color:var(--text);margin:8px 0}
.dx-sub{font-size:12px;font-weight:700;margin:14px 0 4px;color:var(--text)}
.dx-card.invite{border:1.5px solid #c4b5fd;background:#faf5ff}
details.dx-how summary{cursor:pointer;font-weight:800;font-size:14px;color:var(--text)}
details.dx-how ul{margin:10px 0 0 18px;padding:0;font-size:13px;line-height:1.7;color:var(--text-soft)}
.dx-empty{text-align:center;padding:18px 8px;font-size:13px;color:var(--text-soft);line-height:1.6}
</style>
