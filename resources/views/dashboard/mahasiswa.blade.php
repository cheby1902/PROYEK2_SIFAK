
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
               aria-current="{{ request()->routeIs('mahasiswa.dashboard') ? 'page' : '' }}">

                <i class="bi bi-grid-1x2-fill menu-icon"></i>
                <span class="menu-text">Dashboard</span>
            </a>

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

        {{-- TOPBAR --}}
        <header class="topbar">

            <button type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka atau tutup sidebar"
                    aria-expanded="true"
                    aria-controls="sidebar">
                <i class="bi bi-list"></i>
            </button>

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
              style="{{ ($notifikasi ?? collect())->isEmpty() ? 'display:none;' : '' }}">
            {{ ($notifikasi ?? collect())->count() }}
        </span>

    </button>

    <div class="notification-dropdown" id="notificationDropdown">

        <div class="notification-heading">
            Notifikasi
        </div>

        @forelse($notifikasi ?? [] as $notif)

            <a href="{{ route('mahasiswa.pengaduan.show', $notif->id_pengaduan) }}"
               class="notification-item"
               data-notification-id="{{ $notif->id_riwayat }}">

                <strong>Status pengaduan: {{ $notif->status }}</strong>

                <span>
                    {{ $notif->pengaduan?->fasilitas?->nama_fasilitas ?? 'Pengaduan' }}
                </span>

                @if($notif->keterangan)
                    <small>{{ $notif->keterangan }}</small>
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

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>

        </header>

        {{-- CONTENT --}}
        <main class="dashboard-content">

            <h1>Dashboard Mahasiswa</h1>

            <p class="welcome-text">
                Selamat datang di SIFAK!
            </p>

            {{-- ALERT SUKSES --}}
            @if(session('success'))
                <div class="alert-success" id="successAlert">

                    <span>{{ session('success') }}</span>

                    <button type="button"
                            class="alert-close"
                            id="alertClose">
                        &times;
                    </button>

                </div>
            @endif

            {{-- TOTAL PENGADUAN --}}
            <div class="total-card">

                <div class="card-label">
                    Total Pengaduan
                </div>

                <div class="card-number">
                    {{ $totalPengaduan }}
                </div>

            </div>

            {{-- RIWAYAT PENGADUAN --}}
            <section class="history-section">

                {{-- JUDUL DAN FILTER --}}
                <div class="history-toolbar">

                    <h2>Riwayat Pengaduan</h2>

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
                        <div class="filter-dropdown" id="filterDropdown">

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
                                    data-filter="Melakukan Pengecekan">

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

                {{-- TABEL --}}
                <div class="table-container">

                    <table class="history-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Fasilitas</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="historyTableBody">

                            @forelse($pengaduan as $item)

                                <tr data-status="{{ strtolower(trim($item->status ?? 'menunggu')) }}">

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->fasilitas->nama_fasilitas ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->lokasi ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->tanggal_pengaduan
                                            ? $item->tanggal_pengaduan->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td class="deskripsi">
                                        {{ $item->deskripsi ?? '-' }}
                                    </td>

                                    {{-- FOTO --}}
                                    <td>
                                        @if($item->foto)
                                            <button type="button"
                                                    class="foto-btn"
                                                    data-foto="{{ asset('storage/' . $item->foto) }}"
                                                    data-alt="Foto pengaduan fasilitas">
                                                Foto
                                            </button>
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $item->status ?? 'menunggu')) }}">
                                            {{ ucfirst($item->status ?? 'Menunggu') }}
                                        </span>
                                    {{-- AKSI --}}
<td>
    <div class="aksi">

        <a href="{{ route('mahasiswa.pengaduan.show', $item->id_pengaduan) }}"
           class="detail-btn">
            Detail
        </a>

        <form action="{{ route('mahasiswa.pengaduan.destroy', $item->id_pengaduan) }}"
              method="POST"
              class="form-hapus">

            @csrf
            @method('DELETE')

            <button type="submit" class="hapus-btn">
                Hapus
            </button>

        </form>

    </div>
</td>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="empty-data">
                                        <div class="empty-icon">📋</div>
                                        <p>Belum ada pengaduan.</p>
                                    </td>
                                </tr>

                            @endforelse

                            {{-- PESAN KETIKA FILTER TIDAK MENEMUKAN DATA --}}
                            <tr id="filterEmptyRow" style="display: none;">
                                <td colspan="8" class="empty-data">
                                    <div class="empty-icon">📋</div>
                                    <p id="filterEmptyMessage">
                                        Belum ada pengaduan dengan status tersebut.
                                    </p>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</div>

{{-- MODAL PREVIEW FOTO --}}
<div class="foto-modal" id="fotoModal">

    <div class="foto-modal-content">

        <button type="button"
                class="foto-modal-close"
                id="fotoModalClose">
            &times;
        </button>

        <img src=""
             alt="Preview foto pengaduan"
             id="previewFoto">

    </div>

</div>

<script src="{{ asset('js/mahasiswa.js') }}"></script>

</body>
</html>