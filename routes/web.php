<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Web\FavoritesController;
use App\Http\Controllers\Web\VinylController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('vinyls', VinylController::class);

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LogoutController::class, 'destroy'])->name('logout');

    Route::post('vinyls/{vinyl}/favorites', [FavoritesController::class, 'store'])->name('vinyls.favorites');
    Route::delete('vinyls/{vinyl}/favorites', [FavoritesController::class, 'destroy'])->name('vinyls.unfavorite');
});

