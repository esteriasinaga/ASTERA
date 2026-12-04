@extends('layouts.landing')
@section('title', 'Cari Kegiatan - ASTERA')
@section('content')
@include('kegiatan._styles')
<section class="kg-hero"><div class="kg-hero-in"><span class="kg-eyebrow">Temukan kegiatan yang tepat</span><h1>Cari Kegiatan</h1><p>Gunakan filter bidang, lokasi, status, atau kata kunci. Halaman ini hanya menampilkan kegiatan yang sesuai dengan filter yang kamu pilih.</p></div></section>
<div class="kg-filter">
  <form action="{{ route('cari.kegiatan') }}" method="get">
    <div><label for="q">Kata kunci</label><input id="q" name="q" type="search" value="{{ $filter['q'] }}" placeholder="Nama atau deskripsi"></div>
    <div><label for="bidang">Bidang</label><select id="bidang" name="bidang"><option value="">Semua bidang</option>@foreach ($bidangList as $bidang)<option value="{{ $bidang }}" @selected($filter['bidang'] === $bidang)>{{ $bidang }}</option>@endforeach</select></div>
    <div><label for="lokasi">Lokasi</label><input id="lokasi" name="lokasi" type="text" value="{{ $filter['lokasi'] }}" placeholder="Contoh: Jember"></div>
    <div><label for="status">Status kegiatan</label><select id="status" name="status"><option value="">Semua status</option><option value="dibuka" @selected($filter['status'] === 'dibuka')>Tersedia / dibuka</option><option value="penuh" @selected($filter['status'] === 'penuh')>Kuota penuh</option><option value="ditutup" @selected($filter['status'] === 'ditutup')>Pendaftaran ditutup</option><option value="selesai" @selected($filter['status'] === 'selesai')>Selesai</option></select></div>
    <button class="btn btn-primary" type="submit">Cari</button>
  </form>
</div>
<div class="kg-wrap">
  @if (!$sudahMencari)
    <p class="kg-result-note">Pilih minimal satu filter di atas untuk menampilkan hasil pencarian.</p>
    @if (!empty($pencarianTerakhir))
      <p class="kg-result-note">Pencarian terakhirmu: <a href="{{ route('cari.kegiatan', $pencarianTerakhir) }}" style="color:var(--gold);font-weight:600">{{ collect($pencarianTerakhir)->implode(' · ') }}</a> (klik untuk melanjutkan)</p>
    @endif
    <div class="kg-empty"><h2>Mulai pencarian kegiatan</h2><p>Hasil tidak akan menampilkan seluruh kegiatan. Tentukan filter terlebih dahulu agar daftar yang muncul sesuai kebutuhanmu.</p><div class="kg-actions" style="justify-content:center"><a class="btn btn-ghost" href="{{ route('kegiatan.index') }}">Lihat semua kegiatan</a></div></div>
  @else
    <p class="kg-result-note">{{ $kegiatan->count() }} kegiatan sesuai dengan filter pencarianmu.</p>
    @if ($kegiatan->isEmpty())
      <div class="kg-empty"><h2>Kegiatan tidak ditemukan</h2><p>Tidak ada kegiatan yang cocok dengan filter tersebut. Coba ubah bidang, lokasi, status, atau kata kunci.</p><div class="kg-actions" style="justify-content:center"><a class="btn btn-ghost" href="{{ route('cari.kegiatan') }}">Reset filter</a><a class="btn btn-ghost" href="{{ route('kegiatan.index') }}">Lihat semua kegiatan</a></div></div>
    @else
      <div class="kg-grid">@foreach ($kegiatan as $k) @include('kegiatan._card', ['k' => $k, 'terisi' => $terisi]) @endforeach</div>
    @endif
  @endif
</div>
@endsection