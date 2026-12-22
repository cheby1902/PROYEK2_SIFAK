<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DataMahasiswaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $akademik = User::forceCreate([
            'email'    => 'akademik@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => 'akademik',
        ]);

        $this->actingAs($akademik);
    }

    // Membuat mahasiswa beserta akunnya (password = NPM)
    private function buatMahasiswa(string $nama, string $npm, string $jurusan): Mahasiswa
    {
        $user = User::forceCreate([
            'email'    => "{$npm}@test.local",
            'password' => Hash::make($npm),
            'role'     => 'mahasiswa',
        ]);

        return Mahasiswa::forceCreate([
            'id_user'        => $user->id_user,
            'npm'            => $npm,
            'nama_mahasiswa' => $nama,
            'jurusan'        => $jurusan,
        ]);
    }

    // Data uji untuk filter: D3 TI, D3 Adm. Logistik, S1 Sains Data
    private function buatDataFilter(): void
    {
        $this->buatMahasiswa('Uji D3 TI', '900001', 'D3 - Teknik Informatika');
        $this->buatMahasiswa('Uji D3 AL', '900002', 'D3 - Administrasi Logistik');
        $this->buatMahasiswa('Uji S1 SD', '900003', 'S1 - Sains Data');
    }

    // Mengambil daftar NPM yang tampil di halaman Data Mahasiswa
    private function npmTampil(array $query): array
    {
        return $this->get(route('akademik.mahasiswa.index', $query))
            ->assertOk()
            ->viewData('mahasiswa')
            ->pluck('npm')
            ->all();
    }

    // DMW-01
    public function test_dmw01_dashboard_menampilkan_ringkasan(): void
    {
        $this->buatMahasiswa('Uji D3 TI', '900001', 'D3 - Teknik Informatika');

        $this->get(route('akademik.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.akademik')
            ->assertViewHas(['totalUser', 'jumlahRole', 'mahasiswaTerbaru'])
            ->assertViewHas('jumlahJenjang', fn ($j) => $j['D3'] >= 1 && array_key_exists('S2', $j));
    }

    // DMW-02
    public function test_dmw02_tanpa_filter_menampilkan_semua(): void
    {
        $this->buatDataFilter();

        $npm = $this->npmTampil([]);

        $this->assertContains('900001', $npm);
        $this->assertContains('900002', $npm);
        $this->assertContains('900003', $npm);
    }

    // DMW-03
    public function test_dmw03_filter_jenjang(): void
    {
        $this->buatDataFilter();

        $npm = $this->npmTampil(['jenjang' => 'D3']);

        $this->assertContains('900001', $npm);
        $this->assertContains('900002', $npm);
        $this->assertNotContains('900003', $npm);
    }

    // DMW-04
    public function test_dmw04_filter_jenjang_dan_prodi(): void
    {
        $this->buatDataFilter();

        $npm = $this->npmTampil(['jenjang' => 'D3', 'prodi' => 'D3 - Teknik Informatika']);

        $this->assertContains('900001', $npm);
        $this->assertNotContains('900002', $npm);
        $this->assertNotContains('900003', $npm);
    }

    // DMW-05
    public function test_dmw05_prodi_tidak_sesuai_jenjang_diabaikan(): void
    {
        $this->buatDataFilter();

        // Prodi S1 tidak ada di jenjang D3, jadi hanya filter jenjang yang dipakai
        $npm = $this->npmTampil(['jenjang' => 'D3', 'prodi' => 'S1 - Sains Data']);

        $this->assertContains('900001', $npm);
        $this->assertContains('900002', $npm);
        $this->assertNotContains('900003', $npm);
    }

    // DMW-06
    public function test_dmw06_jenjang_tidak_valid_diabaikan(): void
    {
        $this->buatDataFilter();

        $npm = $this->npmTampil(['jenjang' => 'S9']);

        $this->assertContains('900001', $npm);
        $this->assertContains('900003', $npm);
    }

    // DMW-07
    public function test_dmw07_tambah_data_kosong(): void
    {
        $this->from(route('akademik.mahasiswa.index'))
            ->post(route('akademik.mahasiswa.store'), [])
            ->assertSessionHasErrors([
                'nama'    => 'Nama wajib diisi.',
                'npm'     => 'NPM wajib diisi.',
                'jurusan' => 'Jurusan wajib dipilih.',
                'email'   => 'Email wajib diisi.',
            ]);
    }

    // DMW-08
    public function test_dmw08_tambah_mahasiswa_berhasil(): void
    {
        $this->from(route('akademik.mahasiswa.index'))
            ->post(route('akademik.mahasiswa.store'), [
                'nama'    => 'Mahasiswa Uji',
                'npm'     => '900010',
                'jurusan' => 'D4 - Teknik Informatika',
                'email'   => 'mhsuji@test.local',
            ])
            ->assertSessionHas('success', 'Data mahasiswa dan akun login berhasil ditambahkan. Password awal menggunakan NPM.');

        $user = User::where('email', 'mhsuji@test.local')->first();

        $this->assertNotNull($user);
        $this->assertSame('mahasiswa', $user->role);
        $this->assertTrue(Hash::check('900010', $user->password));
        $this->assertDatabaseHas('mahasiswa', ['npm' => '900010', 'id_user' => $user->id_user]);
    }

    // DMW-09
    public function test_dmw09_ubah_tanpa_ganti_npm_password_tetap(): void
    {
        $mhs = $this->buatMahasiswa('Mahasiswa Lama', '900020', 'D3 - Teknik Informatika');
        $passwordLama = $mhs->user->password;

        $this->from(route('akademik.mahasiswa.index'))
            ->put(route('akademik.mahasiswa.update', $mhs), [
                'nama'    => 'Mahasiswa Baru',
                'npm'     => '900020',
                'jurusan' => 'S1 - Sains Data',
                'email'   => 'emailbaru@test.local',
            ])
            ->assertSessionHas('success', 'Data mahasiswa berhasil diperbarui.');

        $this->assertDatabaseHas('mahasiswa', ['npm' => '900020', 'nama_mahasiswa' => 'Mahasiswa Baru', 'jurusan' => 'S1 - Sains Data']);
        $this->assertSame('emailbaru@test.local', $mhs->user->fresh()->email);
        $this->assertSame($passwordLama, $mhs->user->fresh()->password);
    }

    // DMW-10
    public function test_dmw10_ganti_npm_password_ikut_berubah(): void
    {
        $mhs = $this->buatMahasiswa('Mahasiswa Lama', '900030', 'D3 - Teknik Informatika');

        $this->from(route('akademik.mahasiswa.index'))
            ->put(route('akademik.mahasiswa.update', $mhs), [
                'nama'    => 'Mahasiswa Lama',
                'npm'     => '900031',
                'jurusan' => 'D3 - Teknik Informatika',
                'email'   => $mhs->user->email,
            ])
            ->assertSessionHas('success', 'Data mahasiswa berhasil diperbarui.');

        $this->assertTrue(Hash::check('900031', $mhs->user->fresh()->password));
    }

    // DMW-11
    public function test_dmw11_hapus_mahasiswa_tanpa_pengaduan(): void
    {
        $mhs = $this->buatMahasiswa('Mahasiswa Hapus', '900040', 'D3 - Teknik Informatika');
        $idUser = $mhs->id_user;

        $this->from(route('akademik.mahasiswa.index'))
            ->delete(route('akademik.mahasiswa.destroy', $mhs))
            ->assertSessionHas('success', 'Data mahasiswa beserta akun login berhasil dihapus.');

        $this->assertDatabaseMissing('mahasiswa', ['npm' => '900040']);
        $this->assertDatabaseMissing('user', ['id_user' => $idUser]);
    }

    // DMW-12
    public function test_dmw12_hapus_mahasiswa_yang_punya_pengaduan(): void
    {
        $mhs = $this->buatMahasiswa('Mahasiswa Pelapor', '900050', 'D3 - Teknik Informatika');

        $fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);
        $gedung = Lokasi::forceCreate(['nama_lokasi' => 'Gedung Uji', 'parent_id' => null, 'tipe' => 'induk']);
        $ruangan = Lokasi::forceCreate(['nama_lokasi' => 'Ruang Uji', 'parent_id' => $gedung->id_lokasi, 'tipe' => 'ruangan']);

        Pengaduan::forceCreate([
            'id_user'           => $mhs->id_user,
            'id_fasilitas'      => $fasilitas->id_fasilitas,
            'id_lokasi'         => $ruangan->id_lokasi,
            'lokasi'            => 'Gedung Uji - Ruang Uji',
            'tanggal_pengaduan' => '2026-12-20',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => 'pengaduan/uji.jpg',
            'status'            => 'Menunggu',
            'alasan_penolakan'  => null,
        ]);

        $this->from(route('akademik.mahasiswa.index'))
            ->delete(route('akademik.mahasiswa.destroy', $mhs))
            ->assertSessionHasErrors(['hapus' => 'Data mahasiswa tidak dapat dihapus karena masih memiliki pengaduan.']);

        $this->assertDatabaseHas('mahasiswa', ['npm' => '900050']);
    }
}