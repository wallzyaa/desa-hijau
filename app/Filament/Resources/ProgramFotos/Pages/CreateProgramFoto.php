<?php

namespace App\Filament\Resources\ProgramFotos\Pages;

use App\Filament\Resources\ProgramFotos\ProgramFotoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProgramFoto extends CreateRecord
{
    protected static string $resource = ProgramFotoResource::class;

    protected static ?string $title = 'Tambah Program Kerja';
}
