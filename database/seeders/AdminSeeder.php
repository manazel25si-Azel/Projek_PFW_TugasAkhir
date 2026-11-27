<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun Admin & contoh Pelanggan.
     * Memakai updateOrCreate sehingga aman dijalankan berulang kali.
     *
     * Admin     : admin@lyamir.test     / password123
     * Pelanggan : pelanggan@lyamir.test / password123
     * (segera ganti password setelah login pertama)
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@lyamir.test'],
            [
                'name'              => 'Administrator',
                'password'          => Hash::make('password123'),
                'role'              => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@lyamir.test'],
            [
                'name'              => 'Pelanggan Contoh',
                'password'          => Hash::make('password123'),
                'role'              => User::ROLE_PELANGGAN,
                'email_verified_at' => now(),
            ]
        );
    }
}
