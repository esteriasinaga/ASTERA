@extends('layouts.landing')
@section('title', 'Daftar Kegiatan - ASTERA')
@section('hide_footer', '1')

@section('content')
<div class="ad-wrap">
  <div class="ad-title">
    <div>
      <h1>Daftar Kegiatan</h1>
      <p>Halo, {{ auth()->user()->name }}.</p>
    </div>
  </div>
  <section class="ad-panel">
    <p style="color:var(--muted)">Daftar kegiatan yang dibuka (KF-13) dibuat pada tahap berikutnya.</p>
  </section>
</div>
@endsection
