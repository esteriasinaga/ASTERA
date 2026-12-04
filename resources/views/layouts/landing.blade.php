<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="dark">
<title>@yield('title', 'ASTERA - Bergerak bersama relawan')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ASTERA: hijau hutan gelap, aksen emas, judul serif */
/* Cookie Banner */
.cookie-banner {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: calc(100% - 40px);
    max-width: 900px;
    background: #ffffff;
    padding: 22px 25px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    border: 1px solid #eeeeee;
}

.cookie-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.cookie-text {
    flex: 1;
}

.cookie-text strong {
    font-size: 16px;
    color: #222;
}

.cookie-text p {
    font-size: 13px;
    color: #666;
    margin: 7px 0 0;
    line-height: 1.5;
}

.cookie-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.cookie-actions form {
    margin: 0;
}

.cookie-btn {
    border: none;
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.cookie-btn.accept {
    background: #16834a;
    color: white;
}

.cookie-btn.reject {
    background: #eeeeee;
    color: #333;
}

.cookie-btn.settings {
    background: white;
    color: #16834a;
    border: 1px solid #16834a;
}

.cookie-settings {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #eeeeee;
}

.cookie-settings h4 {
    margin: 0 0 5px;
}

.cookie-settings p {
    font-size: 13px;
    color: #666;
}

.cookie-option {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eeeeee;
}

.cookie-option strong,
.cookie-option small {
    display: block;
}

.cookie-option small {
    color: #777;
    margin-top: 4px;
}

.cookie-option input {
    width: 18px;
    height: 18px;
    accent-color: #16834a;
}

.cookie-reopen {
    position: fixed;
    bottom: 15px;
    left: 15px;
    z-index: 9998;
    padding: 9px 13px;
    border: 1px solid #16834a;
    border-radius: 20px;
    background: white;
    color: #16834a;
    font-size: 12px;
    cursor: pointer;
}

@media (max-width: 700px) {
    .cookie-content {
        flex-direction: column;
        align-items: stretch;
    }

    .cookie-actions {
        flex-direction: column;
    }

    .cookie-actions form,
    .cookie-actions button {
        width: 100%;
    }

    .cookie-actions form button {
        width: 100%;
    }
}
:root{
  --bg:#04150e; --panel:#0a2418; --panel2:#0d2f1f; --forest:#1b5a37; --forest2:#14472a; --olive:#6b7b3a;
  --gold:#e9c46a; --gold2:#f3d68a; --on-gold:#1d2a08;
  --text:#f2f6ef; --muted:#a9c0b0; --line:rgba(255,255,255,.1); --line2:rgba(233,196,106,.35);
  --ok:#8ee0a8; --bad:#ffb4ad;
  --serif:"Playfair Display",Georgia,"Times New Roman",serif;
  --sans:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",sans-serif;
  --r:22px; --ease:cubic-bezier(.16,1,.3,1);
  /* nama lama, dipakai oleh halaman admin */
  --g950:var(--bg); --g800:var(--forest2); --g700:var(--gold); --g600:var(--gold); --g100:var(--panel2);
  --ink:var(--text); --white:#fff;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;color-scheme:dark;scrollbar-color:#2a5a3e var(--bg);scrollbar-width:thin}
body{font-family:var(--sans);color:var(--text);background:var(--bg);line-height:1.65;-webkit-font-smoothing:antialiased;overflow-x:hidden}
h1,h2,h3{font-family:var(--serif);font-weight:500;line-height:1.15;color:var(--text);text-wrap:balance}
a{color:inherit}
::selection{background:var(--gold);color:var(--on-gold)}
:focus-visible{outline:2px solid var(--gold);outline-offset:3px;border-radius:6px}
::-webkit-scrollbar{width:10px}::-webkit-scrollbar-track{background:var(--bg)}::-webkit-scrollbar-thumb{background:#244d37;border-radius:9px;border:2px solid var(--bg)}
.ic{width:1.15em;height:1.15em;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;flex:none}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)}

/* Tombol */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:13px 26px;border-radius:99px;font:600 .9rem var(--sans);text-decoration:none;border:1px solid transparent;cursor:pointer;transition:transform .2s var(--ease),background .2s,border-color .2s,color .2s}
.btn:active{transform:scale(.97)}
.btn-primary{background:var(--gold);color:var(--on-gold)}
.btn-primary:hover{background:var(--gold2)}
.btn-ghost,.btn-light{background:transparent;color:var(--text);border-color:rgba(255,255,255,.4)}
.btn-ghost:hover,.btn-light:hover{border-color:var(--gold);color:var(--gold)}
.btn-danger{background:transparent;color:var(--bad);border-color:rgba(255,180,173,.4)}
.btn-danger:hover{background:rgba(255,180,173,.1)}
.btn-sm{padding:7px 16px;font-size:.82rem}
.round{width:46px;height:46px;border-radius:50%;display:grid;place-items:center;background:var(--forest);color:var(--text);flex:none}

/* Header: logo, pill menu, tombol emas */
.site-head{position:fixed;top:16px;left:0;right:0;z-index:50;max-width:1240px;margin:0 auto;padding:0 28px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:16px}
.brand{display:inline-flex;align-items:center;gap:8px;text-decoration:none;font:600 1.6rem var(--serif);color:var(--text);justify-self:start}
.brand .ic{width:30px;height:30px;color:var(--gold);stroke-width:1.5}
.pill{background:rgba(10,36,24,.62);border:1px solid var(--line);border-radius:99px;padding:6px;-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px)}
.pill ul{list-style:none;display:flex;gap:2px}
.pill{position:relative}
.pill a{position:relative;z-index:1;display:block;padding:9px 20px;border-radius:99px;text-decoration:none;font-size:.82rem;font-weight:600;color:#dbe8de;transition:color .25s}
.pill a:hover,.pill a:focus-visible,.pill a.on{color:#fff}
/* Sorotan yang meluncur mengikuti kursor; kembali ke menu aktif saat kursor keluar */
.glider{position:absolute;top:0;left:0;width:0;height:0;border-radius:99px;background:rgba(255,255,255,.14);box-shadow:0 6px 18px rgba(0,0,0,.28),inset 0 0 0 1px rgba(255,255,255,.08);opacity:0;pointer-events:none;will-change:transform,width}
.glider.ready{transition:transform .45s var(--ease),width .45s var(--ease),height .45s var(--ease),opacity .25s}
.head-act{justify-self:end;display:flex;align-items:center;gap:16px}
.head-act .who{font-size:.82rem;color:#dbe8de;max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.head-act .link{font-size:.85rem;font-weight:600;text-decoration:none;color:#dbe8de}
.head-act .link:hover{color:var(--gold)}
.nav-toggle{position:absolute;opacity:0;pointer-events:none}
.burger{display:none;cursor:pointer;font-weight:600;font-size:.85rem;padding:9px 16px;border-radius:99px;border:1px solid var(--line2);color:var(--gold);background:rgba(10,36,24,.62)}

/* Layout umum */
.wrap{max-width:1180px;margin:0 auto;padding:0 28px}
.section{padding:120px 0 0}
.section-head{text-align:center;max-width:640px;margin:0 auto 56px}
.section-head h2{font-size:clamp(2.1rem,4vw,3rem);margin-bottom:14px}
.section-head p{color:var(--muted);font-size:.95rem}
.photo{background-size:cover;background-position:center}
.photo-soft{background-image:var(--img,none),linear-gradient(150deg,#1f5a39,#0b2a1a)}

/* Hero */
.hero{position:relative;isolation:isolate;min-height:min(100svh,800px);display:grid;place-items:center;text-align:center;padding:150px 24px 130px;overflow:hidden}
.hero-bg{position:absolute;inset:0;z-index:-2;background-image:
  linear-gradient(180deg,rgba(4,21,14,.5) 0%,rgba(4,21,14,.62) 55%,var(--bg) 100%),
  var(--img,none),
  radial-gradient(55% 50% at 12% 22%,#215f3c 0,transparent 70%),
  radial-gradient(50% 45% at 88% 30%,#2b6b40 0,transparent 70%),
  radial-gradient(70% 55% at 50% 100%,#0e3a25 0,transparent 72%),#06231a;background-size:cover;background-position:center}
.hero-leaf{position:absolute;z-index:-1;pointer-events:none;opacity:.22}
.hero-leaf.l1{width:520px;left:-130px;top:90px;transform:rotate(18deg)}
.hero-leaf.l2{width:460px;right:-110px;top:40px;transform:rotate(-24deg) scaleX(-1)}
.hero h1{font-size:clamp(2.7rem,6.2vw,4.7rem);letter-spacing:-.01em;max-width:12.5em;margin:0 auto}
/* Split text reveal: tiap huruf naik dari balik garis potong kata */
.split .line{display:block}
.split .w{display:inline-block;overflow:hidden;vertical-align:top;padding-bottom:.16em;margin-bottom:-.16em}
.split .ch{display:inline-block;transform:translateY(112%);animation:chRise .85s var(--ease) forwards;animation-delay:calc(var(--i) * 28ms + 150ms)}
@keyframes chRise{to{transform:none}}
.brush{display:block;width:min(300px,60%);height:auto;margin:14px auto 26px;color:var(--gold)}
.hero p{max-width:520px;margin:0 auto 34px;color:#d6e4d9;font-size:.95rem}
.hero-actions{display:flex;flex-wrap:wrap;gap:18px 22px;justify-content:center;align-items:center}
.contact{display:flex;align-items:center;gap:12px;text-align:left;text-decoration:none;font-size:.78rem;line-height:1.45;color:#d6e4d9}
.contact b{display:block;color:#fff;font-weight:600;font-size:.85rem}

/* Pencarian cepat */
.finder{position:relative;z-index:2;max-width:1060px;margin:72px auto 0;padding:0 28px;scroll-margin-top:110px}
.finder-in{background:var(--panel);border:1px solid var(--line);border-radius:var(--r);padding:22px 24px;box-shadow:0 24px 60px rgba(0,0,0,.45)}
.finder form{display:grid;grid-template-columns:repeat(3,1fr) auto;gap:16px;align-items:end}
.finder label,.ad-form label,.ad-filter label{display:block;font-size:.76rem;font-weight:600;letter-spacing:.02em;color:var(--muted);margin-bottom:7px}
.finder select,.ad-form input,.ad-form select,.ad-form textarea,.ad-filter input,.ad-filter select{width:100%;min-height:46px;padding:11px 16px;border:1px solid var(--line);border-radius:14px;font:inherit;font-size:.92rem;color:var(--text);background:rgba(4,21,14,.7)}
.finder select:focus,.ad-form :focus,.ad-filter :focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(233,196,106,.22)}
option{background:var(--panel);color:var(--text)}

/* Banner testimoni */
.banner{position:relative;overflow:hidden;background:linear-gradient(120deg,var(--forest2),var(--forest) 60%);border-radius:28px;min-height:380px;display:grid;grid-template-columns:1.05fr .95fr;box-shadow:0 30px 70px rgba(0,0,0,.4)}
.banner-text{position:relative;z-index:2;padding:48px 52px;display:flex;flex-direction:column;justify-content:center;gap:26px}
.rating{display:inline-flex;align-items:center;gap:8px;align-self:flex-start;background:#fff;color:#243222;font-size:.74rem;font-weight:700;border-radius:99px;padding:6px 14px}
.rating svg{width:14px;height:14px;fill:var(--gold);stroke:none}
.banner blockquote{font-size:1.18rem;line-height:1.6;color:#eef5ec;max-width:34ch}
.client{display:flex;align-items:center;gap:14px;padding-top:24px;border-top:1px solid rgba(255,255,255,.16)}
.avatar{width:52px;height:52px;border-radius:50%;display:grid;place-items:center;background:var(--panel);border:2px solid var(--gold);font:600 1.3rem var(--serif);color:var(--gold)}
.client b{display:block;font:500 1.05rem var(--serif)}
.client small{color:#bcd3c1;font-size:.8rem}
.banner-art{position:relative;min-height:400px}
.sun{position:absolute;width:440px;height:440px;right:-30px;bottom:-200px;border-radius:50%;background:var(--olive)}
.banner-art svg.plant{position:absolute;right:18px;bottom:-4px;width:min(520px,100%);height:auto}
.tag{position:absolute;z-index:3;display:inline-flex;align-items:center;gap:8px;background:rgba(10,36,24,.55);border:1px solid rgba(255,255,255,.14);color:#fff;font-size:.74rem;font-weight:600;border-radius:99px;padding:7px 14px 7px 8px;-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.tag i{width:18px;height:18px;border-radius:50%;background:#e9efe4;color:#14472a;display:grid;place-items:center}
.tag i .ic{width:11px;height:11px;stroke-width:2.4}
.tag.t1{left:6%;top:44%}.tag.t2{right:6%;top:18%}.tag.t3{right:12%;top:62%}

/* Tentang */
.about{display:grid;grid-template-columns:1.05fr .95fr;gap:72px;align-items:center}
.about-photo{position:relative;border-radius:var(--r);aspect-ratio:1.18;min-height:300px}
.about-photo.photo{border-radius:var(--r)}
.loc{position:absolute;left:14px;top:14px;display:inline-flex;align-items:center;gap:6px;background:#fff;color:#243222;font-size:.74rem;font-weight:600;border-radius:99px;padding:6px 14px 6px 10px}
.loc .ic{color:var(--olive)}
.badge-big{position:absolute;right:-26px;bottom:-34px;background:var(--forest2);border:1px solid var(--line);border-radius:20px;padding:20px 26px;box-shadow:0 20px 40px rgba(0,0,0,.4)}
.badge-big b{display:block;font:500 2.5rem/1 var(--serif);color:var(--gold)}
.badge-big span{font-size:.78rem;color:#dbe8de}
.about h2{font-size:clamp(2.2rem,4.2vw,3.2rem);margin-bottom:18px}
.about>div>p{color:#cfdcd2;font-size:.95rem;max-width:56ch;margin-bottom:26px}
.steps{list-style:none;display:grid;gap:14px;margin-bottom:34px;counter-reset:s}
.steps li{counter-increment:s;display:grid;grid-template-columns:34px 1fr;gap:14px;font-size:.88rem;color:var(--muted)}
.steps li::before{content:counter(s);width:34px;height:34px;border-radius:50%;border:1px solid var(--line2);color:var(--gold);font:500 1rem var(--serif);display:grid;place-items:center}
.steps b{display:block;color:var(--text);font-weight:600;font-size:.92rem}

/* Bidang */
.cards{display:grid;grid-template-columns:repeat(5,1fr);gap:18px;padding-bottom:40px}
.card{position:relative;display:flex;flex-direction:column;justify-content:flex-end;aspect-ratio:3/4.1;border-radius:20px;overflow:hidden;text-decoration:none;color:#fff;border:1px solid var(--line);isolation:isolate}
.card:nth-child(even){transform:translateY(40px)}
.card .photo{position:absolute;inset:0;z-index:-2;transition:transform .7s var(--ease)}
.card::after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(180deg,rgba(4,21,14,.1) 30%,rgba(4,21,14,.88) 100%)}
.card:hover .photo{transform:scale(1.07)}
.card .go{position:absolute;right:12px;top:12px;width:34px;height:34px;border-radius:50%;background:#fff;color:#14472a;display:grid;place-items:center;transition:background .2s,transform .3s var(--ease)}
.card:hover .go{background:var(--gold);transform:rotate(45deg)}
.card-body{padding:18px 16px 20px}
.card h3{font-size:1.15rem;margin-bottom:4px}
.card p{font-size:.78rem;line-height:1.5;color:#d3e1d6}
.card.feat .card-body{background:var(--olive);margin:0 12px 12px;border-radius:14px;padding:14px;text-align:center}
.card.feat p{color:#eef2dc}

/* Pita emas */
.band{background:var(--gold);color:var(--on-gold);margin-top:80px;overflow:hidden;-webkit-mask-image:none}
.band-track{display:flex;width:max-content;animation:marq 38s linear infinite}
.band:hover .band-track{animation-play-state:paused}
.band ul{display:flex;list-style:none}
.band li{display:flex;align-items:center;gap:36px;padding:22px 0 22px 36px;white-space:nowrap;font:500 1.15rem var(--serif)}
.band li::after{content:"";width:20px;height:20px;background:currentColor;opacity:.55;-webkit-mask:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path d='M12 22C12 12 6 8 2 8c0 8 4 13 10 14ZM12 22c0-8 4-13 10-14-1 8-4 13-10 14ZM12 4c-2 3-2 8 0 14 2-6 2-11 0-14Z'/></svg>") center/contain no-repeat;mask:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path d='M12 22C12 12 6 8 2 8c0 8 4 13 10 14ZM12 22c0-8 4-13 10-14-1 8-4 13-10 14ZM12 4c-2 3-2 8 0 14 2-6 2-11 0-14Z'/></svg>") center/contain no-repeat}
@keyframes marq{to{transform:translateX(-50%)}}

/* Layanan */
.feats{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.feat-card{background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:34px 24px 30px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:10px;transition:transform .3s var(--ease),border-color .3s}
.feat-card:first-child{background:linear-gradient(160deg,var(--forest),var(--panel))}
.feat-card:hover{transform:translateY(-6px);border-color:var(--line2)}
.feat-card .ic{width:54px;height:54px;color:var(--gold);stroke-width:1.2;margin-bottom:8px}
.feat-card h3{font-size:1.3rem}
.feat-card p{font-size:.84rem;color:var(--muted);max-width:26ch}

/* Angka */
.stats{display:grid;grid-template-columns:1fr 1.5fr;gap:40px;align-items:center}
.stats-line{border-top:1px solid var(--line);padding-top:64px}
.stats h2{font-size:clamp(1.9rem,3vw,2.5rem);max-width:14ch}
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.stat-grid b{display:block;font:500 clamp(2rem,3.4vw,2.9rem)/1.1 var(--serif);color:var(--gold);font-variant-numeric:lining-nums tabular-nums}
.stat-grid span{font-size:.8rem;color:var(--muted)}

/* Ajakan */
.cta{position:relative;overflow:hidden;background:linear-gradient(120deg,var(--forest2),var(--forest));border:1px solid var(--line);border-radius:28px;padding:56px;display:flex;justify-content:space-between;align-items:center;gap:28px;flex-wrap:wrap}
.cta h2{font-size:clamp(1.8rem,3vw,2.4rem);margin-bottom:6px}
.cta p{color:#cfe3d6}
.row{display:flex;flex-wrap:wrap;gap:12px}

/* Footer */
.footer{margin-top:120px;border-top:1px solid var(--line);background:#031009;padding:64px 0 30px;color:var(--muted)}
.foot-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.3fr;gap:36px;font-size:.88rem}
.footer h4{font:500 1.1rem var(--serif);color:#fff;margin-bottom:14px}
.footer ul{list-style:none;display:grid;gap:9px}
.footer a{text-decoration:none}.footer a:hover{color:var(--gold)}
.footer .brand{margin-bottom:14px}
.copy{border-top:1px solid var(--line);margin-top:44px;padding-top:20px;font-size:.78rem}

/* Halaman admin dan relawan */
.ad-wrap{max-width:1120px;margin:0 auto;padding:122px 28px 80px}
.ad-title{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:28px}
.ad-title h1{font-size:clamp(1.9rem,3.4vw,2.6rem)}
.ad-title p{color:var(--muted)}
.ad-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:26px}
.ad-stat{background:var(--panel);border:1px solid var(--line);border-radius:18px;padding:20px 22px}
.ad-stat b{display:block;font:500 2.3rem/1.15 var(--serif);color:var(--gold)}
.ad-stat span{color:var(--muted);font-size:.84rem}
.ad-panel{background:var(--panel);border:1px solid var(--line);border-radius:var(--r);padding:26px;margin-bottom:24px}
.ad-panel h2{font-size:1.4rem;margin-bottom:16px}
.ad-panel a{color:var(--gold)}
.ad-scroll{overflow-x:auto}
.ad-table{width:100%;border-collapse:collapse;font-size:.9rem}
.ad-table th{text-align:left;color:var(--muted);font-weight:600;font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;padding:8px 12px;border-bottom:1px solid var(--line);white-space:nowrap}
.ad-table td{padding:14px 12px;border-bottom:1px solid var(--line);vertical-align:top}
.ad-table tbody tr:hover{background:rgba(255,255,255,.03)}
.ad-table tr:last-child td{border-bottom:0}
.ad-table small{display:block;color:var(--muted)}
.ad-actions{display:flex;gap:8px;white-space:nowrap}
.ad-flash{background:rgba(142,224,168,.12);border:1px solid rgba(142,224,168,.3);color:var(--ok);border-radius:14px;padding:12px 18px;margin-bottom:18px;font-size:.9rem}
.ad-flash.err{background:rgba(255,180,173,.1);border-color:rgba(255,180,173,.3);color:var(--bad)}
.ad-filter{display:grid;grid-template-columns:1.6fr 1fr auto;gap:14px;align-items:end;margin-bottom:20px}
.ad-form{display:grid;gap:18px;max-width:700px}
.ad-form textarea{min-height:120px;resize:vertical}
.ad-form .err{color:var(--bad);font-size:.82rem;margin-top:5px}
.ad-grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.badge{display:inline-block;font-size:.72rem;font-weight:700;padding:4px 12px;border-radius:99px;white-space:nowrap}
.badge-dibuka{background:rgba(142,224,168,.14);color:var(--ok)}
.badge-ditutup{background:rgba(233,196,106,.14);color:var(--gold)}
.badge-selesai{background:rgba(255,255,255,.08);color:#c4d0c8}
.badge-penuh{background:rgba(255,180,173,.12);color:var(--bad)}

/* Kartu masuk/daftar */
body.has-overlay{overflow:hidden}
.auth-overlay{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:16px;overflow:auto;background:rgba(3,16,9,.5);-webkit-backdrop-filter:blur(9px);backdrop-filter:blur(9px)}
.auth-backdrop{position:absolute;inset:0}
.auth-card{position:relative;width:100%;max-width:880px;display:grid;grid-template-columns:1fr 1.05fr;border-radius:28px;overflow:hidden;background:var(--panel);border:1px solid var(--line);box-shadow:0 30px 80px rgba(0,0,0,.6)}
.auth-close{position:absolute;top:14px;right:16px;z-index:3;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:1.5rem;line-height:1;text-decoration:none;background:rgba(255,255,255,.1)}
.auth-close:hover{background:rgba(255,255,255,.2)}
.auth-left{position:relative;display:flex;flex-direction:column;padding:26px 30px;background:linear-gradient(160deg,var(--forest),var(--forest2))}
.auth-left .art{flex:1;display:grid;place-items:center;padding:10px 0}
.auth-left .art svg{width:100%;max-width:280px;height:auto}
.auth-left .left-foot{font-size:.78rem;color:#bcd3c1}
.auth-left .left-foot a{color:var(--gold);font-weight:600}
.auth-right{padding:34px 40px 30px;display:flex;flex-direction:column;justify-content:center}
.auth-card h1{font-size:2rem;margin-bottom:4px}
.auth-card .sub{color:var(--muted);font-size:.9rem;margin-bottom:18px}
.auth-card .field{margin-bottom:12px}
.auth-card label{display:block;font-weight:600;font-size:.8rem;margin-bottom:6px;color:#dbe8de}
.auth-card input[type=text],.auth-card input[type=email],.auth-card input[type=tel],.auth-card input[type=password]{width:100%;padding:11px 18px;border-radius:99px;border:1px solid var(--line);background:rgba(4,21,14,.7);color:#fff;font:inherit;font-size:.92rem}
.auth-card input::placeholder{color:#7f9d89}
.auth-card input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(233,196,106,.22)}
.auth-card .err{color:var(--bad);font-size:.82rem;margin-top:5px;padding-left:8px}
.auth-card .alert{background:rgba(255,180,173,.1);border:1px solid rgba(255,180,173,.3);color:var(--bad);border-radius:14px;padding:10px 14px;font-size:.88rem;margin-bottom:16px}
.auth-card .check{display:flex;align-items:center;gap:8px;font-size:.85rem;margin:0 0 14px}
.auth-card .check input{width:16px;height:16px;accent-color:var(--gold)}
.auth-card .check label{margin:0;font-weight:500;color:#dbe8de}
.auth-card .btn-main,.auth-card .btn-google{display:flex;justify-content:center;align-items:center;width:100%;padding:12px;border-radius:99px;font:700 .9rem var(--sans);cursor:pointer;text-decoration:none;transition:background .2s,transform .2s var(--ease)}
.auth-card .btn-main:active,.auth-card .btn-google:active{transform:scale(.98)}
.auth-card .btn-main{background:var(--gold);color:var(--on-gold);border:0}
.auth-card .btn-main:hover{background:var(--gold2)}
.auth-card .or{display:flex;align-items:center;gap:12px;color:var(--muted);font-size:.78rem;margin:14px 0}
.auth-card .or::before,.auth-card .or::after{content:"";flex:1;height:1px;background:var(--line)}
.auth-card .btn-google{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.35)}
.auth-card .btn-google:hover{border-color:var(--gold);color:var(--gold)}
.auth-card .switch{text-align:center;margin-top:14px;font-size:.85rem;color:var(--muted)}
.auth-card .switch a{color:var(--gold);font-weight:600}
.auth-card .two{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* Pemberitahuan cookie */
<div class="cookie-banner" id="cookieBanner"
    style="{{ request()->cookie('astera_cookie_notice') ? 'display: none;' : '' }}">
        <div class="cookie-content">
            <div class="cookie-text">
                <strong>ASTERA menggunakan cookie</strong>
                <p>
                    Kami menggunakan cookie untuk menjaga sesi masuk
                    dan meningkatkan kenyamanan Anda saat menjelajahi
                    kegiatan relawan.
                </p>
            </div>

            <div class="cookie-actions">
                <form method="POST" action="{{ route('cookie.setuju') }}">
                    @csrf
                    <input type="hidden" name="action" value="accept">
                    <button type="submit" class="cookie-btn accept">
                        Terima Semua
                    </button>
                </form>

                <form method="POST" action="{{ route('cookie.setuju') }}">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="cookie-btn reject">
                        Tolak Cookie Opsional
                    </button>
                </form>

                <button type="button" class="cookie-btn settings"
                    onclick="openCookieSettings()">
                    Pengaturan
                </button>
            </div>
        </div>

        <div class="cookie-settings" id="cookieSettings" style="display: none;">
            <form method="POST" action="{{ route('cookie.setuju') }}">
                @csrf
                <input type="hidden" name="action" value="save">

                <h4>Pengaturan Cookie</h4>
                <p>Pilih jenis cookie yang ingin kamu izinkan.</p>

                <div class="cookie-option">
                    <div>
                        <strong>Cookie Esensial</strong>
                        <small>Diperlukan agar website dapat berfungsi.</small>
                    </div>
                    <input type="checkbox" checked disabled>
                </div>

                <div class="cookie-option">
                    <div>
                        <strong>Cookie Fungsional</strong>
                        <small>Membantu mengingat preferensi pengunjung.</small>
                    </div>
                    <input type="checkbox" name="functional" value="1">
                </div>

                <div class="cookie-option">
                    <div>
                        <strong>Cookie Performa</strong>
                        <small>Membantu memahami penggunaan website.</small>
                    </div>
                    <input type="checkbox" name="performance" value="1">
                </div>

                <button type="submit" class="cookie-btn accept">
                    Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>

<button type="button" class="cookie-reopen" onclick="showCookieBanner()">
    Pengaturan Cookie
</button>

/* Responsif */
@media (max-width:1100px){
  .cards{grid-template-columns:repeat(3,1fr)}.card:nth-child(even){transform:none}
  .feats{grid-template-columns:repeat(2,1fr)}
  .stats{grid-template-columns:1fr}.stats h2{max-width:none}
  .about{gap:48px}
}
@media (max-width:900px){
  .site-head{grid-template-columns:1fr auto;padding:0 18px;top:12px}
  .burger{display:block;justify-self:end;grid-column:2;grid-row:1}
  .head-act{display:none}
  .pill{grid-column:1/-1;display:none;border-radius:22px;margin-top:6px;background:rgba(10,36,24,.96)}
  .pill ul{flex-direction:column}.pill a{padding:12px 18px}
  .glider{display:none}.pill a.on{background:rgba(255,255,255,.12)}
  .nav-toggle:checked ~ .site-head .pill{display:block}
  .nav-toggle:checked ~ .site-head .head-act{display:flex;grid-column:1/-1;justify-self:stretch;justify-content:space-between;background:rgba(10,36,24,.96);border-radius:22px;padding:12px 18px}
  .nav-toggle:focus-visible ~ .site-head .burger{outline:2px solid var(--gold)}
  .wrap,.finder{padding:0 20px}
  .section{padding-top:84px}
  .hero{padding:130px 20px 110px}
  .finder form{grid-template-columns:1fr}
  .banner{grid-template-columns:1fr}.banner-text{padding:36px 26px}.banner-art{min-height:300px}
  .about{grid-template-columns:1fr}.badge-big{right:12px;bottom:-30px}
  .about>div:last-child{margin-top:30px}
  .foot-grid{grid-template-columns:1fr 1fr}
  .cta{padding:36px 26px}
  .ad-wrap{padding:112px 18px 60px}.ad-stats{grid-template-columns:repeat(2,1fr)}.ad-grid2,.ad-filter{grid-template-columns:1fr}
  .auth-overlay{place-items:start center;padding:10px}
  .auth-card{grid-template-columns:1fr}.auth-left{display:none}.auth-right{padding:34px 22px}.auth-card .two{grid-template-columns:1fr}
}
@media (max-width:560px){
  .cards{grid-template-columns:repeat(2,1fr);gap:12px}.card h3{font-size:1rem}.card p{display:none}
  .feats{grid-template-columns:1fr}.stat-grid{grid-template-columns:repeat(2,1fr)}.foot-grid{grid-template-columns:1fr}
  .tag.t1{left:4%;top:8%}.tag.t3{right:4%;top:70%}
}
@media (prefers-reduced-motion:reduce){
  .glider.ready{transition:none}
  html{scroll-behavior:auto}.split .ch{animation:none;transform:none}.band-track{animation:none}.card,.card .photo,.card .go,.feat-card,.btn{transition:none}
}
</style>
@stack('styles')
</head>
<body class="@yield('body_class')">

{{-- Ikon: dipakai lewat <svg class="ic"><use href="#i-nama"/></svg> --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="i-sprout" viewBox="0 0 24 24"><path d="M12 21v-9"/><path d="M12 12C12 8 9.5 6 5.5 6c0 4 2.2 6 6.5 6Z"/><path d="M12 14c0-3.3 2.2-5.5 6-5.5 0 3.6-2.2 5.5-6 5.5Z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7.5 8.5 6 8.5-6"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M7 17 17 7M8.5 7H17v8.5"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5"/><path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.8c2 .6 3.3 2.3 3.5 5.2"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 4.5 6v5.5c0 4.5 3.1 8 7.5 9.5 4.4-1.5 7.5-5 7.5-9.5V6L12 3Z"/><path d="m9 12 2.2 2.2L15.5 10"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H19v15H5.5A1.5 1.5 0 0 0 4 20.5v-15Z"/><path d="M4 20.5A1.5 1.5 0 0 1 5.5 19H19v2H5.5A1.5 1.5 0 0 1 4 20.5Z"/><path d="M9 8h6"/></symbol>
  <symbol id="i-key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8m-3.5 3.5L18 10"/></symbol>
  <symbol id="leaf" viewBox="0 0 160 80">
    <path d="M2 40C30 8 110 2 158 40 110 78 30 72 2 40Z" fill="#245f3b"/>
    <path d="M2 40C30 8 110 2 158 40 110 78 30 72 2 40Z" fill="none" stroke="#7fb07a" stroke-opacity=".5" stroke-width="1.5"/>
    <path d="M6 40H152" stroke="#d4e8b8" stroke-width="2.4" stroke-linecap="round"/>
    <path d="M40 40 60 15M72 40 96 12M106 40 128 21M40 40 60 65M72 40 96 68M106 40 128 59" stroke="#d4e8b8" stroke-opacity=".75" stroke-width="2" stroke-linecap="round" fill="none"/>
  </symbol>
</svg>

<input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Buka menu">

<header class="site-head">
  <a class="brand" href="{{ url('/') }}"><svg class="ic" aria-hidden="true"><use href="#i-sprout"/></svg>Astera</a>

  <nav class="pill" aria-label="Menu utama">
    <span class="glider" aria-hidden="true"></span>
    <ul>
      <li><a class="{{ request()->is('/') ? 'on' : '' }}" href="{{ url('/') }}">Beranda</a></li>
      @auth
        @if (auth()->user()->role === 'admin')
          <li><a class="{{ request()->is('admin/dashboard') ? 'on' : '' }}" href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
          <li><a class="{{ request()->is('admin/kegiatan*') ? 'on' : '' }}" href="{{ url('/admin/kegiatan') }}">Kelola kegiatan</a></li>
        @else
          <li><a class="{{ request()->is('kegiatan') ? 'on' : '' }}" data-spy="pencarian" href="{{ url('/kegiatan') }}">Kegiatan</a></li>
        @endif
      @endauth
      <li><a href="{{ url('/') }}#bidang">Bidang</a></li>
      <li><a href="{{ url('/') }}#dampak">Dampak</a></li>
      <li><a href="{{ url('/') }}#kontak">Kontak</a></li>
    </ul>
  </nav>

  <div class="head-act">
    @auth
      <span class="who" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-primary btn-sm" type="submit">Keluar</button>
      </form>
    @else
      <a class="link" href="{{ route('login') }}">Masuk</a>
      <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar sekarang</a>
    @endauth
  </div>

  <label class="burger" for="nav-toggle">Menu</label>
</header>

<main>
  @yield('content')

@hasSection('hide_footer')
@else
  <footer class="footer" id="kontak">
    <div class="wrap">
      <div class="foot-grid">
        <div>
          <a class="brand" href="{{ url('/') }}"><svg class="ic" aria-hidden="true"><use href="#i-sprout"/></svg>Astera</a>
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
</main>

@hasSection('overlay')
<div class="auth-overlay" role="dialog" aria-modal="true" aria-label="@yield('title')">
  <a class="auth-backdrop" href="{{ url('/') }}" aria-label="Tutup dan kembali ke beranda"></a>

  <div class="auth-card">
    <a class="auth-close" href="{{ url('/') }}" aria-label="Tutup">&times;</a>

    <section class="auth-left">
      <a class="brand" href="{{ url('/') }}"><svg class="ic" aria-hidden="true"><use href="#i-sprout"/></svg>Astera</a>

      <div class="art">
        <svg viewBox="0 0 320 260" role="img" aria-label="Tunas yang tumbuh dengan hati di atasnya">
          <ellipse cx="160" cy="130" rx="150" ry="118" fill="#0d2f1f"/>
          <ellipse cx="160" cy="132" rx="104" ry="86" fill="#14472a"/>
          <circle cx="62" cy="70" r="12" fill="#e9c46a" opacity=".5"/>
          <circle cx="262" cy="96" r="9" fill="#e9c46a" opacity=".4"/>
          <circle cx="236" cy="200" r="14" fill="#6b7b3a" opacity=".6"/>
          <circle cx="90" cy="214" r="7" fill="#e9c46a" opacity=".4"/>
          <path d="M66 208Q160 164 254 208Z" fill="#6b7b3a"/>
          <path d="M160 190V118" stroke="#d4e8b8" stroke-width="5" stroke-linecap="round" fill="none"/>
          <path d="M160 142C130 142 112 124 110 102C136 102 158 116 160 142Z" fill="#2f7a49"/>
          <path d="M160 128C188 128 206 110 208 88C182 88 162 102 160 128Z" fill="#3f9a5d"/>
          <path d="M160 104C140 90 134 76 144 66C152 59 160 64 160 72C160 64 168 59 176 66C186 76 180 90 160 104Z" fill="#e9c46a"/>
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

@if (!request()->cookie('astera_cookie_notice'))
<div class="cookie-bar" role="region" aria-label="Pemberitahuan cookie">
  <p>ASTERA menggunakan cookie untuk menjaga sesi masuk dan meningkatkan kenyamanan Anda saat menjelajahi kegiatan relawan.</p>
  <form method="POST" action="{{ route('cookie.setuju') }}">
    @csrf
    <button class="btn btn-primary btn-sm" type="submit">Mengerti</button>
  </form>
</div>
@endif

<script>
(function () {
  var nav = document.querySelector('.pill');
  if (!nav) return;
  var g = nav.querySelector('.glider');
  var links = [].slice.call(nav.querySelectorAll('a'));
  var aktif = nav.querySelector('a.on');
  var diNav = false, kunci = 0;

  function ke(a, langsung) {
    if (!a) { g.style.opacity = 0; return; }
    var tersembunyi = g.style.opacity !== '1';
    if (tersembunyi || langsung) g.classList.remove('ready');
    g.style.width = a.offsetWidth + 'px';
    g.style.height = a.offsetHeight + 'px';
    g.style.transform = 'translate(' + a.offsetLeft + 'px,' + a.offsetTop + 'px)';
    g.style.opacity = 1;
    if (tersembunyi || langsung) { void g.offsetWidth; g.classList.add('ready'); }
  }
  function setAktif(a) {
    aktif = a;
    links.forEach(function (l) { l.classList.toggle('on', l === a); });
    if (!diNav) ke(a);
  }

  // Menu yang menunjuk ke bagian di halaman ini.
  // data-spy boleh menunjuk ke bagian lokal meskipun href-nya menuju halaman lain.
  // Dengan begitu menu Kegiatan tetap tersorot dari filter pencarian sampai
  // bagian "Tempat Relawan Bertemu Kegiatannya" di halaman beranda.
  // Link seperti /#kontak dari halaman /kegiatan tidak mengaktifkan Kontak.
  var peta = {};
  links.forEach(function (a) {
    var sp = a.getAttribute('data-spy');
    if (sp && document.getElementById(sp)) {
      peta[sp] = a;
      return;
    }

    var tujuan = new URL(a.href, window.location.href);
    var pathTujuan = tujuan.pathname.replace(/\/+$/, '') || '/';
    var pathSekarang = window.location.pathname.replace(/\/+$/, '') || '/';
    if (pathTujuan !== pathSekarang) return;

    var id = tujuan.hash ? decodeURIComponent(tujuan.hash.slice(1)) : '';
    if (!id && pathTujuan === '/') id = 'beranda';
    if (id && document.getElementById(id)) peta[id] = a;
  });
  var ids = Object.keys(peta);

  // Klik: sorotan menetap di menu yang diklik
  ids.forEach(function (id) {
    peta[id].addEventListener('click', function () {
      kunci = Date.now() + 1000;
      setAktif(peta[id]);
    });
  });

  // Gulir: sorotan pindah ke bagian yang sedang dibaca
  function spy() {
    if (!ids.length || Date.now() < kunci) return;
    var batas = window.innerHeight * 0.35, cur = 'beranda', atas = -Infinity;
    ids.forEach(function (id) {
      var t = document.getElementById(id).getBoundingClientRect().top;
      if (t <= batas && t > atas) { atas = t; cur = id; }
    });
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4 && peta.kontak) cur = 'kontak';
    if (peta[cur] && peta[cur] !== aktif) setAktif(peta[cur]);
  }
  if (ids.length) {
    window.addEventListener('scroll', spy, { passive: true });
    spy();
  }

  // Hover: sorotan mengikuti kursor, lalu kembali ke menu aktif
  links.forEach(function (a) {
    a.addEventListener('mouseenter', function () { diNav = true; ke(a); });
    a.addEventListener('focus', function () { ke(a); });
    a.addEventListener('blur', function () { if (!diNav) ke(aktif); });
  });
  nav.addEventListener('mouseleave', function () { diNav = false; ke(aktif); });
  window.addEventListener('resize', function () { ke(aktif, true); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ke(aktif, true); });
  ke(aktif, true);
})();
</script>
<script>
    function openCookieSettings() {
        const settings = document.getElementById('cookieSettings');

        if (settings) {
            settings.style.display = 'block';
        }
    }

    function showCookieBanner() {
        const banner = document.getElementById('cookieBanner');
        const settings = document.getElementById('cookieSettings');

        if (banner) {
            banner.style.display = 'block';
            settings.style.display = 'block';
        }
    }
</script>
</body>
</html>