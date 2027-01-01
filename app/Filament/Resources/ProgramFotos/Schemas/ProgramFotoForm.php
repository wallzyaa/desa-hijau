<?php

namespace App\Filament\Resources\ProgramFotos\Schemas;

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
                        FileUpload::make('galeri')
                            ->label('Foto-foto kegiatan')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('program/galeri')
                            ->visibility('public')
                            ->maxSize(8192)
                            ->helperText('Unggah beberapa foto dokumentasi kegiatan. Bisa diurutkan ulang dengan seret dan lepas.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file, 1200, 'program/galeri'))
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
