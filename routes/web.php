<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\IzinController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirect root ke dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('dashboard'));

/*
|--------------------------------------------------------------------------
| Route yang butuh login
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Pegawai (index, create, store, edit, update, destroy)
    Route::resource('pegawai', PegawaiController::class);

    // Cetak QR pegawai
    Route::get('/pegawai/{pegawai}/cetak-qr', [PegawaiController::class, 'cetakQr'])
        ->name('pegawai.cetak-qr');

    // Scan absensi
    Route::get('/scan',          [AbsensiController::class, 'scanPage'])->name('absensi.scan');
    Route::post('/scan/proses',  [AbsensiController::class, 'prosessScan'])->name('absensi.proses');

    // Rekap absensi
    Route::get('/rekap',         [AbsensiController::class, 'rekap'])->name('absensi.rekap');

    // Export
    Route::get('/rekap/excel',   [AbsensiController::class, 'exportExcel'])->name('absensi.excel');
    Route::get('/rekap/pdf',     [AbsensiController::class, 'exportPdf'])->name('absensi.pdf');

    Route::get('/izin',         [IzinController::class, 'index'])->name('izin.index');
    Route::get('/izin/tambah',  [IzinController::class, 'create'])->name('izin.create');
    Route::post('/izin',        [IzinController::class, 'store'])->name('izin.store');
    Route::delete('/izin/{izin}', [IzinController::class, 'destroy'])->name('izin.destroy');
});

/*
|--------------------------------------------------------------------------
| Route login, register, logout (dari Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
