<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
    Route::resource('guru', GuruController::class)->except('show');

    Route::resource('mata-pelajaran', MataPelajaranController::class)
        ->parameters(['mata-pelajaran' => 'mapel'])
        ->except('show');

    // 'kelas' perlu parameter eksplisit (Laravel menganggap singular-nya "kela")
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->except('show');

    Route::resource('ruangan', RuanganController::class)
        ->parameters(['ruangan' => 'ruangan'])
        ->except('show');

    Route::resource('jadwal', JadwalController::class)
        ->parameters(['jadwal' => 'jadwal'])
        ->except('show');
    Route::get('/jadwal-mingguan', [JadwalController::class, 'mingguan'])->name('jadwal.mingguan');
});
