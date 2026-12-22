<?php

use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/tanaman', [PlantController::class, 'index'])->name('plants.index');
Route::get('/tanaman/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');
