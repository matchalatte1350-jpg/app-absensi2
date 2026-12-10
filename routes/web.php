<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LemburController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    try {
        return app(AuthController::class)->index();
    } catch (\Throwable $e) {
        return response(
            '<h2>Debug Error di Vercel</h2>'
            . '<p><strong>Pesan:</strong> ' . e($e->getMessage()) . '</p>'
            . '<p><strong>File:</strong> ' . e($e->getFile()) . ':' . $e->getLine() . '</p>'
            . '<pre style="white-space:pre-wrap;font-size:12px;">' . e($e->getTraceAsString()) . '</pre>',
            500
        );
    }
})->name('login');

Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/lembur', [LemburController::class, 'index'])->name('lembur.index');
    Route::post('/lembur', [LemburController::class, 'store'])->name('lembur.store');

    Route::get('/gaji', [GajiController::class, 'index'])->name('gaji.index');

    Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
    Route::post('/cuti', [CutiController::class, 'store'])->name('cuti.store');

    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');

    Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
    Route::post('/absen', [AbsensiController::class, 'store'])->name('absen.store');
    Route::post('/absen/masuk', [AbsensiController::class, 'masuk'])->name('absen.masuk');
    Route::post('/absen/pulang', [AbsensiController::class, 'pulang'])->name('absen.pulang');

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::post('/absensi/masuk', [AbsensiController::class, 'masuk'])->name('absensi.masuk');
    Route::post('/absensi/pulang', [AbsensiController::class, 'pulang'])->name('absensi.pulang');
});