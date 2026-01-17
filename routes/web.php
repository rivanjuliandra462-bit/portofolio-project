<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;

// Redirect halaman utama ke login jika belum login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'loginProcess']);

// Logout
Route::post('/logout', [AuthController::class, 'logout']);

// Halaman portofolio (welcome) hanya bisa diakses setelah login
Route::get('/portfolio', function () {
    return view('welcome'); // Blade portofolio
})->middleware('auth');

// Contact form hanya untuk user login
Route::get('/contact', [ContactController::class, 'showForm'])->middleware('auth');
Route::post('/contact', [ContactController::class, 'submitForm'])->middleware('auth');

// Dashboard admin (lihat semua kontak)
Route::get('/dashboard', function () {
    $contacts = App\Models\Contact::all();
    return view('dashboard', compact('contacts'));
})->middleware('auth');
