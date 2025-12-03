<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Auth Routes - Only for Guests
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('auth.index');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
});

// Protected Routes - Require Authentication
Route::middleware([EnsureAuthenticated::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('question/store', [QuestionController::class, 'store'])->name('question.store');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resources
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('user', UserController::class);
    Route::resource('products', ProductController::class);
});

Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});

Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/nama/{param1?}', function ($param1 = ' ') {
    return 'Nama saya: ' . $param1;
});

Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'NIM saya: ' . $param1;
});

Route::get('/namalengkap/{param1?}/{param2?}', function ($param1 = '', $param2 = '') {
    return 'Nama saya: ' . $param1 . '<br>NIM : ' . $param2;
});

Route::get('/about', function () {
    return view('halaman-about');
});
