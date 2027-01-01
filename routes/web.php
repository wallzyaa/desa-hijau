<?php

use App\Http\Controllers\PlantController;
use App\Models\HeroSlide;
use App\Models\KwtLokasi;
use App\Models\Plant;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $unggulan = Plant::query()
        ->orderByRaw('status = ? desc', [Plant::STATUS_SUDAH])
        ->orderByDesc('created_at')
        ->orderBy('nama_tanaman')
        ->take(3)
        ->get();

    $slides = HeroSlide::query()->aktif()->urut()->get();
    $heroUtama = \App\Models\HeroSetting::utama();
    $kwtLokasis = KwtLokasi::query()->aktif()->urut()->get();

    return view('home', compact('unggulan', 'slides', 'heroUtama', 'kwtLokasis'));
})->name('home');

Route::get('/tanaman', [PlantController::class, 'index'])->name('plants.index');
Route::get('/tanaman/{plant:slug}/qr', [PlantController::class, 'qr'])->name('plants.qr');
Route::get('/tanaman/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');

Route::get('/kwt/{kwtLokasi:slug}', function (KwtLokasi $kwtLokasi) {
    abort_unless($kwtLokasi->aktif, 404);

    return view('kwt.show', ['lokasi' => $kwtLokasi]);
})->name('kwt.show');

Route::get('/program/{kunci}', function (string $kunci) {
    $kegiatan = \App\Models\ProgramFoto::kegiatanUntuk($kunci);
    abort_if($kegiatan === [], 404);

    $program = \App\Models\ProgramFoto::query()->where('kunci', $kunci)->first()
        ?? new \App\Models\ProgramFoto(['kunci' => $kunci]);

    return view('program.show', [
        'program' => $program,
        'ikon' => $kegiatan['ikon'] ?? null,
    ]);
})->name('program.show');

Route::get('/tentang', fn () => view('about'))->name('about');

/*
|--------------------------------------------------------------------------
| QR code tanaman (admin)
|--------------------------------------------------------------------------
| Isi QR = APP_URL + /tanaman/{slug}. Dilindungi middleware "admin".
*/
Route::middleware('admin')->prefix('admin/qr')->name('admin.qr.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\QrCodeController::class, 'print'])->name('print');
    Route::get('/zip', [\App\Http\Controllers\Admin\QrCodeController::class, 'zip'])->name('zip');
    Route::get('/{plant:slug}', [\App\Http\Controllers\Admin\QrCodeController::class, 'show'])->name('show');
    Route::get('/{plant:slug}/png', [\App\Http\Controllers\Admin\QrCodeController::class, 'png'])->name('png');
    Route::get('/{plant:slug}/svg', [\App\Http\Controllers\Admin\QrCodeController::class, 'svg'])->name('svg');
});
