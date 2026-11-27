@extends('layouts.landing')

@section('title', 'Daftar kegiatan - ASTERA')

@push('styles')
<style>
.kg-head{background:linear-gradient(135deg,#14502d,#2b8a4c);color:#fff;padding:52px 0 84px}
.kg-head h1{color:#fff;font-size:2.4rem;margin-bottom:8px}
.kg-head p{color:#d6eadd;max-width:520px}
.kg-finder{margin-top:-46px;max-width:980px}
.kg-finder form{grid-template-columns:1.5fr 1fr 1fr auto}
.kg-finder input[type=text]{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:10px;font:inherit;color:var(--ink)}
.kg-count{margin:30px 0 16px;color:var(--muted);font-size:.95rem}
.kg-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;padding-bottom:20px}
.kg-card{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:22px;display:flex;flex-direction:column;gap:12px}
.kg-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
.kg-card h2{font-size:1.2rem}
.kg-by{font-size:.85rem;color:var(--muted)}
.badge{flex-shrink:0;font-size:.75rem;font-weight:700;padding:4px 11px;border-radius:99px}
.badge-dibuka{background:var(--g100);color:var(--g700)}
.badge-ditutup{background:#fdf0d5;color:#8a5a00}
.badge-selesai{background:#ececec;color:#555}
.badge-penuh{background:#fde4e2;color:#a3322b}
.kg-desc{font-size:.92rem;color:var(--muted)}
.kg-meta{list-style:none;display:grid;gap:6px;font-size:.9rem}
.kg-meta b{display:inline-block;min-width:64px;color:var(--g950)}
.kg-quota{margin-top:auto;padding-top:6px}
.kg-quota small{display:flex;justify-content:space-between;color:var(--muted);font-size:.82rem;margin-bottom:6px}
.bar{height:8px;border-radius:99px;background:var(--g100);overflow:hidden}
.bar i{display:block;height:100%;background:var(--g600);border-radius:99px}
.bar.full i{background:#d9534f}
.kg-empty{background:#fff;border:1px dashed var(--line);border-radius:var(--r);padding:48px 24px;text-align:center;color:var(--muted)}
.kg-empty h2{font-size:1.3rem;margin-bottom:6px}
@media (max-width:900px){ .kg-finder{margin-left:16px;margin-right:16px} .kg-finder form{grid-template-columns:1fr} .kg-head{padding:40px 0 70px} }
</style>
@endpush

@section('content')

<section class="kg-head">
  <div class="wrap">
    <h1>Daftar kegiatan</h1>
    <p>Pilih kegiatan yang sesuai dengan waktu dan minatmu. Kuota dan statusnya diperbarui langsung dari data penyelenggara.</p>
  </div>
</section>

<div class="finder kg-finder">
  <form action="{{ url('/kegiatan') }}" method="get">
    <div>
      <label for="q">Cari kegiatan</label>
      <input id="q" type="text" name="q" value="{{ $filter['q'] }}" placeholder="Nama atau bidang kegiatan">
    </div>
    <div>
      <label for="lokasi">Lokasi</label>
      <select id="lokasi" name="lokasi">
        <option value="">Semua lokasi</option>
        @foreach ($daftarLokasi as $l)
          <option value="{{ $l }}" @selected($filter['lokasi'] === $l)>{{ $l }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label for="status">Status</label>
      <select id="status" name="status">
        <option value="" @selected($filter['status'] === '')>Semua status</option>
        <option value="dibuka" @selected($filter['status'] === 'dibuka')>Masih dibuka</option>
        <option value="ditutup" @selected($filter['status'] === 'ditutup')>Sudah ditutup</option>
        <option value="selesai" @selected($filter['status'] === 'selesai')>Selesai</option>
      </select>
    </div>
    <button class="btn btn-primary" type="submit">Terapkan</button>
  </form>
</div>

<div class="wrap">
  <p class="kg-count">{{ $kegiatan->count() }} kegiatan ditemukan</p>

  @if ($kegiatan->isEmpty())
    <div class="kg-empty">
      <h2>Belum ada kegiatan yang sesuai</h2>
      <p>Coba ubah kata kunci atau filter, atau cek lagi nanti saat penyelenggara menambahkan kegiatan baru.</p>
    </div>
  @else
    <div class="kg-grid">
      @foreach ($kegiatan as $k)
        @php
          $sisa = max(0, $k->kuota - ($terisi[$k->id] ?? 0));
          $persen = $k->kuota > 0 ? min(100, round((($k->kuota - $sisa) / $k->kuota) * 100)) : 0;
          $penuh = $k->status === 'dibuka' && $sisa === 0;
        @endphp
        <article class="kg-card">
          <div class="kg-top">
            <div>
              <h2>{{ $k->nama }}</h2>
              <p class="kg-by">oleh {{ $k->penyelenggara }}</p>
            </div>
            @if ($penuh)
              <span class="badge badge-penuh">Kuota penuh</span>
            @else
              <span class="badge badge-{{ $k->status }}">{{ ucfirst($k->status) }}</span>
            @endif
          </div>

          <p class="kg-desc">{{ \Illuminate\Support\Str::limit($k->deskripsi, 110) }}</p>

          <ul class="kg-meta">
            <li><b>Tanggal</b> {{ \Carbon\Carbon::parse($k->tanggal)->locale('id')->translatedFormat('d F Y') }}</li>
            <li><b>Lokasi</b> {{ $k->lokasi }}</li>
          </ul>

          <div class="kg-quota">
            <small><span>Sisa kuota</span><span>{{ $sisa }} dari {{ $k->kuota }}</span></small>
            <div class="bar {{ $penuh ? 'full' : '' }}"><i style="width:{{ $persen }}%"></i></div>
          </div>
        </article>
      @endforeach
    </div>
  @endif
</div>

@endsection