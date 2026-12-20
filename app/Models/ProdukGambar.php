<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukGambar extends Model
{
    protected $table = 'produk_gambar';
    protected $primaryKey = 'gambar_id';
    protected $fillable = ['produk_id', 'path', 'nama_asli'];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    /**
     * URL publik gambar: path di database -> /storage/produk/xxx.jpg
     * (bisa diakses karena symlink public/storage dari `php artisan storage:link`)
     */
    public function getUrlAttribute(): string
    {
        // asset() memakai alamat yang sedang dibuka browser, jadi tidak bergantung APP_URL
        return asset('storage/' . $this->path);
    }
}
