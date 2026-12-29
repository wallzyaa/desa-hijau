<?php

namespace App\Filament\Resources\Plants\Schemas;

use App\Models\Plant;
use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;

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
                TextInput::make('famili')
                    ->label('Famili')
                    ->maxLength(100)
                    ->helperText('Nama famili botani, misal Solanaceae. Dipakai untuk menampilkan tanaman sekeluarga dan klasifikasi.'),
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
                    ->maxSize(8192)
                    ->helperText('JPG/PNG/WebP, maksimal 8 MB. Foto otomatis diperkecil (lebar maks 1200 px, JPEG kualitas 80) agar ringan dibuka di HP. Kosongkan untuk memakai gambar placeholder.')
                    ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file))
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
