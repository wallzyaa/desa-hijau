<?php

namespace App\Filament\Resources\Plants\Schemas;

use App\Models\Plant;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PlantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_tanaman')
                    ->label('Nama tanaman')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Slug alamat halaman dibuat otomatis dari nama ini saat data pertama kali disimpan.'),
                TextInput::make('nama_ilmiah')
                    ->label('Nama ilmiah')
                    ->maxLength(255),
                Select::make('kategori')
                    ->label('Kategori')
                    ->options(array_combine(Plant::KATEGORI, Plant::KATEGORI))
                    ->required(),
                TextInput::make('bagian_dimanfaatkan')
                    ->label('Bagian yang dimanfaatkan')
                    ->maxLength(255),
                TextInput::make('estimasi_panen')
                    ->label('Estimasi panen')
                    ->maxLength(255)
                    ->placeholder('Contoh: 8-10 bulan'),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('ciri_ciri')
                    ->label('Ciri-ciri')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('manfaat')
                    ->label('Manfaat')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('cara_tanam')
                    ->label('Cara tanam')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('perawatan')
                    ->label('Perawatan')
                    ->rows(3)
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status tanam')
                    ->options(array_combine(Plant::STATUS, Plant::STATUS))
                    ->default(Plant::STATUS_BELUM)
                    ->required(),
                FileUpload::make('foto_url')
                    ->label('Foto tanaman')
                    ->image()
                    ->disk('public')
                    ->directory('plants')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->helperText('JPG/PNG/WebP, maksimal 2 MB. Kosongkan untuk memakai gambar placeholder.')
                    ->columnSpanFull(),
                TextInput::make('link_bibit')
                    ->label('Link pembelian bibit')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://...')
                    ->columnSpanFull(),
            ]);
    }
}
