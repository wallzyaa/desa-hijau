<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('gambar')
                    ->label('Gambar slide')
                    ->image()
                    ->required()
                    ->disk('public')
                    ->directory('hero')
                    ->visibility('public')
                    ->maxSize(8192)
                    ->helperText('Disarankan foto landscape lebar minimal 1600 px. Bagian tengah foto paling aman terlihat di HP. Slide yang dinonaktifkan tidak tampil di web tapi tetap tersimpan.')
                    ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1600, 'hero'))
                    ->columnSpanFull(),
                TextInput::make('teks_alternatif')
                    ->label('Teks alternatif (alt)')
                    ->maxLength(255)
                    ->helperText('Deskripsi singkat isi gambar untuk aksesibilitas. Boleh dikosongkan.'),
                Toggle::make('aktif')
                    ->label('Aktif')
                    ->default(true)
                    ->helperText('Maksimal 5 slide aktif. Slide nonaktif tetap tersimpan tapi tidak tampil di beranda.'),
            ]);
    }
}
