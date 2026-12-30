<?php

namespace App\Filament\Resources\ProgramFotos;

use App\Filament\Resources\ProgramFotos\Pages\EditProgramFoto;
use App\Filament\Resources\ProgramFotos\Pages\ListProgramFotos;
use App\Filament\Resources\ProgramFotos\Schemas\ProgramFotoForm;
use App\Filament\Resources\ProgramFotos\Tables\ProgramFotosTable;
use App\Models\ProgramFoto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProgramFotoResource extends Resource
{
    protected static ?string $model = ProgramFoto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $modelLabel = 'foto program kerja';

    protected static ?string $pluralModelLabel = 'foto program kerja';

    protected static ?string $navigationLabel = 'Foto Program Kerja';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ProgramFotoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramFotosTable::configure($table);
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
            'index' => ListProgramFotos::route('/'),
            'edit' => EditProgramFoto::route('/{record}/edit'),
        ];
    }
}
