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

class PengaduanSarprasTest extends TestCase
{
    use DatabaseTransactions;

    private User $mahasiswa;
    private Fasilitas $fasilitas;
    private Lokasi $ruangan;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $sarpras = User::forceCreate([
            'email' => 'sarpras@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'sarpras',
        ]);

        $this->mahasiswa = User::forceCreate([
            'email' => 'mahasiswa@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'mahasiswa',
        ]);

        $this->fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas PSW']);
        $gedung = Lokasi::forceCreate(['nama_lokasi' => 'Gedung PSW', 'parent_id' => null, 'tipe' => 'induk']);
        $this->ruangan = Lokasi::forceCreate(['nama_lokasi' => 'Ruang PSW', 'parent_id' => $gedung->id_lokasi, 'tipe' => 'ruangan']);

        $this->actingAs($sarpras);
    }

    private function pengaduan(string $status, string $foto = 'pengaduan/uji.jpg'): Pengaduan
    {
        return Pengaduan::forceCreate([
            'id_user'           => $this->mahasiswa->id_user,
            'id_fasilitas'      => $this->fasilitas->id_fasilitas,
            'id_lokasi'         => $this->ruangan->id_lokasi,
            'lokasi'            => 'Gedung PSW - Ruang PSW',
            'tanggal_pengaduan' => '2026-12-26',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => $foto,
            'status'            => $status,
            'alasan_penolakan'  => null,
        ]);
    }

    // PSW-01
    public function test_psw01_dashboard_sarpras(): void
    {
        $aktif = $this->pengaduan('Menunggu');
        $selesai = $this->pengaduan('Selesai');

        $this->get(route('sarpras.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.sarpras')
            ->assertViewHas('stats', fn ($s) => $s['Menunggu'] >= 1 && $s['Selesai'] >= 1 && $s['Total Pengaduan'] >= 2)
            ->assertViewHas('pengaduan', fn ($p) =>
                $p->contains('id_pengaduan', $aktif->id_pengaduan) && ! $p->contains('id_pengaduan', $selesai->id_pengaduan));
    }

    // PSW-02
    public function test_psw02_kelola_pengaduan_hanya_status_aktif(): void
    {
        $aktif = $this->pengaduan('Diproses');
        $selesai = $this->pengaduan('Selesai');

        $this->get(route('sarpras.pengaduan.index'))
            ->assertOk()
            ->assertViewIs('pengaduan.index')
            ->assertViewHas('pengaduan', fn ($p) =>
                $p->contains('id_pengaduan', $aktif->id_pengaduan) && ! $p->contains('id_pengaduan', $selesai->id_pengaduan));
    }

    // PSW-03
    public function test_psw03_arsip_hanya_selesai_dan_ditolak(): void
    {
        $aktif = $this->pengaduan('Menunggu');
        $selesai = $this->pengaduan('Selesai');
        $ditolak = $this->pengaduan('Ditolak');

        $this->get(route('sarpras.arsip.index'))
            ->assertOk()
            ->assertViewIs('arsip.index')
            ->assertViewHas('pengaduan', fn ($p) =>
                $p->contains('id_pengaduan', $selesai->id_pengaduan)
                && $p->contains('id_pengaduan', $ditolak->id_pengaduan)
                && ! $p->contains('id_pengaduan', $aktif->id_pengaduan));
    }

    // PSW-04
    public function test_psw04_hapus_pengaduan_aktif_beserta_foto(): void
    {
        Storage::disk('public')->put('pengaduan/psw.jpg', 'isi foto');
        $pengaduan = $this->pengaduan('Menunggu', 'pengaduan/psw.jpg');

        RiwayatStatus::create([
            'id_pengaduan' => $pengaduan->id_pengaduan, 'id_user' => $this->mahasiswa->id_user,
            'status' => 'Menunggu', 'keterangan' => null, 'tanggal_perubahan' => now(),
        ]);

        $this->delete(route('sarpras.pengaduan.destroy', $pengaduan))
            ->assertRedirect(route('sarpras.pengaduan.index'))
            ->assertSessionHas('success', 'Pengaduan berhasil dihapus.');

        $this->assertDatabaseMissing('pengaduan', ['id_pengaduan' => $pengaduan->id_pengaduan]);
        $this->assertDatabaseMissing('riwayat_status', ['id_pengaduan' => $pengaduan->id_pengaduan]);
        Storage::disk('public')->assertMissing('pengaduan/psw.jpg');
    }

    // PSW-05
    public function test_psw05_hapus_pengaduan_arsip_kembali_ke_arsip(): void
    {
        $pengaduan = $this->pengaduan('Selesai');

        $this->delete(route('sarpras.pengaduan.destroy', $pengaduan))
            ->assertRedirect(route('sarpras.arsip.index'))
            ->assertSessionHas('success', 'Pengaduan berhasil dihapus.');
    }

    // PSW-06
    public function test_psw06_mahasiswa_membuka_halaman_sarpras_ditolak(): void
    {
        $this->actingAs($this->mahasiswa)
            ->get(route('sarpras.dashboard'))
            ->assertForbidden();
    }
}