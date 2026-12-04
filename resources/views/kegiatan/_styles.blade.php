@once
<style>
.kg-hero{padding:145px 28px 76px;background:radial-gradient(circle at 85% 15%,rgba(233,196,106,.15),transparent 28%),linear-gradient(135deg,#0d2f1f,#04150e 72%);border-bottom:1px solid var(--line)}
.kg-hero-in{max-width:1120px;margin:auto}.kg-eyebrow{display:inline-flex;color:var(--gold);font-size:.75rem;font-weight:700;letter-spacing:.13em;text-transform:uppercase;margin-bottom:15px}
.kg-hero h1{font-size:clamp(2.3rem,5vw,3.7rem);margin-bottom:14px}.kg-hero p{color:var(--muted);max-width:650px}
.kg-wrap{max-width:1120px;margin:-28px auto 0;padding:0 28px 80px;position:relative}.kg-summary{display:flex;justify-content:space-between;gap:14px;align-items:center;flex-wrap:wrap;margin:34px 0 18px;color:var(--muted);font-size:.9rem}
.kg-summary strong{color:var(--gold);font-size:1.15rem}.kg-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.kg-card{background:linear-gradient(155deg,#0d2f1f,#081e14);border:1px solid var(--line);border-radius:20px;padding:23px;display:flex;flex-direction:column;gap:13px;min-width:0;transition:transform .25s,border-color .25s}
.kg-card:hover{transform:translateY(-4px);border-color:var(--line2)}.kg-card-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
.kg-card h2{font-size:1.25rem;margin-bottom:5px}.kg-by{font-size:.78rem;color:var(--muted)}.kg-field{font-size:.7rem;color:var(--gold);font-weight:700;text-transform:uppercase;letter-spacing:.08em}
.kg-badge{flex-shrink:0;border-radius:99px;padding:5px 10px;font-size:.68rem;font-weight:700;white-space:nowrap;background:rgba(142,224,168,.13);color:#a6e9b8;border:1px solid rgba(142,224,168,.2)}
.kg-badge.full{background:rgba(255,180,173,.12);color:#ffb4ad;border-color:rgba(255,180,173,.25)}.kg-badge.closed{background:rgba(233,196,106,.12);color:var(--gold);border-color:var(--line2)}.kg-badge.done{background:rgba(255,255,255,.08);color:#c4cec6}
.kg-desc{color:#c1d1c5;font-size:.86rem;line-height:1.7}.kg-meta{display:grid;gap:7px;list-style:none;padding:13px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line);font-size:.8rem;color:var(--muted)}.kg-meta b{display:inline-block;min-width:72px;color:#edf3ed}
.kg-quota{margin-top:auto}.kg-quota small{display:flex;justify-content:space-between;color:var(--muted);font-size:.75rem;margin-bottom:8px}.kg-bar{height:7px;border-radius:99px;background:rgba(255,255,255,.1);overflow:hidden}.kg-bar i{height:100%;display:block;background:var(--gold);border-radius:99px}.kg-bar i.full{background:#e27c75}
.kg-empty{padding:55px 24px;border:1px dashed var(--line2);border-radius:20px;text-align:center;background:rgba(10,36,24,.5)}.kg-empty h2{font-size:1.45rem;margin-bottom:8px}.kg-empty p{color:var(--muted);font-size:.9rem}
.kg-filter{max-width:1120px;margin:-28px auto 0;padding:0 28px;position:relative}.kg-filter form{display:grid;grid-template-columns:1.3fr 1fr 1fr 1fr auto;gap:12px;align-items:end;padding:20px;background:#0a2418;border:1px solid var(--line2);border-radius:18px;box-shadow:0 20px 50px rgba(0,0,0,.25)}
.kg-filter label{display:block;font-size:.73rem;color:var(--muted);margin-bottom:6px}.kg-filter input,.kg-filter select{width:100%;height:45px;border:1px solid var(--line);border-radius:11px;background:#04150e;color:var(--text);padding:0 12px;font:inherit;font-size:.82rem;min-width:0}.kg-filter option{background:#0a2418}
.kg-result-note{margin:28px 0 16px;color:var(--muted);font-size:.85rem}.kg-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
@media(max-width:900px){.kg-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kg-filter form{grid-template-columns:repeat(2,minmax(0,1fr))}.kg-filter form .btn{width:100%}}
@media(max-width:600px){.kg-hero{padding:120px 20px 65px}.kg-wrap,.kg-filter{padding-left:18px;padding-right:18px}.kg-grid{grid-template-columns:1fr}.kg-filter form{grid-template-columns:1fr}.kg-summary{align-items:flex-start;flex-direction:column}}
</style>
@endonce