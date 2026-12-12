<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/programmes', 'programmes')->name('programmes');
    Route::get('/best-fashion-design-institute-in-mumbai', 'fashionDesign')->name('programmes.fashion');
    Route::get('/interior-design-institute-in-mumbai', 'interiorDesign')->name('programmes.interior');
    Route::get('/why-us', 'whyUs')->name('why-us');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/landing', 'landing')->name('landing');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/hero', [AdminHeroController::class, 'edit'])->name('hero.edit');
        Route::put('/hero', [AdminHeroController::class, 'updateContent'])->name('hero.update');
        Route::get('/hero/slides/create', [AdminHeroController::class, 'createSlide'])->name('hero.slides.create');
        Route::post('/hero/slides', [AdminHeroController::class, 'storeSlide'])->name('hero.slides.store');
        Route::get('/hero/slides/{slide}/edit', [AdminHeroController::class, 'editSlide'])->name('hero.slides.edit');
        Route::put('/hero/slides/{slide}', [AdminHeroController::class, 'updateSlide'])->name('hero.slides.update');
        Route::delete('/hero/slides/{slide}', [AdminHeroController::class, 'destroySlide'])->name('hero.slides.destroy');

        Route::get('/settings', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    });
});
