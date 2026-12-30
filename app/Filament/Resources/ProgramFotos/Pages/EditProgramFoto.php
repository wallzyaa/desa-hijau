<?php

namespace App\Filament\Resources\ProgramFotos\Pages;

use App\Filament\Resources\ProgramFotos\ProgramFotoResource;
use Filament\Resources\Pages\EditRecord;

class EditProgramFoto extends EditRecord
{
    protected static string $resource = ProgramFotoResource::class;

    protected static ?string $title = 'Ubah Foto Program Kerja';
}
