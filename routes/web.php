<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/admin/login', function () {
    return view('admin');
})->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
->name('admin.login.submit');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/profil-bengkel', function () {
    return view('admin.profil-bengkel');
})->name('admin.profil-bengkel');

Route::get('/admin/layanan', function () {
    return view('admin.layanan');
})->name('admin.layanan');

// Hapus sementara yang lain dulu