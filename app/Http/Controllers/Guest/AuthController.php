<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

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

        return $this->redirectSetelahLogin(Auth::user());
    }

    /**
     * Arahkan user sesuai role setelah login berhasil
     * (dipakai login biasa & Login with Google).
     */
    private function redirectSetelahLogin(User $user): RedirectResponse
    {
        // Data tambahan (bukan status login) - ditampilkan di header
        session(['last_login' => now()->format('d M Y H:i')]);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Login berhasil, selamat datang ' . $user->name . '!');
        }

        // Pelanggan tidak boleh masuk area admin -> selalu ke Home
        return redirect()->route('home')
            ->with('success', 'Login berhasil, selamat datang ' . $user->name . '!');
    }

    /**
     * Kirim email WelcomeUser berisi link reset password.
     * Dibungkus try-catch: jika SMTP gagal, registrasi tetap berhasil (error dicatat di log).
     */
    private function kirimEmailSelamatDatang(User $user): bool
    {
        try {
            $token = Password::createToken($user);   // simpan token ke tabel password_reset_tokens
            $user->notify(new WelcomeUser($token));
            return true;
        } catch (Throwable $e) {
            report($e);
            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Login with Google (Laravel Socialite)
    |--------------------------------------------------------------------------
    */

    /**
     * Arahkan user ke halaman login Google.
     */
    public function redirectToGoogle(Request $request)
    {
        // Session (state OAuth) disimpan per-host. Jika web dibuka lewat host berbeda dari
        // GOOGLE_REDIRECT_URL (mis. 127.0.0.1 vs localhost), pindahkan dulu ke host yang sama
        // agar tidak terjadi error "InvalidStateException" saat callback.
        $callback  = config('services.google.redirect');
        $hostAsal  = parse_url($callback, PHP_URL_SCHEME) . '://' . parse_url($callback, PHP_URL_HOST)
                   . (parse_url($callback, PHP_URL_PORT) ? ':' . parse_url($callback, PHP_URL_PORT) : '');

        if ($callback && $request->getSchemeAndHttpHost() !== $hostAsal) {
            return redirect()->away($hostAsal . '/auth/redirect-google');
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Google mengembalikan user ke /google/callback.
     * - Email sudah terdaftar  -> langsung login.
     * - Email belum terdaftar  -> buat akun Pelanggan baru, kirim email WelcomeUser
     *                             (berisi link reset password), lalu login.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);
            $pesan = 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.';

            // Mode development: tampilkan penyebab asli agar mudah di-debug
            if (config('app.debug')) {
                $pesan .= ' [' . class_basename($e) . ': ' . Str::limit($e->getMessage(), 300) . ']';
            }

            return redirect()->route('login')->withErrors(['email' => $pesan]);
        }

        $email_user = $googleUser->getEmail();

        if (! $email_user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Google tidak memiliki email.']);
        }

        $user = User::where('email', $email_user)->first();
        $userBaru = false;

        if (! $user) {
            // Registrasi otomatis sebagai Pelanggan.
            // Password diisi acak; user bisa mengatur password lewat link di email.
            $user = User::create([
                'name'     => $googleUser->getName() ?: Str::before($email_user, '@'),
                'email'    => $email_user,
                'password' => Hash::make(Str::random(32)),
                'role'     => User::ROLE_PELANGGAN,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();   // email sudah diverifikasi Google

            $userBaru = true;
            $this->kirimEmailSelamatDatang($user);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $response = $this->redirectSetelahLogin($user);

        return $userBaru
            ? $response->with('success', 'Akun baru berhasil dibuat dengan Google, selamat datang ' . $user->name
                . '! Cek email Anda untuk mengatur password.')
            : $response;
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

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => User::ROLE_PELANGGAN,
        ]);

        // Kirim email selamat datang + link reset password
        $terkirim = $this->kirimEmailSelamatDatang($user);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil sebagai Pelanggan, silakan login.'
                . ($terkirim ? ' Email selamat datang telah dikirim ke ' . $user->email . '.' : ''));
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
