<?php

namespace Database\Seeders;

use App\Models\Agama;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AgamaSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel terlebih dahulu agar tidak double
        Schema::disableForeignKeyConstraints();
        Agama::truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            ['nama_agama' => 'Islam'],
            ['nama_agama' => 'Kristen Protestan'],
            ['nama_agama' => 'Katolik'],
            ['nama_agama' => 'Hindu'],
            ['nama_agama' => 'Budha'],
            ['nama_agama' => 'Khonghucu'],
        ];

        foreach ($data as $a) {
            Agama::create($a);
        }
    }
}