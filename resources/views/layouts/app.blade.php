<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIFAK')</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
@php $role = auth()->user()->role; @endphp

<div class="sifak-layout" id="sifakLayout">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        {{-- LOGO --}}
        <div class="logo">
            <img src="{{ asset('images/logo-sifak.png') }}" alt="Logo SIFAK" class="logo-image">
        </div>

        {{-- MENU SIDEBAR --}}
        <nav class="menu">
            @if($role === 'sarpras')
                @php
                    // Menu Arsip menyala di halaman arsip ATAU detail pengaduan Selesai/Ditolak
                    $menuArsip = request()->routeIs('sarpras.arsip.*') || ($dariArsip ?? false);
                @endphp

                <a href="{{ route('sarpras.dashboard') }}"
                   class="menu-item {{ request()->routeIs('sarpras.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill menu-icon"></i>
                    <span class="menu-text">Dashboard</span>
                </a>

                <a href="{{ route('sarpras.pengaduan.index') }}"
                   class="menu-item {{ request()->routeIs('sarpras.pengaduan.*') && ! $menuArsip ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check menu-icon"></i>
                    <span class="menu-text">Kelola Pengaduan</span>
                </a>

                <a href="{{ route('sarpras.arsip.index') }}"
                   class="menu-item {{ $menuArsip ? 'active' : '' }}">
                    <i class="bi bi-archive-fill menu-icon"></i>
                    <span class="menu-text">Arsip Pengaduan</span>
                </a>

                <a href="{{ route('sarpras.fasilitas.index') }}"
                   class="menu-item {{ request()->routeIs('sarpras.fasilitas.*') ? 'active' : '' }}">
                    <i class="bi bi-building menu-icon"></i>
                    <span class="menu-text">Kelola Fasilitas</span>
                </a>

                <a href="{{ route('sarpras.lokasi.index') }}"
                   class="menu-item {{ request()->routeIs('sarpras.lokasi.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt-fill menu-icon"></i>
                    <span class="menu-text">Kelola Lokasi</span>
                </a>

                        @elseif($role === 'akademik')
                <a href="{{ route('akademik.dashboard') }}"
                   class="menu-item {{ request()->routeIs('akademik.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill menu-icon"></i>
                    <span class="menu-text">Dashboard</span>
                </a>

                <a href="{{ route('akademik.mahasiswa.index') }}"
                   class="menu-item {{ request()->routeIs('akademik.mahasiswa.*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard-fill menu-icon"></i>
                    <span class="menu-text">Data Mahasiswa</span>
                </a>

                <a href="{{ route('akademik.user.index') }}"
                   class="menu-item {{ request()->routeIs('akademik.user.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill menu-icon"></i>
                    <span class="menu-text">Data User</span>
                </a>
            @endif
        </nav>
    </aside>

    {{-- AREA UTAMA --}}
    <div class="main">

        {{-- HEADER / TOPBAR --}}
        <header class="topbar">

            {{-- TOGGLE SIDEBAR --}}
            <button type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka atau tutup sidebar"
                    aria-expanded="true"
                    aria-controls="sidebar">
                <i class="bi bi-list"></i>
            </button>

            {{-- PROFIL --}}
            <div class="user-info">
                <div class="user-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    </svg>
                </div>
                <div class="nama-user">{{ \Illuminate\Support\Str::before(auth()->user()->email, '@') }}</div>
            </div>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </header>

        {{-- KONTEN --}}
        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>