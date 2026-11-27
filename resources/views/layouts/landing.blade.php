<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'ASTERA - Bergerak bersama relawan')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --g950:#0c2616; --g800:#14502d; --g700:#1d6b3b; --g600:#2b8a4c; --g100:#e6f2ea;
  --ink:#1b2a21; --muted:#5b6a61; --line:#e2e8e4; --bg:#f5f8f6; --white:#fff;
  --sw:264px; --r:14px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:"Plus Jakarta Sans",system-ui,sans-serif;color:var(--ink);background:var(--bg);line-height:1.65}
h1,h2,h3{font-family:Fraunces,Georgia,serif;line-height:1.15;color:var(--g950)}
a{color:inherit}
:focus-visible{outline:3px solid var(--g600);outline-offset:2px}

/* Sidebar */
.sidebar{position:fixed;inset:0 auto 0 0;width:var(--sw);background:var(--white);border-right:1px solid var(--line);display:flex;flex-direction:column;padding:22px 18px 18px;z-index:40;transition:transform .25s;overflow:hidden}
.sidebar nav{flex:1;min-height:0;overflow-y:auto}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;font-family:Fraunces,Georgia,serif;font-weight:700;font-size:1.35rem;color:var(--g950);margin:0 8px 22px}
.brand-mark{width:40px;height:40px;border-radius:12px;background:var(--g700);color:#fff;display:grid;place-items:center;font-size:1.15rem}
.menu{list-style:none;display:flex;flex-direction:column;gap:3px}
.menu a{display:flex;align-items:center;gap:12px;padding:9px 12px;border-radius:10px;text-decoration:none;color:var(--muted);font-weight:500;font-size:.95rem}
.menu a::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--line)}
.menu a:hover,.menu a.on{background:var(--g100);color:var(--g700)}
.menu a:hover::before,.menu a.on::before{background:var(--g600)}
.side-foot{flex-shrink:0;display:grid;gap:8px;padding-top:14px;margin-top:10px;border-top:1px solid var(--line)}
.side-note{font-size:.8rem;color:var(--muted);margin:0 8px 4px}
.side-user{font-weight:600;font-size:.9rem;line-height:1.35;color:var(--g950);margin:0 8px 4px;overflow-wrap:anywhere;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}

/* Tombol */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:11px;font:600 .95rem "Plus Jakarta Sans",sans-serif;text-decoration:none;border:1px solid transparent;cursor:pointer;transition:background .15s}
.btn-primary{background:var(--g700);color:#fff}
.btn-primary:hover{background:var(--g600)}
.btn-ghost{background:#fff;color:var(--g700);border-color:var(--line)}
.btn-ghost:hover{background:var(--g100)}
.btn-light{background:#fff;color:var(--g800)}
.btn-light:hover{background:var(--g100)}

/* Gambar: pakai foto jika ada, kalau tidak jatuh ke gradien */
.photo{background-size:cover;background-position:center}
.ph-hero{background-image:linear-gradient(95deg,rgba(9,38,22,.9) 0%,rgba(9,38,22,.45) 60%,rgba(9,38,22,.2) 100%),var(--img,none),linear-gradient(135deg,#14502d,#3d9a5d)}
.ph-soft{background-image:var(--img,none),linear-gradient(135deg,#cfe6d7,#8cc3a0)}
.ph-mission{background-image:var(--img,none),linear-gradient(160deg,#1d6b3b,#0c2616)}

/* Struktur halaman */
.main{margin-left:var(--sw)}
.wrap{max-width:1040px;margin:0 auto;padding:0 32px}
.section{padding:72px 0}
.section-head{max-width:560px;margin-bottom:34px}
.section-head h2{font-size:2.1rem;margin-bottom:10px}
.section-head p{color:var(--muted)}

/* Hero */
.hero{position:relative;min-height:600px;color:#fff;display:flex;align-items:center}
.hero-in{display:grid;grid-template-columns:1.25fr .75fr;gap:40px;align-items:center;width:100%}
.chip{display:inline-block;font-size:.85rem;font-weight:600;background:rgba(255,255,255,.14);padding:6px 14px;border-radius:99px;margin-bottom:20px}
.hero h1{color:#fff;font-size:3.1rem;margin-bottom:18px}
.hero h1 em{font-style:normal;color:#8ee0a8}
.hero p{max-width:480px;color:#dcebe1;margin-bottom:28px}
.row{display:flex;flex-wrap:wrap;gap:12px}
.steps{background:#fff;color:var(--ink);border-radius:18px;padding:26px;box-shadow:0 18px 40px rgba(0,0,0,.2)}
.steps h3{font-size:1.3rem;margin-bottom:16px}
.steps ol{list-style:none;display:grid;gap:14px;counter-reset:s}
.steps li{counter-increment:s;display:grid;grid-template-columns:30px 1fr;gap:12px;font-size:.92rem;color:var(--muted)}
.steps li::before{content:counter(s);width:30px;height:30px;border-radius:50%;background:var(--g100);color:var(--g700);font-weight:700;display:grid;place-items:center}
.steps li b{display:block;color:var(--ink)}

/* Pencarian cepat */
.finder{position:relative;margin:-48px auto 0;max-width:960px;background:#fff;border-radius:18px;box-shadow:0 16px 40px rgba(12,38,22,.12);padding:24px 26px;z-index:2}
.finder form{display:grid;grid-template-columns:repeat(3,1fr) auto;gap:14px;align-items:end}
.finder label{display:block;font-size:.82rem;font-weight:600;margin-bottom:6px}
.finder select{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:10px;font:inherit;background:#fff;color:var(--ink)}

/* Bidang kegiatan */
.cards{display:grid;grid-template-columns:repeat(5,1fr);gap:16px}
.card{background:#fff;border:1px solid var(--line);border-radius:var(--r);overflow:hidden;display:flex;flex-direction:column}
.card .photo{height:110px}
.card-body{padding:18px 16px 20px;display:flex;flex-direction:column;gap:8px;flex:1}
.tile{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;color:#fff;font-weight:700;margin-top:-36px;border:3px solid #fff}
.card h3{font-size:1.1rem}
.card p{font-size:.88rem;color:var(--muted)}

/* Misi */
.mission{display:grid;grid-template-columns:1fr 1fr;background:var(--g100)}
.mission .photo{min-height:440px}
.mission-body{padding:56px 48px}
.mission-body h2{font-size:2rem;margin-bottom:14px}
.mission-body>p{color:var(--muted);margin-bottom:26px}
.points{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px}
.points h3{font-family:"Plus Jakarta Sans",sans-serif;font-size:.98rem;margin-bottom:4px}
.points p{font-size:.88rem;color:var(--muted)}

/* Angka */
.stats{background:var(--g950);color:#fff;padding:56px 0}
.stats h2{color:#fff;text-align:center;font-size:1.9rem;margin-bottom:34px}
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;text-align:center}
.stat-grid b{display:block;font:700 2.4rem Fraunces,Georgia,serif}
.stat-grid span{color:#b9d3c3;font-size:.92rem}

/* Testimoni */
.quotes{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.quote{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:24px}
.quote p{color:var(--muted);font-size:.95rem;margin-bottom:18px}
.who{display:flex;align-items:center;gap:12px;font-size:.88rem}
.who i{width:38px;height:38px;border-radius:50%;background:var(--g100);color:var(--g700);display:grid;place-items:center;font-style:normal;font-weight:700}
.who small{display:block;color:var(--muted)}

/* Ajakan */
.cta{background:var(--g800);color:#fff;border-radius:22px;padding:48px;display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap}
.cta h2{color:#fff;font-size:1.9rem;margin-bottom:6px}
.cta p{color:#cfe3d6}

/* Footer */
.footer{background:var(--g950);color:#b9d3c3;padding:48px 0 28px;margin-top:72px}
.foot-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1.2fr;gap:32px;font-size:.9rem}
.footer h4{color:#fff;font-size:.95rem;margin-bottom:12px}
.footer ul{list-style:none;display:grid;gap:7px}
.footer a{text-decoration:none}
.footer a:hover{color:#fff}
.copy{border-top:1px solid rgba(255,255,255,.12);margin-top:32px;padding-top:18px;font-size:.82rem}

/* Halaman admin */
.ad-wrap{max-width:1040px;margin:0 auto;padding:36px 32px 60px}
.ad-title{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.ad-title h1{font-size:1.9rem}
.ad-title p{color:var(--muted)}
.ad-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.ad-stat{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:18px 20px}
.ad-stat b{display:block;font:700 2rem Fraunces,Georgia,serif;color:var(--g950);line-height:1.15}
.ad-stat span{color:var(--muted);font-size:.88rem}
.ad-panel{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:22px;margin-bottom:22px}
.ad-panel h2{font-size:1.2rem;margin-bottom:14px}
.ad-scroll{overflow-x:auto}
.ad-table{width:100%;border-collapse:collapse;font-size:.92rem}
.ad-table th{text-align:left;color:var(--muted);font-weight:600;font-size:.78rem;text-transform:uppercase;letter-spacing:.04em;padding:8px 10px;border-bottom:1px solid var(--line);white-space:nowrap}
.ad-table td{padding:12px 10px;border-bottom:1px solid var(--line);vertical-align:top}
.ad-table tr:last-child td{border-bottom:0}
.ad-table small{display:block;color:var(--muted)}
.ad-actions{display:flex;gap:8px;white-space:nowrap}
.btn-sm{padding:7px 14px;font-size:.85rem}
.btn-danger{background:#fff;color:#a3322b;border-color:#f0c9c6}
.btn-danger:hover{background:#fde4e2}
.ad-flash{background:var(--g100);color:var(--g800);border-radius:10px;padding:12px 16px;margin-bottom:18px;font-size:.92rem}
.ad-flash.err{background:#fde4e2;color:#a3322b}
.ad-filter{display:grid;grid-template-columns:1.6fr 1fr auto;gap:12px;align-items:end;margin-bottom:18px}
.ad-form{display:grid;gap:16px;max-width:680px}
.ad-form label,.ad-filter label{display:block;font-weight:600;font-size:.88rem;margin-bottom:6px}
.ad-form input,.ad-form select,.ad-form textarea,.ad-filter input,.ad-filter select{width:100%;padding:11px 14px;border:1px solid var(--line);border-radius:10px;font:inherit;color:var(--ink);background:#fff}
.ad-form textarea{min-height:120px;resize:vertical}
.ad-form input:focus,.ad-form select:focus,.ad-form textarea:focus,.ad-filter input:focus,.ad-filter select:focus{outline:3px solid rgba(43,138,76,.3);border-color:var(--g600)}
.ad-form .err{color:#a3322b;font-size:.84rem;margin-top:4px}
.ad-grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.badge{display:inline-block;font-size:.75rem;font-weight:700;padding:4px 11px;border-radius:99px;white-space:nowrap}
.badge-dibuka{background:var(--g100);color:var(--g700)}
.badge-ditutup{background:#fdf0d5;color:#8a5a00}
.badge-selesai{background:#ececec;color:#555}
.badge-penuh{background:#fde4e2;color:#a3322b}
@media (max-width:900px){.ad-wrap{padding:24px 18px 50px}.ad-stats{grid-template-columns:repeat(2,1fr)}.ad-grid2,.ad-filter{grid-template-columns:1fr}}

/* Mobile: sidebar jadi menu geser */
.topbar,.scrim{display:none}
#nav-toggle{position:absolute;opacity:0;pointer-events:none}
@media (max-width:1100px){
  .cards{grid-template-columns:repeat(3,1fr)}
  .hero-in{grid-template-columns:1fr}
  .steps{max-width:420px}
}
@media (max-width:900px){
  .sidebar{transform:translateX(-100%)}
  #nav-toggle:checked ~ .sidebar{transform:none;box-shadow:0 0 40px rgba(0,0,0,.25)}
  #nav-toggle:checked ~ .scrim{display:block;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:35}
  #nav-toggle:focus-visible ~ .topbar label{outline:3px solid var(--g600)}
  .topbar{display:flex;position:sticky;top:0;z-index:30;background:#fff;border-bottom:1px solid var(--line);padding:12px 18px;justify-content:space-between;align-items:center}
  .topbar .brand{margin:0;font-size:1.15rem}
  .topbar label{cursor:pointer;font-weight:600;color:var(--g700);padding:8px 12px;border:1px solid var(--line);border-radius:10px}
  .main{margin-left:0}
  .wrap{padding:0 20px}
  .hero{min-height:0;padding:56px 0}
  .hero h1{font-size:2.3rem}
  .finder{margin:-30px 16px 0}
  .finder form{grid-template-columns:1fr}
  .cards{grid-template-columns:repeat(2,1fr)}
  .mission,.points,.quotes,.foot-grid{grid-template-columns:1fr}
  .mission .photo{min-height:260px}
  .mission-body{padding:36px 22px}
  .stat-grid{grid-template-columns:repeat(2,1fr)}
  .cta{padding:30px 24px}
}
@media (max-width:520px){ .cards{grid-template-columns:1fr} }
@media (prefers-reduced-motion:reduce){ html{scroll-behavior:auto} .sidebar{transition:none} }
</style>
@stack('styles')
</head>
<body class="@yield('body_class')">

<input type="checkbox" id="nav-toggle" aria-label="Buka menu">

<div class="topbar">
  <a class="brand" href="{{ url('/') }}"><span class="brand-mark">A</span>ASTERA</a>
  <label for="nav-toggle">Menu</label>
</div>
<label class="scrim" for="nav-toggle"></label>

<aside class="sidebar">
  <a class="brand" href="{{ url('/') }}"><span class="brand-mark">A</span>ASTERA</a>

  <nav>
    <ul class="menu">
      <li><a class="{{ request()->is('/') ? 'on' : '' }}" href="{{ url('/') }}">Beranda</a></li>
      @auth
        @if (auth()->user()->role === 'admin')
          <li><a class="{{ request()->is('admin/dashboard') ? 'on' : '' }}" href="{{ url('/admin/dashboard') }}">Dashboard admin</a></li>
          <li><a class="{{ request()->is('admin/kegiatan*') ? 'on' : '' }}" href="{{ url('/admin/kegiatan') }}">Kelola kegiatan</a></li>
        @else
          <li><a class="{{ request()->is('kegiatan') ? 'on' : '' }}" href="{{ url('/kegiatan') }}">Daftar kegiatan</a></li>
        @endif
      @endauth
      <li><a href="{{ url('/') }}#bidang">Bidang kegiatan</a></li>
      <li><a href="{{ url('/') }}#tentang">Tentang kami</a></li>
      <li><a href="{{ url('/') }}#dampak">Dampak</a></li>
      <li><a href="{{ url('/') }}#cerita">Cerita relawan</a></li>
      <li><a href="#kontak">Kontak</a></li>
    </ul>
  </nav>

  <div class="side-foot">
    @auth
      <p class="side-note">Masuk sebagai</p>
      <p class="side-user">{{ auth()->user()->name }}</p>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-primary" type="submit" style="width:100%">Keluar</button>
      </form>
    @else
      <p class="side-note">Sudah punya akun?</p>
      <a class="btn btn-ghost" href="{{ route('login') }}">Masuk</a>
      <a class="btn btn-primary" href="{{ route('register') }}">Daftar sebagai relawan</a>
    @endauth
  </div>
</aside>

<div class="main">
  @yield('content')

@hasSection('hide_footer')
@else
  <footer class="footer" id="kontak">
    <div class="wrap">
      <div class="foot-grid">
        <div>
          <a class="brand" href="{{ url('/') }}" style="color:#fff;margin:0 0 12px"><span class="brand-mark">A</span>ASTERA</a>
          <p>Platform yang mempertemukan relawan dengan kegiatan sosial yang membutuhkan tenaga dan waktu mereka.</p>
        </div>
        <div>
          <h4>Jelajahi</h4>
          <ul>
            <li><a href="{{ url('/') }}#bidang">Bidang kegiatan</a></li>
            <li><a href="{{ url('/') }}#tentang">Tentang kami</a></li>
            <li><a href="{{ url('/') }}#cerita">Cerita relawan</a></li>
          </ul>
        </div>
        <div>
          <h4>Akun</h4>
          <ul>
            <li><a href="{{ route('login') }}">Masuk</a></li>
            <li><a href="{{ route('register') }}">Daftar relawan</a></li>
          </ul>
        </div>
        <div>
          <h4>Hubungi kami</h4>
          <ul>
            <li>Jember, Jawa Timur</li>
            <li>halo@astera.test</li>
            <li>Senin - Jumat, 08.00 - 16.00</li>
          </ul>
        </div>
      </div>
      <p class="copy">&copy; {{ date('Y') }} ASTERA. Seluruh hak dilindungi.</p>
    </div>
  </footer>
@endif
</div>

@hasSection('overlay')
  <style>
body.has-overlay{overflow:hidden}
.auth-overlay{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:16px;overflow:auto;background:rgba(8,32,18,.4);-webkit-backdrop-filter:blur(7px);backdrop-filter:blur(7px)}
.auth-backdrop{position:absolute;inset:0}
.auth-card{position:relative;width:100%;max-width:860px;min-height:0;display:grid;grid-template-columns:1.05fr .95fr;border-radius:28px;overflow:hidden;color:#fff;
  background:rgba(18,72,42,.66);-webkit-backdrop-filter:blur(22px) saturate(1.2);backdrop-filter:blur(22px) saturate(1.2);
  border:1px solid rgba(255,255,255,.24);box-shadow:0 30px 70px rgba(0,0,0,.35)}
.auth-card .shape{position:absolute;inset:0;width:100%;height:100%}
.auth-close{position:absolute;top:14px;right:16px;z-index:3;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:1.5rem;line-height:1;text-decoration:none;background:rgba(255,255,255,.12)}
.auth-close:hover{background:rgba(255,255,255,.22)}

/* Kiri (kaca putih) */
.auth-left{position:relative;z-index:1;display:flex;flex-direction:column;padding:24px 28px;color:var(--ink)}
.auth-card .art{flex:1;display:grid;place-items:center;padding:10px 0}
.auth-card .art svg{width:100%;max-width:260px;height:auto}
.auth-card .left-foot{font-size:.8rem;color:#4f5f56}
.auth-card .left-foot a{color:var(--g700);font-weight:600}

/* Kanan (kaca hijau) */
.auth-right{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:center;padding:28px 38px 26px 32px}
.auth-card h1{font-family:Fraunces,Georgia,serif;font-size:1.9rem;line-height:1.1;margin-bottom:4px;color:#fff}
.auth-card .sub{color:#d3e5da;font-size:.9rem;margin-bottom:16px}
.auth-card .field{margin-bottom:11px}
.auth-card label{display:block;font-weight:600;font-size:.88rem;margin-bottom:6px;color:#f0f7f2}
.auth-card input[type=text],.auth-card input[type=email],.auth-card input[type=tel],.auth-card input[type=password]{width:100%;padding:10px 16px;border-radius:99px;border:1px solid rgba(255,255,255,.12);background:rgba(5,25,14,.45);color:#fff;font:inherit;font-size:.95rem}
.auth-card input::placeholder{color:#a9c4b3}
.auth-card input:focus{outline:none;border-color:#8ee0a8;box-shadow:0 0 0 3px rgba(142,224,168,.28)}
.auth-card .err{color:#ffc2bd;font-size:.84rem;margin-top:5px;padding-left:6px}
.auth-card .alert{background:rgba(224,100,92,.22);border:1px solid rgba(255,180,174,.45);color:#ffe0dd;border-radius:12px;padding:10px 14px;font-size:.9rem;margin-bottom:16px}
.auth-card .check{display:flex;align-items:center;gap:8px;font-size:.88rem;margin:0 0 14px}
.auth-card .check input{width:17px;height:17px;accent-color:#6cc28c}
.auth-card .check label{margin:0;font-weight:500;color:#e6f2ea}
.auth-card .btn-main,.auth-card .btn-google{display:flex;justify-content:center;align-items:center;width:100%;padding:11px;border-radius:99px;font:700 .92rem "Plus Jakarta Sans",sans-serif;cursor:pointer;text-decoration:none}
.auth-card .btn-main{background:#6cc28c;color:var(--g950);border:0}
.auth-card .btn-main:hover{background:#86d6a3}
.auth-card .or{display:flex;align-items:center;gap:12px;color:#c4d8cb;font-size:.8rem;margin:12px 0}
.auth-card .or::before,.auth-card .or::after{content:"";flex:1;height:1px;background:rgba(255,255,255,.22)}
.auth-card .btn-google{background:rgba(255,255,255,.06);color:#fff;border:1px solid rgba(255,255,255,.4)}
.auth-card .btn-google:hover{background:rgba(255,255,255,.14)}
.auth-card .switch{text-align:center;margin-top:14px;font-size:.88rem;color:#e6f2ea}
.auth-card .switch a{color:#9fe8b7;font-weight:600}
.auth-card .two{display:grid;grid-template-columns:1fr 1fr;gap:12px}

@media (max-width:860px){
  .auth-overlay{padding:10px;place-items:start center}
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
@endif

</body>
</html>
