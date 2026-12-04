<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - SIFAK</title>

    <link rel="stylesheet" href="{{ asset('css/buat-pengaduan.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
@php
    $user = auth()->user();
@endphp

<div class="sifak-layout" id="sifakLayout">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        {{-- LOGO --}}
<div class="logo">
    <img src="{{ asset('images/logo-sifak.png') }}"
         alt="Logo SIFAK"
         class="logo-image">
</div>

        {{-- MENU SIDEBAR --}}
        <nav class="sidebar-menu">

            {{-- MENU DASHBOARD --}}
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="menu-item {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('mahasiswa.dashboard') ? 'page' : '' }}">

                <i class="bi bi-grid-1x2-fill menu-icon"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            {{-- MENU BUAT PENGADUAN --}}
            <a href="{{ route('mahasiswa.pengaduan.create') }}"
               class="menu-item {{ request()->routeIs('mahasiswa.pengaduan.create') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('mahasiswa.pengaduan.create') ? 'page' : '' }}">

                <i class="bi bi-file-earmark-plus menu-icon"></i>
                <span class="menu-text">Buat Pengaduan</span>
            </a>

            <a href="{{ route('mahasiswa.arsip.index') }}"
               class="menu-item {{ request()->routeIs('mahasiswa.arsip.*') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('mahasiswa.arsip.*') ? 'page' : '' }}">
               
               <i class="bi bi-archive-fill menu-icon"></i>
               <span class="menu-text">Arsip Pengaduan</span>
            </a>

        </nav>

    </aside>

    {{-- AREA UTAMA --}}
    <div class="main-area">

        {{-- HEADER --}}
        <header class="topbar">

        {{-- TOGGLE SIDEBAR --}}
        <button type="button"
        class="sidebar-toggle"
        id="sidebarToggle"
        aria-label="Buka atau tutup sidebar"
        aria-expanded="true">

    <svg viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">

        <line x1="4" y1="6" x2="20" y2="6"/>
        <line x1="4" y1="12" x2="20" y2="12"/>
        <line x1="4" y1="18" x2="20" y2="18"/>

    </svg>
</button>

            {{-- PROFIL MAHASISWA --}}
            <div class="user-info">

                <div class="user-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    </svg>
                </div>

                <div class="nama-user">
                    {{ $user->mahasiswa->nama_mahasiswa ?? $user->email }}
                </div>

            </div>

            {{-- LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>

        </header>

        {{-- CONTENT --}}
        <main class="dashboard-content">

            <h1>Buat Pengaduan</h1>

            <p class="welcome-text">
                Laporkan kerusakan fasilitas kampus dengan lengkap.
            </p>

            {{-- ERROR VALIDASI --}}
            @if($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ALERT SUKSES --}}
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM PENGADUAN --}}
            <form action="{{ route('mahasiswa.pengaduan.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="form-pengaduan">

                @csrf

                {{-- NAMA FASILITAS --}}
                <div class="form-group">

                    <label for="id_fasilitas">
                        Nama Fasilitas
                    </label>

                    <select name="id_fasilitas"
                            id="id_fasilitas"
                            class="form-control @error('id_fasilitas') is-invalid @enderror"
                            required>

                        <option value="" disabled
                            {{ old('id_fasilitas') ? '' : 'selected' }}>
                            Pilih fasilitas
                        </option>

                        @foreach($fasilitas as $item)
                            <option value="{{ $item->id_fasilitas }}"
                                {{ old('id_fasilitas') == $item->id_fasilitas ? 'selected' : '' }}>
                                {{ $item->nama_fasilitas }}
                            </option>
                        @endforeach

                    </select>

                    @error('id_fasilitas')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- TANGGAL --}}
                <div class="form-group">

                    <label for="tanggal_pengaduan">
                        Tanggal
                    </label>

                    <input type="date"
                           name="tanggal_pengaduan"
                           id="tanggal_pengaduan"
                           class="form-control @error('tanggal_pengaduan') is-invalid @enderror"
                           value="{{ old('tanggal_pengaduan') }}"
                           required>

                    @error('tanggal_pengaduan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

{{-- LOKASI --}}

<div class="location-row">

    {{-- GEDUNG --}}
    <div class="form-group">
        <label for="gedung">Gedung</label>

        <select id="gedung" class="form-control" required>
            <option value="">Pilih Gedung</option>
            <option value="Gedung Pendidikan Vokasi">Gedung Pendidikan Vokasi</option>
            <option value="Gedung Pendidikan FLTB">Gedung Pendidikan FLTB</option>
            <option value="Gedung Rektorat">Gedung Rektorat</option>
            <option value="Center of Technology (CoT)">Center of Technology (CoT)</option>
            <option value="Auditorium Bhakti Pos Indonesia">Auditorium Bhakti Pos Indonesia</option>
            <option value="Student Center">Student Center</option>
            <option value="Perpustakaan">Perpustakaan</option>
            <option value="Gedung Head Office YPBPI">Gedung Head Office YPBPI</option>
            <option value="Gedung Olahraga (GOR)">Gedung Olahraga (GOR)</option>
            <option value="Laboratorium Komputer">Laboratorium Komputer</option>
            <option value="Laboratorium Bahasa">Laboratorium Bahasa</option>
            <option value="Pendopo">Pendopo</option>
            <option value="Kantin Orange">Kantin Orange</option>
            <option value="Masjid Kampus">Masjid Kampus</option>
            <option value="Lapangan Tenis">Lapangan Tenis</option>
        </select>
    </div>

    {{-- RUANGAN --}}
    <div class="form-group">
        <label for="ruangan">Ruangan</label>

        <select id="ruangan"
                class="form-control"
                required
                disabled>
            <option value="">Pilih Gedung Terlebih Dahulu</option>
        </select>
    </div>

</div>

{{-- DETAIL LOKASI --}}
<div class="form-group">
    <label for="detail_lokasi">Detail Lokasi (Opsional)</label>

    <input type="text"
           id="detail_lokasi"
           class="form-control"
           placeholder="Contoh: dekat tangga atau depan toilet">
</div>

<input type="hidden"
       name="lokasi"
       id="lokasi"
       value="{{ old('lokasi') }}">

@error('lokasi')
    <div class="error-text">{{ $message }}</div>
@enderror

                {{-- DESKRIPSI --}}
                <div class="form-group">

                    <label for="deskripsi">
                        Deskripsi Kerusakan
                    </label>

                    <textarea name="deskripsi"
                              id="deskripsi"
                              rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Jelaskan kerusakan yang terjadi..."
                              required>{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- FOTO --}}
                <div class="form-group">

                    <label class="form-label" for="foto">
                        Foto
                    </label>

                    <label for="foto" class="upload-box">

                        <span id="uploadText">
                            Klik untuk mengunggah foto
                        </span>

                        <img src=""
                             alt="Preview foto"
                             class="upload-preview"
                             id="uploadPreview">

                        <input type="file"
                               name="foto"
                               id="foto"
                               accept="image/*"
                               required>

                    </label>

                    @error('foto')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                {{-- BUTTON KIRIM --}}
                <div class="form-actions">

                    <button type="submit" class="btn-submit">
                        Kirim Pengaduan
                    </button>

                </div>

            </form>

        </main>

    </div>

</div>

<script src="{{ asset('js/buat-pengaduan.js') }}"></script>

</body>
</html>