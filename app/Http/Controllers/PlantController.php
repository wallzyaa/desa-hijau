<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Support\PlantQrCode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PlantController extends Controller
{
    /**
     * Jumlah kartu per "Muat lebih banyak".
     */
    public const PER_HALAMAN = 12;

    /**
     * Daftar tanaman dengan pencarian nama (?q=), filter kategori (?kategori=),
     * dan jumlah tampil (?batas=). Tanpa paginasi.
     */
    public function index(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $kategori = (string) $request->query('kategori', '');
        $kategori = in_array($kategori, Plant::KATEGORI, true) ? $kategori : null;

        $batas = (int) $request->query('batas', self::PER_HALAMAN);
        $batas = max(self::PER_HALAMAN, min(96, $batas));

        $query = Plant::query()
            ->when($q !== '', fn ($builder) => $builder->where('nama_tanaman', 'like', '%'.$q.'%'))
            ->when($kategori !== null, fn ($builder) => $builder->where('kategori', $kategori));

        $total = (clone $query)->count();
        $plants = $query->orderBy('nama_tanaman')->take($batas)->get();

        return view('plants.index', [
            'plants' => $plants,
            'total' => $total,
            'q' => $q,
            'kategori' => $kategori,
            'batas' => $batas,
            'adaLagi' => $plants->count() < $total,
        ]);
    }

    /**
     * Detail tanaman berdasarkan slug (/tanaman/{slug}).
     */
    public function show(Plant $plant): View
    {
        return view('plants.show', [
            'plant' => $plant,
        ]);
    }

    /**
     * Unduh QR code publik untuk halaman detail tanaman (/tanaman/{slug}/qr).
     * Default PNG; tambahkan ?format=svg untuk SVG.
     */
    public function qr(Plant $plant, Request $request, PlantQrCode $qr): Response
    {
        if ($request->query('format') === 'svg') {
            return response($qr->svg($plant), 200, [
                'Content-Type' => 'image/svg+xml; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="qr-'.$plant->slug.'.svg"',
            ]);
        }

        return response($qr->png($plant), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-'.$plant->slug.'.png"',
        ]);
    }
}
