
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - SIFAK</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard/mahasiswa.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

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

        </nav>

    </aside>


    {{-- AREA UTAMA --}}
    <div class="main-area">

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

                <h2>Riwayat Pengaduan</h2>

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

                        <tbody>

                            @forelse($pengaduan as $item)

                                <tr>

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
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="aksi">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('mahasiswa.pengaduan.show', $item->id_pengaduan) }}"
                                           class="detail-btn">
                                            Detail
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route('mahasiswa.pengaduan.destroy', $item->id_pengaduan) }}"
                                              method="POST"
                                              class="form-hapus">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="hapus-btn">
                                                Hapus
                                            </button>

                                        </form>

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


{{-- JAVASCRIPT --}}
<script src="{{ asset('js/mahasiswa.js') }}"></script>

</body>
</html>