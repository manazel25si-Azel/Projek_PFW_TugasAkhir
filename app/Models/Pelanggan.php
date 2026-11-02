<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'pelanggan_id';
    protected $fillable = [
        'first_name',
        'last_name',
        'birthday',
        'gender',
        'email',
        'phone',
        'status',
    ];

    // One to Many: satu pelanggan bisa menulis banyak ulasan
    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'pelanggan_id', 'pelanggan_id');
    }
}
