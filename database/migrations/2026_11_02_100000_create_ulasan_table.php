<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel ulasan (CRUD ke-1, dikerjakan dengan ELOQUENT).
     * Relasi: ulasan -> produk (N:1) dan ulasan -> pelanggan (N:1).
     */
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->increments('ulasan_id');
            $table->unsignedInteger('produk_id');
            $table->unsignedInteger('pelanggan_id');
            $table->unsignedTinyInteger('rating');          // 1 - 5
            $table->text('komentar');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('produk_id')->references('produk_id')->on('produk')->cascadeOnDelete();
            $table->foreign('pelanggan_id')->references('pelanggan_id')->on('pelanggan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
