<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SarprasController extends Controller
{
    // Nama status "pengecekan" cukup diubah di sini jika suatu saat berganti lagi.
    public const PENGECEKAN = 'Melakukan Pengecekan';

    public const STATUS = ['Menunggu', self::PENGECEKAN, 'Ditolak', 'Diproses', 'Selesai'];

    // Pengaduan yang masih dikerjakan (tampil di Dashboard dan Kelola Pengaduan)
    public const STATUS_AKTIF = ['Menunggu', self::PENGECEKAN, 'Diproses'];

    // Pengaduan yang sudah final (tampil di Arsip Pengaduan)
    public const STATUS_RIWAYAT = ['Selesai', 'Ditolak'];


    // =========================================
    // DASHBOARD
    // =========================================
    public function dashboard()
    {
        $counts = Pengaduan::selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'Total Pengaduan' => $counts->sum(),
            'Menunggu'        => $counts['Menunggu'] ?? 0,
            self::PENGECEKAN  => $counts[self::PENGECEKAN] ?? 0,
            'Diproses'        => $counts['Diproses'] ?? 0,
            'Selesai'         => $counts['Selesai'] ?? 0,
            'Ditolak'         => $counts['Ditolak'] ?? 0,
        ];

        // 5 pengaduan aktif terbaru (Selesai & Ditolak masuk Arsip)
        $pengaduan = $this->queryPengaduan(self::STATUS_AKTIF)
            ->take(5)
            ->get();

        return view('dashboard.sarpras', compact('stats', 'pengaduan'));
    }


    // =========================================
    // PENGADUAN
    // =========================================
    public function pengaduanIndex()
    {
        $pengaduan = $this->queryPengaduan(self::STATUS_AKTIF)->get();
        $filterOptions = self::STATUS_AKTIF;

        return view('pengaduan.index', compact('pengaduan', 'filterOptions'));
    }

    public function arsipIndex()
    {
        // Hanya pengaduan final: Selesai & Ditolak
        $pengaduan = $this->queryPengaduan(self::STATUS_RIWAYAT)->get();

        // Pilihan filter arsip: Selesai, Ditolak
        $filterOptions = self::STATUS_RIWAYAT;

        return view('arsip.index', compact('pengaduan', 'filterOptions'));
    }

    public function pengaduanShow(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user.mahasiswa', 'fasilitas']);

        $riwayat = $pengaduan->riwayatStatus()
            ->orderBy('tanggal_perubahan')
            ->orderBy('id_riwayat')
            ->get();

        return view('pengaduan.show', [
            'pengaduan'    => $pengaduan,
            'riwayat'      => $riwayat,
            'daftarStatus' => self::STATUS,
            // Selesai / Ditolak = milik Arsip
            'dariArsip'    => in_array($pengaduan->status, self::STATUS_RIWAYAT, true),
        ]);
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUS)],
            'keterangan' => ['required_if:status,Ditolak', 'nullable', 'string', 'max:500'],
        ], [
            'status.required' => 'Pilih status terlebih dahulu.',
            'keterangan.required_if' => 'Alasan penolakan wajib diisi jika status Ditolak.',
        ]);

        // Cegah riwayat dobel: status yang dipilih sama dengan status sekarang
        if ($data['status'] === $pengaduan->status) {
            return back()
                ->withErrors(['status' => "Status tidak berubah. Pengaduan ini sudah berstatus \"{$pengaduan->status}\"."])
                ->withInput();
        }

        // Keterangan hanya dipakai untuk status Ditolak, status lain diabaikan
        $keterangan = $data['status'] === 'Ditolak' ? $data['keterangan'] : null;

        DB::transaction(function () use ($pengaduan, $data, $request, $keterangan) {
            // Pengaduan lama yang belum punya riwayat awal: catat dulu status sebelumnya
            if (! $pengaduan->riwayatStatus()->exists()) {
                RiwayatStatus::create([
                    'id_pengaduan' => $pengaduan->id_pengaduan,
                    'id_user' => $pengaduan->id_user,
                    'status' => $pengaduan->status,
                    'keterangan' => $pengaduan->status === 'Menunggu'
                        ? 'Pengaduan berhasil dibuat dan menunggu proses.'
                        : null,
                    'tanggal_perubahan' => $pengaduan->tanggal_pengaduan->copy()->startOfDay(),
                ]);
            }

            $pengaduan->update([
                'status' => $data['status'],
                'alasan_penolakan' => $keterangan,
            ]);

            RiwayatStatus::create([
                'id_pengaduan' => $pengaduan->id_pengaduan,
                'id_user' => $request->user()->id_user,
                'status' => $data['status'],
                'keterangan' => $keterangan,
                'tanggal_perubahan' => now(),
            ]);
        });

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function pengaduanDestroy(Pengaduan $pengaduan)
    {
        $dariArsip = in_array($pengaduan->status, self::STATUS_RIWAYAT, true);

        DB::transaction(function () use ($pengaduan) {
            $pengaduan->riwayatStatus()->delete();

            if ($pengaduan->foto) {
                Storage::disk('public')->delete($pengaduan->foto);
            }

            $pengaduan->delete();
        });

        return redirect()->route($dariArsip ? 'sarpras.arsip.index' : 'sarpras.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }


    // =========================================
    // FASILITAS
    // =========================================
    public function fasilitasIndex()
    {
        $fasilitas = Fasilitas::withCount('pengaduan')->orderBy('id_fasilitas')->get();

        return view('fasilitas.index', compact('fasilitas'));
    }

    public function fasilitasStore(Request $request)
    {
        $data = $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:100', 'unique:fasilitas,nama_fasilitas'],
        ], [
            'nama_fasilitas.required' => 'Nama fasilitas wajib diisi.',
            'nama_fasilitas.unique' => 'Nama fasilitas sudah ada.',
        ]);

        Fasilitas::create($data);

        return back()->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function fasilitasUpdate(Request $request, Fasilitas $fasilitas)
    {
        $data = $request->validate([
            'nama_fasilitas' => [
                'required', 'string', 'max:100',
                Rule::unique('fasilitas', 'nama_fasilitas')->ignore($fasilitas->id_fasilitas, 'id_fasilitas'),
            ],
        ], [
            'nama_fasilitas.required' => 'Nama fasilitas wajib diisi.',
            'nama_fasilitas.unique' => 'Nama fasilitas sudah ada.',
        ]);

        // Nama yang disimpan sama dengan nama sekarang -> tidak ada yang diubah
        if ($data['nama_fasilitas'] === $fasilitas->nama_fasilitas) {
            return back()->withErrors([
                'nama_fasilitas' => 'Tidak ada perubahan pada nama fasilitas.',
            ]);
        }

        $fasilitas->update($data);

        return back()->with('success', 'Fasilitas berhasil diperbarui.');
    }


    // =========================================
    // LOKASI (GEDUNG & RUANGAN)
    // =========================================
    public function lokasiIndex()
    {
        $gedung = Lokasi::gedung()
            ->withCount(['ruangan', 'pengaduan'])                        // pengaduan yang langsung memilih gedung
            ->with(['ruangan' => fn ($q) => $q->withCount('pengaduan')]) // pengaduan per ruangan
            ->get();

        // Total pengaduan gedung = pengaduan di gedung itu + pengaduan di semua ruangannya
        $gedung->each(function ($g) {
            $g->total_pengaduan = $g->pengaduan_count + $g->ruangan->sum('pengaduan_count');
        });

        return view('lokasi.index', compact('gedung'));
    }

    public function lokasiShow(Lokasi $lokasi)
    {
        // Halaman ini hanya untuk gedung
        abort_unless($lokasi->tipe === 'induk', 404);

        return view('lokasi.show', [
            'gedung'  => $lokasi,
            'ruangan' => $lokasi->ruangan()->withCount('pengaduan')->get(),
        ]);
    }

    public function gedungStore(Request $request)
    {
        $data = $request->validate([
            'nama_lokasi' => [
                'required', 'string', 'max:150',
                Rule::unique('lokasi', 'nama_lokasi')->where(fn ($q) => $q->where('tipe', 'induk')),
            ],
        ], $this->pesanLokasi('Nama gedung'));

        Lokasi::create([
            'nama_lokasi' => $data['nama_lokasi'],
            'parent_id'   => null,
            'tipe'        => 'induk',
        ]);

        return back()->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function ruanganStore(Request $request, Lokasi $lokasi)
    {
        abort_unless($lokasi->tipe === 'induk', 404);

        $data = $request->validate([
            'nama_lokasi' => [
                'required', 'string', 'max:150',
                // Tidak boleh kembar di gedung yang sama
                Rule::unique('lokasi', 'nama_lokasi')->where(fn ($q) => $q->where('parent_id', $lokasi->id_lokasi)),
            ],
        ], $this->pesanLokasi('Nama ruangan'));

        Lokasi::create([
            'nama_lokasi' => $data['nama_lokasi'],
            'parent_id'   => $lokasi->id_lokasi,
            'tipe'        => 'ruangan',
        ]);

        return back()->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function lokasiUpdate(Request $request, Lokasi $lokasi)
    {
        $label = $lokasi->tipe === 'induk' ? 'Gedung' : 'Ruangan';

        $data = $request->validate([
            'nama_lokasi' => [
                'required', 'string', 'max:150',
                Rule::unique('lokasi', 'nama_lokasi')
                    ->where(fn ($q) => $lokasi->parent_id
                        ? $q->where('parent_id', $lokasi->parent_id)  // sesama ruangan di gedung yang sama
                        : $q->where('tipe', 'induk'))                 // sesama gedung
                    ->ignore($lokasi->id_lokasi, 'id_lokasi'),
            ],
        ], $this->pesanLokasi('Nama ' . strtolower($label)));

        // Nama yang disimpan sama dengan nama sekarang -> tidak ada yang diubah
        if ($data['nama_lokasi'] === $lokasi->nama_lokasi) {
            return back()->withErrors([
                'nama_lokasi' => 'Tidak ada perubahan pada nama ' . strtolower($label) . '.',
            ]);
        }

        $lokasi->update(['nama_lokasi' => $data['nama_lokasi']]);

        return back()->with('success', "{$label} berhasil diperbarui.");
    }

    public function lokasiDestroy(Lokasi $lokasi)
    {
        if ($lokasi->tipe === 'induk' && $lokasi->ruangan()->exists()) {
            return back()->withErrors([
                'nama_lokasi' => "Gedung \"{$lokasi->nama_lokasi}\" masih memiliki ruangan. Hapus dulu semua ruangannya.",
            ]);
        }

        // Masih ada pengaduan yang sedang berjalan (Menunggu, Melakukan Pengecekan, Diproses) -> tidak boleh dihapus
        if ($lokasi->pengaduan()->whereIn('status', self::STATUS_AKTIF)->exists()) {
            return back()->withErrors([
                'nama_lokasi' => "\"{$lokasi->nama_lokasi}\" tidak dapat dihapus karena masih memiliki pengaduan yang belum selesai.",
            ]);
        }

        $label = $lokasi->tipe === 'induk' ? 'Gedung' : 'Ruangan';

        DB::transaction(function () use ($lokasi) {
            // Sisa pengaduan di lokasi ini pasti sudah final (Selesai/Ditolak).
            // Lepaskan hubungannya dulu agar tidak ditolak foreign key (ON DELETE RESTRICT).
            // Nama lokasi tetap tersimpan di kolom `lokasi`, jadi arsip tetap terbaca.
            $lokasi->pengaduan()->update(['id_lokasi' => null]);

            $lokasi->delete();
        });

        return back()->with('success', "{$label} berhasil dihapus.");
    }


    // =========================================
    // PEMBANTU
    // =========================================

    /**
     * Ambil pengaduan sesuai kelompok status, terbaru di atas.
     * (Filter per status dilakukan di halaman dengan JavaScript.)
     */
    private function queryPengaduan(array $daftarStatus)
    {
        return Pengaduan::with(['user.mahasiswa', 'fasilitas'])
            ->whereIn('status', $daftarStatus)
            ->orderByDesc('id_pengaduan');
    }

    /**
     * Pesan validasi untuk form gedung / ruangan.
     */
    private function pesanLokasi(string $label): array
    {
        return [
            'nama_lokasi.required' => "{$label} wajib diisi.",
            'nama_lokasi.max'      => "{$label} maksimal 150 karakter.",
            'nama_lokasi.unique'   => "{$label} sudah ada.",
        ];
    }
}