<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat Anda mendaftarkan semua route untuk aplikasi HRD.
| Route ini akan dimuat oleh RouteServiceProvider dan semuanya akan
| diberikan ke grup middleware "web".
|
*/

// Halaman Utama (Dashboard/Welcome)
Route::get('/', function () {
    return view('welcome');
});

/**
 * Route untuk Sistem Backup Laporan HRD
 * Menggunakan parameter {type} untuk menangani 4 menu:
 * 1. absensi
 * 2. payroll
 * 3. kinerja
 * 4. rekrutmen
 */
Route::prefix('reports')->group(function () {
    
    // Menampilkan daftar laporan berdasarkan kategori (Menu)
    Route::get('/{type}', [ReportController::class, 'index'])
        ->name('reports.index')
        ->whereIn('type', ['absensi', 'payroll', 'kinerja', 'rekrutmen']);

    // Menangani proses upload/backup laporan baru
    Route::post('/store', [ReportController::class, 'store'])
        ->name('reports.store');

    // Tambahan: Menghapus laporan jika diperlukan
    Route::delete('/delete/{id}', [ReportController::class, 'destroy'])
        ->name('reports.destroy');
});