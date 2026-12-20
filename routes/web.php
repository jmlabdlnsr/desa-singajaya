<?php

use App\Http\Controllers\Public\GalleryController as PublicGalleryController;
use App\Http\Controllers\Public\VillageGovernmentController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Public\VillageProfileController as PublicVillageProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [PublicPostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PublicPostController::class, 'show'])->name('posts.show');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('gallery.index');
Route::get('/profil-desa', [PublicVillageProfileController::class, 'index'])->name('profile.index');
Route::get('/pemerintahan-desa', [VillageGovernmentController::class, 'index'])->name('government.index');
Route::view('/kontak', 'public.kontak')->name('contact.index');
