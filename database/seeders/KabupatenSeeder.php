<?php

namespace Database\Seeders;

use App\Models\Kabupaten;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class KabupatenSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Kabupaten::truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            // 1. Aceh (Aceh)
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kota Banda Aceh'],
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kabupaten Aceh Besar'],
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kota Lhokseumawe'],
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kabupaten Aceh Tengah'],
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kabupaten Aceh Utara'],
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kabupaten Aceh Barat'],
            ['provinsi_id' => 1, 'nama_kabupaten' => 'Kota Sabang'],

            // 2. Sumatera Utara
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kota Medan'],
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kota Binjai'],
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kota Pematang Siantar'],
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kabupaten Deli Serdang'],
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kabupaten Langkat'],
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kabupaten Karo'],
            ['provinsi_id' => 2, 'nama_kabupaten' => 'Kabupaten Dairi'],

            // 3. Sumatera Barat
            ['provinsi_id' => 3, 'nama_kabupaten' => 'Kota Padang'],
            ['provinsi_id' => 3, 'nama_kabupaten' => 'Kota Bukittinggi'],
            ['provinsi_id' => 3, 'nama_kabupaten' => 'Kota Solok'],
            ['provinsi_id' => 3, 'nama_kabupaten' => 'Kabupaten Pesisir Selatan'],
            ['provinsi_id' => 3, 'nama_kabupaten' => 'Kabupaten Agam'],

            // 4. Riau
            ['provinsi_id' => 4, 'nama_kabupaten' => 'Kota Pekanbaru'],
            ['provinsi_id' => 4, 'nama_kabupaten' => 'Kabupaten Indragiri Hulu'],
            ['provinsi_id' => 4, 'nama_kabupaten' => 'Kabupaten Indragiri Hilir'],
            ['provinsi_id' => 4, 'nama_kabupaten' => 'Kabupaten Rokan Hilir'],

            // 5. Kepulauan Riau
            ['provinsi_id' => 5, 'nama_kabupaten' => 'Kota Batam'],
            ['provinsi_id' => 5, 'nama_kabupaten' => 'Kota Tanjung Pinang'],
            ['provinsi_id' => 5, 'nama_kabupaten' => 'Kabupaten Karimun'],

            // 6. Jambi
            ['provinsi_id' => 6, 'nama_kabupaten' => 'Kota Jambi'],
            ['provinsi_id' => 6, 'nama_kabupaten' => 'Kota Sungai Penuh'],
            ['provinsi_id' => 6, 'nama_kabupaten' => 'Kabupaten Batang Hari'],

            // 7. Bengkulu
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kota Bengkulu'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Bengkulu Utara'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Bengkulu Selatan'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Bengkulu Tengah'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Rejang Lebong'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Mukomuko'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Seluma'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Kaur'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Lebong'],
            ['provinsi_id' => 7, 'nama_kabupaten' => 'Kabupaten Kepahiang'],

            // 8. Sumatera Selatan
            ['provinsi_id' => 8, 'nama_kabupaten' => 'Kota Palembang'],
            ['provinsi_id' => 8, 'nama_kabupaten' => 'Kota Prabumulih'],
            ['provinsi_id' => 8, 'nama_kabupaten' => 'Kabupaten Musi Banyuasin'],
            ['provinsi_id' => 8, 'nama_kabupaten' => 'Kabupaten Ogan Ilir'],

            // 9. Kepulauan Bangka Belitung
            ['provinsi_id' => 9, 'nama_kabupaten' => 'Kota Pangkal Pinang'],
            ['provinsi_id' => 9, 'nama_kabupaten' => 'Kabupaten Bangka'],
            ['provinsi_id' => 9, 'nama_kabupaten' => 'Kabupaten Belitung'],

            // 10. Lampung
            ['provinsi_id' => 10, 'nama_kabupaten' => 'Kota Bandar Lampung'],
            ['provinsi_id' => 10, 'nama_kabupaten' => 'Kota Metro'],
            ['provinsi_id' => 10, 'nama_kabupaten' => 'Kabupaten Lampung Selatan'],
            ['provinsi_id' => 10, 'nama_kabupaten' => 'Kabupaten Lampung Tengah'],
            ['provinsi_id' => 10, 'nama_kabupaten' => 'Kabupaten Lampung Utara'],

            // 11. DKI Jakarta
            ['provinsi_id' => 11, 'nama_kabupaten' => 'Jakarta Pusat'],
            ['provinsi_id' => 11, 'nama_kabupaten' => 'Jakarta Barat'],
            ['provinsi_id' => 11, 'nama_kabupaten' => 'Jakarta Selatan'],
            ['provinsi_id' => 11, 'nama_kabupaten' => 'Jakarta Timur'],
            ['provinsi_id' => 11, 'nama_kabupaten' => 'Jakarta Utara'],
            ['provinsi_id' => 11, 'nama_kabupaten' => 'Kepulauan Seribu'],

            // 12. Jawa Barat
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kota Bandung'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kota Bekasi'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kota Bogor'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kota Depok'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kota Cimahi'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kota Tasikmalaya'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kabupaten Bandung'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kabupaten Sumedang'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kabupaten Cianjur'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kabupaten Sukabumi'],
            ['provinsi_id' => 12, 'nama_kabupaten' => 'Kabupaten Purwakarta'],

            // 13. Banten
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kota Tangerang'],
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kota Serang'],
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kota Cilegon'],
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kota Tangerang Selatan'],
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kabupaten Tangerang'],
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kabupaten Serang'],
            ['provinsi_id' => 13, 'nama_kabupaten' => 'Kabupaten Pandeglang'],

            // 14. Jawa Tengah
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kota Semarang'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kota Surakarta'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kota Salatiga'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kota Magelang'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kota Pekalongan'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kabupaten Banyumas'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kabupaten Purbalingga'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kabupaten Wonosobo'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kabupaten Semarang'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kabupaten Demak'],
            ['provinsi_id' => 14, 'nama_kabupaten' => 'Kabupaten Grobogan'],

            // 15. DI Yogyakarta
            ['provinsi_id' => 15, 'nama_kabupaten' => 'Kota Yogyakarta'],
            ['provinsi_id' => 15, 'nama_kabupaten' => 'Kabupaten Sleman'],
            ['provinsi_id' => 15, 'nama_kabupaten' => 'Kabupaten Bantul'],
            ['provinsi_id' => 15, 'nama_kabupaten' => 'Kabupaten Gunungkidul'],
            ['provinsi_id' => 15, 'nama_kabupaten' => 'Kabupaten Kulonprogo'],

            // 16. Jawa Timur
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kota Surabaya'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kota Malang'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kota Kediri'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kota Blitar'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kota Batu'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kabupaten Sidoarjo'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kabupaten Gresik'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kabupaten Mojokerto'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kabupaten Jombang'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kabupaten Madiun'],
            ['provinsi_id' => 16, 'nama_kabupaten' => 'Kota Madiun'],

            // 17. Bali
            ['provinsi_id' => 17, 'nama_kabupaten' => 'Kota Denpasar'],
            ['provinsi_id' => 17, 'nama_kabupaten' => 'Kabupaten Badung'],
            ['provinsi_id' => 17, 'nama_kabupaten' => 'Kabupaten Gianyar'],
            ['provinsi_id' => 17, 'nama_kabupaten' => 'Kabupaten Klungkung'],

            // 18. Nusa Tenggara Barat
            ['provinsi_id' => 18, 'nama_kabupaten' => 'Kota Mataram'],
            ['provinsi_id' => 18, 'nama_kabupaten' => 'Kabupaten Lombok Utara'],
            ['provinsi_id' => 18, 'nama_kabupaten' => 'Kabupaten Lombok Tengah'],
            ['provinsi_id' => 18, 'nama_kabupaten' => 'Kabupaten Lombok Timur'],

            // 19. Nusa Tenggara Timur
            ['provinsi_id' => 19, 'nama_kabupaten' => 'Kota Kupang'],
            ['provinsi_id' => 19, 'nama_kabupaten' => 'Kabupaten Kupang'],
            ['provinsi_id' => 19, 'nama_kabupaten' => 'Kabupaten Timor Tengah Utara'],
            ['provinsi_id' => 19, 'nama_kabupaten' => 'Kabupaten Timor Tengah Selatan'],

            // 20. Kalimantan Barat
            ['provinsi_id' => 20, 'nama_kabupaten' => 'Kota Pontianak'],
            ['provinsi_id' => 20, 'nama_kabupaten' => 'Kota Singkawang'],
            ['provinsi_id' => 20, 'nama_kabupaten' => 'Kabupaten Sambas'],
            ['provinsi_id' => 20, 'nama_kabupaten' => 'Kabupaten Kubu Raya'],

            // 21. Kalimantan Tengah
            ['provinsi_id' => 21, 'nama_kabupaten' => 'Kota Palangkaraya'],
            ['provinsi_id' => 21, 'nama_kabupaten' => 'Kabupaten Kapuas'],
            ['provinsi_id' => 21, 'nama_kabupaten' => 'Kabupaten Murung Raya'],

            // 22. Kalimantan Selatan
            ['provinsi_id' => 22, 'nama_kabupaten' => 'Kota Banjarmasin'],
            ['provinsi_id' => 22, 'nama_kabupaten' => 'Kota Banjarbaru'],
            ['provinsi_id' => 22, 'nama_kabupaten' => 'Kabupaten Banjar'],
            ['provinsi_id' => 22, 'nama_kabupaten' => 'Kabupaten Hulu Sungai Utara'],

            // 23. Kalimantan Timur
            ['provinsi_id' => 23, 'nama_kabupaten' => 'Kota Samarinda'],
            ['provinsi_id' => 23, 'nama_kabupaten' => 'Kota Balikpapan'],
            ['provinsi_id' => 23, 'nama_kabupaten' => 'Kota Bontang'],
            ['provinsi_id' => 23, 'nama_kabupaten' => 'Kabupaten Kutai Kartanegara'],
            ['provinsi_id' => 23, 'nama_kabupaten' => 'Kabupaten Paser'],

            // 24. Kalimantan Utara
            ['provinsi_id' => 24, 'nama_kabupaten' => 'Kota Tarakan'],
            ['provinsi_id' => 24, 'nama_kabupaten' => 'Kabupaten Nunukan'],
            ['provinsi_id' => 24, 'nama_kabupaten' => 'Kabupaten Malinau'],

            // 25. Sulawesi Utara
            ['provinsi_id' => 25, 'nama_kabupaten' => 'Kota Manado'],
            ['provinsi_id' => 25, 'nama_kabupaten' => 'Kota Bitung'],
            ['provinsi_id' => 25, 'nama_kabupaten' => 'Kabupaten Minahasa'],

            // 26. Sulawesi Tengah
            ['provinsi_id' => 26, 'nama_kabupaten' => 'Kota Palu'],
            ['provinsi_id' => 26, 'nama_kabupaten' => 'Kabupaten Donggala'],
            ['provinsi_id' => 26, 'nama_kabupaten' => 'Kabupaten Parimo'],

            // 27. Sulawesi Selatan
            ['provinsi_id' => 27, 'nama_kabupaten' => 'Kota Makassar'],
            ['provinsi_id' => 27, 'nama_kabupaten' => 'Kota Palopo'],
            ['provinsi_id' => 27, 'nama_kabupaten' => 'Kabupaten Gowa'],
            ['provinsi_id' => 27, 'nama_kabupaten' => 'Kabupaten Takalar'],
            ['provinsi_id' => 27, 'nama_kabupaten' => 'Kabupaten Sinjai'],

            // 28. Sulawesi Tenggara
            ['provinsi_id' => 28, 'nama_kabupaten' => 'Kota Kendari'],
            ['provinsi_id' => 28, 'nama_kabupaten' => 'Kabupaten Konawe'],
            ['provinsi_id' => 28, 'nama_kabupaten' => 'Kabupaten Buton'],

            // 29. Gorontalo
            ['provinsi_id' => 29, 'nama_kabupaten' => 'Kota Gorontalo'],
            ['provinsi_id' => 29, 'nama_kabupaten' => 'Kabupaten Gorontalo'],

            // 30. Sulawesi Barat
            ['provinsi_id' => 30, 'nama_kabupaten' => 'Kota Manado'], // Placeholder

            // 31. Maluku
            ['provinsi_id' => 31, 'nama_kabupaten' => 'Kota Ambon'],
            ['provinsi_id' => 31, 'nama_kabupaten' => 'Kabupaten Maluku Tenggara'],

            // 32. Maluku Utara
            ['provinsi_id' => 32, 'nama_kabupaten' => 'Kota Ternate'],
            ['provinsi_id' => 32, 'nama_kabupaten' => 'Kota Tidore Kepulauan'],

            // 33. Papua
            ['provinsi_id' => 33, 'nama_kabupaten' => 'Kota Jayapura'],
            ['provinsi_id' => 33, 'nama_kabupaten' => 'Kabupaten Jayapura'],
            ['provinsi_id' => 33, 'nama_kabupaten' => 'Kabupaten Merauke'],

            // 34. Papua Barat
            ['provinsi_id' => 34, 'nama_kabupaten' => 'Kota Manokwari'],
            ['provinsi_id' => 34, 'nama_kabupaten' => 'Kabupaten Manokwari'],
        ];

        foreach ($data as $kab) {
            Kabupaten::create($kab);
        }
    }
}