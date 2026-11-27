<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Form Login (/login).
     * Route dibungkus middleware 'guest', jadi user yang sudah login
     * otomatis dialihkan (lihat redirectUsersTo di bootstrap/app.php).
     */
    public function login()
    {
        return view('Guest.auth.login');
    }

    /**
     * Proses Login (POST /login).
     * Membaca role user lalu mengarahkan ke halaman yang sesuai.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Email harus menggunakan format email yang valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Ganti ID session setelah login (cegah session fixation)
        $request->session()->regenerate();

        // Data tambahan (bukan status login) - ditampilkan di header
        session(['last_login' => now()->format('d M Y H:i')]);

        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Login berhasil, selamat datang ' . $user->name . '!');
        }

        // Pelanggan tidak boleh masuk area admin -> selalu ke Home
        return redirect()->route('home')
            ->with('success', 'Login berhasil, selamat datang ' . $user->name . '!');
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
     * Role TIDAK diambil dari input form, selalu di-set 'Pelanggan' oleh server
     * agar user tidak bisa mendaftar sebagai Admin lewat manipulasi request.
     */
    public function store(Request $request): RedirectResponse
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
            'role'     => User::ROLE_PELANGGAN,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil sebagai Pelanggan, silakan login.');
    }

    /**
     * Logout (POST /logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
