<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kabupaten extends Model
{
    protected $table = 'kabupaten';
    protected $fillable = ['provinsi_id', 'nama_kabupaten'];

    // Relasi: Kabupaten ini milik satu provinsi
    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }
}