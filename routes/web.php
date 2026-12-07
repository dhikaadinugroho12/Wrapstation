<?php

use Illuminate\Support\Facades\Route;
use App\Models\ProfilPerusahaan;
use App\Models\Galeri;
use App\Models\Artikel;

use App\Http\Controllers\LayananPpfController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\AdminLayananPpfController;
use App\Http\Controllers\AdminProfilPerusahaanController;
use App\Http\Controllers\AdminGaleriController;


// Halaman utama
Route::get('/', function () {
    return view('home');
});


// Profil Perusahaan
Route::get('/about', function () {
    $profil = ProfilPerusahaan::latest()->first();

    return view('page.about', compact('profil'));
});


// Layanan PPF Publik
Route::get('/layanan-ppf', [LayananPpfController::class, 'index'])
    ->name('layanan.ppf');

// Detail Layanan PPF Publik
Route::get('/layanan-ppf/{layanan_ppf}', [LayananPpfController::class, 'show'])
    ->whereNumber('layanan_ppf')
    ->name('layanan.ppf.detail');


// Contact
Route::get('/contact', function () {
    return view('page.contact');
});


// Gallery Publik
Route::get('/galeri', function () {
    $galeri = Galeri::latest()->get();

    return view('page.galeri', compact('galeri'));
})->name('galeri');


// Artikel Publik
Route::get('/artikel', function () {
    $artikels = Artikel::where('status', 'Publikasi')
        ->latest()
        ->paginate(6);

    return view('page.artikel.index', compact('artikels'));
})->name('artikel.index');

// Detail Artikel Publik
Route::get('/artikel/{id}', function ($id) {
    $artikel = Artikel::where('status', 'Publikasi')
        ->findOrFail($id);

    return view('page.artikel.show', compact('artikel'));
})->name('artikel.show');


// Login Admin
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

});


// Halaman Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Kelola Artikel
    Route::get('/artikel/laporan/pdf', [AdminArtikelController::class, 'laporanPdf'])
        ->name('artikel.pdf');

    Route::resource('artikel', AdminArtikelController::class);


    // Kelola Layanan PPF
    Route::get('/layanan-ppf/laporan/pdf', [AdminLayananPpfController::class, 'laporanPdf'])
        ->name('layanan-ppf.pdf');

    Route::resource('layanan-ppf', AdminLayananPpfController::class);


    // Kelola Profil Perusahaan
    Route::resource('profil-perusahaan', AdminProfilPerusahaanController::class);


    // Kelola Galeri
    Route::resource('galeri', AdminGaleriController::class);


    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});
