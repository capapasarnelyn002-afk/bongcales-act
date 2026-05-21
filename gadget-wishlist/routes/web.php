<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\GadgetController;

Route::get('/wishlist', [GadgetController::class, 'create']);
Route::post('/wishlist', [GadgetController::class, 'store']);