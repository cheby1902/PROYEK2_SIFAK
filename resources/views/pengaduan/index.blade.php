
@extends('layouts.app')

@section('title', 'Kelola Pengaduan - SIFAK')

@section('content')
<h1>Kelola Pengaduan</h1>
<p class="sub">Lihat detail pengaduan dan ubah status pengaduan.</p>

<div class="section-head">
    <h2>Daftar Pengaduan</h2>

   @include('partials.filter-dropdown', ['options' => $filterOptions])
</div>

@include('partials.tabel-pengaduan', ['pengaduan' => $pengaduan])
@endsection
