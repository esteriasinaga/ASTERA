<style>
body.has-overlay{overflow:hidden}
.auth-overlay{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:24px;overflow:auto;background:rgba(8,32,18,.4);-webkit-backdrop-filter:blur(7px);backdrop-filter:blur(7px)}
.auth-backdrop{position:absolute;inset:0}
.auth-card{position:relative;width:100%;max-width:980px;min-height:600px;display:grid;grid-template-columns:1.05fr .95fr;border-radius:28px;overflow:hidden;color:#fff;
  background:rgba(18,72,42,.66);-webkit-backdrop-filter:blur(22px) saturate(1.2);backdrop-filter:blur(22px) saturate(1.2);
  border:1px solid rgba(255,255,255,.24);box-shadow:0 30px 70px rgba(0,0,0,.35)}
.auth-card .shape{position:absolute;inset:0;width:100%;height:100%}
.auth-close{position:absolute;top:16px;right:18px;z-index:3;width:38px;height:38px;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:1.5rem;line-height:1;text-decoration:none;background:rgba(255,255,255,.12)}
.auth-close:hover{background:rgba(255,255,255,.22)}

/* Kiri (kaca putih) */
.auth-left{position:relative;z-index:1;display:flex;flex-direction:column;padding:30px 34px;color:var(--ink)}
.auth-card .art{flex:1;display:grid;place-items:center;padding:10px 0}
.auth-card .art svg{width:100%;max-width:330px;height:auto}
.auth-card .left-foot{font-size:.8rem;color:#4f5f56}
.auth-card .left-foot a{color:var(--g700);font-weight:600}

/* Kanan (kaca hijau) */
.auth-right{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:center;padding:44px 52px 40px 44px}
.auth-card h1{font-family:Fraunces,Georgia,serif;font-size:2.3rem;line-height:1.1;margin-bottom:6px;color:#fff}
.auth-card .sub{color:#d3e5da;font-size:.95rem;margin-bottom:22px}
.auth-card .field{margin-bottom:15px}
.auth-card label{display:block;font-weight:600;font-size:.88rem;margin-bottom:6px;color:#f0f7f2}
.auth-card input[type=text],.auth-card input[type=email],.auth-card input[type=tel],.auth-card input[type=password]{width:100%;padding:13px 18px;border-radius:99px;border:1px solid rgba(255,255,255,.12);background:rgba(5,25,14,.45);color:#fff;font:inherit;font-size:.95rem}
.auth-card input::placeholder{color:#a9c4b3}
.auth-card input:focus{outline:none;border-color:#8ee0a8;box-shadow:0 0 0 3px rgba(142,224,168,.28)}
.auth-card .err{color:#ffc2bd;font-size:.84rem;margin-top:5px;padding-left:6px}
.auth-card .alert{background:rgba(224,100,92,.22);border:1px solid rgba(255,180,174,.45);color:#ffe0dd;border-radius:12px;padding:10px 14px;font-size:.9rem;margin-bottom:16px}
.auth-card .check{display:flex;align-items:center;gap:8px;font-size:.88rem;margin:2px 0 18px}
.auth-card .check input{width:17px;height:17px;accent-color:#6cc28c}
.auth-card .check label{margin:0;font-weight:500;color:#e6f2ea}
.auth-card .btn-main,.auth-card .btn-google{display:flex;justify-content:center;align-items:center;width:100%;padding:13px;border-radius:99px;font:700 .95rem "Plus Jakarta Sans",sans-serif;cursor:pointer;text-decoration:none}
.auth-card .btn-main{background:#6cc28c;color:var(--g950);border:0}
.auth-card .btn-main:hover{background:#86d6a3}
.auth-card .or{display:flex;align-items:center;gap:12px;color:#c4d8cb;font-size:.82rem;margin:16px 0}
.auth-card .or::before,.auth-card .or::after{content:"";flex:1;height:1px;background:rgba(255,255,255,.22)}
.auth-card .btn-google{background:rgba(255,255,255,.06);color:#fff;border:1px solid rgba(255,255,255,.4)}
.auth-card .btn-google:hover{background:rgba(255,255,255,.14)}
.auth-card .switch{text-align:center;margin-top:20px;font-size:.9rem;color:#e6f2ea}
.auth-card .switch a{color:#9fe8b7;font-weight:600}
.auth-card .two{display:grid;grid-template-columns:1fr 1fr;gap:12px}

@media (max-width:860px){
  .auth-overlay{padding:12px;place-items:start center}
  .auth-card{grid-template-columns:1fr;min-height:0;border-radius:22px}
  .auth-card .shape,.auth-card .art,.auth-card .left-foot{display:none}
  .auth-left{background:rgba(255,255,255,.9);padding:16px 22px}
  .auth-right{padding:28px 22px 34px}
  .auth-card .two{grid-template-columns:1fr}
}
</style>

<div class="auth-overlay" role="dialog" aria-modal="true" aria-label="@yield('title')">
  <a class="auth-backdrop" href="{{ url('/') }}" aria-label="Tutup dan kembali ke beranda"></a>

  <div class="auth-card">
    <a class="auth-close" href="{{ url('/') }}" aria-label="Tutup">&times;</a>

    <svg class="shape" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 0H48C56 22 40 44 50 62C56 76 47 90 44 100H0Z" fill="#fff" fill-opacity=".9"/>
    </svg>

    <section class="auth-left">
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

    <section class="auth-right">
      @yield('overlay')
    </section>
  </div>
</div>
