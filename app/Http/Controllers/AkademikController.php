<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AkademikController extends Controller
{
    public const JURUSAN = [
        // Diploma 3 (D3)
        'D3 - Administrasi Logistik',
        'D3 - Manajemen Pemasaran',
        'D3 - Teknik Informatika',

        // Diploma 4 (D4)
        'D4 - Akuntansi Keuangan',
        'D4 - Logistik Bisnis',
        'D4 - Manajemen Perusahaan',
        'D4 - Teknik Informatika',

        // Sarjana (S1)
        'S1 - Bisnis Digital',
        'S1 - Manajemen Logistik',
        'S1 - Manajemen Rekayasa',
        'S1 - Manajemen Transportasi',
        'S1 - Sains Data',

        // Magister (S2)
        'S2 - Manajemen Logistik',
    ];

    public const JENJANG = ['D3', 'D4', 'S1', 'S2'];

    public const ROLE = ['mahasiswa', 'sarpras', 'akademik'];

    // ---------- DASHBOARD (RINGKASAN) ----------

    public function dashboard()
    {
        // Jumlah akun per role
        $jumlahRole = [];
        foreach (self::ROLE as $role) {
            $jumlahRole[$role] = User::where('role', $role)->count();
        }

        // Jumlah mahasiswa per jenjang (dibaca dari awalan jurusan, misalnya "D4 - ...")
        $jumlahJenjang = [];
        foreach (self::JENJANG as $jenjang) {
            $jumlahJenjang[$jenjang] = Mahasiswa::where('jurusan', 'like', "{$jenjang} - %")->count();
        }

        return view('dashboard.akademik', [
            'totalUser'         => User::count(),
            'jumlahRole'        => $jumlahRole,
            'jumlahJenjang'     => $jumlahJenjang,
            'mahasiswaTerbaru'  => Mahasiswa::with('user')
                ->orderByDesc('id_mahasiswa')
                ->take(5)
                ->get(),
        ]);
    }

    // ---------- DATA MAHASISWA ----------

    public function mahasiswaIndex(Request $request)
    {
        // Jenjang hanya diterima jika ada di daftar
        $jenjang = in_array($request->query('jenjang'), self::JENJANG, true)
            ? $request->query('jenjang')
            : null;

        // Pilihan prodi menyesuaikan jenjang yang dipilih
        $daftarProdi = $jenjang
            ? array_values(array_filter(self::JURUSAN, fn ($j) => str_starts_with($j, "{$jenjang} - ")))
            : self::JURUSAN;

        // Prodi hanya diterima jika sesuai dengan jenjang yang dipilih
        $prodi = in_array($request->query('prodi'), $daftarProdi, true)
            ? $request->query('prodi')
            : null;

        $query = Mahasiswa::with('user')->orderBy('id_mahasiswa');

        if ($prodi) {
            $query->where('jurusan', $prodi);
        } elseif ($jenjang) {
            $query->where('jurusan', 'like', "{$jenjang} - %");
        }

        return view('akademik.mahasiswa', [
            'mahasiswa'     => $query->get(),
            'daftarJurusan' => self::JURUSAN,
            'daftarJenjang' => self::JENJANG,
            'daftarProdi'   => $daftarProdi,
            'jenjang'       => $jenjang,
            'prodi'         => $prodi,
        ]);
    }

    public function mahasiswaStore(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'npm' => ['required', 'string', 'max:20', 'unique:mahasiswa,npm'],
            'jurusan' => ['required', Rule::in(self::JURUSAN)],
            'email' => ['required', 'email', 'max:150', 'unique:user,email'],
        ], $this->pesanMahasiswa());

        DB::transaction(function () use ($data) {

            // Password awal mahasiswa otomatis menggunakan NPM.
            // Password akan di-hash otomatis oleh cast pada model User.
            $user = User::create([
                'email' => $data['email'],
                'password' => $data['npm'],
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'id_user' => $user->id_user,
                'npm' => $data['npm'],
                'nama_mahasiswa' => $data['nama'],
                'jurusan' => $data['jurusan'],
            ]);
        });

        return back()->with(
            'success',
            'Data mahasiswa dan akun login berhasil ditambahkan. Password awal menggunakan NPM.'
        );
    }

    public function mahasiswaUpdate(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],

            'npm' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswa', 'npm')
                    ->ignore($mahasiswa->id_mahasiswa, 'id_mahasiswa'),
            ],

            'jurusan' => ['required', Rule::in(self::JURUSAN)],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('user', 'email')
                    ->ignore($mahasiswa->id_user, 'id_user'),
            ],
        ], $this->pesanMahasiswa());

        DB::transaction(function () use ($mahasiswa, $data) {

            // Periksa apakah NPM berubah.
            $npmBerubah = $mahasiswa->npm !== $data['npm'];

            // Perbarui data mahasiswa.
            $mahasiswa->update([
                'npm' => $data['npm'],
                'nama_mahasiswa' => $data['nama'],
                'jurusan' => $data['jurusan'],
            ]);

            // Ambil akun mahasiswa.
            $akun = $mahasiswa->user;

            if ($akun) {
                $akun->email = $data['email'];

                // Jika NPM berubah, password awal ikut diperbarui.
                if ($npmBerubah) {
                    $akun->password = $data['npm'];
                }

                $akun->save();
            }
        });

        return back()->with(
            'success',
            'Data mahasiswa berhasil diperbarui.'
        );
    }

    public function mahasiswaDestroy(Mahasiswa $mahasiswa)
    {
        try {
            DB::transaction(function () use ($mahasiswa) {

                $idUser = $mahasiswa->id_user;

                $mahasiswa->delete();

                User::where('id_user', $idUser)->delete();
            });

        } catch (QueryException $e) {

            return back()->withErrors([
                'hapus' => 'Data mahasiswa tidak dapat dihapus karena masih memiliki pengaduan.',
            ]);
        }

        return back()->with(
            'success',
            'Data mahasiswa beserta akun login berhasil dihapus.'
        );
    }

    // ---------- DATA USER ----------

    public function userIndex(Request $request)
    {
        // Role hanya diterima jika ada di daftar
        $role = in_array($request->query('role'), self::ROLE, true)
            ? $request->query('role')
            : null;

        $query = User::orderBy('id_user');

        if ($role) {
            $query->where('role', $role);
        }

        return view('akademik.user', [
            'users'      => $query->get(),
            'daftarRole' => self::ROLE,
            'role'       => $role,
        ]);
    }

    public function userStore(Request $request)
    {
        $this->rapikanRole($request);

        $data = $request->validate([
            'email' => ['required', 'email', 'max:150', 'unique:user,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['akademik', 'sarpras'])],
        ], $this->pesanUser());

        User::create($data);

        return back()->with(
            'success',
            'Akun staf berhasil ditambahkan.'
        );
    }

    public function userUpdate(Request $request, User $user)
    {
        $this->rapikanRole($request);

        $rules = [
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('user', 'email')
                    ->ignore($user->id_user, 'id_user'),
            ],

            'password' => ['nullable', 'string', 'min:6'],
        ];

        // Role akun mahasiswa dikunci.
        if ($user->role !== 'mahasiswa') {
            $rules['role'] = [
                'required',
                Rule::in(['akademik', 'sarpras']),
            ];
        }

        $data = $request->validate($rules, $this->pesanUser());

        // Jika password kosong, password lama tidak diubah.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with(
            'success',
            'Data user berhasil diperbarui.'
        );
    }

    public function userDestroy(Request $request, User $user)
    {
        if ($user->id_user === $request->user()->id_user) {
            return back()->withErrors([
                'hapus' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ]);
        }

        try {
            DB::transaction(function () use ($user) {

                Mahasiswa::where('id_user', $user->id_user)->delete();

                $user->delete();
            });

        } catch (QueryException $e) {

            return back()->withErrors([
                'hapus' => 'Akun tidak dapat dihapus karena masih terhubung dengan data lain.',
            ]);
        }

        return back()->with(
            'success',
            'Akun berhasil dihapus.'
        );
    }

    // ---------- PEMBANTU ----------

    /**
     * Role diketik manual, jadi dirapikan dulu:
     * "Akademik" atau " SARPRAS " tetap diterima sebagai "akademik" / "sarpras".
     */
    private function rapikanRole(Request $request): void
    {
        if ($request->filled('role')) {
            $request->merge([
                'role' => strtolower(trim($request->input('role'))),
            ]);
        }
    }

    private function pesanMahasiswa(): array
    {
        return [
            'nama.required'    => 'Nama wajib diisi.',
            'nama.max'         => 'Nama maksimal 100 karakter.',
            'npm.required'     => 'NPM wajib diisi.',
            'npm.max'          => 'NPM maksimal 20 karakter.',
            'npm.unique'       => 'NPM sudah terdaftar.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'jurusan.in'       => 'Jurusan tidak valid.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.max'        => 'Email maksimal 150 karakter.',
            'email.unique'     => 'Email sudah terdaftar.',
        ];
    }

    private function pesanUser(): array
    {
        return [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.max'         => 'Email maksimal 150 karakter.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.required'     => 'Role wajib diisi.',
            'role.in'           => 'Role harus berupa akademik atau sarpras.',
        ];
    }
}