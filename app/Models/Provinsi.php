<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provinsi extends Model
{
    protected $table = 'provinsi'; // Paksa ke nama tunggal
    protected $fillable = ['nama_provinsi'];

    // Relasi: Satu provinsi punya banyak kabupaten
    public function kabupaten(): HasMany
    {
        return $this->hasMany(Kabupaten::class, 'provinsi_id');
    }
}