<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use App\Models\HeroSetting;
use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\UploadedFile;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gambar Slide')
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('Gambar slide')
                            ->image()
                            ->required()
                            ->disk('public')
                            ->directory('hero')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->rule(fn () => PlantPhoto::minWidthRule(1200, 'Foto terlalu kecil, gunakan lebar minimal 1600px.'))
                            ->helperText('Disarankan foto landscape lebar minimal 1600 px (maksimal 5 MB, tersimpan hingga 1920 px kualitas 85). Bagian tengah foto paling aman terlihat di HP. Slide yang dinonaktifkan tidak tampil di web tapi tetap tersimpan.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, PlantPhoto::MAX_WIDTH, 'hero'))
                            ->columnSpanFull(),
                        TextInput::make('teks_alternatif')
                            ->label('Keterangan gambar (untuk pembaca layar)')
                            ->maxLength(255)
                            ->helperText('Deskripsi singkat isi gambar untuk aksesibilitas. Boleh dikosongkan.'),
                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Maksimal 5 slide aktif. Slide nonaktif tetap tersimpan tapi tidak tampil di beranda.'),
                    ]),

                Section::make('Teks Slide (Opsional)')
                    ->description('Jika suatu kolom dikosongkan, bagian tersebut akan otomatis memakai "Teks utama".')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul slide')
                            ->maxLength(60)
                            ->helperText('Maksimal 60 karakter agar muat rapi di HP.'),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi singkat')
                            ->rows(2)
                            ->maxLength(120)
                            ->helperText('Maksimal 120 karakter agar muat rapi di HP.')
                            ->columnSpanFull(),
                        TextInput::make('tombol_teks')
                            ->label('Teks tombol')
                            ->maxLength(60)
                            ->helperText('Kosongkan untuk memakai teks tombol dari Teks utama.'),
                        TextInput::make('tombol_link')
                            ->label('Link tombol')
                            ->maxLength(500)
                            ->rule(fn () => HeroSetting::linkRule())
                            ->helperText('Contoh: /tanaman atau https://contoh.id. Kosongkan untuk memakai link dari Teks utama.'),
                    ]),
            ]);
    }
}
