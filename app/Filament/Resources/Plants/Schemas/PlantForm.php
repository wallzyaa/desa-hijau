<?php

namespace App\Filament\Resources\Plants\Schemas;

use App\Models\Plant;
use App\Support\PlantPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;

class PlantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas')
                    ->schema([
                        TextInput::make('nama_tanaman')
                            ->label('Nama tanaman')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Slug alamat halaman dibuat otomatis dari nama ini saat data pertama kali disimpan. Mengubah nama setelah dibuat tidak mengubah alamat (slug).'),
                        TextInput::make('nama_ilmiah')
                            ->label('Nama ilmiah')
                            ->maxLength(255),
                        Select::make('kategori')
                            ->label('Kategori')
                            ->options(array_combine(Plant::KATEGORI, Plant::KATEGORI))
                            ->required(),
                        TextInput::make('nama_lokal')
                            ->label('Nama lokal')
                            ->maxLength(255)
                            ->helperText('Nama yang dipakai warga, mis. "terong ungu, terung".'),
                        TextInput::make('nama_lain')
                            ->label('Nama lain')
                            ->maxLength(255)
                            ->helperText('Nama lain / nama asing, mis. "eggplant, brinjal".'),
                        TextInput::make('sinonim')
                            ->label('Sinonim')
                            ->maxLength(255)
                            ->helperText('Nama ilmiah sinonim (lama), mis. Lycopersicon esculentum Mill.'),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2)
                            ->helperText('Catatan kecil yang tampil miring di bawah Deskripsi (opsional).'),
                        Select::make('status')
                            ->label('Status tanam')
                            ->options(array_combine(Plant::STATUS, Plant::STATUS))
                            ->default(Plant::STATUS_BELUM)
                            ->required(),
                    ]),
                Section::make('Klasifikasi')
                    ->schema([
                        TextInput::make('famili')
                            ->label('Famili')
                            ->maxLength(100)
                            ->helperText('Nama famili botani, misal Solanaceae. Dipakai untuk menampilkan tanaman sekeluarga dan klasifikasi.'),
                        TextInput::make('kerajaan')
                            ->label('Kerajaan')
                            ->maxLength(100)
                            ->placeholder('Plantae'),
                        TextInput::make('divisi')
                            ->label('Divisi')
                            ->maxLength(100)
                            ->placeholder('Tracheophyta'),
                        TextInput::make('kelas')
                            ->label('Kelas')
                            ->maxLength(100)
                            ->placeholder('Magnoliopsida'),
                        TextInput::make('ordo')
                            ->label('Ordo')
                            ->maxLength(100)
                            ->placeholder('Solanales'),
                    ]),
                Section::make('Informasi tanaman')
                    ->schema([
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->helperText('Satu baris = satu paragraf. Baris berawalan "- " menjadi butir daftar.')
                            ->columnSpanFull(),
                        Textarea::make('manfaat')
                            ->label('Manfaat')
                            ->rows(3)
                            ->helperText('Satu baris = satu paragraf; baris berawalan "- " menjadi butir daftar.')
                            ->columnSpanFull(),
                        Textarea::make('syarat_tumbuh')
                            ->label('Syarat tumbuh')
                            ->rows(3)
                            ->helperText('Satu baris = satu paragraf; baris berawalan "- " menjadi butir daftar.')
                            ->columnSpanFull(),
                        Textarea::make('masa_panen')
                            ->label('Masa panen')
                            ->rows(3)
                            ->helperText('Satu baris = satu paragraf; baris berawalan "- " menjadi butir daftar. Tulis "HST" bila memakai hitungan hari setelah tanam.')
                            ->columnSpanFull(),
                        Textarea::make('cara_tanam')
                            ->label('Cara tanam')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('perawatan')
                            ->label('Perawatan')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('ciri_ciri')
                            ->label('Ciri-ciri')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('hama_penyakit')
                            ->label('Hama dan penyakit')
                            ->rows(4)
                            ->helperText('Satu baris satu hama, tiga kolom dipisah " | " dengan format: nama | gejala | pengendalian. Baris yang kolomnya bukan tiga ditampilkan sebagai paragraf.')
                            ->columnSpanFull(),
                        Textarea::make('catatan_hama_penyakit')
                            ->label('Catatan hama dan penyakit')
                            ->rows(2)
                            ->helperText('Catatan kecil di bawah tabel hama & penyakit (opsional).')
                            ->columnSpanFull(),
                        Textarea::make('tips_budidaya')
                            ->label('Tips budidaya')
                            ->rows(4)
                            ->helperText('Satu langkah per baris, tanpa nomor. Ditampilkan sebagai daftar bernomor.')
                            ->columnSpanFull(),
                        TextInput::make('bagian_dimanfaatkan')
                            ->label('Bagian yang dimanfaatkan')
                            ->maxLength(255),
                        TextInput::make('estimasi_panen')
                            ->label('Estimasi panen')
                            ->maxLength(255)
                            ->placeholder('Contoh: 8-10 bulan'),
                    ]),
                Section::make('Foto & tautan')
                    ->schema([
                        FileUpload::make('foto_url')
                            ->label('Foto tanaman')
                            ->image()
                            ->disk('public')
                            ->directory('plants')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->rule(fn () => PlantPhoto::minWidthRule(1200, 'Foto terlalu kecil, gunakan lebar minimal 1600px.'))
                            ->helperText('JPG/PNG/WebP, maksimal 5 MB, lebar minimal 1200 px (disarankan 1600 px). Foto disimpan hingga 1920 px, JPEG kualitas 85. Kosongkan untuk memakai gambar placeholder.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): ?string => app(PlantPhoto::class)->store($file))
                            ->columnSpanFull(),
                        TextInput::make('link_bibit')
                            ->label('Link pembelian bibit')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
