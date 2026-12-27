<?php

namespace App\Filament\Widgets;

use App\Models\Plant;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlantStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $warna = [
            'Sayuran' => 'success',
            'Buah' => 'warning',
            'Bunga' => 'pink',
            'Tanaman Obat' => 'info',
            'Lainnya' => 'gray',
        ];

        $stats = [
            Stat::make('Total tanaman', Plant::count())
                ->description('Semua data tanaman')
                ->color('success'),
        ];

        foreach (Plant::KATEGORI as $kategori) {
            $stats[] = Stat::make($kategori, Plant::where('kategori', $kategori)->count())
                ->description('Kategori '.mb_strtolower($kategori))
                ->color($warna[$kategori] ?? 'gray');
        }

        return $stats;
    }
}
