
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Pengaduan - SIFAK</title>

    <link rel="stylesheet" href="{{ asset('css/arsip.css') }}">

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
               class="menu-item">
                <i class="bi bi-grid-1x2-fill menu-icon"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <a href="{{ route('mahasiswa.pengaduan.create') }}"
               class="menu-item">
                <i class="bi bi-file-earmark-plus menu-icon"></i>
                <span class="menu-text">Buat Pengaduan</span>
            </a>

            <a href="{{ route('mahasiswa.arsip.index') }}"
               class="menu-item active"
               aria-current="page">
                <i class="bi bi-archive-fill menu-icon"></i>
                <span class="menu-text">Arsip Pengaduan</span>
            </a>

        </nav>

    </aside>

    {{-- AREA UTAMA --}}
    <div class="main-area">

        {{-- NAVBAR --}}
        <header class="topbar">

            <button type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka atau tutup sidebar"
                    aria-expanded="true"
                    aria-controls="sidebar">
                <i class="bi bi-list"></i>
            </button>

            {{-- PROFIL MAHASISWA --}}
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

                <div class="notification-dropdown"
                     id="notificationDropdown">

                    <div class="notification-heading">
                        Notifikasi
                    </div>

                    @forelse($notifikasi ?? [] as $notif)

                        <a href="{{ route('mahasiswa.pengaduan.show', $notif->id_pengaduan) }}?from=arsip"
                           class="notification-item"
                           data-notification-id="{{ $notif->id_riwayat }}">

                            <strong>
                                Status pengaduan: {{ $notif->status }}
                            </strong>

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

            <h1>Arsip Pengaduan</h1>

            <p class="welcome-text">
                Riwayat pengaduan yang telah selesai diproses dan ditolak.
            </p>

            {{-- RIWAYAT PENGADUAN --}}
            <section class="history-section">

                {{-- JUDUL DAN FILTER --}}
                <div class="archive-heading">

                    <h2>Daftar Arsip Pengaduan</h2>

                    {{-- FILTER --}}
                    <div class="filter-wrapper"
                         id="archiveFilterWrapper">

                        <button type="button"
                                class="filter-btn"
                                id="archiveFilterBtn"
                                aria-expanded="false"
                                aria-controls="archiveFilterDropdown">

                            <i class="bi bi-funnel"></i>
                            Filter
                            <i class="bi bi-chevron-down filter-chevron"></i>

                        </button>

                        {{-- DROPDOWN FILTER --}}
                        <div class="filter-dropdown"
                             id="archiveFilterDropdown">

                            <div class="filter-header">
                                Filter Status
                            </div>

                            <button type="button"
                                    class="filter-option active"
                                    data-filter="semua"
                                    aria-pressed="true">
                                <span>Semua</span>
                                <i class="bi bi-check-lg"></i>
                            </button>

                            <button type="button"
                                    class="filter-option"
                                    data-filter="selesai"
                                    aria-pressed="false">
                                <span>Selesai</span>
                                <i class="bi bi-check-lg"></i>
                            </button>

                            <button type="button"
                                    class="filter-option"
                                    data-filter="ditolak"
                                    aria-pressed="false">
                                <span>Ditolak</span>
                                <i class="bi bi-check-lg"></i>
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

                                   ```php
                                    {{-- FOTO --}}
                                    <td>
                                        @if($item->foto)
                                            <button type="button"
                                                    class="foto-btn"
                                                    data-foto="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($item->foto, now()->addMinutes(30)) }}"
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

                                        <a href="{{ route('mahasiswa.pengaduan.show', $item->id_pengaduan) }}?from=arsip"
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

{{-- MODAL FOTO --}}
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

{{-- JAVASCRIPT --}}
<script src="{{ asset('js/arsip.js') }}"></script>

</body>
</html>