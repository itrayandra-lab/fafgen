<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
:root { --green: #a57c36; --green-d: #8a6620; --pink: #c9a45c; --ink: #17140f; --muted: #5f5e72; --line: #e7e8f1; --surface: #f6f7fb; }
body { font-family: 'Inter', sans-serif; background: var(--surface); color: var(--ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
.box { width: 100%; max-width: 420px; background: #fff; border: 1px solid var(--line); border-radius: 18px; padding: 32px 28px; box-shadow: 0 12px 40px rgba(20,20,31,0.06); }
.logo { display: inline-flex; align-items: center; gap: 8px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 18px; color: var(--ink); text-decoration: none; margin-bottom: 22px; }
.logo .dot { width: 12px; height: 12px; border-radius: 50%; background: linear-gradient(135deg, var(--green), var(--pink)); }
h2 { font-family: 'Space Grotesk', sans-serif; font-size: 24px; margin-bottom: 8px; }
.sub { font-size: 14px; line-height: 1.6; color: var(--muted); margin-bottom: 22px; }
.alert { background: #fff0f4; border: 1px solid rgba(255,92,157,0.3); border-radius: 12px; padding: 13px 16px; margin-bottom: 20px; font-size: 13px; line-height: 1.5; color: #c0215a; }
.alert.success { background: #f8f1de; border-color: rgba(165,124,54,0.3); color: var(--green-d); }
.field { margin-bottom: 18px; }
.field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; }
.field input { width: 100%; padding: 13px 16px; font-size: 14.5px; font-family: inherit; border: 1.5px solid var(--line); border-radius: 12px; outline: none; }
.field input:focus { border-color: var(--green); box-shadow: 0 0 0 4px rgba(165,124,54,0.12); }
.btn-submit { width: 100%; padding: 14px; border: 0; border-radius: 12px; cursor: pointer; font-size: 15px; font-weight: 600; font-family: inherit; color: #fff; background: linear-gradient(110deg, var(--green) 0%, #cfa95e 50%, var(--pink) 100%); box-shadow: 0 8px 24px rgba(165,124,54,0.3); }
.back { margin-top: 20px; text-align: center; font-size: 13.5px; }
.back a { color: var(--green-d); font-weight: 600; text-decoration: none; }
.hint { margin-top: 12px; text-align: center; font-size: 12.5px; color: var(--muted); }
</style>
