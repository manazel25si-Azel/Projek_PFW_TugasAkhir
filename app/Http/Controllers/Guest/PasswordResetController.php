<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Form "Lupa Password" - user memasukkan email.
     */
    public function requestForm()
    {
        return view('Guest.auth.forgot-password');
    }

    /**
     * Kirim link reset password ke email.
     * (MAIL_MAILER=log -> isi email beserta link tersimpan di storage/logs/laravel.log)
     */
    public function sendLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Email harus menggunakan format email yang valid.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withErrors(['email' => 'Terlalu sering meminta reset. Coba lagi beberapa saat lagi.'])
                ->onlyInput('email');
        }

        // Pesan dibuat netral agar orang lain tidak bisa menebak email mana yang terdaftar
        return back()->with('success',
            'Jika email terdaftar, link untuk mengatur ulang password telah dikirim.');
    }

    /**
     * Form "Reset Password" - user mengisi password baru (dibuka dari link di email).
     */
    public function resetForm(Request $request, string $token)
    {
        return view('Guest.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Simpan password baru.
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Email harus menggunakan format email yang valid.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password baru.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // cast 'hashed' pada model User otomatis meng-hash password
                $user->forceFill([
                    'password'       => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Password berhasil diubah, silakan login dengan password baru.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Link reset tidak valid atau sudah kedaluwarsa. Silakan minta link baru.']);
    }
}
