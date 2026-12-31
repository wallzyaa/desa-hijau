<?php

namespace App\Filament\Resources\KwtLokasis;

use App\Filament\Resources\KwtLokasis\Pages\CreateKwtLokasi;
use App\Filament\Resources\KwtLokasis\Pages\EditKwtLokasi;
use App\Filament\Resources\KwtLokasis\Pages\ListKwtLokasis;
use App\Filament\Resources\KwtLokasis\Schemas\KwtLokasiForm;
use App\Filament\Resources\KwtLokasis\Tables\KwtLokasisTable;
use App\Models\KwtLokasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KwtLokasiResource extends Resource
{
    protected static ?string $model = KwtLokasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $modelLabel = 'lahan KWT';

    protected static ?string $pluralModelLabel = 'lahan KWT';

    protected static ?string $navigationLabel = 'Lahan KWT';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return KwtLokasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KwtLokasisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKwtLokasis::route('/'),
            'create' => CreateKwtLokasi::route('/create'),
            'edit' => EditKwtLokasi::route('/{record}/edit'),
        ];
    }
}
