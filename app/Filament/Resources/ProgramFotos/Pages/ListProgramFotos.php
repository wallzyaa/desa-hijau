<?php

namespace App\Filament\Resources\ProgramFotos\Pages;

use App\Filament\Resources\ProgramFotos\ProgramFotoResource;
use App\Models\ProgramFoto;
use Filament\Resources\Pages\ListRecords;

class ListProgramFotos extends ListRecords
{
    protected static string $resource = ProgramFotoResource::class;

    public function mount(): void
    {
        // Pastikan baris untuk setiap kegiatan di config tersedia supaya langsung bisa diunggah fotonya.
        ProgramFoto::pastikanBaris();

        parent::mount();
    }
}
