@extends('layouts.app')
@section('title', 'Ruangan ' . $gedung->nama_lokasi . ' - SIFAK')
@section('content')
<a href="{{ route('sarpras.lokasi.index') }}" class="btn-back">← Kembali ke Kelola Lokasi</a>

<h1>{{ $gedung->nama_lokasi }}</h1>
<p class="sub">Daftar ruangan di gedung ini yang dapat dipilih pada form pengaduan.</p>

<div class="toolbar-right">
    <button type="button" class="btn btn-primary" data-open-modal="modalTambah">+ Tambah Ruangan</button>
</div>

<div class="table-wrap">
<table>
    <<thead><tr><th>No</th><th>Nama Ruangan</th><th>Jumlah Pengaduan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($ruangan as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->nama_lokasi }}</td>
            <td>{{ $r->pengaduan_count }}</td>
            <td>
                <div class="actions">
                    <button type="button" class="btn btn-light"
                        data-open-modal="modalEdit"
                        data-action="{{ route('sarpras.lokasi.update', $r) }}"
                        data-values="{{ json_encode(['nama_lokasi' => $r->nama_lokasi]) }}">Edit</button>

                    <form method="POST" action="{{ route('sarpras.lokasi.destroy', $r) }}"
                          data-confirm="Yakin ingin menghapus {{ $r->nama_lokasi }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="empty">
                Belum ada ruangan. Mahasiswa akan melihat pilihan "Area umum/tidak ada nomor ruangan".
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>

{{-- Popup Tambah Ruangan --}}
<div class="modal" id="modalTambah">
    <div class="modal-box">
        <form method="POST" action="{{ route('sarpras.lokasi.ruangan.store', $gedung) }}">
            @csrf
            <h3>Tambah Ruangan</h3>
            <p>Ruangan baru di {{ $gedung->nama_lokasi }}.</p>
            <label>Nama Ruangan *</label>
            <input type="text" name="nama_lokasi" placeholder="Contoh: Ruang 401" maxlength="150" required>
            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalTambah">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Edit Ruangan --}}
<div class="modal" id="modalEdit">
    <div class="modal-box">
        <form method="POST" action="#">
            @csrf @method('PUT')
            <h3>Edit Ruangan</h3>
            <p>Nama baru hanya berlaku untuk pengaduan berikutnya. Pengaduan lama tetap memakai nama lama.</p>
            <label>Nama Ruangan *</label>
            <input type="text" name="nama_lokasi" maxlength="150" required>
            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalEdit">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection