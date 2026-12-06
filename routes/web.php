<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/search', [PageController::class, 'search'])->name('search');

// 1. Route for listing all articles in a category
Route::get('/category/{slug}', [PageController::class, 'category'])->name('category');

// 2. Wildcard Route: Keep this at the absolute bottom of the file
Route::get('/{category}/{slug}', [PageController::class, 'show'])->name('articles.show');
