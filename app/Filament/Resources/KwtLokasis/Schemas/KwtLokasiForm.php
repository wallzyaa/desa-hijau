<?php

namespace App\Filament\Resources\KwtLokasis\Schemas;

use App\Models\KwtLokasi;
use App\Support\PlantPhoto;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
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
                Section::make('Data KWT')
                    ->description('Atur foto, informasi, dan tautan lokasi KWT yang tampil di beranda.')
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
                            ->maxSize(5120)
                            ->rule(fn () => PlantPhoto::minWidthRule(1200, 'Foto terlalu kecil, gunakan lebar minimal 1600px.'))
                            ->helperText('Disarankan foto landscape lebar minimal 1600 px (maks 5 MB). Kosongkan jika belum ada foto.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, PlantPhoto::MAX_WIDTH, 'kwt'))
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

                Section::make('Info Singkat KWT')
                    ->description('Informasi ringkas yang tampil di bawah bagian Tentang KWT. Semua opsional.')
                    ->icon(Heroicon::OutlinedInformationCircle)
                    ->columns(2)
                    ->schema([
                        TextInput::make('tahun_berdiri')
                            ->label('Tahun berdiri')
                            ->maxLength(20)
                            ->placeholder('Contoh: 2021'),
                        TextInput::make('jumlah_anggota')
                            ->label('Jumlah anggota')
                            ->maxLength(50)
                            ->placeholder('Contoh: 25 orang'),
                        TextInput::make('ketua')
                            ->label('Ketua')
                            ->maxLength(255)
                            ->placeholder('Nama ketua KWT'),
                        TextInput::make('jadwal_kegiatan')
                            ->label('Jadwal kegiatan')
                            ->maxLength(255)
                            ->placeholder('Contoh: Setiap Sabtu pagi'),
                    ]),

                Section::make('Tanaman di Kebun Kami')
                    ->description('Pilih tanaman dari Katalog Tanaman yang dibudidayakan di KWT ini (opsional).')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->schema([
                        Select::make('plants')
                            ->label('Tanaman yang dibudidayakan')
                            ->relationship('plants', 'nama_tanaman')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->helperText('Boleh pilih lebih dari satu. Kosongkan bila belum ada data.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Foto Kegiatan KWT')
                    ->description('Unggah dokumentasi foto kegiatan yang tampil di halaman detail KWT.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        Repeater::make('galeri')
                            ->label('Foto-foto kegiatan')
                            ->schema([
                                FileUpload::make('foto')
                                    ->label('Foto kegiatan')
                                    ->image()
                                    ->required()
                                    ->disk('public')
                                    ->directory('kwt/galeri')
                                    ->visibility('public')
                                    ->maxSize(5120)
                                    ->rule(fn () => PlantPhoto::minWidthRule(800, 'Foto terlalu kecil, gunakan lebar minimal 800px.'))
                                    ->helperText('Disarankan foto landscape (lebar minimal 800 px, maks 5 MB).')
                                    ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, PlantPhoto::MAX_WIDTH, 'kwt/galeri')),
                                TextInput::make('judul')
                                    ->label('Judul foto')
                                    ->maxLength(255)
                                    ->helperText('Opsional. Tampil sebagai judul pada kartu foto kegiatan.'),
                                Textarea::make('keterangan')
                                    ->label('Keterangan singkat')
                                    ->rows(3)
                                    ->helperText('Opsional. Tampil di bawah foto kegiatan.'),
                            ])
                            ->formatStateUsing(function ($state): array {
                                if (! is_array($state)) {
                                    return [];
                                }

                                return collect($state)
                                    ->map(fn ($item): array => is_array($item)
                                        ? [
                                            'foto' => $item['foto'] ?? null,
                                            'judul' => $item['judul'] ?? null,
                                            'keterangan' => $item['keterangan'] ?? null,
                                        ]
                                        : [
                                            'foto' => $item,
                                            'judul' => null,
                                            'keterangan' => null,
                                        ])
                                    ->values()
                                    ->all();
                            })
                            ->itemLabel(fn (array $state): ?string => filled($state['judul'] ?? null) ? $state['judul'] : 'Foto kegiatan')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Tambah foto kegiatan')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
