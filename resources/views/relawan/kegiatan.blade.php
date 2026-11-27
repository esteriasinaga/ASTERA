@extends('layouts.app')
@section('title', 'Daftar Kegiatan - ASTERA')

@section('content')
<div class="card">
    <h2>Daftar Kegiatan</h2>
    <p>Halo, {{ auth()->user()->name }}. Daftar kegiatan yang dibuka (KF-13) dibuat pada tahap berikutnya.</p>
</div>
@endsection
