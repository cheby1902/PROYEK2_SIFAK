<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\Pengaduan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UbahStatusTest extends TestCase
{
    use DatabaseTransactions;

    private User $mahasiswa;
    private User $sarpras;
    private Fasilitas $fasilitas;
    private Lokasi $ruangan;

    // Data awal untuk setiap test
    protected function setUp(): void
    {
        parent::setUp();

        $this->mahasiswa = User::forceCreate([
            'email'    => 'mahasiswa@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => 'mahasiswa',
        ]);

        $this->sarpras = User::forceCreate([
            'email'    => 'sarpras@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => 'sarpras',
        ]);

        $this->fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $gedung = Lokasi::forceCreate([
            'nama_lokasi' => 'Gedung Uji',
            'parent_id'   => null,
            'tipe'        => 'induk',
        ]);

        $this->ruangan = Lokasi::forceCreate([
            'nama_lokasi' => 'Ruang Uji',
            'parent_id'   => $gedung->id_lokasi,
            'tipe'        => 'ruangan',
        ]);

        $this->actingAs($this->sarpras);
    }

    // Membuat pengaduan uji, default berstatus Menunggu dan sudah punya riwayat awal
    private function buatPengaduan(string $status = 'Menunggu', bool $denganRiwayat = true): Pengaduan
    {
        $pengaduan = Pengaduan::forceCreate([
            'id_user'           => $this->mahasiswa->id_user,
            'id_fasilitas'      => $this->fasilitas->id_fasilitas,
            'id_lokasi'         => $this->ruangan->id_lokasi,
            'lokasi'            => 'Gedung Uji - Ruang Uji',
            'tanggal_pengaduan' => '2026-12-19',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => 'pengaduan/uji.jpg',
            'status'            => $status,
            'alasan_penolakan'  => null,
        ]);

        if ($denganRiwayat) {
            RiwayatStatus::create([
                'id_pengaduan'      => $pengaduan->id_pengaduan,
                'id_user'           => $this->mahasiswa->id_user,
                'status'            => $status,
                'keterangan'        => 'Pengaduan berhasil dibuat dan menunggu proses.',
                'tanggal_perubahan' => now(),
            ]);
        }

        return $pengaduan;
    }

    private function jumlahRiwayat(Pengaduan $pengaduan): int
    {
        return RiwayatStatus::where('id_pengaduan', $pengaduan->id_pengaduan)->count();
    }

    // USW-01
    public function test_usw01_menampilkan_detail_pengaduan(): void
    {
        $pengaduan = $this->buatPengaduan();

        $this->get(route('sarpras.pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertViewIs('pengaduan.show')
            ->assertViewHas(['pengaduan', 'riwayat', 'daftarStatus', 'dariArsip']);
    }

    // USW-02
    public function test_usw02_status_kosong(): void
    {
        $pengaduan = $this->buatPengaduan();

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), ['status' => ''])
            ->assertSessionHasErrors(['status' => 'Pilih status terlebih dahulu.']);

        $this->assertEquals(1, $this->jumlahRiwayat($pengaduan));
    }

    // USW-03
    public function test_usw03_status_tidak_terdaftar(): void
    {
        $pengaduan = $this->buatPengaduan();

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), ['status' => 'Dibatalkan'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status'       => 'Menunggu',
        ]);
    }

    // USW-04
    public function test_usw04_ditolak_tanpa_alasan(): void
    {
        $pengaduan = $this->buatPengaduan();

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), [
                'status'     => 'Ditolak',
                'keterangan' => '',
            ])
            ->assertSessionHasErrors(['keterangan' => 'Alasan penolakan wajib diisi jika status Ditolak.']);

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status'       => 'Menunggu',
        ]);
    }

    // USW-05
    public function test_usw05_status_sama_dengan_sekarang(): void
    {
        $pengaduan = $this->buatPengaduan();

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), ['status' => 'Menunggu'])
            ->assertSessionHasErrors([
                'status' => 'Status tidak berubah. Pengaduan ini sudah berstatus "Menunggu".',
            ]);

        $this->assertEquals(1, $this->jumlahRiwayat($pengaduan));
    }

    // USW-06
    public function test_usw06_ubah_ke_diproses_keterangan_diabaikan(): void
    {
        $pengaduan = $this->buatPengaduan();

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), [
                'status'     => 'Diproses',
                'keterangan' => 'Keterangan ini seharusnya tidak tersimpan',
            ])
            ->assertSessionHas('success', 'Status pengaduan berhasil diperbarui.');

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan'     => $pengaduan->id_pengaduan,
            'status'           => 'Diproses',
            'alasan_penolakan' => null,
        ]);

        $this->assertDatabaseHas('riwayat_status', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_user'      => $this->sarpras->id_user,
            'status'       => 'Diproses',
            'keterangan'   => null,
        ]);
    }

    // USW-07
    public function test_usw07_ubah_ke_ditolak_dengan_alasan(): void
    {
        $pengaduan = $this->buatPengaduan();
        $alasan = 'Fasilitas tidak rusak, hanya perlu dinyalakan ulang.';

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), [
                'status'     => 'Ditolak',
                'keterangan' => $alasan,
            ])
            ->assertSessionHas('success', 'Status pengaduan berhasil diperbarui.');

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan'     => $pengaduan->id_pengaduan,
            'status'           => 'Ditolak',
            'alasan_penolakan' => $alasan,
        ]);

        $this->assertDatabaseHas('riwayat_status', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status'       => 'Ditolak',
            'keterangan'   => $alasan,
        ]);
    }

    // USW-08
    public function test_usw08_pengaduan_lama_tanpa_riwayat(): void
    {
        $pengaduan = $this->buatPengaduan('Menunggu', false);

        $this->from(route('sarpras.pengaduan.show', $pengaduan))
            ->put(route('sarpras.pengaduan.status', $pengaduan), ['status' => 'Melakukan Pengecekan'])
            ->assertSessionHas('success', 'Status pengaduan berhasil diperbarui.');

        // Riwayat awal (Menunggu) dibuat dulu, lalu riwayat baru (Melakukan Pengecekan)
        $this->assertEquals(2, $this->jumlahRiwayat($pengaduan));

        $this->assertDatabaseHas('riwayat_status', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status'       => 'Menunggu',
            'keterangan'   => 'Pengaduan berhasil dibuat dan menunggu proses.',
        ]);
    }
}