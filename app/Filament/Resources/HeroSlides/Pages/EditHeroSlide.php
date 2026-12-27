<?php

namespace App\Filament\Resources\HeroSlides\Pages;

use App\Filament\Resources\HeroSlides\HeroSlideResource;
use App\Models\HeroSlide;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditHeroSlide extends EditRecord
{
    protected static string $resource = HeroSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['aktif']) && ! HeroSlide::bolehAktif($this->record->getKey())) {
            throw ValidationException::withMessages([
                'data.aktif' => 'Maksimal '.HeroSlide::MAX_AKTIF.' slide aktif. Nonaktifkan slide lain terlebih dahulu.',
            ]);
        }

        return $data;
    }
}
