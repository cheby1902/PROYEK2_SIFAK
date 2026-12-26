<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MahasiswaPengaduanTest extends TestCase
{
    use DatabaseTransactions;

    private User $mahasiswaA;
    private User $mahasiswaB;
    private User $sarpras;
    private Fasilitas $fasilitas;
    private Lokasi $ruangan;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->mahasiswaA = User::forceCreate([
            'email' => 'mhsa@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'mahasiswa',
        ]);

        $this->mahasiswaB = User::forceCreate([
            'email' => 'mhsb@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'mahasiswa',
        ]);

        $this->sarpras = User::forceCreate([
            'email' => 'sarpras@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'sarpras',
        ]);

        $this->fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas MPW']);
        $gedung = Lokasi::forceCreate(['nama_lokasi' => 'Gedung MPW', 'parent_id' => null, 'tipe' => 'induk']);
        $this->ruangan = Lokasi::forceCreate(['nama_lokasi' => 'Ruang MPW', 'parent_id' => $gedung->id_lokasi, 'tipe' => 'ruangan']);

        $this->actingAs($this->mahasiswaA);
    }

    // Membuat pengaduan beserta riwayat awal dari pemiliknya
    private function pengaduan(User $pemilik, string $status, string $foto = 'pengaduan/uji.jpg'): Pengaduan
    {
        $pengaduan = Pengaduan::forceCreate([
            'id_user'           => $pemilik->id_user,
            'id_fasilitas'      => $this->fasilitas->id_fasilitas,
            'id_lokasi'         => $this->ruangan->id_lokasi,
            'lokasi'            => 'Gedung MPW - Ruang MPW',
            'tanggal_pengaduan' => '2026-12-26',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => $foto,
            'status'            => $status,
            'alasan_penolakan'  => null,
        ]);

        RiwayatStatus::create([
            'id_pengaduan' => $pengaduan->id_pengaduan, 'id_user' => $pemilik->id_user,
            'status' => 'Menunggu', 'keterangan' => 'Pengaduan berhasil dibuat dan menunggu proses.',
            'tanggal_perubahan' => now()->subHour(),
        ]);

        return $pengaduan;
    }

    // Perubahan status oleh sarpras (muncul sebagai notifikasi mahasiswa)
    private function ubahOlehSarpras(Pengaduan $pengaduan, string $status): void
    {
        RiwayatStatus::create([
            'id_pengaduan' => $pengaduan->id_pengaduan, 'id_user' => $this->sarpras->id_user,
            'status' => $status, 'keterangan' => null, 'tanggal_perubahan' => now(),
        ]);
    }

    // MPW-01
    public function test_mpw01_dashboard_mahasiswa(): void
    {
        $menunggu = $this->pengaduan($this->mahasiswaA, 'Menunggu');
        $this->ubahOlehSarpras($menunggu, 'Melakukan Pengecekan');
        $this->pengaduan($this->mahasiswaA, 'Selesai');
        $this->pengaduan($this->mahasiswaB, 'Menunggu');

        $this->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.mahasiswa')
            ->assertViewHas('totalPengaduan', 2)
            ->assertViewHas('jumlahStatus', fn ($j) => $j['Menunggu'] == 1 && $j['Selesai'] == 1 && $j['Diproses'] == 0)
            ->assertViewHas('notifikasi', fn ($n) => $n->count() === 1);
    }

    // MPW-02
    public function test_mpw02_detail_pengaduan_sendiri(): void
    {
        $pengaduan = $this->pengaduan($this->mahasiswaA, 'Menunggu');
        $this->ubahOlehSarpras($pengaduan, 'Diproses');

        $this->get(route('mahasiswa.pengaduan.show', $pengaduan->id_pengaduan))
            ->assertOk()
            ->assertViewIs('PengaduanMahasiswa.DetailPengaduan')
            ->assertViewHas('pengaduan', fn ($p) => $p->id_pengaduan == $pengaduan->id_pengaduan && $p->riwayatStatus->count() === 2);
    }

    // MPW-03
    public function test_mpw03_detail_pengaduan_orang_lain_ditolak(): void
    {
        $milikB = $this->pengaduan($this->mahasiswaB, 'Menunggu');

        $this->get(route('mahasiswa.pengaduan.show', $milikB->id_pengaduan))->assertNotFound();
    }

    // MPW-04
    public function test_mpw04_hapus_pengaduan_sendiri_beserta_foto(): void
    {
        Storage::disk('public')->put('pengaduan/mpw.jpg', 'isi foto');
        $pengaduan = $this->pengaduan($this->mahasiswaA, 'Menunggu', 'pengaduan/mpw.jpg');

        $this->delete(route('mahasiswa.pengaduan.destroy', $pengaduan->id_pengaduan))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('success', 'Pengaduan berhasil dihapus.');

        $this->assertDatabaseMissing('pengaduan', ['id_pengaduan' => $pengaduan->id_pengaduan]);
        $this->assertDatabaseMissing('riwayat_status', ['id_pengaduan' => $pengaduan->id_pengaduan]);
        Storage::disk('public')->assertMissing('pengaduan/mpw.jpg');
    }

    // MPW-05
    public function test_mpw05_hapus_pengaduan_orang_lain_ditolak(): void
    {
        $milikB = $this->pengaduan($this->mahasiswaB, 'Menunggu');

        $this->delete(route('mahasiswa.pengaduan.destroy', $milikB->id_pengaduan))->assertNotFound();

        $this->assertDatabaseHas('pengaduan', ['id_pengaduan' => $milikB->id_pengaduan]);
    }

    // MPW-06
    public function test_mpw06_arsip_hanya_selesai_dan_ditolak(): void
    {
        $menunggu = $this->pengaduan($this->mahasiswaA, 'Menunggu');
        $selesai = $this->pengaduan($this->mahasiswaA, 'Selesai');
        $ditolak = $this->pengaduan($this->mahasiswaA, 'Ditolak');

        $this->get(route('mahasiswa.arsip.index'))
            ->assertOk()
            ->assertViewIs('PengaduanMahasiswa.ArsipPengaduan')
            ->assertViewHas('pengaduan', fn ($p) =>
                $p->contains('id_pengaduan', $selesai->id_pengaduan)
                && $p->contains('id_pengaduan', $ditolak->id_pengaduan)
                && ! $p->contains('id_pengaduan', $menunggu->id_pengaduan));
    }

    // MPW-07
    public function test_mpw07_relasi_user_ke_pengaduan(): void
    {
        $this->pengaduan($this->mahasiswaA, 'Menunggu');
        $this->pengaduan($this->mahasiswaA, 'Selesai');
        $this->pengaduan($this->mahasiswaB, 'Menunggu');

        // Relasi User::pengaduan() hanya mengambil pengaduan milik user itu
        $this->assertCount(2, $this->mahasiswaA->fresh()->pengaduan);
    }
}