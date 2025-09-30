<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - E-Rapot SMK System
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin Authentication Routes
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
    // Protected Admin Routes (in real app, these would have middleware)
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Data Master Management
    Route::get('siswa', [AdminController::class, 'siswa'])->name('admin.siswa');
    Route::get('guru', [AdminController::class, 'guru'])->name('admin.guru');
    Route::get('kelas', [AdminController::class, 'kelas'])->name('admin.kelas');
    Route::get('mata-pelajaran', [AdminController::class, 'mataPelajaran'])->name('admin.mata-pelajaran');
    Route::get('jurusan', [AdminController::class, 'jurusan'])->name('admin.jurusan');
    
    // Penilaian Management
    Route::get('nilai-harian', [AdminController::class, 'nilaiHarian'])->name('admin.nilai-harian');
    Route::get('nilai-pts', [AdminController::class, 'nilaiPts'])->name('admin.nilai-pts');
    Route::get('nilai-pas', [AdminController::class, 'nilaiPas'])->name('admin.nilai-pas');
    Route::get('nilai-psat', [AdminController::class, 'nilaiPsat'])->name('admin.nilai-psat');
    Route::get('nilai-pkl', [AdminController::class, 'nilaiPkl'])->name('admin.nilai-pkl');
    Route::get('nilai-p5', [AdminController::class, 'nilaiP5'])->name('admin.nilai-p5');
    Route::get('nilai-ekstra', [AdminController::class, 'nilaiEkstra'])->name('admin.nilai-ekstra');
    
    // TP/ATP & Deskripsi
    Route::get('tp-atp', [AdminController::class, 'tpAtp'])->name('admin.tp-atp');
    Route::get('deskripsi', [AdminController::class, 'deskripsi'])->name('admin.deskripsi');
    
    // Rapor & Cetak
    Route::get('rapor', [AdminController::class, 'rapor'])->name('admin.rapor');
    Route::get('cetak-rapor', [AdminController::class, 'cetakRapor'])->name('admin.cetak-rapor');
    
    // System Management
    Route::get('users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('roles', [AdminController::class, 'roles'])->name('admin.roles');
    Route::get('backup', [AdminController::class, 'backup'])->name('admin.backup');
    Route::get('naik-kelas', [AdminController::class, 'naikKelas'])->name('admin.naik-kelas');
    Route::get('semester', [AdminController::class, 'semester'])->name('admin.semester');
    
    // Reports & Analytics
    Route::get('laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('statistik', [AdminController::class, 'statistik'])->name('admin.statistik');
    Route::get('settings', [AdminController::class, 'settings'])->name('admin.settings');
});