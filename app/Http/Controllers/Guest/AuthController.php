<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Form Login (/auth).
     */
    public function login()
    {
        return view('Guest.auth.login');
    }

    /**
     * Proses Login (POST /auth) - logika sederhana sesuai soal:
     * - username dan password sama  -> Dashboard Admin
     * - selain itu                  -> kembali ke halaman Login dengan alert
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($request->username === $request->password) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil, selamat datang ' . $request->username . '!');
        }

        return redirect()->route('login')
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    /**
     * Form Register (/register).
     */
    public function register()
    {
        return view('Guest.auth.register');
    }

    /**
     * Simpan akun baru dari form Register.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required'      => 'Name wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Email harus menggunakan format email yang valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }
}
