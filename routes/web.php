<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Pawon Ratu Roso
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/tentang-kami', 'about')->name('about');
    Route::get('/menu', 'menu')->name('menu');
    Route::get('/booking', 'booking')->name('booking');
    Route::get('/hubungi-kami', 'contact')->name('contact');

    Route::middleware('guest')->group(function () {
        Route::get('/masuk', 'login')->name('login');
        Route::get('/daftar', 'register')->name('register');
    });

    Route::get('/profil', 'profile')->middleware('auth')->name('profile');
});

// Akun: masuk, daftar, keluar
Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::post('/masuk', 'login')->middleware('throttle:10,1')->name('login.store');
        Route::post('/daftar', 'register')->middleware('throttle:10,1')->name('register.store');
    });

    Route::post('/keluar', 'logout')->middleware('auth')->name('logout');
});

// Booking (dikirim wizard di /booking lewat fetch)
Route::post('/booking', [BookingController::class, 'store'])
    ->middleware(['auth', 'throttle:20,1'])
    ->name('booking.store');

// Halaman latihan Bootstrap yang lama (sebelumnya di '/')
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
