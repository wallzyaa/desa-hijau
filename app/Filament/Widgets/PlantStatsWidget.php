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
        return [
            Stat::make('Total tanaman', Plant::count())
                ->description('Semua data tanaman')
                ->color('success'),
            Stat::make('Sayuran', Plant::where('kategori', 'Sayuran')->count())
                ->description('Kategori sayuran')
                ->color('success'),
            Stat::make('Bunga', Plant::where('kategori', 'Bunga')->count())
                ->description('Kategori bunga')
                ->color('pink'),
            Stat::make('TOGA', Plant::where('kategori', 'TOGA')->count())
                ->description('Tanaman obat keluarga')
                ->color('info'),
        ];
    }
}
