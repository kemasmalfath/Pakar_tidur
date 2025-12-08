<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DiagnosaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// Diagnosa Routes - URUTAN PENTING!
Route::controller(DiagnosaController::class)->group(function () {
    Route::get('/diagnosa', 'index')->name('diagnosa.index');
    Route::post('/diagnosa', 'store')->name('diagnosa.store');
    
    // HISTORY HARUS SEBELUM SHOW!
    Route::get('/diagnosa/history', 'history')->name('diagnosa.history');
    
    // SHOW SETELAH HISTORY
    Route::get('/diagnosa/{id}', 'show')->name('diagnosa.show');
    Route::delete('/diagnosa/{id}', 'destroy')->name('diagnosa.destroy');
});

// 1. Tampilkan Halaman Login
Route::get('/login', function () {
    // Pastikan file ada di resources/views/auth/login.blade.php
    return view('auth.login'); 
})->name('login');

// 2. Tampilkan Halaman Register
Route::get('/register', function () {
    // Pastikan file ada di resources/views/auth/register.blade.php
    return view('auth.register'); 
})->name('register');

// 3. Dummy Logout (Biar ga error kalau kepencet)
Route::post('/logout', function () {
    return redirect('/');
})->name('logout');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');