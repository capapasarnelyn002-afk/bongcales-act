<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

// Display all time capsules
Route::get('/time', [ItemController::class, 'index'])->name('items.index');

// Display details of a specific time capsule
Route::get('/time/{id}', [ItemController::class, 'show'])->name('items.show');

// Handle the search functionality
Route::get('/time/search', [ItemController::class, 'search'])->name('items.search');
