<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;
use App\Models\Fasilitas;
use App\Models\RiwayatStatus;
use App\Models\Lokasi;

class MahasiswaController extends Controller
{
    public function dashboard()
{
    $user = Auth::user();

    // Pengaduan yang belum selesai dan belum ditolak
    $pengaduan = Pengaduan::with('fasilitas')
        ->where('id_user', $user->id_user)
        ->whereNotIn('status', ['Selesai', 'Ditolak'])
        ->orderByDesc('id_pengaduan')
        ->get();

    // Menghitung seluruh pengaduan
    $totalPengaduan = Pengaduan::where('id_user', $user->id_user)
        ->count();

    // Mengambil perubahan status dari admin
    $notifikasi = RiwayatStatus::with(['pengaduan', 'user'])
        ->whereHas('pengaduan', function ($query) use ($user) {
            $query->where('id_user', $user->id_user);
        })
        ->where('id_user', '!=', $user->id_user)
        ->orderByDesc('tanggal_perubahan')
        ->get();

    return view('dashboard.mahasiswa', compact(
        'user',
        'pengaduan',
        'totalPengaduan',
        'notifikasi'
    ));
}
    public function show($id)
{
    $pengaduan = Pengaduan::with(['fasilitas', 'riwayatStatus'])
        ->where('id_pengaduan', $id)
        ->where('id_user', Auth::user()->id_user)
        ->firstOrFail();

    $pengaduan->riwayatStatus = $pengaduan->riwayatStatus
        ->sortBy('tanggal_perubahan');

    return view('PengaduanMahasiswa.DetailPengaduan', compact('pengaduan'));
}

        public function destroy($id)
    {
        $data = Pengaduan::where('id_pengaduan', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        $data->delete();

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

public function create()
{
    $fasilitas = Fasilitas::all();

    $gedung = Lokasi::gedung()
        ->with('ruangan')
        ->get();

    $daftarRuangan = $gedung->mapWithKeys(fn($g) => [
        $g->nama_lokasi => $g->ruangan->map(fn($r) => [
            'id' => $r->id_lokasi,
            'nama' => $r->nama_lokasi,
        ])->values(),
    ]);

    return view(
        'PengaduanMahasiswa.BuatPengaduan',
        compact('fasilitas', 'gedung', 'daftarRuangan')
    );
}
    
public function store(Request $request)
{
    $data = $request->validate([
        'id_fasilitas' => 'required|exists:fasilitas,id_fasilitas',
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

    $foto = $request->file('foto')->store('pengaduan', 'public');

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

    RiwayatStatus::create([
        'id_pengaduan' => $pengaduan->id_pengaduan,
        'id_user' => Auth::user()->id_user,
        'status' => 'Menunggu',
        'keterangan' => 'Pengaduan berhasil dibuat dan menunggu proses.',
        'tanggal_perubahan' => now(),
    ]);

    return redirect()->route('mahasiswa.dashboard')
        ->with('success', 'Pengaduan berhasil dibuat.');
}


    public function arsip()
{
    $user = Auth::user();

    $pengaduan = Pengaduan::with('fasilitas')
        ->where('id_user', $user->id_user)
        ->whereIn('status', ['Selesai', 'Ditolak'])
        ->orderByDesc('id_pengaduan')
        ->get();

    return view('PengaduanMahasiswa.ArsipPengaduan', compact(
        'user',
        'pengaduan'
    ));
}
}
