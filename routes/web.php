<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BookRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'catalog'])->name('catalog.index');
Route::get('/katalog/{slug}', [PublicController::class, 'bookDetail'])->name('catalog.show');
Route::get('/usulan-buku', [PublicController::class, 'bookRequestForm'])->name('book-requests.create');
Route::post('/usulan-buku', [PublicController::class, 'storeBookRequest'])->name('book-requests.store');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('news.show');
Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementDetail'])->name('announcements.show');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/layanan', [PublicController::class, 'programs'])->name('programs.index');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities.index');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin & Editor Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('books', BookController::class)->except(['show']);
        Route::resource('book-requests', BookRequestController::class)->only(['index', 'update', 'destroy']);
        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        Route::resource('programs', ProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);

        // User Management strictly for admin (editor gets 403)
        Route::middleware('role:admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
