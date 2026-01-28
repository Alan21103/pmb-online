<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    // Field sesuai kriteria PDF Anda
    protected $fillable = [
        'user_id', 'nama_lengkap', 'alamat_ktp', 'alamat_lengkap_saat_ini',
        'kecamatan', 'kabupaten_id', 'provinsi_id', 'agama_id',
        'nomor_telepon', 'nomor_hp', 'email_pendaftaran', 'kewarganegaraan',
        'nama_negara', 'tanggal_lahir', 'tempat_lahir_kota', 'tempat_lahir_provinsi',
        'negara_lahir_luar_negeri', 'jenis_kelamin', 'status_menikah', 'foto_3x4'
    ];

    // Relasi ke User (Pemilik akun)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Tabel Referensi (Lookup)
    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kabupaten(): BelongsTo
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id');
    }

    public function agama(): BelongsTo
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }
}