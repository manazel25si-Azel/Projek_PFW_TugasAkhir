<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'produk_id';
    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
        'status',
    ];

    // One to Many: satu produk punya banyak gambar (Pertemuan 13 - multiple upload)
    public function gambar(): HasMany
    {
        return $this->hasMany(ProdukGambar::class, 'produk_id', 'produk_id')->orderBy('gambar_id');
    }

    // One to Many: satu produk punya banyak ulasan
    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'produk_id', 'produk_id');
    }
}
