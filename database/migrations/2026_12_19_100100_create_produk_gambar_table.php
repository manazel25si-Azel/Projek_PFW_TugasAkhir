<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pertemuan 13 - MULTIPLE FILE UPLOAD
 * Satu produk bisa punya BANYAK gambar (relasi one-to-many),
 * jadi gambar disimpan di tabel terpisah: 1 baris = 1 gambar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_gambar', function (Blueprint $table) {
            $table->increments('gambar_id');
            $table->unsignedInteger('produk_id');
            $table->string('path');                 // contoh: produk/abc123.jpg
            $table->string('nama_asli')->nullable(); // nama file asli dari komputer admin
            $table->timestamps();

            $table->foreign('produk_id')
                ->references('produk_id')->on('produk')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_gambar');
    }
};
