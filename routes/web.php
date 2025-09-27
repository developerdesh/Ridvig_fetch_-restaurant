<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::post('/fetch', [RestaurantController::class, 'fetch'])->name('restaurants.fetch');