@extends('layouts.app')

@section('title', 'Data Mahasiswa - SIFAK')

@section('content')
<h1>Data Mahasiswa</h1>
<p class="sub">Kelola data mahasiswa pengguna SIFAK.</p>

<div class="section-head">
    {{-- FILTER: Jenjang lalu Program Studi --}}
    <div class="filter-akademik">

        {{-- Jenjang --}}
        <div class="filter-wrapper" data-filter-akademik>
            <button type="button" class="filter-btn" aria-expanded="false">
                <i class="bi bi-funnel"></i>
                <span>{{ $jenjang ? 'Jenjang ' . $jenjang : 'Jenjang' }}</span>
                <i class="bi bi-chevron-down filter-arrow"></i>
            </button>

            <div class="filter-dropdown">
                <div class="filter-heading">Filter Jenjang</div>

                <a href="{{ route('akademik.mahasiswa.index') }}"
                   class="filter-option {{ ! $jenjang ? 'active' : '' }}">
                    <span>Semua</span>
                    <i class="bi bi-check2 filter-check"></i>
                </a>

                @foreach($daftarJenjang as $j)
                    <a href="{{ route('akademik.mahasiswa.index', ['jenjang' => $j]) }}"
                       class="filter-option {{ $jenjang === $j ? 'active' : '' }}">
                        <span>{{ $j }}</span>
                        <i class="bi bi-check2 filter-check"></i>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Program Studi (pilihannya mengikuti jenjang) --}}
        <div class="filter-wrapper" data-filter-akademik>
            <button type="button" class="filter-btn" aria-expanded="false">
                <i class="bi bi-funnel"></i>
                <span>{{ $prodi ?? 'Program Studi' }}</span>
                <i class="bi bi-chevron-down filter-arrow"></i>
            </button>

            <div class="filter-dropdown filter-dropdown-lebar">
                <div class="filter-heading">Filter Program Studi</div>

                <a href="{{ route('akademik.mahasiswa.index', array_filter(['jenjang' => $jenjang])) }}"
                   class="filter-option {{ ! $prodi ? 'active' : '' }}">
                    <span>Semua</span>
                    <i class="bi bi-check2 filter-check"></i>
                </a>

                @foreach($daftarProdi as $p)
                    <a href="{{ route('akademik.mahasiswa.index', array_filter(['jenjang' => $jenjang, 'prodi' => $p])) }}"
                       class="filter-option {{ $prodi === $p ? 'active' : '' }}">
                        <span>{{ $p }}</span>
                        <i class="bi bi-check2 filter-check"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-primary" data-open-modal="modalTambahMhs">
        + Tambah Data
    </button>
</div>

<p class="filter-info">Menampilkan {{ $mahasiswa->count() }} mahasiswa</p>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>NPM</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($mahasiswa as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $m->nama_mahasiswa }}</td>
                    <td>{{ $m->user?->email }}</td>
                    <td>{{ $m->npm }}</td>
                    <td>{{ $m->jurusan }}</td>
                    <td>
                        <div class="actions">
                            <button
                                type="button"
                                class="btn btn-navy"
                                data-open-modal="modalEditMhs"
                                data-action="{{ route('akademik.mahasiswa.update', $m) }}"
                                data-values="{{ json_encode([
                                    'nama' => $m->nama_mahasiswa,
                                    'npm' => $m->npm,
                                    'jurusan' => $m->jurusan,
                                    'email' => $m->user?->email
                                ]) }}"
                            >
                                Edit
                            </button>

                            <form
                                method="POST"
                                action="{{ route('akademik.mahasiswa.destroy', $m) }}"
                                data-confirm="Hapus data mahasiswa beserta akun loginnya?"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        {{ ($jenjang || $prodi) ? 'Tidak ada mahasiswa yang sesuai dengan filter.' : 'Belum ada data mahasiswa.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


{{-- ============ POPUP: TAMBAH MAHASISWA ============ --}}
<div class="modal" id="modalTambahMhs">
    <div class="modal-box">
        <form method="POST" action="{{ route('akademik.mahasiswa.store') }}">
            @csrf

            <h3>Tambah Data Mahasiswa</h3>
            <p>Isi data mahasiswa baru. Password awal otomatis menggunakan NPM.</p>

            <label>Nama</label>
            <input type="text" name="nama" placeholder="Nama lengkap" maxlength="100" required>

            <label>NPM</label>
            <input type="text" name="npm" placeholder="Contoh: 714250013" maxlength="20" required>

            <label>Jurusan</label>
            <select name="jurusan" required>
                @foreach($daftarJurusan as $j)
                    <option value="{{ $j }}">{{ $j }}</option>
                @endforeach
            </select>

            <label>Email</label>
            <input type="email" name="email" placeholder="nama@sifak.ac.id" maxlength="150" required>

            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalTambahMhs">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>


{{-- ============ POPUP: EDIT MAHASISWA ============ --}}
<div class="modal" id="modalEditMhs">
    <div class="modal-box">
        <form method="POST" action="#">
            @csrf
            @method('PUT')

            <h3>Edit Data Mahasiswa</h3>
            <p>Ubah data mahasiswa. Jika NPM berubah, password awal juga akan mengikuti NPM baru.</p>

            <label>Nama</label>
            <input type="text" name="nama" maxlength="100" required>

            <label>NPM</label>
            <input type="text" name="npm" maxlength="20" required>

            <label>Jurusan</label>
            <select name="jurusan" required>
                @foreach($daftarJurusan as $j)
                    <option value="{{ $j }}">{{ $j }}</option>
                @endforeach
            </select>

            <label>Email</label>
            <input type="email" name="email" maxlength="150" required>

            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalEditMhs">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection