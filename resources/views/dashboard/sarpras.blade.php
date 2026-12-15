@extends('layouts.app')
@section('title', 'Dashboard Sarpras - SIFAK')

@section('content')
<h1>Dashboard Sarpras</h1>
<p class="sub">Ringkasan pengaduan fasilitas kampus.</p>

<div class="dashboard-stats">

    <div class="stat-card stat-total">
        <div class="stat-card-top">
            <span class="stat-label">Total Pengaduan</span>
            <i class="bi bi-clipboard-data"></i>
        </div>
        <div class="stat-number">{{ $stats['Total Pengaduan'] }}</div>
        <div class="stat-description">Seluruh pengaduan masuk</div>
    </div>

    <div class="stat-card stat-menunggu">
        <div class="stat-card-top">
            <span class="stat-label">Menunggu</span>
            <i class="bi bi-clock-history"></i>
        </div>
        <div class="stat-number">{{ $stats['Menunggu'] }}</div>
        <div class="stat-description">Belum ditangani</div>
    </div>

    <div class="stat-card stat-pengecekan">
        <div class="stat-card-top">
            <span class="stat-label">Melakukan Pengecekan</span>
            <i class="bi bi-search"></i>
        </div>
        <div class="stat-number">{{ $stats['Melakukan Pengecekan'] }}</div>
        <div class="stat-description">Sedang diperiksa</div>
    </div>

    <div class="stat-card stat-diproses">
        <div class="stat-card-top">
            <span class="stat-label">Diproses</span>
            <i class="bi bi-gear"></i>
        </div>
        <div class="stat-number">{{ $stats['Diproses'] }}</div>
        <div class="stat-description">Sedang ditangani</div>
    </div>

    <div class="stat-card stat-selesai">
        <div class="stat-card-top">
            <span class="stat-label">Selesai</span>
            <i class="bi bi-check-circle"></i>
        </div>
        <div class="stat-number">{{ $stats['Selesai'] }}</div>
        <div class="stat-description">Pengaduan selesai</div>
    </div>

    <div class="stat-card stat-ditolak">
        <div class="stat-card-top">
            <span class="stat-label">Ditolak</span>
            <i class="bi bi-x-circle"></i>
        </div>
        <div class="stat-number">{{ $stats['Ditolak'] }}</div>
        <div class="stat-description">Pengaduan ditolak</div>
    </div>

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