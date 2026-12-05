@extends('layouts.app')
@section('title', 'Dashboard Sarpras - SIFAK')

@section('content')
<h1>Dashboard Sarpras</h1>
<p class="sub">Ringkasan pengaduan fasilitas kampus.</p>

<div class="cards">
    @foreach($stats as $label => $jumlah)
        <div class="card">
            <small>{{ \App\Models\Pengaduan::labelStatus($label) }}</small>
            <b>{{ $jumlah }}</b>
        </div>
    @endforeach
</div>

<div class="section-head">
    <h2>Pengaduan Terbaru</h2>
</div>

@include('partials.tabel-pengaduan', [
    'pengaduan' => $pengaduan,
    'emptyText' => 'Belum ada pengaduan yang perlu ditangani.',
])

<div class="lihat-semua">
    <a href="{{ route('sarpras.pengaduan.index') }}">
        Lihat Semua Pengaduan
        <i class="bi bi-arrow-right"></i>
    </a>
</div>
@endsection