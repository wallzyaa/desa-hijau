<?php

namespace App\Filament\Resources\KwtLokasis\Pages;

use App\Filament\Resources\KwtLokasis\KwtLokasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKwtLokasi extends EditRecord
{
    protected static string $resource = KwtLokasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
