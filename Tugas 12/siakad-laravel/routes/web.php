<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

// Dashboard Utama Analitik Akademik
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Resourceful Routes CRUD Data Mahasiswa (index, create, store, show, edit, update, destroy)
Route::resource('mahasiswa', MahasiswaController::class);

// Pengelolaan Kartu Rencana Studi (KRS) Mahasiswa
Route::post('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'storeKrs'])->name('mahasiswa.krs.store');
Route::delete('mahasiswa/{mahasiswa}/krs/{krs}', [MahasiswaController::class, 'destroyKrs'])->name('mahasiswa.krs.destroy');

// Resourceful Routes Master Program Studi
Route::resource('prodi', ProgramStudiController::class)->only(['index', 'store', 'update', 'destroy']);

// Resourceful Routes Master Mata Kuliah
Route::resource('matakuliah', MataKuliahController::class)->only(['index', 'store', 'destroy']);
