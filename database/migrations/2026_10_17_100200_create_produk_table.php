<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->increments('produk_id');
            // increments() = unsigned INT, jadi foreign key harus unsignedInteger juga
            $table->unsignedInteger('kategori_id');
            $table->string('nama_produk', 150);
            $table->decimal('harga', 12, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->foreign('kategori_id')
                ->references('kategori_id')
                ->on('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
