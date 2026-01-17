<?php

use App\Http\Controllers\Web\VinylController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource('/vinyls', VinylController::class);
