@extends('layouts.landing')
@section('title', 'Semua Kegiatan - ASTERA')
@section('content')
@include('kegiatan._styles')
<section class="kg-hero"><div class="kg-hero-in"><span class="kg-eyebrow">Jelajahi peluang kebaikan</span><h1>Semua Kegiatan ASTERA</h1><p>Temukan seluruh kegiatan sosial dari berbagai bidang. Lihat kegiatan yang masih tersedia, kuota penuh, pendaftaran ditutup, hingga kegiatan yang telah selesai.</p><div class="kg-actions"><a class="btn btn-ghost" href="{{ route('landing') }}">Kembali ke beranda</a></div></div></section>
<div class="kg-wrap">
  <div class="kg-summary"><span>Seluruh kegiatan yang terdaftar di ASTERA</span><strong>{{ $total }} kegiatan</strong></div>
  @if ($kegiatan->isEmpty())
    <div class="kg-empty"><h2>Belum ada kegiatan</h2><p>Kegiatan yang ditambahkan oleh admin akan muncul di halaman ini.</p></div>
  @else
    <div class="kg-grid">@foreach ($kegiatan as $k) @include('kegiatan._card', ['k' => $k, 'terisi' => $terisi]) @endforeach</div>
  @endif
</div>
@endsection