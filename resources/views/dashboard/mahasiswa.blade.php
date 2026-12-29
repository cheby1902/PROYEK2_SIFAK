
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Mahasiswa - SIFAK</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard/mahasiswa.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<div class="sifak-layout" id="sifakLayout">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        <div class="logo">
            <img src="{{ asset('images/logo-sifak.png') }}"
                 alt="Logo SIFAK"
                 class="logo-image">
        </div>

        <nav class="sidebar-menu">

            <a href="{{ route('mahasiswa.dashboard') }}"
               class="menu-item {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('mahasiswa.dashboard') ? 'page' : 'false' }}">

                <i class="bi bi-grid-1x2-fill menu-icon"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <a href="{{ route('mahasiswa.pengaduan.create') }}"
               class="menu-item {{ request()->routeIs('mahasiswa.pengaduan.create') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('mahasiswa.pengaduan.create') ? 'page' : 'false' }}">

                <i class="bi bi-file-earmark-plus menu-icon"></i>
                <span class="menu-text">Buat Pengaduan</span>
            </a>

            <a href="{{ route('mahasiswa.arsip.index') }}"
               class="menu-item {{ request()->routeIs('mahasiswa.arsip.*') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('mahasiswa.arsip.*') ? 'page' : 'false' }}">

                <i class="bi bi-archive-fill menu-icon"></i>
                <span class="menu-text">Arsip Pengaduan</span>
            </a>

        </nav>
    </aside>


    {{-- AREA UTAMA --}}
    <div class="main-area">

        {{-- TOPBAR --}}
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


            {{-- INFORMASI USER --}}
            <div class="user-info">

                <div class="user-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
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


            {{-- NOTIFIKASI --}}
            <div class="notification-wrapper"
                 id="notificationWrapper"
                 data-user-id="{{ $user->id_user }}">

                <button type="button"
                        class="notification-btn"
                        id="notificationBtn"
                        aria-label="Notifikasi"
                        aria-expanded="false"
                        aria-controls="notificationDropdown">

                    <i class="bi bi-bell"></i>

                    <span class="notification-count"
                          id="notificationCount"
                          style="{{ ($notifikasi ?? collect())->isEmpty() ? 'display: none;' : '' }}">

                        {{ ($notifikasi ?? collect())->count() }}

                    </span>

                </button>


                {{-- DROPDOWN NOTIFIKASI --}}
                <div class="notification-dropdown"
                     id="notificationDropdown"
                     aria-hidden="true">

                    <div class="notification-heading">
                        Notifikasi
                    </div>

                    @forelse($notifikasi ?? [] as $notif)

                        <a href="{{ route('mahasiswa.pengaduan.show', $notif->id_pengaduan) }}"
                           class="notification-item"
                           data-notification-id="{{ $notif->id_riwayat }}">

                            <strong>
                                Status pengaduan: {{ $notif->status }}
                            </strong>

                            <span>
                                {{ $notif->pengaduan?->fasilitas?->nama_fasilitas ?? 'Pengaduan' }}
                            </span>

                            @if($notif->keterangan)
                                <small>
                                    {{ $notif->keterangan }}
                                </small>
                            @endif

                            <time>
                                {{ $notif->tanggal_perubahan?->format('d M Y, H:i') }}
                            </time>

                        </a>

                    @empty

                        <div class="notification-empty">
                            Belum ada notifikasi.
                        </div>

                    @endforelse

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


        {{-- KONTEN DASHBOARD --}}
        <main class="dashboard-content">

            <h1>Dashboard Mahasiswa</h1>

            <p class="welcome-text">
                Selamat datang di SIFAK!
            </p>


            {{-- ALERT SUKSES --}}
            @if(session('success'))

                <div class="alert-success" id="successAlert">

                    <span>
                        {{ session('success') }}
                    </span>

                    <button type="button"
                            class="alert-close"
                            id="alertClose"
                            aria-label="Tutup pemberitahuan">

                        &times;

                    </button>

                </div>

            @endif


            {{-- STATISTIK PENGADUAN --}}
            <div class="dashboard-stats">

                {{-- TOTAL --}}
                <div class="stat-card stat-total">

                    <div class="stat-card-top">
                        <span class="stat-label">Total Pengaduan</span>
                        <i class="bi bi-clipboard-data"></i>
                    </div>

                    <div class="stat-number">
                        {{ $totalPengaduan }}
                    </div>

                    <div class="stat-description">
                        Seluruh pengaduan kamu
                    </div>

                </div>


                {{-- MENUNGGU --}}
                <div class="stat-card stat-menunggu">

                    <div class="stat-card-top">
                        <span class="stat-label">Menunggu</span>
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahStatus['Menunggu'] }}
                    </div>

                    <div class="stat-description">
                        Menunggu penanganan
                    </div>

                </div>


                {{-- MELAKUKAN PENGECEKAN --}}
                <div class="stat-card stat-pengecekan">

                    <div class="stat-card-top">
                        <span class="stat-label">Melakukan Pengecekan</span>
                        <i class="bi bi-search"></i>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahStatus['Melakukan Pengecekan'] }}
                    </div>

                    <div class="stat-description">
                        Sedang diperiksa
                    </div>

                </div>


                {{-- DIPROSES --}}
                <div class="stat-card stat-diproses">

                    <div class="stat-card-top">
                        <span class="stat-label">Diproses</span>
                        <i class="bi bi-gear"></i>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahStatus['Diproses'] }}
                    </div>

                    <div class="stat-description">
                        Sedang ditangani
                    </div>

                </div>


                {{-- SELESAI --}}
                <div class="stat-card stat-selesai">

                    <div class="stat-card-top">
                        <span class="stat-label">Selesai</span>
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahStatus['Selesai'] }}
                    </div>

                    <div class="stat-description">
                        Pengaduan selesai
                    </div>

                </div>


                {{-- DITOLAK --}}
                <div class="stat-card stat-ditolak">

                    <div class="stat-card-top">
                        <span class="stat-label">Ditolak</span>
                        <i class="bi bi-x-circle"></i>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahStatus['Ditolak'] }}
                    </div>

                    <div class="stat-description">
                        Pengaduan ditolak
                    </div>

                </div>

            </div>


            {{-- RIWAYAT PENGADUAN --}}
            <section class="history-section">

                {{-- JUDUL DAN FILTER --}}
                <div class="history-toolbar">

                    <h2>Riwayat Pengaduan</h2>


                    {{-- FILTER --}}
                    <div class="filter-wrapper" id="filterWrapper">

                        <button type="button"
                                class="filter-btn"
                                id="filterBtn"
                                aria-expanded="false"
                                aria-controls="filterDropdown">

                            <i class="bi bi-funnel"></i>

                            <span>Filter</span>

                            <i class="bi bi-chevron-down filter-arrow"></i>

                        </button>


                        {{-- DROPDOWN FILTER --}}
                        <div class="filter-dropdown"
                             id="filterDropdown"
                             aria-hidden="true">

                            <div class="filter-heading">
                                Filter Status
                            </div>


                            <button type="button"
                                    class="filter-option active"
                                    data-filter="semua">

                                <span>Semua</span>

                                <i class="bi bi-check2 filter-check"></i>

                            </button>


                            <button type="button"
                                    class="filter-option"
                                    data-filter="menunggu">

                                <span>Menunggu</span>

                                <i class="bi bi-check2 filter-check"></i>

                            </button>


                            <button type="button"
                                    class="filter-option"
                                    data-filter="melakukan pengecekan">

                                <span>Melakukan Pengecekan</span>

                                <i class="bi bi-check2 filter-check"></i>

                            </button>


                            <button type="button"
                                    class="filter-option"
                                    data-filter="diproses">

                                <span>Diproses</span>

                                <i class="bi bi-check2 filter-check"></i>

                            </button>

                        </div>

                    </div>

                </div>


                {{-- TABEL RIWAYAT --}}
                {{-- TABEL --}}
                <div class="table-container">

                    <table class="history-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Fasilitas</th>
                                <th>Gedung</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="archiveTableBody">

                            {{-- DATA PENGADUAN --}}
                            @forelse($pengaduan as $item)

                                @php
                                    // Ambil nama gedung dan ruangan
                                    // dari kolom lokasi yang tersimpan.
                                    $bagianLokasi = explode(' - ', $item->lokasi ?? '', 3);

                                    $gedung = trim($bagianLokasi[0] ?? '');
                                    $ruangan = trim($bagianLokasi[1] ?? '');
                                @endphp

                                <tr data-status="{{ \Illuminate\Support\Str::slug($item->status) }}">

                                    {{-- NOMOR --}}
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- FASILITAS --}}
                                    <td>
                                        {{ $item->fasilitas->nama_fasilitas ?? '-' }}
                                    </td>

                                    {{-- GEDUNG --}}
                                    <td>
                                        {{ $gedung !== '' ? $gedung : '-' }}
                                    </td>

                                    {{-- RUANGAN --}}
                                    <td>
                                        {{ $ruangan !== '' ? $ruangan : '-' }}
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td>
                                        {{ $item->tanggal_pengaduan
                                            ? $item->tanggal_pengaduan->format('d M Y')
                                            : '-' }}
                                    </td>

                                    {{-- DESKRIPSI --}}
                                    <td class="deskripsi">
                                        {{ $item->deskripsi ?? '-' }}
                                    </td>

                                    {{-- FOTO --}}
                                    <td>
                                        @if($item->foto)

                                            <button type="button"
        class="foto-btn"
        data-foto="{{ app()->environment('production') ? \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($item->foto, now()->addMinutes(30)) : asset('storage/'.$item->foto) }}"
        data-alt="Foto pengaduan fasilitas">
    Foto
</button>

                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $item->status)) }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="aksi">

                                        <a href="{{ route('mahasiswa.pengaduan.show', $item->id_pengaduan) }}?from=dashboard"
                                           class="detail-btn">
                                            Detail
                                        </a>

                                        <form action="{{ route('mahasiswa.pengaduan.destroy', $item->id_pengaduan) }}"
                                              method="POST"
                                              class="form-hapus">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="hapus-btn">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr id="archiveEmptyRow">
                                    <td colspan="9" class="empty-data">

                                        <div class="empty-icon">📋</div>

                                        <p id="archiveEmptyMessage">
                                            Belum ada arsip pengaduan.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</div>

{{-- MODAL PREVIEW FOTO PENGADUAN --}}
<div class="foto-modal" id="fotoModal" aria-hidden="true">
    <div class="foto-modal-content">
        <button type="button"
                id="fotoModalClose"
                class="foto-modal-close">
            &times;
        </button>

        <img src=""
             alt="Foto pengaduan fasilitas"
             id="previewFoto">
    </div>
</div>

{{-- JAVASCRIPT TERPISAH --}}
<script src="{{ asset('js/mahasiswa.js') }}" defer></script>

</body>
</html>
