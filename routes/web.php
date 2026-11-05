<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil: sejarah, visi-misi, kepengurusan, fasilitas
Route::get('/profil/{slug}', [ProfileController::class, 'show'])->name('profil.show');

// Akademik: tahfidz, kurikulum, ekstrakurikuler
Route::get('/akademik/{slug}', [AcademicController::class, 'show'])->name('akademik.show');

// Berita & Pengumuman
Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');

// Galeri Dokumentasi
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');

// Kontak & Lokasi
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak.index');

/*
|--------------------------------------------------------------------------
| SEO Routes
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/robots.txt', function () {
    $content = implode("\n", [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin',
        'Disallow: /admin/*',
        '',
        'Sitemap: ' . url('/sitemap.xml'),
    ]);

    return response($content, 200, ['Content-Type' => 'text/plain']);
})->name('robots');
