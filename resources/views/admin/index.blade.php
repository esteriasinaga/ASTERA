@extends('layouts.landing')

@section('title', 'Kelola kegiatan - ASTERA')
@section('hide_footer', '1')

@section('content')
<div class="ad-wrap">

  <div class="ad-title">
    <div>
      <h1>Kelola kegiatan</h1>
      <p>{{ $kegiatan->count() }} kegiatan ditemukan.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.kegiatan.create') }}">Tambah kegiatan</a>
  </div>

  @if (session('status'))
    <div class="ad-flash" role="status">{{ session('status') }}</div>
  @endif
  @if (session('error'))
    <div class="ad-flash err" role="alert">{{ session('error') }}</div>
  @endif

  <section class="ad-panel">
    <form class="ad-filter" action="{{ route('admin.kegiatan.index') }}" method="get">
      <div>
        <label for="q">Cari</label>
        <input id="q" type="text" name="q" value="{{ $filter['q'] }}" placeholder="Nama, lokasi, atau penyelenggara">
      </div>
      <div>
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="">Semua status</option>
          <option value="dibuka" @selected($filter['status'] === 'dibuka')>Dibuka</option>
          <option value="ditutup" @selected($filter['status'] === 'ditutup')>Ditutup</option>
          <option value="selesai" @selected($filter['status'] === 'selesai')>Selesai</option>
        </select>
      </div>
      <button class="btn btn-ghost" type="submit">Terapkan</button>
    </form>

    @if ($kegiatan->isEmpty())
      <p style="color:var(--muted);padding:24px 0;text-align:center">Belum ada kegiatan yang sesuai.</p>
    @else
      <div class="ad-scroll">
        <table class="ad-table">
          <thead>
            <tr>
              <th>Kegiatan</th>
              <th>Tanggal</th>
              <th>Lokasi</th>
              <th>Terisi</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($kegiatan as $k)
              @php $isi = $terisi[$k->id] ?? 0; @endphp
              <tr>
                <td>{{ $k->nama }}<small>{{ $k->penyelenggara }}</small></td>
                <td>{{ \Carbon\Carbon::parse($k->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                <td>{{ $k->lokasi }}</td>
                <td>{{ $isi }} / {{ $k->kuota }}</td>
                <td><span class="badge badge-{{ $k->status }}">{{ ucfirst($k->status) }}</span></td>
                <td>
                  <div class="ad-actions">
                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.kegiatan.edit', $k->id) }}">Ubah</a>
                    <form action="{{ route('admin.kegiatan.destroy', $k->id) }}" method="post"
                          onsubmit="return confirm('Hapus kegiatan &quot;{{ addslashes($k->nama) }}&quot;? Tindakan ini tidak bisa dibatalkan.')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

</div>
@endsection
