@extends('layouts.app')

@section('title', 'Dashboard Akademik - SIFAK')

@section('content')
<h1>Dashboard Akademik</h1>
<p class="sub">Ringkasan data pengguna SIFAK.</p>

{{-- Pengguna per role --}}
<div class="section-head"><h2>Pengguna</h2></div>
<div class="dashboard-stats">
    <div class="stat-card stat-total">
        <div class="stat-card-top">
            <span class="stat-label">Total Pengguna</span>
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="stat-number">{{ $totalUser }}</div>
        <div class="stat-description">Semua akun SIFAK</div>
    </div>

    <div class="stat-card stat-role-mahasiswa">
        <div class="stat-card-top">
            <span class="stat-label">Mahasiswa</span>
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <div class="stat-number">{{ $jumlahRole['mahasiswa'] }}</div>
        <div class="stat-description">Akun role mahasiswa</div>
    </div>

    <div class="stat-card stat-role-sarpras">
        <div class="stat-card-top">
            <span class="stat-label">Sarpras</span>
            <i class="bi bi-tools"></i>
        </div>
        <div class="stat-number">{{ $jumlahRole['sarpras'] }}</div>
        <div class="stat-description">Akun role sarpras</div>
    </div>

    <div class="stat-card stat-role-akademik">
        <div class="stat-card-top">
            <span class="stat-label">Akademik</span>
            <i class="bi bi-person-badge-fill"></i>
        </div>
        <div class="stat-number">{{ $jumlahRole['akademik'] }}</div>
        <div class="stat-description">Akun role akademik</div>
    </div>
</div>

{{-- Mahasiswa per jenjang --}}
<div class="section-head"><h2>Mahasiswa per Jenjang</h2></div>
<div class="dashboard-stats">
    @foreach($jumlahJenjang as $jenjang => $jumlah)
        <a href="{{ route('akademik.mahasiswa.index', ['jenjang' => $jenjang]) }}"
           class="stat-card stat-jenjang stat-jenjang-{{ strtolower($jenjang) }}">
            <div class="stat-card-top">
                <span class="stat-label">Jenjang {{ $jenjang }}</span>
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <div class="stat-number">{{ $jumlah }}</div>
            <div class="stat-description">Klik untuk melihat daftar</div>
        </a>
    @endforeach
</div>

{{-- Mahasiswa terbaru --}}
<div class="section-head"><h2>Mahasiswa Terbaru</h2></div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>NPM</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswaTerbaru as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $m->nama_mahasiswa }}</td>
                    <td>{{ $m->user?->email }}</td>
                    <td>{{ $m->npm }}</td>
                    <td>{{ $m->jurusan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">Belum ada data mahasiswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="lihat-semua">
    <a href="{{ route('akademik.mahasiswa.index') }}">
        Lihat semua mahasiswa <i class="bi bi-arrow-right"></i>
    </a>
</div>
@endsection