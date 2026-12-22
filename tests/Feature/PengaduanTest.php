<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    use DatabaseTransactions;

    private User $mahasiswa;
    private Fasilitas $fasilitas;
    private Lokasi $gedung;
    private Lokasi $ruangan;

    // Data awal untuk setiap test
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->mahasiswa = User::forceCreate([
            'email'    => 'mahasiswa@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => 'mahasiswa',
        ]);

        $this->fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $this->gedung = Lokasi::forceCreate([
            'nama_lokasi' => 'Gedung Uji',
            'parent_id'   => null,
            'tipe'        => 'induk',
        ]);

        $this->ruangan = Lokasi::forceCreate([
            'nama_lokasi' => 'Ruang Uji',
            'parent_id'   => $this->gedung->id_lokasi,
            'tipe'        => 'ruangan',
        ]);

        $this->actingAs($this->mahasiswa);
    }

    // Data form yang valid, bisa ditimpa per test
    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'id_fasilitas'      => $this->fasilitas->id_fasilitas,
            'id_lokasi'         => $this->ruangan->id_lokasi,
            'lokasi'            => 'Gedung Uji - Ruang Uji',
            'tanggal_pengaduan' => '2026-12-19',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
        ], $ubah);
    }

    // PGW-01
    public function test_pgw01_menampilkan_form_buat_pengaduan(): void
    {
        $this->get(route('mahasiswa.pengaduan.create'))
            ->assertOk()
            ->assertViewIs('PengaduanMahasiswa.BuatPengaduan')
            ->assertViewHas(['fasilitas', 'gedung', 'daftarRuangan']);
    }

    // PGW-02
    public function test_pgw02_semua_field_kosong(): void
    {
        $this->from(route('mahasiswa.pengaduan.create'))
            ->post(route('mahasiswa.pengaduan.store'), [])
            ->assertSessionHasErrors([
                'id_fasilitas', 'id_lokasi', 'lokasi',
                'tanggal_pengaduan', 'deskripsi', 'foto',
            ]);

        $this->assertDatabaseCount('pengaduan', 0);
    }

    // PGW-03
    public function test_pgw03_lokasi_berupa_gedung(): void
    {
        $this->from(route('mahasiswa.pengaduan.create'))
            ->post(route('mahasiswa.pengaduan.store'),
                $this->dataValid(['id_lokasi' => $this->gedung->id_lokasi]))
            ->assertSessionHasErrors(['id_lokasi' => 'Silakan pilih ruangan yang valid.']);
    }

    // PGW-04
    public function test_pgw04_foto_lebih_dari_2mb(): void
    {
        $this->from(route('mahasiswa.pengaduan.create'))
            ->post(route('mahasiswa.pengaduan.store'), $this->dataValid([
                'foto' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors('foto');
    }

    // PGW-05
    public function test_pgw05_foto_bukan_jpg_png(): void
    {
        $this->from(route('mahasiswa.pengaduan.create'))
            ->post(route('mahasiswa.pengaduan.store'), $this->dataValid([
                'foto' => UploadedFile::fake()->create('foto.gif', 100, 'image/gif'),
            ]))
            ->assertSessionHasErrors('foto');
    }

    // PGW-06
    public function test_pgw06_buat_pengaduan_berhasil(): void
    {
        $this->post(route('mahasiswa.pengaduan.store'), $this->dataValid())
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('success', 'Pengaduan berhasil dibuat.');

        $this->assertDatabaseHas('pengaduan', [
            'id_user'   => $this->mahasiswa->id_user,
            'id_lokasi' => $this->ruangan->id_lokasi,
            'status'    => 'Menunggu',
        ]);

        $this->assertDatabaseHas('riwayat_status', [
            'status'     => 'Menunggu',
            'keterangan' => 'Pengaduan berhasil dibuat dan menunggu proses.',
        ]);
    }
}