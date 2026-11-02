<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh untuk tabel ulasan (Eloquent) dan promo (Query Builder).
 * Jalankan: php artisan db:seed --class=UlasanPromoSeeder
 */
class UlasanPromoSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            Produk::firstOrCreate(['nama_produk' => 'Kemeja Linen'], ['harga' => 250000, 'stok' => 20, 'deskripsi' => 'Kemeja linen adem', 'status' => 'Aktif']),
            Produk::firstOrCreate(['nama_produk' => 'Dress Casual'], ['harga' => 320000, 'stok' => 15, 'deskripsi' => 'Dress santai harian', 'status' => 'Aktif']),
            Produk::firstOrCreate(['nama_produk' => 'Jaket Denim'], ['harga' => 450000, 'stok' => 10, 'deskripsi' => 'Jaket denim unisex', 'status' => 'Aktif']),
        ];

        $pelanggan = [
            Pelanggan::firstOrCreate(['email' => 'budi@example.com'], ['first_name' => 'Budi', 'last_name' => 'Santoso', 'gender' => 'Male', 'status' => 'Aktif']),
            Pelanggan::firstOrCreate(['email' => 'sari@example.com'], ['first_name' => 'Sari', 'last_name' => 'Wulandari', 'gender' => 'Female', 'status' => 'Aktif']),
        ];

        // Eloquent
        Ulasan::firstOrCreate(['produk_id' => $produk[0]->produk_id, 'pelanggan_id' => $pelanggan[0]->pelanggan_id], ['rating' => 5, 'komentar' => 'Bahannya adem dan jahitannya rapi.', 'status' => 'Aktif']);
        Ulasan::firstOrCreate(['produk_id' => $produk[1]->produk_id, 'pelanggan_id' => $pelanggan[1]->pelanggan_id], ['rating' => 4, 'komentar' => 'Modelnya bagus, pengiriman cepat.', 'status' => 'Aktif']);
        Ulasan::firstOrCreate(['produk_id' => $produk[2]->produk_id, 'pelanggan_id' => $pelanggan[1]->pelanggan_id], ['rating' => 5, 'komentar' => 'Tebal dan nyaman dipakai.', 'status' => 'Aktif']);

        // Query Builder
        if (DB::table('promo')->count() === 0) {
            DB::table('promo')->insert([
                [
                    'produk_id' => $produk[0]->produk_id, 'nama_promo' => 'Diskon Akhir Tahun', 'diskon_persen' => 20,
                    'tanggal_mulai' => now()->subDays(3)->toDateString(), 'tanggal_selesai' => now()->addDays(30)->toDateString(),
                    'status' => 'Aktif', 'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'produk_id' => $produk[2]->produk_id, 'nama_promo' => 'Flash Sale', 'diskon_persen' => 35,
                    'tanggal_mulai' => now()->toDateString(), 'tanggal_selesai' => now()->addDays(7)->toDateString(),
                    'status' => 'Aktif', 'created_at' => now(), 'updated_at' => now(),
                ],
            ]);
        }
    }
}
