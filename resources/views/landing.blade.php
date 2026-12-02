@extends('layouts.landing')

@section('title', isset($mode) ? ($mode === 'register' ? 'Daftar - ASTERA' : 'Masuk - ASTERA') : 'ASTERA - Bergerak bersama relawan')

@section('content')

{{-- Hero. Foto latar: public/images/hero.jpg (kalau belum ada, tampil latar hijau dengan daun) --}}
<section class="hero" id="beranda">
  <div class="hero-bg" style="--img:url('{{ asset('images/hero.jpg') }}')"></div>
  <svg class="hero-leaf l1" viewBox="0 0 160 80" aria-hidden="true"><use href="#leaf"/></svg>
  <svg class="hero-leaf l2" viewBox="0 0 160 80" aria-hidden="true"><use href="#leaf"/></svg>

  <div>
    @php
      $baris = ['Bersama, Kita Bergerak', 'untuk Sesama.'];
      $i = 0;
    @endphp
    <h1 class="split" aria-label="Bersama, Kita Bergerak untuk Sesama.">
      @foreach ($baris as $teks)
        <span class="line" aria-hidden="true">
          @foreach (explode(' ', $teks) as $kata)
            <span class="w">@foreach (preg_split('//u', $kata, -1, PREG_SPLIT_NO_EMPTY) as $huruf)<span class="ch" style="--i:{{ $i++ }}">{{ $huruf }}</span>@endforeach</span>
          @endforeach
        </span>
      @endforeach
    </h1>
    <svg class="brush" viewBox="0 0 300 16" preserveAspectRatio="none" aria-hidden="true"><path d="M2 11C60 4 150 2 298 5 200 8 90 12 2 11Z" fill="currentColor"/></svg>
    <p>ASTERA menghubungkan relawan dengan kegiatan sosial di sekitarmu, mulai dari pendidikan, kesehatan, lingkungan, hingga tanggap bencana. Pilih kegiatan, daftar, dan pantau statusnya di satu tempat.</p>
    <div class="hero-actions">
      @auth
        @if (auth()->user()->role === 'admin')
          <a class="btn btn-primary" href="{{ url('/admin/dashboard') }}">Buka dashboard</a>
        @else
          <a class="btn btn-primary" href="{{ url('/kegiatan') }}">Lihat kegiatan</a>
        @endif
      @else
        <a class="btn btn-primary" href="{{ route('register') }}">Daftar sebagai relawan</a>
      @endauth
      <a class="btn btn-ghost" href="#bidang">Lihat bidang kegiatan <svg class="ic" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      <a class="contact" href="mailto:halo@astera.test">
        <span class="round"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg></span>
        <span>Hubungi kami<b>halo@astera.test</b></span>
      </a>
    </div>
  </div>
</section>

{{-- Cerita relawan (contoh, ganti dengan data asli) --}}
<section class="section" id="cerita">
  <div class="wrap">
    <div class="banner">
      <div class="banner-text">
        <span class="rating"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.5 2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3 6.1 20.6l1.3-6.6L2.5 9.4l6.6-.8L12 2.5Z"/></svg>5/5 dari relawan</span>
        <blockquote>Daftarnya cepat dan statusnya jelas. Saya langsung tahu kegiatan mana yang sudah diterima.</blockquote>
        <div class="client">
          <span class="avatar" aria-hidden="true">A</span>
          <span><b>Aulia R.</b><small>Relawan pendidikan</small></span>
        </div>
      </div>

      <div class="banner-art">
        <span class="sun" aria-hidden="true"></span>
        <span class="tag t1"><i><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></i>Kuota transparan</span>
        <span class="tag t2"><i><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></i>Verifikasi admin</span>
        <span class="tag t3"><i><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></i>Riwayat tersimpan</span>
        <svg class="plant" viewBox="0 0 420 340" role="img" aria-label="Tunas dengan daun besar dan hati emas di puncaknya">
          <path d="M210 340C214 290 206 200 210 122" stroke="#8a4a46" stroke-width="5" stroke-linecap="round" fill="none"/>
          <g transform="translate(213 300) rotate(16)"><use href="#leaf" x="0" y="-42" width="180" height="90"/></g>
          <g transform="translate(207 304) rotate(164)"><use href="#leaf" x="0" y="-40" width="170" height="85"/></g>
          <g transform="translate(210 262) rotate(-26)"><use href="#leaf" x="0" y="-56" width="240" height="120"/></g>
          <g transform="translate(206 250) rotate(-154)"><use href="#leaf" x="0" y="-52" width="224" height="112"/></g>
          <g transform="translate(211 200) rotate(-62)"><use href="#leaf" x="0" y="-45" width="190" height="95"/></g>
          <g transform="translate(208 190) rotate(-118)"><use href="#leaf" x="0" y="-42" width="176" height="88"/></g>
          <path transform="translate(50 18)" d="M160 104C140 90 134 76 144 66C152 59 160 64 160 72C160 64 168 59 176 66C186 76 180 90 160 104Z" fill="#e9c46a"/>
        </svg>
      </div>
    </div>
  </div>
</section>

{{-- Pencarian cepat --}}
<div class="finder" id="pencarian">
  <div class="finder-in">
    <form action="{{ url('/kegiatan') }}" method="get">
      <div>
        <label for="bidang-pilih">Bidang kegiatan</label>
        <select id="bidang-pilih" name="bidang">
          <option value="">Semua bidang</option>
          <option>Pendidikan</option>
          <option>Kesehatan</option>
          <option>Lingkungan</option>
          <option>Pemberdayaan</option>
          <option>Tanggap bencana</option>
        </select>
      </div>
      <div>
        <label for="lokasi-pilih">Lokasi</label>
        <select id="lokasi-pilih" name="lokasi">
          <option value="">Semua lokasi</option>
          <option>Jember</option>
          <option>Surabaya</option>
          <option>Malang</option>
        </select>
      </div>
      <div>
        <label for="status-pilih">Status</label>
        <select id="status-pilih" name="status">
          <option value="dibuka">Masih dibuka</option>
          <option value="ditutup">Sudah ditutup</option>
          <option value="selesai">Selesai</option>
        </select>
      </div>
      <button class="btn btn-primary" type="submit">Cari kegiatan</button>
    </form>
  </div>
</div>

{{-- Tentang --}}
<section class="section" id="tentang">
  <div class="wrap about">
    <div class="about-photo photo photo-soft" style="--img:url('{{ asset('images/misi.jpg') }}')">
      <span class="loc"><svg class="ic" aria-hidden="true"><use href="#i-pin"/></svg>Jember, Jawa Timur</span>
      <div class="badge-big"><b>85+</b><span>Kegiatan terlaksana</span></div>
    </div>
    <div>
      <h2>Tempat Relawan Bertemu Kegiatannya.</h2>
      <p>Tanpa lembar pendaftaran manual dan grup chat yang tercecer. Penyelenggara tahu siapa yang datang, relawan tahu statusnya.</p>
      <ol class="steps">
        <li><span><b>Buat akun</b>Daftar dengan email atau akun Google.</span></li>
        <li><span><b>Pilih kegiatan</b>Lihat kegiatan yang masih dibuka dan sisa kuotanya.</span></li>
        <li><span><b>Daftar dan pantau</b>Admin memverifikasi, statusnya bisa kamu lihat kapan saja.</span></li>
      </ol>
      @guest
        <a class="btn btn-primary" href="{{ route('register') }}">Gabung sekarang</a>
      @else
        <a class="btn btn-primary" href="{{ url('/kegiatan') }}">Lihat kegiatan</a>
      @endguest
    </div>
  </div>
</section>

{{-- Bidang kegiatan. Foto: public/images/<nama>.jpg --}}
@php
  $bidang = [
    ['Pendidikan', 'pendidikan', 'Mengajar, mendampingi belajar, dan membagikan buku untuk anak-anak.'],
    ['Kesehatan', 'kesehatan', 'Penyuluhan, donor darah, dan pendampingan layanan kesehatan warga.'],
    ['Lingkungan', 'lingkungan', 'Tanam pohon, bersih pantai, dan pengelolaan sampah bersama warga.'],
    ['Pemberdayaan', 'pemberdayaan', 'Pelatihan keterampilan dan usaha kecil untuk perempuan dan pemuda.'],
    ['Tanggap bencana', 'bencana', 'Membantu logistik dan posko saat warga membutuhkan bantuan cepat.'],
  ];
@endphp
<section class="section" id="bidang">
  <div class="wrap">
    <div class="section-head">
      <h2>Bidang Tempat Kamu Bisa Membantu</h2>
      <p>Setiap kegiatan punya tanggal, lokasi, dan kuota yang jelas, jadi kamu tahu persis apa yang kamu ikuti.</p>
    </div>
    <div class="cards">
      @foreach ($bidang as $n => [$nama, $berkas, $uraian])
        <a class="card {{ $n === 2 ? 'feat' : '' }}" href="{{ url('/kegiatan') }}?bidang={{ urlencode($nama) }}">
          <div class="photo photo-soft" style="--img:url('{{ asset('images/'.$berkas.'.jpg') }}')"></div>
          <span class="go" aria-hidden="true"><svg class="ic" style="width:16px;height:16px"><use href="#i-arrow"/></svg></span>
          <div class="card-body">
            <h3>{{ $nama }}</h3>
            <p>{{ $uraian }}</p>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- Pita emas --}}
<div class="band" aria-hidden="true">
  <div class="band-track">
    <ul>
      <li>Daftar kegiatan sosial</li><li>Kuota transparan</li><li>Verifikasi oleh admin</li><li>Mengajar anak desa</li><li>Bersih pantai</li><li>Donor darah</li><li>Tanggap bencana</li><li>Riwayat relawan tersimpan</li><li>Masuk dengan Google</li>
    </ul>
    <ul>
      <li>Daftar kegiatan sosial</li><li>Kuota transparan</li><li>Verifikasi oleh admin</li><li>Mengajar anak desa</li><li>Bersih pantai</li><li>Donor darah</li><li>Tanggap bencana</li><li>Riwayat relawan tersimpan</li><li>Masuk dengan Google</li>
    </ul>
  </div>
</div>

{{-- Keunggulan --}}
<section class="section">
  <div class="wrap">
    <div class="section-head">
      <h2>Relawan yang Terdata, Kegiatan yang Terkelola</h2>
      <p>Empat hal yang membuat pendaftaran dan pengelolaan kegiatan jadi lebih rapi untuk relawan maupun admin.</p>
    </div>
    <div class="feats">
      <article class="feat-card">
        <svg class="ic" aria-hidden="true"><use href="#i-users"/></svg>
        <h3>Kuota terkontrol</h3>
        <p>Pendaftaran otomatis berhenti saat kuota kegiatan penuh.</p>
      </article>
      <article class="feat-card">
        <svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg>
        <h3>Verifikasi admin</h3>
        <p>Setiap pendaftaran diperiksa sebelum dinyatakan diterima.</p>
      </article>
      <article class="feat-card">
        <svg class="ic" aria-hidden="true"><use href="#i-book"/></svg>
        <h3>Riwayat tersimpan</h3>
        <p>Semua kegiatan yang pernah kamu ikuti tercatat di akunmu.</p>
      </article>
      <article class="feat-card">
        <svg class="ic" aria-hidden="true"><use href="#i-key"/></svg>
        <h3>Masuk dengan Google</h3>
        <p>Tidak perlu mengingat kata sandi tambahan.</p>
      </article>
    </div>
  </div>
</section>

{{-- Angka (contoh, ganti dengan data asli) --}}
<section class="section" id="dampak">
  <div class="wrap"><div class="stats stats-line">
    <h2>Dampak yang Sudah Kami Capai</h2>
    <div class="stat-grid">
      <div><b>1.200+</b><span>Relawan terdaftar</span></div>
      <div><b>85</b><span>Kegiatan terlaksana</span></div>
      <div><b>12</b><span>Kabupaten dan kota</span></div>
      <div><b>30</b><span>Mitra penyelenggara</span></div>
    </div>
  </div></div>
</section>

{{-- Ajakan (hanya untuk tamu) --}}
@guest
<section class="section">
  <div class="wrap">
    <div class="cta">
      <div>
        <h2>Siap Ikut Bergerak?</h2>
        <p>Buat akun dalam satu menit dan pilih kegiatan pertamamu.</p>
      </div>
      <div class="row">
        <a class="btn btn-primary" href="{{ route('register') }}">Daftar sebagai relawan</a>
        <a class="btn btn-ghost" href="{{ route('login') }}">Masuk</a>
      </div>
    </div>
  </div>
</section>
@endguest

@endsection

{{-- Kartu masuk/daftar: hanya tampil di /login dan /register (variabel $mode dikirim dari login.blade.php dan register.blade.php) --}}
@isset($mode)
  @section('body_class', 'has-overlay')

  @if ($mode === 'register')
    @section('overlay')
  <h1>Daftar relawan</h1>
  <p class="sub">Buat akun untuk memilih dan mendaftar kegiatan.</p>

  <form method="POST" action="{{ route('register') }}" novalidate>
    @csrf

    <div class="two">
      <div class="field">
        <label for="name">Nama lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" autocomplete="name" required autofocus>
        @error('name')<p class="err">{{ $message }}</p>@enderror
      </div>
      <div class="field">
        <label for="phone">No. telepon</label>
        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" autocomplete="tel" inputmode="numeric" required>
        @error('phone')<p class="err">{{ $message }}</p>@enderror
      </div>
    </div>

    <div class="field">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
      @error('email')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div class="two">
      <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" placeholder="Min. 8 karakter" autocomplete="new-password" required>
        @error('password')<p class="err">{{ $message }}</p>@enderror
      </div>
      <div class="field">
        <label for="password_confirmation">Ulangi sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi" autocomplete="new-password" required>
      </div>
    </div>

    <button class="btn-main" type="submit" style="margin-top:4px">Daftar sebagai relawan</button>
  </form>

  <div class="or">atau</div>

  <a class="btn-google" href="{{ route('google.redirect') }}">Daftar dengan Google</a>

  <p class="switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    @endsection
  @else
    @section('overlay')
  <h1>Masuk</h1>
  <p class="sub">Lanjutkan ke akun relawan atau admin ASTERA.</p>

  @if ($errors->any())
    <div class="alert" role="alert">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('login') }}" novalidate>
    @csrf

    <div class="field">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
    </div>

    <div class="field">
      <label for="password">Kata sandi</label>
      <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
    </div>

    <div class="check">
      <input id="remember" type="checkbox" name="remember" value="1">
      <label for="remember">Ingat saya</label>
    </div>

    <button class="btn-main" type="submit">Masuk</button>
  </form>

  <div class="or">atau</div>

  <a class="btn-google" href="{{ route('google.redirect') }}">Masuk dengan Google</a>

  <p class="switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai relawan</a></p>
    @endsection
  @endif
@endisset