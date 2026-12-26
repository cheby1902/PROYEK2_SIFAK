<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LokasiTest extends TestCase
{
    use DatabaseTransactions;

    private User $mahasiswa;
    private Fasilitas $fasilitas;

    protected function setUp(): void
    {
        parent::setUp();

        $sarpras = User::forceCreate([
            'email' => 'sarpras@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'sarpras',
        ]);

        $this->mahasiswa = User::forceCreate([
            'email' => 'mahasiswa@test.local', 'password' => Hash::make('rahasia123'), 'role' => 'mahasiswa',
        ]);

        $this->fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas LKW']);

        $this->actingAs($sarpras);
    }

    private function gedung(string $nama): Lokasi
    {
        return Lokasi::forceCreate(['nama_lokasi' => $nama, 'parent_id' => null, 'tipe' => 'induk']);
    }

    private function ruangan(Lokasi $gedung, string $nama): Lokasi
    {
        return Lokasi::forceCreate(['nama_lokasi' => $nama, 'parent_id' => $gedung->id_lokasi, 'tipe' => 'ruangan']);
    }

    private function pengaduan(Lokasi $lokasi, string $status): Pengaduan
    {
        return Pengaduan::forceCreate([
            'id_user'           => $this->mahasiswa->id_user,
            'id_fasilitas'      => $this->fasilitas->id_fasilitas,
            'id_lokasi'         => $lokasi->id_lokasi,
            'lokasi'            => 'Gedung LKW - ' . $lokasi->nama_lokasi,
            'tanggal_pengaduan' => '2026-12-26',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => 'pengaduan/uji.jpg',
            'status'            => $status,
            'alasan_penolakan'  => null,
        ]);
    }

    // LKW-01
    public function test_lkw01_daftar_gedung_dengan_total_pengaduan(): void
    {
        $gedung = $this->gedung('Gedung LKW');
        $ruang = $this->ruangan($gedung, 'Ruang LKW');
        $this->pengaduan($ruang, 'Menunggu');

        $this->get(route('sarpras.lokasi.index'))
            ->assertOk()
            ->assertViewIs('lokasi.index')
            ->assertViewHas('gedung', fn ($daftar) =>
                $daftar->firstWhere('id_lokasi', $gedung->id_lokasi)->total_pengaduan == 1);
    }

    // LKW-02
    public function test_lkw02_detail_gedung(): void
    {
        $gedung = $this->gedung('Gedung LKW');
        $this->ruangan($gedung, 'Ruang LKW');

        $this->get(route('sarpras.lokasi.show', $gedung))
            ->assertOk()
            ->assertViewIs('lokasi.show')
            ->assertViewHas('ruangan', fn ($r) => $r->count() === 1);
    }

    // LKW-03
    public function test_lkw03_detail_ruangan_ditolak(): void
    {
        $ruang = $this->ruangan($this->gedung('Gedung LKW'), 'Ruang LKW');

        $this->get(route('sarpras.lokasi.show', $ruang))->assertNotFound();
    }

    // LKW-04
    public function test_lkw04_tambah_gedung_kosong(): void
    {
        $this->from(route('sarpras.lokasi.index'))
            ->post(route('sarpras.lokasi.store'), ['nama_lokasi' => ''])
            ->assertSessionHasErrors(['nama_lokasi' => 'Nama gedung wajib diisi.']);
    }

    // LKW-05
    public function test_lkw05_tambah_gedung_sudah_ada(): void
    {
        $this->gedung('Gedung LKW');

        $this->from(route('sarpras.lokasi.index'))
            ->post(route('sarpras.lokasi.store'), ['nama_lokasi' => 'Gedung LKW'])
            ->assertSessionHasErrors(['nama_lokasi' => 'Nama gedung sudah ada.']);
    }

    // LKW-06
    public function test_lkw06_tambah_gedung_berhasil(): void
    {
        $this->from(route('sarpras.lokasi.index'))
            ->post(route('sarpras.lokasi.store'), ['nama_lokasi' => 'Gedung Baru LKW'])
            ->assertSessionHas('success', 'Gedung berhasil ditambahkan.');

        $this->assertDatabaseHas('lokasi', ['nama_lokasi' => 'Gedung Baru LKW', 'tipe' => 'induk', 'parent_id' => null]);
    }

    // LKW-07
    public function test_lkw07_tambah_ruangan_di_ruangan_ditolak(): void
    {
        $ruang = $this->ruangan($this->gedung('Gedung LKW'), 'Ruang LKW');

        $this->post(route('sarpras.lokasi.ruangan.store', $ruang), ['nama_lokasi' => 'Ruang Dalam'])
            ->assertNotFound();
    }

    // LKW-08
    public function test_lkw08_tambah_ruangan_sudah_ada(): void
    {
        $gedung = $this->gedung('Gedung LKW');
        $this->ruangan($gedung, 'Ruang LKW');

        $this->from(route('sarpras.lokasi.show', $gedung))
            ->post(route('sarpras.lokasi.ruangan.store', $gedung), ['nama_lokasi' => 'Ruang LKW'])
            ->assertSessionHasErrors(['nama_lokasi' => 'Nama ruangan sudah ada.']);
    }

    // LKW-09
    public function test_lkw09_tambah_ruangan_berhasil(): void
    {
        $gedung = $this->gedung('Gedung LKW');

        $this->from(route('sarpras.lokasi.show', $gedung))
            ->post(route('sarpras.lokasi.ruangan.store', $gedung), ['nama_lokasi' => 'Ruang Baru LKW'])
            ->assertSessionHas('success', 'Ruangan berhasil ditambahkan.');

        $this->assertDatabaseHas('lokasi', [
            'nama_lokasi' => 'Ruang Baru LKW', 'tipe' => 'ruangan', 'parent_id' => $gedung->id_lokasi,
        ]);
    }

    // LKW-10
    public function test_lkw10_ubah_gedung_tanpa_perubahan(): void
    {
        $gedung = $this->gedung('Gedung LKW');

        $this->from(route('sarpras.lokasi.index'))
            ->put(route('sarpras.lokasi.update', $gedung), ['nama_lokasi' => 'Gedung LKW'])
            ->assertSessionHasErrors(['nama_lokasi' => 'Tidak ada perubahan pada nama gedung.']);
    }

    // LKW-11
    public function test_lkw11_ubah_nama_ruangan_berhasil(): void
    {
        $ruang = $this->ruangan($this->gedung('Gedung LKW'), 'Ruang LKW');

        $this->from(route('sarpras.lokasi.index'))
            ->put(route('sarpras.lokasi.update', $ruang), ['nama_lokasi' => 'Ruang LKW Baru'])
            ->assertSessionHas('success', 'Ruangan berhasil diperbarui.');

        $this->assertDatabaseHas('lokasi', ['id_lokasi' => $ruang->id_lokasi, 'nama_lokasi' => 'Ruang LKW Baru']);
    }

    // LKW-12
    public function test_lkw12_hapus_gedung_yang_masih_punya_ruangan(): void
    {
        $gedung = $this->gedung('Gedung LKW');
        $this->ruangan($gedung, 'Ruang LKW');

        $this->from(route('sarpras.lokasi.index'))
            ->delete(route('sarpras.lokasi.destroy', $gedung))
            ->assertSessionHasErrors([
                'nama_lokasi' => 'Gedung "Gedung LKW" masih memiliki ruangan. Hapus dulu semua ruangannya.',
            ]);

        $this->assertDatabaseHas('lokasi', ['id_lokasi' => $gedung->id_lokasi]);
    }

    // LKW-13
    public function test_lkw13_hapus_ruangan_dengan_pengaduan_aktif(): void
    {
        $ruang = $this->ruangan($this->gedung('Gedung LKW'), 'Ruang LKW');
        $this->pengaduan($ruang, 'Diproses');

        $this->from(route('sarpras.lokasi.index'))
            ->delete(route('sarpras.lokasi.destroy', $ruang))
            ->assertSessionHasErrors([
                'nama_lokasi' => '"Ruang LKW" tidak dapat dihapus karena masih memiliki pengaduan yang belum selesai.',
            ]);

        $this->assertDatabaseHas('lokasi', ['id_lokasi' => $ruang->id_lokasi]);
    }

    // LKW-14
    public function test_lkw14_hapus_ruangan_dengan_pengaduan_selesai(): void
    {
        $ruang = $this->ruangan($this->gedung('Gedung LKW'), 'Ruang LKW');
        $pengaduan = $this->pengaduan($ruang, 'Selesai');

        $this->from(route('sarpras.lokasi.index'))
            ->delete(route('sarpras.lokasi.destroy', $ruang))
            ->assertSessionHas('success', 'Ruangan berhasil dihapus.');

        $this->assertDatabaseMissing('lokasi', ['id_lokasi' => $ruang->id_lokasi]);
        $this->assertDatabaseHas('pengaduan', ['id_pengaduan' => $pengaduan->id_pengaduan, 'id_lokasi' => null]);
    }

    // LKW-15
    public function test_lkw15_hapus_gedung_kosong_berhasil(): void
    {
        $gedung = $this->gedung('Gedung LKW');

        $this->from(route('sarpras.lokasi.index'))
            ->delete(route('sarpras.lokasi.destroy', $gedung))
            ->assertSessionHas('success', 'Gedung berhasil dihapus.');

        $this->assertDatabaseMissing('lokasi', ['id_lokasi' => $gedung->id_lokasi]);
    }
}