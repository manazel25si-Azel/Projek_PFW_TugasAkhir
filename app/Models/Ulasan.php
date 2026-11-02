<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'ulasan';
    protected $primaryKey = 'ulasan_id';
    protected $fillable = [
        'produk_id',
        'pelanggan_id',
        'rating',
        'komentar',
        'status',
    ];

    /* ---------- Relasi Eloquent ---------- */

    // Many to One: banyak ulasan dimiliki satu produk
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    // Many to One: banyak ulasan ditulis satu pelanggan
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'pelanggan_id');
    }

    /* ---------- Query Scope ---------- */

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'Aktif');
    }

    /* ---------- Accessor ---------- */

    // $ulasan->nama_pelanggan
    public function getNamaPelangganAttribute(): string
    {
        return trim(($this->pelanggan->first_name ?? '') . ' ' . ($this->pelanggan->last_name ?? ''));
    }
}
