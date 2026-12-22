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

class DataUserTest extends TestCase
{
    use DatabaseTransactions;

    private User $akademik;

    protected function setUp(): void
    {
        parent::setUp();

        $this->akademik = User::forceCreate([
            'email'    => 'akademik@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => 'akademik',
        ]);

        $this->actingAs($this->akademik);
    }

    private function buatUser(string $email, string $role): User
    {
        return User::forceCreate([
            'email'    => $email,
            'password' => Hash::make('rahasia123'),
            'role'     => $role,
        ]);
    }

    private function emailTampil(array $query): array
    {
        return $this->get(route('akademik.user.index', $query))
            ->assertOk()
            ->viewData('users')
            ->pluck('email')
            ->all();
    }

    // DUW-01
    public function test_duw01_tanpa_filter_menampilkan_semua(): void
    {
        $this->buatUser('sarpras@test.local', 'sarpras');
        $this->buatUser('mahasiswa@test.local', 'mahasiswa');

        $email = $this->emailTampil([]);

        $this->assertContains('akademik@test.local', $email);
        $this->assertContains('sarpras@test.local', $email);
        $this->assertContains('mahasiswa@test.local', $email);
    }

    // DUW-02
    public function test_duw02_filter_role(): void
    {
        $this->buatUser('sarpras@test.local', 'sarpras');
        $this->buatUser('mahasiswa@test.local', 'mahasiswa');

        $email = $this->emailTampil(['role' => 'sarpras']);

        $this->assertContains('sarpras@test.local', $email);
        $this->assertNotContains('mahasiswa@test.local', $email);
        $this->assertNotContains('akademik@test.local', $email);
    }

    // DUW-03
    public function test_duw03_tambah_staf_role_huruf_besar(): void
    {
        $this->from(route('akademik.user.index'))
            ->post(route('akademik.user.store'), [
                'email'    => 'staf@test.local',
                'password' => 'rahasia123',
                'role'     => ' Sarpras ',
            ])
            ->assertSessionHas('success', 'Akun staf berhasil ditambahkan.');

        $this->assertDatabaseHas('user', ['email' => 'staf@test.local', 'role' => 'sarpras']);
    }

    // DUW-04
    public function test_duw04_role_tidak_valid(): void
    {
        $this->from(route('akademik.user.index'))
            ->post(route('akademik.user.store'), [
                'email'    => 'staf@test.local',
                'password' => 'rahasia123',
                'role'     => 'admin',
            ])
            ->assertSessionHasErrors(['role' => 'Role harus berupa akademik atau sarpras.']);

        $this->assertDatabaseMissing('user', ['email' => 'staf@test.local']);
    }

    // DUW-05
    public function test_duw05_password_kurang_dari_6(): void
    {
        $this->from(route('akademik.user.index'))
            ->post(route('akademik.user.store'), [
                'email'    => 'staf@test.local',
                'password' => '123',
                'role'     => 'sarpras',
            ])
            ->assertSessionHasErrors(['password' => 'Password minimal 6 karakter.']);
    }

    // DUW-06
    public function test_duw06_ubah_role_password_kosong_tidak_berubah(): void
    {
        $staf = $this->buatUser('staf@test.local', 'sarpras');
        $passwordLama = $staf->password;

        $this->from(route('akademik.user.index'))
            ->put(route('akademik.user.update', $staf), [
                'email'    => 'staf@test.local',
                'password' => '',
                'role'     => 'akademik',
            ])
            ->assertSessionHas('success', 'Data user berhasil diperbarui.');

        $this->assertSame('akademik', $staf->fresh()->role);
        $this->assertSame($passwordLama, $staf->fresh()->password);
    }

    // DUW-07
    public function test_duw07_ubah_password_baru(): void
    {
        $staf = $this->buatUser('staf@test.local', 'sarpras');

        $this->from(route('akademik.user.index'))
            ->put(route('akademik.user.update', $staf), [
                'email'    => 'staf@test.local',
                'password' => 'passwordbaru',
                'role'     => 'sarpras',
            ])
            ->assertSessionHas('success', 'Data user berhasil diperbarui.');

        $this->assertTrue(Hash::check('passwordbaru', $staf->fresh()->password));
    }

    // DUW-08
    public function test_duw08_role_akun_mahasiswa_terkunci(): void
    {
        $mhs = $this->buatUser('mahasiswa@test.local', 'mahasiswa');

        $this->from(route('akademik.user.index'))
            ->put(route('akademik.user.update', $mhs), [
                'email'    => 'mahasiswa.baru@test.local',
                'password' => '',
                'role'     => 'sarpras',
            ])
            ->assertSessionHas('success', 'Data user berhasil diperbarui.');

        // Email berubah, tetapi role tetap mahasiswa
        $this->assertSame('mahasiswa.baru@test.local', $mhs->fresh()->email);
        $this->assertSame('mahasiswa', $mhs->fresh()->role);
    }

    // DUW-09
    public function test_duw09_hapus_akun_sendiri_ditolak(): void
    {
        $this->from(route('akademik.user.index'))
            ->delete(route('akademik.user.destroy', $this->akademik))
            ->assertSessionHasErrors(['hapus' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);

        $this->assertDatabaseHas('user', ['id_user' => $this->akademik->id_user]);
    }

    // DUW-10
    public function test_duw10_hapus_akun_staf_berhasil(): void
    {
        $staf = $this->buatUser('staf@test.local', 'sarpras');

        $this->from(route('akademik.user.index'))
            ->delete(route('akademik.user.destroy', $staf))
            ->assertSessionHas('success', 'Akun berhasil dihapus.');

        $this->assertDatabaseMissing('user', ['id_user' => $staf->id_user]);
    }

    // DUW-11
    public function test_duw11_hapus_akun_yang_terhubung_pengaduan_ditolak(): void
    {
        $user = $this->buatUser('mahasiswa@test.local', 'mahasiswa');

        Mahasiswa::forceCreate([
            'id_user'        => $user->id_user,
            'npm'            => '900060',
            'nama_mahasiswa' => 'Mahasiswa Pelapor',
            'jurusan'        => 'D3 - Teknik Informatika',
        ]);

        $fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);
        $gedung = Lokasi::forceCreate(['nama_lokasi' => 'Gedung Uji', 'parent_id' => null, 'tipe' => 'induk']);
        $ruangan = Lokasi::forceCreate(['nama_lokasi' => 'Ruang Uji', 'parent_id' => $gedung->id_lokasi, 'tipe' => 'ruangan']);

        Pengaduan::forceCreate([
            'id_user'           => $user->id_user,
            'id_fasilitas'      => $fasilitas->id_fasilitas,
            'id_lokasi'         => $ruangan->id_lokasi,
            'lokasi'            => 'Gedung Uji - Ruang Uji',
            'tanggal_pengaduan' => '2026-12-20',
            'deskripsi'         => 'Fasilitas rusak',
            'foto'              => 'pengaduan/uji.jpg',
            'status'            => 'Menunggu',
            'alasan_penolakan'  => null,
        ]);

        $this->from(route('akademik.user.index'))
            ->delete(route('akademik.user.destroy', $user))
            ->assertSessionHasErrors(['hapus' => 'Akun tidak dapat dihapus karena masih terhubung dengan data lain.']);

        $this->assertDatabaseHas('user', ['id_user' => $user->id_user]);
    }
}