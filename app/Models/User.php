<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'role', 'profile_picture'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN     = 'Admin';
    public const ROLE_PELANGGAN = 'Pelanggan';

    /** Daftar role yang valid di sistem. */
    public const ROLES = [self::ROLE_ADMIN, self::ROLE_PELANGGAN];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * URL foto profil untuk tag <img>.
     * Ada foto  -> /storage/profile_pictures/xxx.jpg
     * Belum ada -> gambar default public/images/default-avatar.svg
     */
    public function getProfilePictureUrlAttribute(): string
    {
        if ($this->profile_picture && Storage::disk('public')->exists($this->profile_picture)) {
            // asset() memakai alamat yang sedang dibuka browser, jadi tidak bergantung APP_URL
            return asset('storage/' . $this->profile_picture);
        }

        return asset('images/default-avatar.svg');
    }
}
