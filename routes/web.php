<?php

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\KrsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Middleware Group (Wajib Login)
Route::middleware(['auth'])->group(function () {

    // ===========================
    // ROLE: ADMIN
    // ===========================
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard']);

        // === MANAJEMEN MAHASISWA ===
        Route::get('/mahasiswa', [AdminController::class, 'mahasiswaIndex']); 
        
        // Create (Form & Proses)
        Route::get('/mahasiswa/create', [AdminController::class, 'create']);
        Route::post('/mahasiswa/store', [AdminController::class, 'store']);
        
        // Edit & Update
        Route::get('/mahasiswa/edit/{nbi}', [AdminController::class, 'edit']);
        // PERBAIKAN: Gunakan PUT untuk update
        Route::put('/mahasiswa/update/{nbi}', [AdminController::class, 'update']);
        
        // Hapus
        // PERBAIKAN: Gunakan DELETE agar aman dari akses URL langsung
        Route::delete('/mahasiswa/delete/{nbi}', [AdminController::class, 'destroy']);

        // === NILAI ===
        Route::get('/nilai/{nbi}', [AdminController::class, 'halamanInputNilai']);
        Route::post('/nilai/update', [AdminController::class, 'updateNilai']);

        // === MANAJEMEN LAINNYA ===
        Route::get('/export-pdf', [AdminController::class, 'exportPdf']);
        Route::get('/export-excel', [AdminController::class, 'exportExcel']);
        
        Route::get('/dosen', [AdminController::class, 'dosenIndex']);
        Route::get('/dosen/create', [AdminController::class, 'dosenCreate']); // Form Tambah
        Route::post('/dosen/store', [AdminController::class, 'dosenStore']);  // Proses Simpan
        Route::delete('/dosen/delete/{kodedsn}', [AdminController::class, 'dosenDestroy']);
        Route::get('/mk', [AdminController::class, 'mataKuliahIndex']);
        Route::get('/mk/create', [AdminController::class, 'mataKuliahCreate']); // Form
        Route::post('/mk/store', [AdminController::class, 'mataKuliahStore']);  // Simpan
        Route::delete('/mk/delete/{id}', [AdminController::class, 'mataKuliahDestroy']); // Hapus
    });

    // ===========================
    // ROLE: MAHASISWA
    // ===========================
    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->group(function () {
        
        // Dashboard & Profil
        Route::get('/dashboard', [MahasiswaController::class, 'dashboard']);

        Route::get('/profil', [MahasiswaController::class, 'profil']); 
        Route::get('/profil/edit', [MahasiswaController::class, 'editProfil']); 
        Route::put('/profil/update', [MahasiswaController::class, 'updateProfil']); 
        
        // CATATAN: Route di bawah ini sepertinya salah tempat (ada /admin/ di prefix mahasiswa)
        // Jika tidak dipakai, sebaiknya dihapus.
        // Route::post('/admin/mahasiswa/store', [MahasiswaController::class, 'store']);
        
        // KRS System
        Route::get('/krs', [KrsController::class, 'index']);           
        Route::get('/krs/create', [KrsController::class, 'create']);   
        Route::post('/krs/store', [KrsController::class, 'store']);    
        Route::delete('/krs/delete/{id}', [KrsController::class, 'destroy']); 
        Route::get('/krs/export-pdf', [KrsController::class, 'exportPdf']);
        Route::get('/krs/export-excel', [KrsController::class, 'exportExcel']);

        // Laporan
        Route::get('/kemajuan', [MahasiswaController::class, 'kemajuan']);
        Route::get('/nilai', [MahasiswaController::class, 'nilai']);
    });

});