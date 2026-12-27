<?php

namespace App\Filament\Resources\HeroSlides\Pages;

use App\Filament\Resources\HeroSlides\HeroSlideResource;
use App\Models\HeroSlide;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateHeroSlide extends CreateRecord
{
    protected static string $resource = HeroSlideResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! empty($data['aktif']) && ! HeroSlide::bolehAktif()) {
            throw ValidationException::withMessages([
                'data.aktif' => 'Maksimal '.HeroSlide::MAX_AKTIF.' slide aktif. Nonaktifkan slide lain terlebih dahulu.',
            ]);
        }

        $data['urutan'] = ((int) HeroSlide::max('urutan')) + 1;

        return $data;
    }
}
