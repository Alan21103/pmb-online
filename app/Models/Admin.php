<?php

namespace App\Models;

// Menggunakan Authenticatable agar model ini bisa login (Guard)
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel yang digunakan oleh model ini.
     * Karena kita tidak menggunakan standar plural 'admins'.
     */
    protected $table = 'admin';

    /**
     * Atribut yang dapat diisi (mass assignable).
     * Sesuai dengan field di migration admin.
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi (seperti API).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut.
     */
    protected $casts = [
        'password' => 'hashed',
    ];
}