<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel login calon mahasiswa
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // --- DATA PRIBADI ---
            $table->string('nama_lengkap'); 
            $table->text('alamat_ktp'); 
            $table->text('alamat_lengkap_saat_ini'); 
            $table->string('kecamatan'); 
            
            // Relasi ke Tabel Referensi (Lookup)
            // Pastikan tabel provinsi, kabupaten, dan agama sudah di-migrate sebelumnya
            $table->foreignId('provinsi_id')->constrained('provinsi'); 
            $table->foreignId('kabupaten_id')->constrained('kabupaten'); 
            $table->foreignId('agama_id')->constrained('agama'); 

            $table->string('nomor_telepon')->nullable(); 
            $table->string('nomor_hp'); // Validasi angka dilakukan di Controller/JS
            $table->string('email_pendaftaran'); 

            // --- KEWARGANEGARAAN & KELAHIRAN ---
            $table->string('kewarganegaraan'); // WNI Asli, WNI Keturunan, WNA
            $table->string('nama_negara')->nullable(); 
            $table->date('tanggal_lahir'); 
            $table->string('tempat_lahir_kota'); 
            $table->string('tempat_lahir_provinsi'); 
            $table->string('negara_lahir_luar_negeri')->nullable(); 

            // --- STATUS ---
            $table->enum('jenis_kelamin', ['Pria', 'Wanita']); 
            $table->string('status_menikah'); // Belum Menikah, Menikah, Janda/Duda
            
            // --- MULTIMEDIA (Kriteria Tambahan) ---
            // Ditambahkan agar memenuhi syarat "Aplikasi memiliki object multimedia"
            $table->string('foto')->nullable(); 

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Pastikan nama tabel di sini sama dengan di atas
        Schema::dropIfExists('pendaftaran');
    }
};