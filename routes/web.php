<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\BatasDesaController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peta', [HomeController::class, 'peta'])->name('peta');
Route::get('/laporan', [HomeController::class, 'laporan'])->name('laporan');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

// API Routes for Map
Route::get('/api/lokasi', [HomeController::class, 'getLokasiApi'])->name('api.lokasi');
Route::get('/api/batas-desa', [HomeController::class, 'getBatasDesaApi'])->name('api.batas-desa');
Route::get('/api/stats', [HomeController::class, 'getStatsApi'])->name('api.stats');

// Download Routes
Route::get('/laporan/download/pdf', [LaporanController::class, 'downloadPDF'])->name('laporan.download.pdf');
Route::get('/laporan/download/csv', [LaporanController::class, 'downloadCSV'])->name('laporan.download.csv');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Penduduk CRUD
    Route::resource('penduduk', PendudukController::class);
    
    // Lokasi CRUD
    Route::resource('lokasi', LokasiController::class);
    
    // Batas Desa
    Route::get('/batas-desa', [BatasDesaController::class, 'index'])->name('batas-desa.index');
    Route::put('/batas-desa', [BatasDesaController::class, 'update'])->name('batas-desa.update');
    Route::post('/batas-desa/upload', [BatasDesaController::class, 'uploadGeoJson'])->name('batas-desa.upload');
});

