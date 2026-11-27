@extends('layouts.landing')

@section('title', isset($mode) ? ($mode === 'register' ? 'Daftar - ASTERA' : 'Masuk - ASTERA') : 'ASTERA - Bergerak bersama relawan')

@section('content')

{{-- Hero. Taruh foto di public/images/hero.jpg, kalau belum ada otomatis tampil gradien hijau --}}
<section class="hero photo ph-hero" id="beranda" style="--img:url('{{ asset('images/hero.jpg') }}')">
  <div class="wrap hero-in">
    <div>
      <span class="chip">@auth Halo, {{ explode(' ', auth()->user()->name)[0] }} @else Platform relawan @endauth</span>
      <h1>Bersama, kita bergerak untuk <em>sesama</em></h1>
      <p>ASTERA menghubungkan relawan dengan kegiatan sosial di sekitarmu, mulai dari pendidikan, kesehatan, lingkungan, hingga tanggap bencana. Pilih kegiatan, daftar, dan pantau statusnya di satu tempat.</p>
      <div class="row">
        @auth
          @if (auth()->user()->role === 'admin')
            <a class="btn btn-primary" href="{{ url('/admin/dashboard') }}" style="background:#2b8a4c">Buka dashboard</a>
          @else
            <a class="btn btn-primary" href="{{ url('/kegiatan') }}" style="background:#2b8a4c">Lihat kegiatan</a>
          @endif
        @else
          <a class="btn btn-primary" href="{{ route('register') }}" style="background:#2b8a4c">Daftar sebagai relawan</a>
        @endauth
        <a class="btn btn-light" href="#bidang">Lihat bidang kegiatan</a>
      </div>
    </div>

    <div class="steps">
      <h3>Mulai dalam tiga langkah</h3>
      <ol>
        <li><span><b>Buat akun</b>Daftar dengan email atau akun Google.</span></li>
        <li><span><b>Pilih kegiatan</b>Lihat kegiatan yang masih dibuka dan sisa kuotanya.</span></li>
        <li><span><b>Daftar dan pantau</b>Admin memverifikasi, statusnya bisa kamu lihat kapan saja.</span></li>
      </ol>
    </div>
  </div>
</section>

{{-- Pencarian cepat --}}
<div class="finder">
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

{{-- Bidang kegiatan --}}
<section class="section" id="bidang">
  <div class="wrap">
    <div class="section-head">
      <h2>Bidang tempat kamu bisa membantu</h2>
      <p>Setiap kegiatan punya tanggal, lokasi, dan kuota yang jelas, jadi kamu tahu persis apa yang kamu ikuti.</p>
    </div>
    <div class="cards">
      <article class="card">
        <div class="photo ph-soft" style="--img:url('{{ asset('images/pendidikan.jpg') }}')"></div>
        <div class="card-body">
          <span class="tile" style="background:#1d6b3b">P</span>
          <h3>Pendidikan</h3>
          <p>Mengajar, mendampingi belajar, dan membagikan buku untuk anak-anak.</p>
        </div>
      </article>
      <article class="card">
        <div class="photo ph-soft" style="--img:url('{{ asset('images/kesehatan.jpg') }}')"></div>
        <div class="card-body">
          <span class="tile" style="background:#2f7fb8">K</span>
          <h3>Kesehatan</h3>
          <p>Penyuluhan, donor darah, dan pendampingan layanan kesehatan warga.</p>
        </div>
      </article>
      <article class="card">
        <div class="photo ph-soft" style="--img:url('{{ asset('images/lingkungan.jpg') }}')"></div>
        <div class="card-body">
          <span class="tile" style="background:#4aa04f">L</span>
          <h3>Lingkungan</h3>
          <p>Tanam pohon, bersih pantai, dan pengelolaan sampah bersama warga.</p>
        </div>
      </article>
      <article class="card">
        <div class="photo ph-soft" style="--img:url('{{ asset('images/pemberdayaan.jpg') }}')"></div>
        <div class="card-body">
          <span class="tile" style="background:#d9961c">M</span>
          <h3>Pemberdayaan</h3>
          <p>Pelatihan keterampilan dan usaha kecil untuk perempuan dan pemuda.</p>
        </div>
      </article>
      <article class="card">
        <div class="photo ph-soft" style="--img:url('{{ asset('images/bencana.jpg') }}')"></div>
        <div class="card-body">
          <span class="tile" style="background:#c0463f">T</span>
          <h3>Tanggap bencana</h3>
          <p>Membantu logistik dan posko saat warga membutuhkan bantuan cepat.</p>
        </div>
      </article>
    </div>
  </div>
</section>

{{-- Misi --}}
<section class="mission" id="tentang">
  <div class="photo ph-mission" style="--img:url('{{ asset('images/misi.jpg') }}')"></div>
  <div class="mission-body">
    <h2>Relawan yang terdata, kegiatan yang terkelola</h2>
    <p>Tanpa lembar pendaftaran manual dan grup chat yang tercecer. Penyelenggara tahu siapa yang datang, relawan tahu statusnya.</p>
    <div class="points">
      <div><h3>Kuota terkontrol</h3><p>Pendaftaran otomatis berhenti saat kuota kegiatan penuh.</p></div>
      <div><h3>Verifikasi admin</h3><p>Setiap pendaftaran diperiksa sebelum dinyatakan diterima.</p></div>
      <div><h3>Riwayat tersimpan</h3><p>Semua kegiatan yang pernah kamu ikuti tercatat di akunmu.</p></div>
      <div><h3>Masuk dengan Google</h3><p>Tidak perlu mengingat kata sandi tambahan.</p></div>
    </div>
    <a class="btn btn-primary" href="{{ route('register') }}">Gabung sekarang</a>
  </div>
</section>

{{-- Angka (contoh, ganti dengan data asli) --}}
<section class="stats" id="dampak">
  <div class="wrap">
    <h2>Dampak kami dalam angka</h2>
    <div class="stat-grid">
      <div><b>1.200+</b><span>Relawan terdaftar</span></div>
      <div><b>85</b><span>Kegiatan terlaksana</span></div>
      <div><b>12</b><span>Kabupaten dan kota</span></div>
      <div><b>30</b><span>Mitra penyelenggara</span></div>
    </div>
  </div>
</section>

{{-- Testimoni (contoh, ganti dengan data asli) --}}
<section class="section" id="cerita">
  <div class="wrap">
    <div class="section-head">
      <h2>Cerita dari relawan</h2>
    </div>
    <div class="quotes">
      <figure class="quote">
        <p>Daftarnya cepat dan statusnya jelas. Saya langsung tahu kegiatan mana yang sudah diterima.</p>
        <figcaption class="who"><i>A</i><span>Aulia R.<small>Relawan pendidikan</small></span></figcaption>
      </figure>
      <figure class="quote">
        <p>Sebagai penyelenggara, kami tidak lagi kerepotan menghitung peserta karena kuota sudah dibatasi sistem.</p>
        <figcaption class="who"><i>B</i><span>Bagas P.<small>Koordinator kegiatan</small></span></figcaption>
      </figure>
      <figure class="quote">
        <p>Riwayat kegiatan tersimpan rapi, berguna sekali untuk bukti pengalaman organisasi.</p>
        <figcaption class="who"><i>D</i><span>Dinda S.<small>Relawan lingkungan</small></span></figcaption>
      </figure>
    </div>
  </div>
</section>

{{-- Ajakan (hanya untuk tamu) --}}
@guest
<div class="wrap">
  <div class="cta">
    <div>
      <h2>Siap ikut bergerak?</h2>
      <p>Buat akun dalam satu menit dan pilih kegiatan pertamamu.</p>
    </div>
    <div class="row">
      <a class="btn btn-light" href="{{ route('register') }}">Daftar sebagai relawan</a>
      <a class="btn" style="color:#fff;border-color:rgba(255,255,255,.4)" href="{{ route('login') }}">Masuk</a>
    </div>
  </div>
</div>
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
