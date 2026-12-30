<?php

namespace App\Filament\Resources\ProgramFotos\Schemas;

use App\Models\ProgramFoto;
use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;

class ProgramFotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kegiatan')
                    ->label('Kegiatan')
                    ->formatStateUsing(fn (ProgramFoto $record): string => ProgramFoto::judulUntuk($record->kunci))
                    ->disabled()
                    ->dehydrated(false),
                FileUpload::make('foto')
                    ->label('Foto kegiatan')
                    ->image()
                    ->disk('public')
                    ->directory('program')
                    ->visibility('public')
                    ->maxSize(8192)
                    ->helperText('Disarankan foto landscape. Foto tampil di kartu Program Desa Hijau di beranda (rasio 4:3, bagian tengah paling aman terlihat). Kosongkan untuk memakai ikon bawaan. Teks judul dan deskripsi diatur di config/desa_hijau.php.')
                    ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1200, 'program'))
                    ->columnSpanFull(),
            ]);
    }
}
