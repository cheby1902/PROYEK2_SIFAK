<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Email</th>
            <th>Fasilitas</th><th class="col-lokasi">Gedung</th>
            <th>Ruangan</th>
            <th>Tanggal</th>
            <th class="col-deskripsi">Deskripsi</th>
            <th>Foto</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="historyTableBody">
    @forelse($pengaduan as $p)
        <tr data-status="{{ \Illuminate\Support\Str::slug($p->status) }}">
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->user?->mahasiswa?->nama_mahasiswa ?? '-' }}</td>
            <td>{{ $p->user?->mahasiswa?->npm ?? '-' }}</td>
            <td>{{ $p->user?->email ?? '-' }}</td>
            <td>{{ $p->fasilitas?->nama_fasilitas ?? '-' }}</td>
                        @php
                // Pecah "Gedung - Ruangan" (sama dengan halaman mahasiswa)
                $bagianLokasi = explode(' - ', $p->lokasi ?? '', 3);
                $gedung = trim($bagianLokasi[0] ?? '');
                $ruangan = trim($bagianLokasi[1] ?? '');
            @endphp
            <td class="col-lokasi">{{ $gedung !== '' ? $gedung : '-' }}</td>
            <td>{{ $ruangan !== '' ? $ruangan : '-' }}</td>
            <td>{{ $p->tanggal_pengaduan->translatedFormat('d M Y') }}</td>
            <td class="col-deskripsi">
                <div class="deskripsi-clamp" title="{{ $p->deskripsi }}">{{ $p->deskripsi }}</div>
            </td>
           <td>
    @if($p->foto)
        <button type="button" class="btn-foto"
            data-open-modal="modalFoto"
            data-foto="{{ app()->environment('production') ? \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($p->foto, now()->addMinutes(30)) : asset('storage/'.$p->foto) }}">
            Foto
        </button>
    @else
        <span class="btn-foto btn-foto-kosong">-</span>
    @endif
</td>
            <td>@include('partials.status-badge', ['status' => $p->status])</td>
            <td>
                <div class="actions">
                    <a href="{{ route('sarpras.pengaduan.show', $p) }}" class="btn btn-navy">Detail</a>
                    <form method="POST" action="{{ route('sarpras.pengaduan.destroy', $p) }}" data-confirm="Yakin ingin menghapus pengaduan ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="12" class="empty">
                <div class="empty-icon">📋</div>
                <p>{{ $emptyText ?? 'Belum ada pengaduan.' }}</p>
            </td>
        </tr>
    @endforelse

        {{-- Muncul kalau filter tidak menemukan data --}}
        <tr id="filterEmptyRow" style="display: none;">
            <td colspan="12" class="empty">
                <div class="empty-icon">📋</div>
                <p id="filterEmptyMessage">Belum ada pengaduan dengan status tersebut.</p>
            </td>
        </tr>
    </tbody>
</table>
</div>

{{-- Popup foto --}}
<div class="modal" id="modalFoto">
    <div class="modal-box modal-foto">
        <button type="button"
                class="modal-foto-close"
                data-close-modal="modalFoto"
                aria-label="Tutup foto">&times;</button>
        <img src="" alt="Foto pengaduan">
    </div>
</div>