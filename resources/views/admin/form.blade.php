@extends('layouts.landing')

@php $ubah = isset($kegiatan) && $kegiatan; @endphp

@section('title', ($ubah ? 'Ubah kegiatan' : 'Tambah kegiatan') . ' - ASTERA')
@section('hide_footer', '1')

@section('content')
<div class="ad-wrap">

  <div class="ad-title">
    <div>
      <h1>{{ $ubah ? 'Ubah kegiatan' : 'Tambah kegiatan' }}</h1>
      <p>{{ $ubah ? 'Perbarui informasi kegiatan.' : 'Isi informasi kegiatan yang akan dibuka untuk relawan.' }}</p>
    </div>
    <a class="btn btn-ghost" href="{{ route('admin.kegiatan.index') }}">Kembali</a>
  </div>

  <section class="ad-panel">
    <form class="ad-form" method="post" novalidate
          action="{{ $ubah ? route('admin.kegiatan.update', $kegiatan->id) : route('admin.kegiatan.store') }}">
      @csrf
      @if ($ubah) @method('PUT') @endif

      <div>
        <label for="nama">Nama kegiatan</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $kegiatan->nama ?? '') }}" maxlength="150" required>
        @error('nama')<p class="err">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $kegiatan->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<p class="err">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="bidang">Bidang kegiatan</label>
        @php $bidangDipilih = old('bidang', $kegiatan->bidang ?? 'Lingkungan'); @endphp
        <select id="bidang" name="bidang" required>
          @foreach (['Pendidikan', 'Kesehatan', 'Lingkungan', 'Pemberdayaan', 'Tanggap bencana'] as $bidang)
            <option value="{{ $bidang }}" @selected($bidangDipilih === $bidang)>{{ $bidang }}</option>
          @endforeach
        </select>
        @error('bidang')<p class="err">{{ $message }}</p>@enderror
      </div>

      <div class="ad-grid2">
        <div>
          <label for="tanggal">Tanggal</label>
          <input id="tanggal" type="date" name="tanggal"
                 value="{{ old('tanggal', $ubah ? \Carbon\Carbon::parse($kegiatan->tanggal)->format('Y-m-d') : '') }}" required>
          @error('tanggal')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="kuota">Kuota relawan</label>
          <input id="kuota" type="number" name="kuota" min="1" value="{{ old('kuota', $kegiatan->kuota ?? '') }}" required>
          @error('kuota')<p class="err">{{ $message }}</p>@enderror
        </div>
      </div>

      <div>
        <label for="lokasi">Lokasi</label>
        <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi ?? '') }}" maxlength="200" required>
        @error('lokasi')<p class="err">{{ $message }}</p>@enderror
      </div>

      <div class="ad-grid2">
        <div>
          <label for="penyelenggara">Penyelenggara</label>
          <input id="penyelenggara" type="text" name="penyelenggara" value="{{ old('penyelenggara', $kegiatan->penyelenggara ?? '') }}" maxlength="150" required>
          @error('penyelenggara')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="status">Status</label>
          @php $st = old('status', $kegiatan->status ?? 'dibuka'); @endphp
          <select id="status" name="status" required>
            <option value="dibuka" @selected($st === 'dibuka')>Dibuka</option>
            <option value="ditutup" @selected($st === 'ditutup')>Ditutup</option>
            <option value="selesai" @selected($st === 'selesai')>Selesai</option>
          </select>
          @error('status')<p class="err">{{ $message }}</p>@enderror
        </div>
      </div>

      <div class="row">
        <button class="btn btn-primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan kegiatan' }}</button>
        <a class="btn btn-ghost" href="{{ route('admin.kegiatan.index') }}">Batal</a>
      </div>
    </form>
  </section>

</div>
@endsection
