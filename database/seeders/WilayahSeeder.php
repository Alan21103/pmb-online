<?php

namespace Database\Seeders;

use App\Models\Provinsi;
use App\Models\Kabupaten;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        // Nama file sesuai yang Anda unggah
        $namaFile = 'daftar-kabupaten-kota-di-indonesia-excel.xlsx - Sheet1.csv';
        $path = storage_path('app/' . $namaFile);
        
        // Cek apakah file benar-benar ada
        if (!File::exists($path)) {
            $this->command->error("FILE TIDAK DITEMUKAN!");
            $this->command->warn("Pastikan file: $namaFile");
            $this->command->warn("Ada di folder: " . storage_path('app/'));
            return;
        }

        $content = File::get($path);
        $lines = explode("\n", $content);
        
        $currentProvinsi = null;

        foreach ($lines as $line) {
            $text = trim($line, " \t\n\r\0\x0B\",");

            if (empty($text)) continue;

            // Logika menangkap Nama Provinsi
            if (stripos($text, 'di Provinsi') !== false) {
                preg_match('/Provinsi\s+([^:(]+)/i', $text, $matches);
                if (isset($matches[1])) {
                    $namaProvinsi = trim($matches[1]);
                    $currentProvinsi = Provinsi::firstOrCreate(['nama_provinsi' => $namaProvinsi]);
                    $this->command->info("Berhasil Import Provinsi: $namaProvinsi");
                }
            } 
            
            // Logika menangkap Nama Kabupaten (angka. Nama)
            elseif (preg_match('/^\d+\.\s+(.*)/', $text, $matches) && $currentProvinsi) {
                $namaKabupaten = trim($matches[1]);
                
                // Pastikan bukan baris judul yang tertangkap kembali
                if (stripos($namaKabupaten, 'Daftar Nama') === false) {
                    Kabupaten::create([
                        'provinsi_id' => $currentProvinsi->id,
                        'nama_kabupaten' => $namaKabupaten
                    ]);
                }
            }
        }
        
        $this->command->info("Selesai! Data wilayah telah masuk ke database.");
    }
}