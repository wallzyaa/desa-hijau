<?php

use App\Http\Controllers\PlantController;
use App\Models\Plant;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $unggulan = Plant::orderByRaw('status = ? desc', ['Sudah ditanam'])
        ->orderBy('nama_tanaman')
        ->take(3)
        ->get();

    return view('home', compact('unggulan'));
})->name('home');

Route::get('/tanaman', [PlantController::class, 'index'])->name('plants.index');
Route::get('/tanaman/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');
