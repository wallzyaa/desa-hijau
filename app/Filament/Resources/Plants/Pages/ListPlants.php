<?php

namespace App\Filament\Resources\Plants\Pages;

use App\Filament\Resources\Plants\PlantResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListPlants extends ListRecords
{
    protected static string $resource = PlantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('qr_cetak')
                ->label('Halaman cetak QR')
                ->icon(Heroicon::OutlinedQrCode)
                ->url(fn (): string => route('admin.qr.print'))
                ->openUrlInNewTab(),
            Action::make('qr_zip')
                ->label('Unduh semua QR (ZIP)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->url(fn (): string => route('admin.qr.zip'))
                ->openUrlInNewTab(),
        ];
    }
}
