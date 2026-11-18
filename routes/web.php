<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Controller
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProfilBengkelController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\GaleriController;

// Model
use App\Models\ProfilBengkel;
use App\Models\Layanan;
use App\Models\Galeri;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $profil = ProfilBengkel::first();
    $layanan = Layanan::latest()->get();
    $galeri = Galeri::latest()->get();

    return view('welcome', compact(
        'profil',
        'layanan',
        'galeri'
    ));

})->name('home');


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

// Redirect halaman login
Route::get('/login', function () {

    return redirect()->route('admin.login');

})->name('login');


// Halaman login admin
Route::get('/admin/login', function () {

    return view('admin');

})->name('admin.login');


// Proses login admin
Route::post('/admin/login', [
    AdminAuthController::class,
    'login'
])->name('admin.login.submit');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | LOGOUT ADMIN
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda berhasil logout.');

    })->name('logout');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', function () {

        $profil = ProfilBengkel::first();
        $layanan = Layanan::latest()->get();
        $galeri = Galeri::latest()->get();

        return view('admin.dashboard', compact(
            'profil',
            'layanan',
            'galeri'
        ));

    })->name('admin.dashboard');


    /*
    |--------------------------------------------------------------------------
    | KELOLA PROFIL BENGKEL
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/profil-bengkel', [
        ProfilBengkelController::class,
        'edit'
    ])->name('admin.profil-bengkel');

    Route::post('/admin/profil-bengkel', [
        ProfilBengkelController::class,
        'update'
    ])->name('admin.profil-bengkel.simpan');


    /*
    |--------------------------------------------------------------------------
    | KELOLA LAYANAN
    |--------------------------------------------------------------------------
    */

    // Menampilkan layanan
    Route::get('/admin/layanan', [
        LayananController::class,
        'index'
    ])->name('admin.layanan');


    // Menambahkan layanan
    Route::post('/admin/layanan', [
        LayananController::class,
        'store'
    ])->name('admin.layanan.simpan');


    // Mengubah layanan
    Route::put('/admin/layanan/{id}', [
        LayananController::class,
        'update'
    ])->name('admin.layanan.update');


    // Menghapus layanan
    Route::delete('/admin/layanan/{id}', [
        LayananController::class,
        'destroy'
    ])->name('admin.layanan.hapus');


    /*
    |--------------------------------------------------------------------------
    | KELOLA GALERI
    |--------------------------------------------------------------------------
    */

    // Menampilkan halaman galeri
    Route::get('/admin/galeri', [
        GaleriController::class,
        'index'
    ])->name('admin.galeri');


    // Menambahkan foto galeri
    Route::post('/admin/galeri', [
        GaleriController::class,
        'store'
    ])->name('admin.galeri.simpan');


    // Mengubah foto galeri
    Route::put('/admin/galeri/{id}', [
        GaleriController::class,
        'update'
    ])->name('admin.galeri.update');


    // Menghapus foto galeri
    Route::delete('/admin/galeri/{id}', [
        GaleriController::class,
        'destroy'
    ])->name('admin.galeri.hapus');

});
