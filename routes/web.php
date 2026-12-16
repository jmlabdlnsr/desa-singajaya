<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VillageProfileController as AdminVillageProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Public\GalleryController as PublicGalleryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Public\VillageProfileController as PublicVillageProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [PublicPostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PublicPostController::class, 'show'])->name('posts.show');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('gallery.index');
Route::get('/profil-desa', [PublicVillageProfileController::class, 'index'])->name('profile.index');
Route::get('/wilayah', [PublicVillageProfileController::class, 'region'])->name('region.index');
Route::view('/kontak', 'public.contact')->name('contact.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('posts', AdminPostController::class)->except(['show']);
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
        Route::resource('gallery', AdminGalleryController::class)->parameters(['gallery' => 'gallery'])->except(['show']);
        Route::resource('agendas', AdminAgendaController::class)->except(['show']);
        Route::get('/profil-desa', [AdminVillageProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil-desa', [AdminVillageProfileController::class, 'update'])->name('profile.update');
    });
