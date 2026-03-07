<?php

use App\Http\Controllers\MovieSearchController;
use Illuminate\Support\Facades\Route;

// Main page with the search UI.
Route::get('/', [MovieSearchController::class, 'index'])->name('movies.index');
// AJAX endpoint used by the live search frontend.
Route::get('/movies/search', [MovieSearchController::class, 'search'])->name('movies.search');
