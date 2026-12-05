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

    // Mengambil pengaduan yang belum selesai dan belum ditolak
    $pengaduan = Pengaduan::with('fasilitas')
        ->where('id_user', $user->id_user)
        ->whereNotIn('status', ['Selesai', 'Ditolak'])
        ->orderByDesc('id_pengaduan')
        ->get();

    // Menghitung seluruh pengaduan, termasuk yang sudah masuk arsip
    $totalPengaduan = Pengaduan::where('id_user', $user->id_user)
        ->count();

    return view('dashboard.mahasiswa', compact(
        'user',
        'pengaduan',
        'totalPengaduan'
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

    // Semua gedung beserta ruangannya, dari tabel lokasi
    $gedung = Lokasi::gedung()->with('ruangan')->get();

    // Bentuk: { "Gedung Rektorat": ["Lantai 1", "Lantai 2", ...], ... }
    $daftarRuangan = $gedung->mapWithKeys(fn ($g) => [
        $g->nama_lokasi => $g->ruangan->pluck('nama_lokasi')->values(),
    ]);

    return view('PengaduanMahasiswa.BuatPengaduan', compact('fasilitas', 'gedung', 'daftarRuangan'));
}

    public function store(Request $request)
{
    $request->validate([
        'id_fasilitas' => 'required|exists:fasilitas,id_fasilitas',
        'tanggal_pengaduan' => 'required|date',
        'lokasi' => 'required|string|max:150',
        'deskripsi' => 'required|string',
        'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $foto = $request->file('foto')->store('pengaduan', 'public');

    $pengaduan = Pengaduan::create([
        'id_user' => Auth::user()->id_user,
        'id_fasilitas' => $request->id_fasilitas,
        'lokasi' => $request->lokasi,
        'tanggal_pengaduan' => $request->tanggal_pengaduan,
        'deskripsi' => $request->deskripsi,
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