<?php

use App\Http\Controllers\PlantController;
use App\Models\Plant;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $unggulan = Plant::query()
        ->orderByRaw('status = ? desc', [Plant::STATUS_SUDAH])
        ->orderByDesc('created_at')
        ->orderBy('nama_tanaman')
        ->take(4)
        ->get();

    return view('home', compact('unggulan'));
})->name('home');

Route::get('/tanaman', [PlantController::class, 'index'])->name('plants.index');
Route::get('/tanaman/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');

Route::get('/tentang', fn () => view('about'))->name('about');
