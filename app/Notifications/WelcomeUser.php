<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * EMAIL 1 - dikirim saat REGISTRASI akun baru.
 *
 * Dipakai di 3 tempat:
 *  - AuthController@store                (register manual)
 *  - AuthController@handleGoogleCallback (user baru dari Login with Google)
 *  - UserController@store                (admin menambah user)
 *
 * Email berisi info akun + LINK RESET PASSWORD, sehingga user bisa
 * mengatur password sendiri (penting untuk user Google yang password-nya acak).
 */
class WelcomeUser extends Notification
{
    use Queueable;

    /**
     * @param string $token token reset password dari Password::createToken($user)
     */
    public function __construct(public string $token)
    {
    }

    /**
     * Channel yang dipakai: mail.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Isi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // Link ke form reset password: /reset-password/{token}?email=...
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ]);

        $menit = config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat pada Sistem Management.')
            ->line('Berikut informasi akun Anda:')
            ->line('Nama: ' . $notifiable->name)
            ->line('Email: ' . $notifiable->email)
            ->line('Role: ' . $notifiable->role)
            ->line('Klik tombol di bawah untuk mengatur (reset) password akun Anda.')
            ->action('Atur Password', $resetUrl)
            ->line('Link ini berlaku selama ' . $menit . ' menit.')
            ->line('Jika Anda tidak merasa mendaftar, abaikan email ini.')
            ->salutation('Salam, Sistem Management');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'pesan' => 'Akun berhasil dibuat',
            'email' => $notifiable->email,
        ];
    }
}
