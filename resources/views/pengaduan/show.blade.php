@extends('layouts.app')
@section('title', 'Detail Pengaduan - SIFAK')
@section('content')
@if($dariArsip)
    <a href="{{ route('sarpras.arsip.index') }}" class="btn-back">← Kembali ke Arsip Pengaduan</a>
@else
    <a href="{{ route('sarpras.pengaduan.index') }}" class="btn-back">← Kembali ke Kelola Pengaduan</a>
@endif
<h1>Detail Pengaduan</h1>

{{-- 1. Data laporan --}}
<div class="detail">
    <div class="photo">
        @if($pengaduan->foto)
            <img src="{{ app()->environment('production') ? \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($pengaduan->foto, now()->addMinutes(30)) : asset('storage/'.$pengaduan->foto) }}" alt="Foto pengaduan">
        @else
            Foto
        @endif
    </div>
   <div>
    <p><b>{{ $pengaduan->fasilitas?->nama_fasilitas ?? '-' }}</b> @include('partials.status-badge', ['status' => $pengaduan->status])</p>

    @php
        // Pecah "Gedung - Ruangan" (sama dengan halaman mahasiswa)
        $bagianLokasi = explode(' - ', $pengaduan->lokasi ?? '', 3);
        $gedung = trim($bagianLokasi[0] ?? '');
        $ruangan = trim($bagianLokasi[1] ?? '');
    @endphp

    <p><b>Pelapor:</b> {{ $pengaduan->user?->mahasiswa?->nama_mahasiswa ?? '-' }}</p>
    <p><b>NIM:</b> {{ $pengaduan->user?->mahasiswa?->npm ?? '-' }}</p>
    <p><b>Email:</b> {{ $pengaduan->user?->email ?? '-' }}</p>
    <p><b>Gedung:</b> {{ $gedung !== '' ? $gedung : '-' }}</p>
    <p><b>Ruangan:</b> {{ $ruangan !== '' ? $ruangan : '-' }}</p>
    <p><b>Tanggal:</b> {{ $pengaduan->tanggal_pengaduan->translatedFormat('d F Y') }}</p>
    <p><b>Deskripsi:</b> {{ $pengaduan->deskripsi }}</p>
</div>
</div>

{{-- 2. Ubah status --}}
<div class="section-head"><h2>Ubah Status</h2></div>
<form method="POST" action="{{ route('sarpras.pengaduan.status', $pengaduan) }}">
    @csrf @method('PUT')

    <label for="status">Status</label>
    <select name="status" id="status" required>
        <option value="">Pilih status</option>
        @foreach($daftarStatus as $s)
            <option value="{{ $s }}" @selected(old('status', $pengaduan->status) === $s)>
                {{ \App\Models\Pengaduan::labelStatus($s) }}
            </option>
        @endforeach
    </select>

    <label for="keterangan">Alasan Penolakan (hanya untuk status Ditolak)</label>
    <textarea name="keterangan" id="keterangan" rows="3"
              placeholder="Pilih status Ditolak untuk mengisi alasan penolakan">{{ old('keterangan') }}</textarea>

    <div class="modal-actions">
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>

<script>
    // Kolom alasan hanya aktif jika status Ditolak dipilih
    (function () {
        const status = document.getElementById('status');
        const keterangan = document.getElementById('keterangan');

        function aturKeterangan() {
            const ditolak = status.value === 'Ditolak';

            keterangan.disabled = !ditolak;
            keterangan.placeholder = ditolak
                ? 'Tuliskan alasan penolakan pengaduan...'
                : 'Pilih status Ditolak untuk mengisi alasan penolakan';

            if (!ditolak) keterangan.value = '';
        }

        status.addEventListener('change', aturKeterangan);
        aturKeterangan();
    })();
</script>

{{-- 3. Riwayat status --}}
{{-- 3. Riwayat status --}}
<div class="riwayat-status">
    <h3 class="riwayat-judul">Riwayat Status</h3>

    @forelse($riwayat as $r)
        <div class="riwayat-item">
            <span class="riwayat-titik"></span>

            <div class="riwayat-isi">
                @include('partials.status-badge', ['status' => $r->status])

                <div class="riwayat-tanggal">
                    {{ $r->tanggal_perubahan->translatedFormat('d F Y, H:i') }}
                </div>

               @php
    // Teks bawaan (sama dengan detail mahasiswa), dipakai kalau sarpras tidak mengisi keterangan
    $teksBawaan = [
        'Menunggu'             => 'Pengaduan berhasil dibuat dan menunggu proses.',
        'Melakukan Pengecekan' => 'Pengaduan sedang diperiksa oleh petugas.',
        'Diproses'             => 'Pengaduan sedang ditindaklanjuti.',
        'Selesai'              => 'Pengaduan telah selesai ditangani.',
        'Ditolak'              => 'Pengaduan ditolak.',
    ];
    $keterangan = $r->keterangan ?: ($teksBawaan[$r->status] ?? null);
@endphp

@if($keterangan)
    <div class="riwayat-keterangan">{{ $keterangan }}</div>
@endif
            </div>
        </div>
    @empty
        <p class="riwayat-kosong">Belum ada riwayat.</p>
    @endforelse
</div>
@endsection