<?php

namespace App\Filament\Resources\KwtLokasis\Schemas;

use App\Models\KwtLokasi;
use App\Support\PlantPhoto;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\UploadedFile;

class KwtLokasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Lahan KWT')
                    ->description('Atur foto, informasi, dan tautan lokasi Lahan KWT yang tampil di beranda.')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama / judul KWT')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('lokasi_label')
                            ->label('Label lokasi')
                            ->maxLength(255)
                            ->helperText('Nama singkat lokasi atau dusun.'),
                        Textarea::make('deskripsi')
                            ->label('Ringkasan di beranda')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('penjelasan')
                            ->label('Penjelasan lengkap')
                            ->rows(5)
                            ->helperText('Tampil di halaman detail KWT saat kartu diklik. Jika dikosongkan, menampilkan ringkasan di beranda.')
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->label('Foto lahan KWT')
                            ->image()
                            ->disk('public')
                            ->directory('kwt')
                            ->visibility('public')
                            ->maxSize(8192)
                            ->helperText('Disarankan foto landscape. Kosongkan jika belum ada foto.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1200, 'kwt'))
                            ->columnSpanFull(),
                        TextInput::make('maps_url')
                            ->label('Link Google Maps')
                            ->maxLength(500)
                            ->helperText('Masukkan URL http/https Google Maps atau koordinat (lat, lng).')
                            ->rule(fn () => function (string $attribute, $value, Closure $fail): void {
                                $teks = trim((string) $value);

                                if ($teks === '') {
                                    return;
                                }

                                if (! KwtLokasi::adalahUrlAman($teks) && ! KwtLokasi::adalahKoordinat($teks)) {
                                    $fail('Masukkan tautan http/https yang valid atau koordinat lintang, bujur.');
                                }
                            })
                            ->columnSpanFull(),
                        TextInput::make('narahubung_nama')
                            ->label('Nama narahubung')
                            ->maxLength(255)
                            ->helperText('Nama kontak atau pengurus KWT (opsional).'),
                        TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp narahubung')
                            ->maxLength(255)
                            ->helperText('Contoh: 081234567890 atau tautan https://wa.me/...')
                            ->rule(fn () => function (string $attribute, $value, Closure $fail): void {
                                if (! KwtLokasi::adalahWhatsappValid((string) $value)) {
                                    $fail('Masukkan nomor WhatsApp yang valid (8-15 digit) atau tautan http/https.');
                                }
                            }),
                        TextInput::make('urutan')
                            ->label('Urutan')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),
                    ]),
            ]);
    }
}
