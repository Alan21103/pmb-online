<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\PendaftaranController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PendaftaranController::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran/form', [PendaftaranController::class, 'showForm'])->name('pendaftaran.form');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/api/kabupaten/{provinsi_id}', [PendaftaranController::class, 'getKabupaten']);
});

require __DIR__.'/auth.php';
