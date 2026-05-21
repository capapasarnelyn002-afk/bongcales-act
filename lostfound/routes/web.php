<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

// Home redirect
Route::get('/', [ItemController::class, 'index']);

// READ all
Route::get('/items', [ItemController::class, 'index'])->name('items.index');

// CREATE form
Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');

// STORE data
Route::post('/items', [ItemController::class, 'store'])->name('items.store');

// SHOW single item
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

// EDIT form
Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');

// UPDATE
Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');

// DELETE
Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');