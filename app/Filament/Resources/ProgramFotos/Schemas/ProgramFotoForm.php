<?php

namespace App\Filament\Resources\ProgramFotos\Schemas;

use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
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
                    ->description('Atur foto, judul, dan deskripsi yang tampil di beranda.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul program kerja')
                            ->maxLength(255)
                            ->helperText('Tampil sebagai judul kartu. Kosongkan jika ingin memakai teks bawaan.'),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi program kerja')
                            ->rows(3)
                            ->helperText('Tampil sebagai penjelasan singkat di bawah judul.')
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->label('Foto program kerja')
                            ->image()
                            ->disk('public')
                            ->directory('program')
                            ->visibility('public')
                            ->maxSize(8192)
                            ->helperText('Disarankan foto landscape (rasio 4:3). Kosongkan untuk memakai ikon bawaan.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1200, 'program'))
                            ->columnSpanFull(),
                    ]),

                Section::make('Halaman Detail Program Kerja')
                    ->description('Atur penjelasan lengkap, galeri foto kegiatan, dan penulis/pelaksana yang tampil saat kartu dibuka.')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        Textarea::make('penjelasan')
                            ->label('Deskripsi penjelasan lengkap')
                            ->rows(6)
                            ->helperText('Tampil di halaman detail program kerja. Kosongkan jika ingin memakai deskripsi singkat.')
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
                                    ->maxSize(8192)
                                    ->helperText('Disarankan foto landscape.')
                                    ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1200, 'program/galeri')),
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
                        TextInput::make('penulis')
                            ->label('Penulis / pelaksana program kerja')
                            ->maxLength(255)
                            ->helperText('Contoh: Divisi Lingkungan KKN atau nama penanggung jawab kegiatan.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
