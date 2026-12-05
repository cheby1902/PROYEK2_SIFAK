@extends('layouts.app')
@section('title', 'Arsip Pengaduan - SIFAK')

@section('content')
<h1>Arsip Pengaduan</h1>
<p class="sub">Riwayat pengaduan yang telah selesai diproses dan ditolak.</p>

<div class="section-head">
    <h2>Daftar Arsip Pengaduan</h2>
    @include('partials.filter-dropdown', ['options' => $filterOptions])
</div>

@include('partials.tabel-pengaduan', [
    'pengaduan' => $pengaduan,
    'emptyText' => 'Belum ada arsip pengaduan.',
])
@endsection