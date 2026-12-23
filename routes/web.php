<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AkademikController::class, 'dashboard'])->name('dashboard');
    Route::get('/krs', [AkademikController::class, 'krs'])->name('krs');
    Route::post('/krs/tambah', [AkademikController::class, 'tambahKrs'])->name('krs.tambah');
    Route::delete('/krs/hapus/{id}', [AkademikController::class, 'hapusKrs'])->name('krs.hapus');
    Route::get('/krs/cetak', [AkademikController::class, 'cetakKrs'])->name('krs.cetak');
    Route::get('/khs', [AkademikController::class, 'khs'])->name('khs');
    Route::get('/khs/cetak', [AkademikController::class, 'cetakKhs'])->name('khs.cetak');
    Route::get('/profil', [AkademikController::class, 'profil'])->name('profil');
    Route::get('/pengaturan-akun', [AkademikController::class, 'pengaturanAkun'])->name('pengaturan.akun');
    Route::post('/profil/foto', [AkademikController::class, 'updateFotoProfil'])->name('profil.foto');
    Route::post('/profil/password', [AkademikController::class, 'updatePassword'])->name('profil.password');
    Route::get('/jadwal', [AkademikController::class, 'jadwal'])->name('jadwal');

    Route::get('/transkrip', [AkademikController::class, 'transkrip'])->name('transkrip');
    Route::get('/transkrip/cetak', [AkademikController::class, 'cetakTranskrip'])->name('transkrip.cetak');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        Route::get('/mahasiswa', [AdminController::class, 'mahasiswa'])->name('mahasiswa');
        Route::post('/mahasiswa', [AdminController::class, 'storeMahasiswa'])->name('mahasiswa.store');
        Route::get('/mahasiswa/{id}/edit', [AdminController::class, 'editMahasiswa'])->name('mahasiswa.edit');
        Route::put('/mahasiswa/{id}', [AdminController::class, 'updateMahasiswa'])->name('mahasiswa.update');
        Route::delete('/mahasiswa/{id}', [AdminController::class, 'destroyMahasiswa'])->name('mahasiswa.destroy');

        Route::get('/matakuliah', [AdminController::class, 'mataKuliah'])->name('matakuliah');
        Route::post('/matakuliah', [AdminController::class, 'storeMataKuliah'])->name('matakuliah.store');
        Route::get('/matakuliah/{id}/edit', [AdminController::class, 'editMataKuliah'])->name('matakuliah.edit');
        Route::put('/matakuliah/{id}', [AdminController::class, 'updateMataKuliah'])->name('matakuliah.update');
        Route::delete('/matakuliah/{id}', [AdminController::class, 'destroyMataKuliah'])->name('matakuliah.destroy');

        Route::get('/nilai', [AdminController::class, 'nilai'])->name('nilai');
        Route::post('/nilai', [AdminController::class, 'storeNilai'])->name('nilai.store');
    });
});
