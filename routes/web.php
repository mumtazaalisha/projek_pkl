<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\PekerjaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TestimonialController;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('layouts.utama');
})->name('utama');

// AUTH
Auth::routes();

// HOME USER
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// ADMIN
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
});

// =======================
// PEKERJA (SUDAH DIRAPIKAN)
// =======================

// FORM PEKERJA (ganti dari /pekerja/{jenis})
Route::get('/pekerja/form/{jenis}', [PekerjaController::class, 'show'])
    ->name('pekerja.show');

// SIMPAN DATA
Route::post('/pekerja/store', [PekerjaController::class,'store'])
    ->name('pekerja.store');

// EDIT
Route::get('/pekerja/{id}/edit', [PekerjaController::class,'edit'])
    ->name('pekerja.edit');

// DELETE
Route::delete('/pekerja/{id}', [PekerjaController::class,'destroy'])
    ->name('pekerja.destroy');

    // UPDATE
    Route::put('/pekerja/{id}', [PekerjaController::class,'update'])
    ->name('pekerja.update');

// PROFILE USER
Route::post('/upload-foto', [ProfileController::class,'uploadFoto'])
    ->middleware('auth')
    ->name('upload.foto');

Route::post('/update-kontak', [ProfileController::class, 'updateKontak'])
    ->middleware('auth')
    ->name('profile.updateKontak');

    Route::get('/admin/dashboard', [PekerjaController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/pekerja/success', function () {
    return view('pekerja.success');
})->name('pekerja.success');

Route::post('/testimonials', [TestimonialController::class, 'store'])
    ->name('testimonials.store');