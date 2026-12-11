<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - SIFAK</title>

    <link rel="stylesheet" href="{{ asset('css/detail-pengaduan.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
@php
    use Illuminate\Support\Facades\Storage;

    $user = auth()->user();

    // Mengambil data ruangan beserta gedung induknya
    $lokasiData = \App\Models\Lokasi::with('induk')
        ->find($pengaduan->id_lokasi);

    $gedung = $lokasiData?->induk?->nama_lokasi ?? '-';
    $ruangan = $lokasiData?->nama_lokasi ?? '-';

    $status = $pengaduan->status ?? 'Menunggu';
    $statusClass = 'status-' . strtolower(str_replace(' ', '-', $status));

    $from = request()->query('from', 'dashboard');
    $from = in_array($from, ['dashboard', 'arsip']) ? $from : 'dashboard';

    if ($from === 'arsip') {
        $backUrl = route('mahasiswa.arsip.index');
        $backText = 'Kembali ke Arsip Pengaduan';
    } else {
        $backUrl = route('mahasiswa.dashboard');
        $backText = 'Kembali ke Dashboard';
    }
@endphp

<div class="sifak-layout">

    <div class="main-area">

        {{-- NAVBAR --}}
        <header class="topbar">

            {{-- LOGO --}}
            <div class="topbar-logo">
                <img src="{{ asset('images/logo2-sifak.png') }}"
                     alt="Logo SIFAK">
            </div>

            {{-- PROFIL --}}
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

                        <a href="{{ route('mahasiswa.pengaduan.show', $notif->id_pengaduan) }}?from={{ $from }}"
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

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ $backUrl }}" class="detail-btn">
                ← {{ $backText }}
            </a>

            <h1>Detail Pengaduan</h1>


            {{-- KARTU DETAIL --}}
            <section class="detail-card">

                <div class="detail-foto">

                    @if($pengaduan->foto)

                        <a href="{{ Storage::url($pengaduan->foto) }}"
                           target="_blank">

                            <img src="{{ Storage::url($pengaduan->foto) }}"
                                 alt="Foto pengaduan">
                        </a>

                    @else

                        <span>Foto tidak tersedia</span>

                    @endif

                </div>


                <div class="detail-info">

                    <div class="detail-title">

                        <h2>
                            {{ $pengaduan->fasilitas->nama_fasilitas ?? '-' }}
                        </h2>

                        <span class="status-badge {{ $statusClass }}">
                            {{ $status }}
                        </span>

                    </div>

                    <p>
                        <strong>Gedung:</strong>
                        {{ $gedung }}
                    </p>

                    <p>
                        <strong>Ruangan:</strong>
                        {{ $ruangan }}
                    </p>

                    <p>
                        <strong>Tanggal:</strong>
                        {{ $pengaduan->tanggal_pengaduan
                            ? \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->translatedFormat('d F Y')
                            : '-' }}
                    </p>

                    <p>
                        <strong>Deskripsi:</strong>
                        {{ $pengaduan->deskripsi ?? '-' }}
                    </p>

                    @if($pengaduan->alasan_penolakan)
                        <div class="alasan-box">
                            <strong>Alasan Penolakan:</strong>
                            {{ $pengaduan->alasan_penolakan }}
                        </div>
                    @endif

                </div>

            </section>


            {{-- RIWAYAT STATUS --}}
            <section class="riwayat-section">

                <h3>Riwayat Status</h3>

                <ul class="timeline">

                    @forelse($pengaduan->riwayatStatus as $r)

                        <li class="timeline-item">

                            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $r->status ?? 'menunggu')) }}">
                                {{ $r->status ?? '-' }}
                            </span>

                            <div class="timeline-date">
                                {{ $r->tanggal_perubahan
                                    ? \Carbon\Carbon::parse($r->tanggal_perubahan)->translatedFormat('d F Y, H:i')
                                    : '-' }}
                            </div>

                            <div class="timeline-note">

                                @if($r->status == 'Menunggu')
                                    Pengaduan berhasil dibuat dan menunggu proses.

                                @elseif($r->status == 'Melakukan Pengecekan')
                                    Pengaduan sedang diperiksa oleh petugas.

                                @elseif($r->status == 'Diproses')
                                    Pengaduan sedang ditindaklanjuti.

                                @elseif($r->status == 'Selesai')
                                    Pengaduan telah selesai ditangani.

                                @elseif($r->status == 'Ditolak')
                                    Maaf, pengaduan Anda ditolak.
                                @endif

                            </div>

                            @if($r->status == 'Ditolak' && $pengaduan->alasan_penolakan)
                                <div class="alasan-box">
                                    <strong>Alasan Penolakan:</strong>
                                    <p>{{ $pengaduan->alasan_penolakan }}</p>
                                </div>
                            @endif

                        </li>

                    @empty

                        <li class="timeline-empty">
                            Belum ada riwayat status.
                        </li>

                    @endforelse

                </ul>

            </section>

        </main>

    </div>

</div>

<script src="{{ asset('js/detail-pengaduan.js') }}"></script>

</body>
</html>