<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\View\View;

class PlantController extends Controller
{
    /**
     * Daftar semua tanaman.
     */
    public function index(): View
    {
        $plants = Plant::query()
            ->orderBy('nama_tanaman')
            ->paginate(12);

        return view('plants.index', [
            'plants' => $plants,
            'total' => Plant::count(),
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
}
