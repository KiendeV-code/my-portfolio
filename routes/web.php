<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::controller(PortfolioController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/du-an', 'projects')->name('projects');
    Route::get('/lien-he', 'contact')->name('contact');
});