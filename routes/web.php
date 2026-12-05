<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BovinController;
use App\Http\Controllers\ExploitationController;
Route::get('/', function () {
    return view('welcome');
});
Route::resource('bovins', BovinController::class);
Route::resource('exploitations',ExploitationController::class)
    ->only(['index','create','store']);