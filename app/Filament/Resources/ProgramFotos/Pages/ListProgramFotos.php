<?php

namespace App\Filament\Resources\ProgramFotos\Pages;

use App\Filament\Resources\ProgramFotos\ProgramFotoResource;
use App\Models\ProgramFoto;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgramFotos extends ListRecords
{
    protected static string $resource = ProgramFotoResource::class;

    public function mount(): void
    {
        // Buat baris awal dari config hanya bila tabel masih kosong agar program yang dihapus admin tidak muncul kembali.
        if (ProgramFoto::query()->count() === 0) {
            ProgramFoto::pastikanBaris();
        }

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
