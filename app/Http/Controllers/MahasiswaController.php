<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengaduan;
use App\Models\Fasilitas;
use App\Models\RiwayatStatus;
use App\Models\Lokasi;

class MahasiswaController extends Controller
{
    /**
     * Mengambil notifikasi perubahan status
     * khusus pengaduan milik mahasiswa yang login.
     */
    private function getNotifikasi($user)
    {
        return RiwayatStatus::with([
            'pengaduan.fasilitas',
            'pengaduan.lokasi.induk',
            'user'
        ])
            ->whereHas('pengaduan', function ($query) use ($user) {
                $query->where('id_user', $user->id_user);
            })
            // Riwayat yang dibuat oleh pengguna selain mahasiswa
            ->where('id_user', '!=', $user->id_user)
            ->orderByDesc('tanggal_perubahan')
            ->orderByDesc('id_riwayat')
            ->take(10)
            ->get();
    }

    /**
     * DASHBOARD MAHASISWA
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Mengambil semua pengaduan milik mahasiswa
        $pengaduan = Pengaduan::with([
            'fasilitas',
            'lokasi.induk'
        ])
            ->where('id_user', $user->id_user)
            ->orderByDesc('id_pengaduan')
            ->get();

        // Total seluruh pengaduan
        $totalPengaduan = Pengaduan::where(
            'id_user',
            $user->id_user
        )->count();

        // Jumlah pengaduan berdasarkan status
        $dataStatus = Pengaduan::where('id_user', $user->id_user)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Nilai default untuk menghindari Undefined array key
        $jumlahStatus = [
            'Menunggu' => $dataStatus->get('Menunggu', 0),
            'Melakukan Pengecekan' => $dataStatus->get('Melakukan Pengecekan', 0),
            'Diproses' => $dataStatus->get('Diproses', 0),
            'Selesai' => $dataStatus->get('Selesai', 0),
            'Ditolak' => $dataStatus->get('Ditolak', 0),
        ];

        // Notifikasi perubahan status
        $notifikasi = $this->getNotifikasi($user);

        return view('dashboard.mahasiswa', compact(
            'user',
            'pengaduan',
            'totalPengaduan',
            'jumlahStatus',
            'notifikasi'
        ));
    }

    /**
     * DETAIL PENGADUAN
     */
    public function show($id)
    {
        $user = Auth::user();

        $pengaduan = Pengaduan::with([
            'fasilitas',
            'lokasi.induk',
            'riwayatStatus'
        ])
            ->where('id_pengaduan', $id)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        // Urutkan riwayat dari yang paling lama
        $pengaduan->riwayatStatus = $pengaduan->riwayatStatus
            ->sortBy('tanggal_perubahan');

        $notifikasi = $this->getNotifikasi($user);

        return view(
            'PengaduanMahasiswa.DetailPengaduan',
            compact(
                'pengaduan',
                'notifikasi'
            )
        );
    }

    /**
     * HAPUS PENGADUAN
     */
    public function destroy($id)
    {
        $data = Pengaduan::where('id_pengaduan', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        DB::transaction(function () use ($data) {
            // Hapus riwayat status terlebih dahulu
            $data->riwayatStatus()->delete();

            // Hapus data pengaduan
            $data->delete();
        });

        // Hapus foto jika ada
        if ($data->foto) {
            Storage::disk('public')->delete($data->foto);
        }

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    /**
     * HALAMAN BUAT PENGADUAN
     */
    public function create()
    {
        $user = Auth::user();

        // Mengambil seluruh fasilitas
        $fasilitas = Fasilitas::all();

        // Mengambil gedung beserta ruangannya
        $gedung = Lokasi::gedung()
            ->with('ruangan')
            ->get();

        // Menyusun daftar ruangan berdasarkan gedung
        $daftarRuangan = $gedung->mapWithKeys(function ($g) {
            return [
                $g->nama_lokasi => $g->ruangan->map(function ($r) {
                    return [
                        'id' => $r->id_lokasi,
                        'nama' => $r->nama_lokasi,
                    ];
                })->values(),
            ];
        });

        $notifikasi = $this->getNotifikasi($user);

        return view(
            'PengaduanMahasiswa.BuatPengaduan',
            compact(
                'fasilitas',
                'gedung',
                'daftarRuangan',
                'user',
                'notifikasi'
            )
        );
    }

    /**
     * SIMPAN PENGADUAN
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_fasilitas' => [
                'required',
                'exists:fasilitas,id_fasilitas'
            ],

            'id_lokasi' => [
                'required',
                'exists:lokasi,id_lokasi',

                function ($attribute, $value, $fail) {
                    $lokasi = Lokasi::find($value);

                    if (!$lokasi || $lokasi->tipe !== 'ruangan') {
                        $fail('Silakan pilih ruangan yang valid.');
                    }
                },
            ],

            'lokasi' => 'required|string|max:150',
            'tanggal_pengaduan' => 'required|date',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan foto pengaduan
        $foto = $request->file('foto')
            ->store('pengaduan', 'public');

        DB::transaction(function () use ($data, $foto) {
            // Simpan pengaduan
            $pengaduan = Pengaduan::create([
                'id_user' => Auth::user()->id_user,
                'id_fasilitas' => $data['id_fasilitas'],
                'id_lokasi' => $data['id_lokasi'],
                'lokasi' => $data['lokasi'],
                'tanggal_pengaduan' => $data['tanggal_pengaduan'],
                'deskripsi' => $data['deskripsi'],
                'foto' => $foto,
                'status' => 'Menunggu',
                'alasan_penolakan' => null,
            ]);

            // Simpan riwayat status awal
            RiwayatStatus::create([
                'id_pengaduan' => $pengaduan->id_pengaduan,
                'id_user' => Auth::user()->id_user,
                'status' => 'Menunggu',
                'keterangan' => 'Pengaduan berhasil dibuat dan menunggu proses.',
                'tanggal_perubahan' => now(),
            ]);
        });

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Pengaduan berhasil dibuat.');
    }

    /**
     * ARSIP PENGADUAN
     */
    public function arsip()
    {
        $user = Auth::user();

        $pengaduan = Pengaduan::with([
            'fasilitas',
            'lokasi.induk'
        ])
            ->where('id_user', $user->id_user)
            ->whereIn('status', ['Selesai', 'Ditolak'])
            ->orderByDesc('id_pengaduan')
            ->get();

        $notifikasi = $this->getNotifikasi($user);

        return view(
            'PengaduanMahasiswa.ArsipPengaduan',
            compact(
                'user',
                'pengaduan',
                'notifikasi'
            )
        );
    }
}
