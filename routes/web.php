<?php

use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama (redirect langsung ke login)
Route::get('/', function () {
    return redirect('/login');
});

// Halaman dashboard (bisa kamu hapus kalau gak dipakai)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Halaman home (tujuan setelah login)
Route::get('/home', function () {
    return view('home');
})->middleware(['auth'])->name('home');

// Grup route untuk profil user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route bawaan dari Laravel Breeze (login, register, logout, dll)
require __DIR__.'/auth.php';


Route::get('/', [PortofolioController::class, 'home'])->name('home');

Route::get('/activities-contact', [PortofolioController::class, 'activitiesContact'])->name('activities.contact');

Route::post('/send.contact', [PortofolioController::class, 'sendcontact'])->name('send.contact');

Route::get('aktivitas', [PortofolioController::class, 'indexAktivitas'])->name('aktivitas.index');
    
Route::get('/daftar-aktivitas', [PortofolioController::class, 'daftaraktivitas'])->name('aktivitas.crud.list');

Route::post('aktivitas', [PortofolioController::class, 'storeAktivitas'])->name('aktivitas.store');
    
Route::get('aktivitas/{id}/edit', [PortofolioController::class, 'editAktivitas'])->name('aktivitas.edit');

Route::put('aktivitas/{id}', [PortofolioController::class, 'updateAktivitas'])->name('aktivitas.update');
    
Route::delete('aktivitas/{id}', [PortofolioController::class, 'destroyAktivitas'])->name('aktivitas.destroy');
