<?php

namespace App\Filament\Resources\KwtLokasis\Pages;

use App\Filament\Resources\KwtLokasis\KwtLokasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKwtLokasis extends ListRecords
{
    protected static string $resource = KwtLokasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
