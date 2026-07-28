<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/kontak', [PublicController::class, 'contacts'])->name('contacts');
Route::post('/kontak/umkm', [PublicController::class, 'storeUmkm'])->middleware('auth')->name('contacts.umkm.store');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/pasar', [PublicController::class, 'market'])->name('market');
Route::post('/pasar', [PublicController::class, 'storeMarket'])->middleware('auth')->name('market.store');

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

Route::get('/pengaturan', fn () => redirect()->route('admin.information'))
    ->middleware(['auth', 'admin']);

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/informasi-desa', [AdminController::class, 'information'])->name('information');
        Route::get('/umkm', [AdminController::class, 'umkm'])->name('umkm');
        Route::get('/wisata', [AdminController::class, 'tourism'])->name('tourism');
        Route::get('/katalog', [AdminController::class, 'catalog'])->name('catalog');
        Route::get('/pasar', [AdminController::class, 'market'])->name('market');
        Route::get('/video', [AdminController::class, 'videos'])->name('videos');
        Route::get('/website', [AdminController::class, 'website'])->name('website');
        Route::get('/akun', [AdminController::class, 'users'])->name('users');

        Route::put('/informasi-desa/{history}', [AdminController::class, 'updateHistory'])->name('history.update');

        Route::post('/kontak', [AdminController::class, 'storeContact'])->name('contacts.store');
        Route::put('/kontak/{contact}', [AdminController::class, 'updateContact'])->name('contacts.update');
        Route::patch('/kontak/{contact}/setujui', [AdminController::class, 'approveContact'])->name('contacts.approve');
        Route::patch('/kontak/{contact}/tolak', [AdminController::class, 'rejectContact'])->name('contacts.reject');
        Route::delete('/kontak/{contact}', [AdminController::class, 'destroyContact'])->name('contacts.destroy');

        Route::post('/galeri', [AdminController::class, 'storeGallery'])->name('gallery.store');
        Route::put('/galeri/{gallery}', [AdminController::class, 'updateGallery'])->name('gallery.update');
        Route::delete('/galeri/{gallery}', [AdminController::class, 'destroyGallery'])->name('gallery.destroy');

        Route::post('/pasar', [AdminController::class, 'storeMarket'])->name('market.store');
        Route::put('/pasar/{post}', [AdminController::class, 'updateMarket'])->name('market.update');
        Route::patch('/pasar/{post}/setujui', [AdminController::class, 'approveMarket'])->name('market.approve');
        Route::patch('/pasar/{post}/tolak', [AdminController::class, 'rejectMarket'])->name('market.reject');
        Route::delete('/pasar/{post}', [AdminController::class, 'destroyMarket'])->name('market.destroy');

        Route::post('/video', [AdminController::class, 'storeVideo'])->name('videos.store');
        Route::put('/video/{video}', [AdminController::class, 'updateVideo'])->name('videos.update');
        Route::delete('/video/{video}', [AdminController::class, 'destroyVideo'])->name('videos.destroy');

        Route::put('/website', [AdminController::class, 'updateSettings'])->name('settings.update');

        Route::post('/akun', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/akun/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/akun/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });
