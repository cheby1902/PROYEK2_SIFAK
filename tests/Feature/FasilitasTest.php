<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FasilitasTest extends TestCase
{
    use DatabaseTransactions;

    // Login sebagai sarpras untuk setiap test
    private function loginSarpras(): void
    {
        $user = User::forceCreate([
            'email'    => 'sarpras@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => 'sarpras',
        ]);

        $this->actingAs($user);
    }

    // FSW-01
    public function test_fsw01_melihat_daftar_fasilitas(): void
    {
        $this->loginSarpras();

        $this->get(route('sarpras.fasilitas.index'))
            ->assertOk()
            ->assertViewIs('fasilitas.index')
            ->assertViewHas('fasilitas');
    }

    // FSW-02
    public function test_fsw02_tambah_nama_kosong(): void
    {
        $this->loginSarpras();

        $this->from(route('sarpras.fasilitas.index'))
            ->post(route('sarpras.fasilitas.store'), ['nama_fasilitas' => ''])
            ->assertSessionHasErrors(['nama_fasilitas' => 'Nama fasilitas wajib diisi.']);
    }

    // FSW-03
    public function test_fsw03_tambah_nama_sudah_ada(): void
    {
        $this->loginSarpras();
        Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $this->from(route('sarpras.fasilitas.index'))
            ->post(route('sarpras.fasilitas.store'), ['nama_fasilitas' => 'Fasilitas Uji'])
            ->assertSessionHasErrors(['nama_fasilitas' => 'Nama fasilitas sudah ada.']);
    }

    // FSW-04
    public function test_fsw04_tambah_berhasil(): void
    {
        $this->loginSarpras();

        $this->from(route('sarpras.fasilitas.index'))
            ->post(route('sarpras.fasilitas.store'), ['nama_fasilitas' => 'Tempat Sampah Uji'])
            ->assertSessionHas('success', 'Fasilitas berhasil ditambahkan.');

        $this->assertDatabaseHas('fasilitas', ['nama_fasilitas' => 'Tempat Sampah Uji']);
    }

    // FSW-05
    public function test_fsw05_ubah_nama_kosong(): void
    {
        $this->loginSarpras();
        $fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $this->from(route('sarpras.fasilitas.index'))
            ->put(route('sarpras.fasilitas.update', $fasilitas), ['nama_fasilitas' => ''])
            ->assertSessionHasErrors(['nama_fasilitas' => 'Nama fasilitas wajib diisi.']);
    }

    // FSW-06
    public function test_fsw06_ubah_jadi_nama_fasilitas_lain(): void
    {
        $this->loginSarpras();
        Fasilitas::create(['nama_fasilitas' => 'Fasilitas Lain']);
        $fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $this->from(route('sarpras.fasilitas.index'))
            ->put(route('sarpras.fasilitas.update', $fasilitas), ['nama_fasilitas' => 'Fasilitas Lain'])
            ->assertSessionHasErrors(['nama_fasilitas' => 'Nama fasilitas sudah ada.']);
    }

    // FSW-07
    public function test_fsw07_simpan_tanpa_perubahan(): void
    {
        $this->loginSarpras();
        $fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $this->from(route('sarpras.fasilitas.index'))
            ->put(route('sarpras.fasilitas.update', $fasilitas), ['nama_fasilitas' => 'Fasilitas Uji'])
            ->assertSessionHasErrors(['nama_fasilitas' => 'Tidak ada perubahan pada nama fasilitas.']);
    }

    // FSW-08
    public function test_fsw08_ubah_berhasil(): void
    {
        $this->loginSarpras();
        $fasilitas = Fasilitas::create(['nama_fasilitas' => 'Fasilitas Uji']);

        $this->from(route('sarpras.fasilitas.index'))
            ->put(route('sarpras.fasilitas.update', $fasilitas), ['nama_fasilitas' => 'Fasilitas Uji Baru'])
            ->assertSessionHas('success', 'Fasilitas berhasil diperbarui.');

        $this->assertDatabaseHas('fasilitas', ['nama_fasilitas' => 'Fasilitas Uji Baru']);
    }
}