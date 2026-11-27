@extends('layouts.landing')

@section('title', 'Dashboard admin - ASTERA')
@section('hide_footer', '1')

@section('content')
<div class="ad-wrap">

  <div class="ad-title">
    <div>
      <h1>Dashboard admin</h1>
      <p>Ringkasan kegiatan dan relawan ASTERA.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.kegiatan.create') }}">Tambah kegiatan</a>
  </div>

  <div class="ad-stats">
    <div class="ad-stat"><b>{{ $stat['relawan'] }}</b><span>Relawan terdaftar</span></div>
    <div class="ad-stat"><b>{{ $stat['kegiatan'] }}</b><span>Total kegiatan</span></div>
    <div class="ad-stat"><b>{{ $stat['dibuka'] }}</b><span>Kegiatan dibuka</span></div>
    <div class="ad-stat"><b>{{ $stat['pendaftaran'] }}</b><span>Total pendaftaran</span></div>
  </div>

  <section class="ad-panel">
    <h2>Kegiatan terdekat</h2>
    @if ($terdekat->isEmpty())
      <p style="color:var(--muted)">Belum ada kegiatan dibuka yang akan datang. <a href="{{ route('admin.kegiatan.create') }}" style="color:var(--g700);font-weight:600">Tambah kegiatan</a></p>
    @else
      <div class="ad-scroll">
        <table class="ad-table">
          <thead>
            <tr><th>Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Terisi</th></tr>
          </thead>
          <tbody>
            @foreach ($terdekat as $k)
              <tr>
                <td>{{ $k->nama }}<small>{{ $k->penyelenggara }}</small></td>
                <td>{{ \Carbon\Carbon::parse($k->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                <td>{{ $k->lokasi }}</td>
                <td>{{ $terisi[$k->id] ?? 0 }} / {{ $k->kuota }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

  <section class="ad-panel">
    <h2>Relawan terbaru</h2>
    @if ($relawanBaru->isEmpty())
      <p style="color:var(--muted)">Belum ada relawan yang mendaftar.</p>
    @else
      <div class="ad-scroll">
        <table class="ad-table">
          <thead>
            <tr><th>Nama</th><th>Email</th><th>Bergabung</th></tr>
          </thead>
          <tbody>
            @foreach ($relawanBaru as $r)
              <tr>
                <td>{{ $r->name }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->created_at ? \Carbon\Carbon::parse($r->created_at)->locale('id')->translatedFormat('d M Y') : '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

</div>
@endsection
