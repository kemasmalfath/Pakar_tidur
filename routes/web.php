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

// Diagnosa Routes
Route::controller(DiagnosaController::class)->group(function () {
    Route::get('/diagnosa', 'index')->name('diagnosa.index');
    Route::post('/diagnosa', 'store')->name('diagnosa.store');
    Route::get('/diagnosa/{id}', 'show')->name('diagnosa.show');
    Route::get('/history', 'history')->name('diagnosa.history');
});

// Untuk sementara, tambahkan route auth dummy
Route::get('/login', function () {
    return redirect('/')->with('info', 'Fitur login akan tersedia setelah instalasi Laravel Breeze');
})->name('login');

Route::get('/register', function () {
    return redirect('/')->with('info', 'Fitur registrasi akan tersedia setelah instalasi Laravel Breeze');
})->name('register');

Route::post('/logout', function () {
    return redirect('/')->with('info', 'Anda telah logout');
})->name('logout');
// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// Diagnosa Routes
Route::controller(DiagnosaController::class)->group(function () {
    Route::get('/diagnosa', 'index')->name('diagnosa.index');
    Route::post('/diagnosa', 'store')->name('diagnosa.store');
    Route::get('/diagnosa/{id}', 'show')->name('diagnosa.show');
    Route::get('/history', 'history')->name('diagnosa.history');
    Route::delete('/diagnosa/{id}', 'destroy')->name('diagnosa.destroy'); // Tambah route delete
});