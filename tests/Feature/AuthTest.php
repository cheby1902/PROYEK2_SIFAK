<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    // Data yang dibuat saat test otomatis dibatalkan setelah test selesai
    use DatabaseTransactions;

    private function buatUser(string $role): User
    {
        return User::forceCreate([
            'email'    => $role . '@test.local',
            'password' => Hash::make('rahasia123'),
            'role'     => $role,
        ]);
    }

    // WB-01
    public function test_wb01_halaman_login_tampil(): void
    {
        $this->get('/login')->assertOk()->assertViewIs('auth.login');
    }

    // WB-02
    public function test_wb02_email_kosong(): void
    {
        $this->post('/login', ['email' => '', 'password' => 'x'])
            ->assertSessionHasErrors(['email' => 'Email wajib diisi.']);
    }

    // WB-03
    public function test_wb03_format_email_salah(): void
    {
        $this->post('/login', ['email' => 'chebysev', 'password' => 'x'])
            ->assertSessionHasErrors(['email' => 'Format email tidak valid.']);
    }

    // WB-04
    public function test_wb04_password_kosong(): void
    {
        $this->post('/login', ['email' => 'a@test.local', 'password' => ''])
            ->assertSessionHasErrors(['password' => 'Password wajib diisi.']);
    }

    // WB-05
    public function test_wb05_email_salah_password_milik_akun_lain(): void
    {
        $this->buatUser('mahasiswa'); // password: rahasia123

        $this->post('/login', ['email' => 'tidakada@test.local', 'password' => 'rahasia123'])
            ->assertSessionHasErrors(['email' => 'Email atau password yang Anda masukkan salah.']);

        $this->assertGuest();
    }

    // WB-06
    public function test_wb06_akun_tidak_terdaftar(): void
    {
        $this->buatUser('mahasiswa');

        $this->post('/login', ['email' => 'tidakada@test.local', 'password' => 'asalasal'])
            ->assertSessionHasErrors(['email' => 'Akun tidak terdaftar.']);

        $this->assertGuest();
    }

    // WB-07
    public function test_wb07_password_salah(): void
    {
        $user = $this->buatUser('mahasiswa');

        $this->post('/login', ['email' => $user->email, 'password' => 'passwordsalah'])
            ->assertSessionHasErrors(['password' => 'Email atau password yang Anda masukkan salah.']);

        $this->assertGuest();
    }

    // WB-08
    public function test_wb08_login_mahasiswa(): void
    {
        $user = $this->buatUser('mahasiswa');

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect('/mahasiswa/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    // WB-09
    public function test_wb09_login_sarpras(): void
    {
        $user = $this->buatUser('sarpras');

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect('/sarpras/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    // WB-10
    public function test_wb10_login_akademik(): void
    {
        $user = $this->buatUser('akademik');

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect('/akademik/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    // WB-11
    public function test_wb11_role_tidak_dikenali(): void
    {
        $user = $this->buatUser('admin');

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Role akun tidak dikenali.']);

        $this->assertGuest();
    }

    // WB-12
    public function test_wb12_logout(): void
    {
        $user = $this->buatUser('sarpras');

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}