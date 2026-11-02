<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel promo (CRUD ke-2, dikerjakan dengan QUERY BUILDER).
     * Relasi: promo -> produk (N:1).
     */
    public function up(): void
    {
        Schema::create('promo', function (Blueprint $table) {
            $table->increments('promo_id');
            $table->unsignedInteger('produk_id');
            $table->string('nama_promo', 100);
            $table->unsignedTinyInteger('diskon_persen');   // 1 - 100
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('produk_id')->references('produk_id')->on('produk')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo');
    }
};
