<?php

namespace App\Filament\Resources\ProgramFotos\Schemas;

use App\Models\ProgramFoto;
use App\Support\PlantPhoto;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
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
                Section::make('Kartu Program Kerja Desa Hijau')
                    ->description('Atur foto utama, judul, dan deskripsi singkat yang tampil di beranda dan header halaman detail.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul program kerja')
                            ->maxLength(255)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->helperText('Tampil sebagai judul kartu dan judul halaman detail. Kosongkan jika ingin memakai teks bawaan.'),
                        Select::make('ikon')
                            ->label('Ikon cadangan')
                            ->options([
                                'tunas' => 'Tunas (tanaman)',
                                'tetesan' => 'Tetesan (air/biopori)',
                                'daur_ulang' => 'Daur ulang (sampah)',
                            ])
                            ->default('tunas')
                            ->helperText('Dipakai di kartu beranda bila foto utama belum diunggah.'),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi program kerja')
                            ->rows(3)
                            ->helperText('Satu atau dua kalimat singkat. Tampil di kartu beranda dan di bawah judul halaman detail. Kosongkan bila tidak ingin ditampilkan di halaman detail.')
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->label('Foto program kerja')
                            ->image()
                            ->disk('public')
                            ->directory('program')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->rule(fn () => PlantPhoto::minWidthRule(1200, 'Foto terlalu kecil, gunakan lebar minimal 1600px.'))
                            ->helperText('Foto utama program kerja (disarankan landscape lebar minimal 1600 px, maks 5 MB). Kosongkan untuk memakai ikon bawaan di kartu beranda.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, PlantPhoto::MAX_WIDTH, 'program'))
                            ->columnSpanFull(),
                    ]),

                Section::make('Halaman Detail Program Kerja')
                    ->description('Atur tanggal kegiatan, penulis/pelaksana, deskripsi lengkap (blok teks dan gambar), serta galeri foto kegiatan.')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        DatePicker::make('tanggal_kegiatan')
                            ->label('Tanggal kegiatan')
                            ->displayFormat('d F Y')
                            ->helperText('Opsional. Tampil di atas judul halaman detail dengan huruf kapital.'),
                        TextInput::make('penulis')
                            ->label('Penulis / pelaksana program kerja')
                            ->maxLength(255)
                            ->helperText('Contoh: KKN UNSIKA 2027. Tampil sebagai "OLEH [NAMA]" di bawah header.'),
                        Builder::make('konten')
                            ->label('Deskripsi lengkap (paragraf & gambar)')
                            ->blocks([
                                Block::make('paragraf')
                                    ->label('Paragraf teks')
                                    ->icon(Heroicon::OutlinedBars3BottomLeft)
                                    ->schema([
                                        Textarea::make('teks')
                                            ->label('Isi paragraf')
                                            ->rows(4)
                                            ->required(),
                                    ]),
                                Block::make('gambar')
                                    ->label('Gambar sisipan')
                                    ->icon(Heroicon::OutlinedPhoto)
                                    ->schema([
                                        FileUpload::make('foto')
                                            ->label('Gambar')
                                            ->image()
                                            ->required()
                                            ->disk('public')
                                            ->directory('program/konten')
                                            ->visibility('public')
                                            ->maxSize(5120)
                                            ->rule(fn () => PlantPhoto::minWidthRule(800, 'Foto terlalu kecil, gunakan lebar minimal 800px.'))
                                            ->helperText('Disarankan gambar landscape (lebar minimal 800 px, maks 5 MB).')
                                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, PlantPhoto::MAX_WIDTH, 'program/konten')),
                                        TextInput::make('keterangan')
                                            ->label('Keterangan gambar (opsional)')
                                            ->maxLength(255),
                                    ]),
                            ])
                            ->formatStateUsing(function ($state, ?ProgramFoto $record): array {
                                if (is_array($state) && $state !== []) {
                                    return $state;
                                }

                                $penjelasan = trim((string) ($record?->penjelasan ?? ''));
                                if ($penjelasan === '') {
                                    return [];
                                }

                                return collect(preg_split('/\r?\n\s*\r?\n/u', $penjelasan) ?: [])
                                    ->map(fn (string $paragraf): string => trim($paragraf))
                                    ->filter()
                                    ->map(fn (string $teks): array => [
                                        'type' => 'paragraf',
                                        'data' => ['teks' => $teks],
                                    ])
                                    ->values()
                                    ->all();
                            })
                            ->reorderable()
                            ->collapsible()
                            ->addActionLabel('Tambah paragraf atau gambar')
                            ->helperText('Tambahkan blok teks atau gambar di antara paragraf, lalu seret untuk mengatur urutannya. Paragraf pertama otomatis ditampilkan sedikit lebih besar.')
                            ->columnSpanFull(),
                        Repeater::make('galeri')
                            ->label('Foto-foto kegiatan')
                            ->schema([
                                FileUpload::make('foto')
                                    ->label('Foto kegiatan')
                                    ->image()
                                    ->required()
                                    ->disk('public')
                                    ->directory('program/galeri')
                                    ->visibility('public')
                                    ->maxSize(5120)
                                    ->rule(fn () => PlantPhoto::minWidthRule(800, 'Foto terlalu kecil, gunakan lebar minimal 800px.'))
                                    ->helperText('Disarankan foto landscape (lebar minimal 800 px, maks 5 MB).')
                                    ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, PlantPhoto::MAX_WIDTH, 'program/galeri')),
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
