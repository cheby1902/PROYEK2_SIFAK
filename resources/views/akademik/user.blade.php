@extends('layouts.app')

@section('title', 'Data User - SIFAK')

@section('content')
<h1>Data User</h1>
<p class="sub">Kelola akun login pengguna SIFAK.</p>

<div class="section-head">
    {{-- FILTER: Role --}}
    <div class="filter-akademik">
        <div class="filter-wrapper" data-filter-akademik>
            <button type="button" class="filter-btn" aria-expanded="false">
                <i class="bi bi-funnel"></i>
                <span>{{ $role ? ucfirst($role) : 'Filter' }}</span>
                <i class="bi bi-chevron-down filter-arrow"></i>
            </button>

            <div class="filter-dropdown">
                <div class="filter-heading">Filter Role</div>

                <a href="{{ route('akademik.user.index') }}"
                   class="filter-option {{ ! $role ? 'active' : '' }}">
                    <span>Semua</span>
                    <i class="bi bi-check2 filter-check"></i>
                </a>

                @foreach($daftarRole as $r)
                    <a href="{{ route('akademik.user.index', ['role' => $r]) }}"
                       class="filter-option {{ $role === $r ? 'active' : '' }}">
                        <span>{{ ucfirst($r) }}</span>
                        <i class="bi bi-check2 filter-check"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-primary" data-open-modal="modalTambahUser">
        + Tambah Data
    </button>
</div>

<p class="filter-info">Menampilkan {{ $users->count() }} akun</p>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Email</th>
                <th>Password</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $u)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $u->email }}</td>
                    <td>••••••••</td>
                    <td>{{ ucfirst($u->role) }}</td>
                    <td>
                        <div class="actions">
                            <button
                                type="button"
                                class="btn btn-navy"
                                data-open-modal="modalEditUser"
                                data-action="{{ route('akademik.user.update', $u) }}"
                                data-lock-role="{{ $u->role === 'mahasiswa' ? '1' : '0' }}"
                                data-values="{{ json_encode([
                                    'email' => $u->email,
                                    'role' => $u->role
                                ]) }}"
                            >
                                Edit
                            </button>

                            <form
                                method="POST"
                                action="{{ route('akademik.user.destroy', $u) }}"
                                data-confirm="Hapus akun ini?"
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
                    <td colspan="5" class="empty">
                        {{ $role ? 'Tidak ada akun dengan role ' . ucfirst($role) . '.' : 'Belum ada data user.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


{{-- ============ POPUP: TAMBAH USER ============ --}}
<div class="modal" id="modalTambahUser">
    <div class="modal-box">
        <form method="POST" action="{{ route('akademik.user.store') }}">
            @csrf

            <h3>Tambah Data User</h3>
            <p>Isi data akun staf baru.</p>

            <label>Email</label>
            <input type="email" name="email" placeholder="nama@sifak.ac.id" maxlength="150" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>

            <label>Role</label>
            <input type="text" name="role" list="daftarRoleStaf" placeholder="Contoh: Akademik, Sarpras" required>

            <datalist id="daftarRoleStaf">
                <option value="akademik">
                <option value="sarpras">
            </datalist>

            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalTambahUser">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>


{{-- ============ POPUP: EDIT USER ============ --}}
<div class="modal" id="modalEditUser">
    <div class="modal-box">
        <form method="POST" action="#">
            @csrf
            @method('PUT')

            <h3>Edit Data User</h3>
            <p>Ubah data lalu simpan perubahan. Role akun Mahasiswa tidak dapat diubah di sini.</p>

            <label>Email</label>
            <input type="email" name="email" maxlength="150" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" minlength="6">

            <label>Role</label>
            <input type="text" name="role" list="daftarRoleStaf" required>

            <div class="modal-actions">
                <button type="button" class="btn btn-light" data-close-modal="modalEditUser">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection