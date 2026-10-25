<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel produk versi lama masih punya kolom kategori_id (NOT NULL + foreign key),
     * padahal form & model Produk sekarang tidak memakainya sehingga insert gagal
     * (SQLSTATE 1364). Migration ini membuangnya hanya jika kolomnya masih ada.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('produk', 'kategori_id')) {
            return;
        }

        // Cari nama foreign key sebenarnya di database (bisa berbeda-beda).
        $foreignKeys = DB::select(
            'SELECT CONSTRAINT_NAME AS name
               FROM information_schema.KEY_COLUMN_USAGE
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND COLUMN_NAME = ?
                AND REFERENCED_TABLE_NAME IS NOT NULL',
            ['produk', 'kategori_id']
        );

        foreach ($foreignKeys as $fk) {
            Schema::table('produk', function (Blueprint $table) use ($fk) {
                $table->dropForeign($fk->name);
            });
        }

        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn('kategori_id');
        });
    }

    public function down(): void
    {
        // sengaja kosong: kolom kategori_id tidak dipakai lagi
    }
};
