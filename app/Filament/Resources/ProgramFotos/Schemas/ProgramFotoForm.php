<?php

namespace App\Filament\Resources\ProgramFotos\Schemas;

use App\Models\ProgramFoto;
use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\UploadedFile;

class ProgramFotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kartu Program Desa Hijau')
                    ->description('Foto, judul, dan deskripsi kartu di beranda. Kosongkan kolom teks untuk memakai teks dari config/desa_hijau.php.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        TextInput::make('kegiatan')
                            ->label('Kegiatan')
                            ->formatStateUsing(fn (ProgramFoto $record): string => ProgramFoto::judulUntuk($record->kunci))
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('judul')
                            ->label('Judul kegiatan')
                            ->maxLength(255)
                            ->placeholder(fn (ProgramFoto $record): string => ProgramFoto::judulUntuk($record->kunci))
                            ->helperText('Judul kartu di beranda. Kosongkan untuk memakai judul dari config/desa_hijau.php.'),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi kegiatan')
                            ->rows(3)
                            ->placeholder(fn (ProgramFoto $record): string => (string) ProgramFoto::deskripsiUntuk($record->kunci))
                            ->helperText('Deskripsi kartu di beranda. Kosongkan untuk memakai deskripsi dari config/desa_hijau.php.')
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->label('Foto kegiatan')
                            ->image()
                            ->disk('public')
                            ->directory('program')
                            ->visibility('public')
                            ->maxSize(8192)
                            ->helperText('Disarankan foto landscape. Foto tampil di kartu Program Desa Hijau di beranda (rasio 4:3, bagian tengah paling aman terlihat). Kosongkan untuk memakai ikon bawaan.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1200, 'program'))
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
