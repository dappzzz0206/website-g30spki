<?php

use App\Http\Controllers\SejarahController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/G30SPKI');


// Beranda utama menggunakan nama rute 'home'
Route::get('/G30SPKI', [SejarahController::class, 'index'])->name('home');

// Halaman Dashboard Admin
Route::get('/admin', [SejarahController::class, 'adminDashboard'])->name('admin.dashboard');

// Aksi CRUD Konten
Route::post('/admin/timeline', [SejarahController::class, 'storeTimeline'])->name('timeline.store');
Route::post('/admin/pahlawan', [SejarahController::class, 'storePahlawan'])->name('pahlawan.store');
Route::delete('/admin/timeline/{id}', [SejarahController::class, 'destroyTimeline'])->name('timeline.destroy');
Route::delete('/admin/pahlawan/{id}', [SejarahController::class, 'destroyPahlawan'])->name('pahlawan.destroy');
