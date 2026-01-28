<?php

namespace Database\Seeders;

use App\Models\Provinsi; // Ini yang membuat kita bisa langsung panggil 'Provinsi'
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProvinsiSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key check sementara agar bisa truncate
        Schema::disableForeignKeyConstraints();
        Provinsi::truncate(); 
        Schema::enableForeignKeyConstraints();

        $provinsis = [
            'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau',
            'Jambi', 'Bengkulu', 'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Lampung',
            'DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah', 'DI Yogyakarta',
            'Jawa Timur', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
            'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
            'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo', 'Sulawesi Barat',
            'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat'
        ];

        foreach ($provinsis as $nama) {
            Provinsi::create(['nama_provinsi' => $nama]);
        }
    }
}