<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Mencari email di database
        $user = User::where('email', $request->email)->first();

        // Jika email tidak ditemukan
        if (!$user) {

            // Mengecek apakah password cocok dengan akun lain
            $passwordExists = User::get()->contains(function ($item) use ($request) {
                return Hash::check($request->password, $item->password);
            });

            // Jika email salah tetapi password benar
            if ($passwordExists) {
                return back()
                    ->withErrors([
                        'email' => 'Email atau password yang Anda masukkan salah.'
                    ])
                    ->onlyInput('email');
            }

            // Jika email dan password sama-sama salah
            return back()
                ->withErrors([
                    'email' => 'Akun tidak terdaftar.'
                ])
                ->onlyInput('email');
        }

        // Jika email benar tetapi password salah
        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'password' => 'Email atau password yang Anda masukkan salah.'
                ])
                ->onlyInput('email');
        }

        // Jika email dan password benar
        Auth::login($user);

        // Regenerasi session
        $request->session()->regenerate();

        // Redirect berdasarkan role
        switch ($user->role) {
            case 'mahasiswa':
                return redirect('/mahasiswa/dashboard');

            case 'sarpras':
                return redirect('/sarpras/dashboard');

            case 'akademik':
                return redirect('/akademik/dashboard');

            default:
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')
                    ->withErrors([
                        'email' => 'Role akun tidak dikenali.'
                    ]);
        }
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Berhasil Logout');
    }
}