<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/programmes', 'programmes')->name('programmes');
    Route::get('/best-fashion-design-institute-in-mumbai', 'fashionDesign')->name('programmes.fashion');
    Route::get('/interior-design-institute-in-mumbai', 'interiorDesign')->name('programmes.interior');
    Route::get('/industry-exposure', 'exposure')->name('exposure');
    Route::get('/mentors', 'mentors')->name('mentors');
    Route::get('/student-life', 'gallery')->name('gallery');
    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/contact', 'contact')->name('contact');
});
