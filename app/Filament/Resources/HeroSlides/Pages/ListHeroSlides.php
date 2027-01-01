<?php

namespace App\Filament\Resources\HeroSlides\Pages;

use App\Filament\Resources\HeroSlides\HeroSlideResource;
use App\Models\HeroSetting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListHeroSlides extends ListRecords
{
    protected static string $resource = HeroSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('teks_utama')
                ->label('Teks utama')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('gray')
                ->modalHeading('Ubah Teks Utama Hero')
                ->modalDescription('Teks ini dipakai sebagai bawaan jika judul, deskripsi, atau tombol pada suatu slide dikosongkan, serta saat tidak ada slide aktif.')
                ->fillForm(fn (): array => HeroSetting::utama()->only([
                    'judul',
                    'deskripsi',
                    'tombol_teks',
                    'tombol_link',
                ]))
                ->schema([
                    TextInput::make('judul')
                        ->label('Judul utama')
                        ->required()
                        ->maxLength(60)
                        ->helperText('Maksimal 60 karakter agar muat rapi di HP.'),
                    Textarea::make('deskripsi')
                        ->label('Deskripsi singkat utama')
                        ->required()
                        ->rows(2)
                        ->maxLength(120)
                        ->helperText('Maksimal 120 karakter agar muat rapi di HP.'),
                    TextInput::make('tombol_teks')
                        ->label('Teks tombol utama')
                        ->required()
                        ->maxLength(60),
                    TextInput::make('tombol_link')
                        ->label('Link tombol utama')
                        ->required()
                        ->maxLength(500)
                        ->rule(fn () => HeroSetting::linkRule())
                        ->helperText('Contoh: /tanaman atau https://contoh.id.'),
                ])
                ->action(function (array $data): void {
                    HeroSetting::utama()->update($data);

                    Notification::make()
                        ->title('Teks utama hero berhasil disimpan')
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
