<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'ASTERA')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--g950:#0c2616;--g800:#14502d;--g700:#1d6b3b;--g600:#2b8a4c;--mint:#8ee0a8;--ink:#1b2a21}
*{box-sizing:border-box;margin:0;padding:0}
body{min-height:100vh;display:grid;place-items:center;padding:28px 16px;font-family:"Plus Jakarta Sans",system-ui,sans-serif;color:#fff;line-height:1.6;
  background:
    radial-gradient(circle at 12% 18%,rgba(142,224,168,.14) 0 90px,transparent 91px),
    radial-gradient(circle at 88% 82%,rgba(142,224,168,.12) 0 150px,transparent 151px),
    radial-gradient(circle at 78% 10%,rgba(142,224,168,.08) 0 60px,transparent 61px),
    var(--g950)}
:focus-visible{outline:3px solid var(--mint);outline-offset:2px}

.shell{position:relative;width:100%;max-width:1040px;min-height:620px;border-radius:28px;overflow:hidden;background:var(--g800);display:grid;grid-template-columns:1.05fr .95fr;box-shadow:0 30px 70px rgba(0,0,0,.35)}
.shape{position:absolute;inset:0;width:100%;height:100%}

/* Kiri */
.left{position:relative;z-index:1;display:flex;flex-direction:column;padding:30px 34px;color:var(--ink)}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;font-family:Fraunces,Georgia,serif;font-weight:700;font-size:1.35rem;color:var(--g950)}
.brand-mark{width:40px;height:40px;border-radius:12px;background:var(--g700);color:#fff;display:grid;place-items:center;font-size:1.15rem}
.art{flex:1;display:grid;place-items:center;padding:10px 0}
.art svg{width:100%;max-width:340px;height:auto}
.left-foot{font-size:.8rem;color:#5b6a61}
.left-foot a{color:var(--g700);font-weight:600}

/* Kanan */
.right{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:center;padding:40px 52px 40px 44px}
.right h1{font-family:Fraunces,Georgia,serif;font-size:2.3rem;line-height:1.1;margin-bottom:6px}
.sub{color:#b9d3c3;font-size:.95rem;margin-bottom:22px}
.field{margin-bottom:15px}
label{display:block;font-weight:600;font-size:.88rem;margin-bottom:6px;color:#e6f2ea}
input[type=text],input[type=email],input[type=tel],input[type=password]{width:100%;padding:13px 18px;border-radius:99px;border:1px solid transparent;background:rgba(5,25,14,.5);color:#fff;font:inherit;font-size:.95rem}
input::placeholder{color:#93b3a0}
input:focus{outline:none;border-color:var(--mint);box-shadow:0 0 0 3px rgba(142,224,168,.25)}
.err{color:#ffb4ae;font-size:.84rem;margin-top:5px;padding-left:6px}
.alert{background:rgba(224,100,92,.18);border:1px solid rgba(255,180,174,.4);color:#ffd5d1;border-radius:12px;padding:10px 14px;font-size:.9rem;margin-bottom:16px}
.check{display:flex;align-items:center;gap:8px;font-size:.88rem;color:#d3e5da;margin:2px 0 18px}
.check input{width:17px;height:17px;accent-color:#6cc28c}
.check label{margin:0;font-weight:500;color:inherit}
.btn-main,.btn-google{display:flex;justify-content:center;align-items:center;width:100%;padding:13px;border-radius:99px;font:700 .95rem "Plus Jakarta Sans",sans-serif;cursor:pointer;text-decoration:none}
.btn-main{background:#6cc28c;color:var(--g950);border:0}
.btn-main:hover{background:#86d6a3}
.or{display:flex;align-items:center;gap:12px;color:#93b3a0;font-size:.82rem;margin:16px 0}
.or::before,.or::after{content:"";flex:1;height:1px;background:rgba(255,255,255,.18)}
.btn-google{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.35)}
.btn-google:hover{background:rgba(255,255,255,.08)}
.switch{text-align:center;margin-top:20px;font-size:.9rem;color:#d3e5da}
.switch a{color:var(--mint);font-weight:600}
.two{display:grid;grid-template-columns:1fr 1fr;gap:12px}

@media (max-width:860px){
  body{padding:0;place-items:stretch}
  .shell{grid-template-columns:1fr;border-radius:0;min-height:100vh;box-shadow:none}
  .shape,.art,.left-foot{display:none}
  .left{background:#fff;padding:16px 22px}
  .right{padding:30px 22px 40px}
  .two{grid-template-columns:1fr}
}
</style>
</head>
<body>
<main class="shell">
  <svg class="shape" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 0H48C56 22 40 44 50 62C56 76 47 90 44 100H0Z" fill="#fff"/>
  </svg>

  <section class="left">
    <a class="brand" href="{{ url('/') }}"><span class="brand-mark">A</span>ASTERA</a>

    <div class="art">
      <svg viewBox="0 0 320 260" role="img" aria-label="Tunas yang tumbuh dengan hati di atasnya">
        <ellipse cx="160" cy="130" rx="150" ry="118" fill="#e3f1e8"/>
        <ellipse cx="160" cy="132" rx="104" ry="86" fill="#cfe6d7"/>
        <circle cx="62" cy="70" r="14" fill="#fff" opacity=".7"/>
        <circle cx="262" cy="96" r="10" fill="#fff" opacity=".7"/>
        <circle cx="236" cy="200" r="16" fill="#fff" opacity=".6"/>
        <circle cx="90" cy="214" r="8" fill="#fff" opacity=".7"/>
        <path d="M66 208Q160 164 254 208Z" fill="#1d6b3b"/>
        <path d="M160 190V118" stroke="#14502d" stroke-width="6" stroke-linecap="round" fill="none"/>
        <path d="M160 142C130 142 112 124 110 102C136 102 158 116 160 142Z" fill="#2b8a4c"/>
        <path d="M160 128C188 128 206 110 208 88C182 88 162 102 160 128Z" fill="#3aa062"/>
        <path d="M160 104C140 90 134 76 144 66C152 59 160 64 160 72C160 64 168 59 176 66C186 76 180 90 160 104Z" fill="#e0645c"/>
      </svg>
    </div>

    <p class="left-foot">&copy; {{ date('Y') }} ASTERA. <a href="{{ url('/') }}">Kembali ke beranda</a></p>
  </section>

  <section class="right">
    @yield('form')
  </section>
</main>
</body>
</html>
