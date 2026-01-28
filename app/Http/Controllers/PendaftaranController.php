<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan form pendaftaran
     */
    public function showForm()
    {
        // Mengambil data untuk dropdown dari tabel referensi
        $agamas = Agama::all();
        $provinsis = Provinsi::all();

        return view('pendaftaran.form', compact('agamas', 'provinsis'));
    }

    /**
     * Menampilkan dashboard
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Menyimpan data pendaftaran
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $messages = [
            'required' => ':attribute wajib diisi.',
            'numeric' => ':attribute harus berupa angka.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format gambar harus jpg, jpeg, atau png.',
            'max' => 'Ukuran gambar maksimal 2MB.',
        ];

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat_ktp' => 'required|string',
            'alamat_lengkap_saat_ini' => 'required|string',
            'kecamatan' => 'required|string',
            'provinsi_id' => 'required|exists:provinsi,id',
            'kabupaten_id' => 'required|exists:kabupaten,id',
            'agama_id' => 'required|exists:agama,id',
            'nomor_hp' => 'required|numeric',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir_kota' => 'required|string',
            'tempat_lahir_provinsi' => 'required|string',
            'jenis_kelamin' => 'required|in:Pria,Wanita',
            'status_menikah' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], $messages);

        // 2. Proses Upload Foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pendaftaran/foto', 'public');
        }

        // 3. Simpan ke Database (Nama kolom disesuaikan dengan Migration Anda)
        Pendaftaran::create([
            'user_id' => Auth::id(),
            'nama_lengkap' => $request->nama_lengkap,
            'alamat_ktp' => $request->alamat_ktp,
            'alamat_lengkap_saat_ini' => $request->alamat_lengkap_saat_ini,
            'kecamatan' => $request->kecamatan,
            'provinsi_id' => $request->provinsi_id,
            'kabupaten_id' => $request->kabupaten_id,
            'agama_id' => $request->agama_id,
            'nomor_hp' => $request->nomor_hp,
            'nomor_telepon' => $request->nomor_telepon, // Dari input jika ada
            'email_pendaftaran' => Auth::user()->email,
            'kewarganegaraan' => $request->kewarganegaraan ?? 'WNI',
            'nama_negara' => $request->nama_negara,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir_kota' => $request->tempat_lahir_kota,
            'tempat_lahir_provinsi' => $request->tempat_lahir_provinsi,
            'jenis_kelamin' => $request->jenis_kelamin,
            'status_menikah' => $request->status_menikah,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Selamat! Data pendaftaran Anda berhasil disimpan.');
    }

    /**
     * API untuk mengambil data kabupaten berdasarkan provinsi (AJAX)
     */
    public function getKabupaten($provinsi_id)
    {
        $kabupaten = Kabupaten::where('provinsi_id', $provinsi_id)->get();
        return response()->json($kabupaten);
    }
}