@extends('layouts.app')
@section('title', 'Kelola Lokasi - SIFAK')
@section('content')
<h1>Kelola Lokasi</h1>
<p class="sub">Kelola daftar gedung dan ruangan yang dapat dipilih pada form pengaduan.</p>

<div class="toolbar-right">
    <button type="button" class="btn btn-primary" data-open-modal="modalTambah">+ Tambah Gedung</button>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>No</th><th>Nama Gedung</th><th>Jumlah Ruangan</th><th>Jumlah Pengaduan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($gedung as $g)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $g->nama_lokasi }}</td>
            <td>{{ $g->ruangan_count }}</td>
            <td>{{ $g->total_pengaduan }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('sarpras.lokasi.show', $g) }}" class="btn btn-navy">Ruangan</a>

                    <button type="button" class="btn btn-light"
                        data-open-modal="modalEdit"
                        data-action="{{ route('sarpras.lokasi.update', $g) }}"
                        data-values="{{ json_encode(['nama_lokasi' => $g->nama_lokasi]) }}">Edit</button>

                    <form method="POST" action="{{ route('sarpras.lokasi.destroy', $g) }}"
                          data-confirm="Yakin ingin menghapus gedung {{ $g->nama_lokasi }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada gedung.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

{{-- Popup Tambah Gedung --}}
<div class="modal" id="modalTambah">
    <div class="modal-box">
        <form method="POST" action="{{ route('sarpras.lokasi.store') }}">
            @csrf
            <h3>Tambah Gedung</h3>
            <p>Gedung baru akan muncul di pilihan lokasi pada form pengaduan.</p>
            <label>Nama Gedung *</label>
            <input type="text" name="nama_lokasi" placeholder="Contoh: Gedung Pascasarjana" maxlength="150" required>
            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalTambah">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Edit Gedung --}}
<div class="modal" id="modalEdit">
    <div class="modal-box">
        <form method="POST" action="#">
            @csrf @method('PUT')
            <h3>Edit Gedung</h3>
            <p>Nama baru hanya berlaku untuk pengaduan berikutnya. Pengaduan lama tetap memakai nama lama.</p>
            <label>Nama Gedung *</label>
            <input type="text" name="nama_lokasi" maxlength="150" required>
            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalEdit">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection