<?php

namespace App\Filament\Resources\KwtLokasis\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KwtLokasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->imageWidth(100)
                    ->imageHeight(70),
                TextColumn::make('nama')
                    ->label('Nama KWT')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('lokasi_label')
                    ->label('Lokasi')
                    ->placeholder('—'),
                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),
                IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('urutan')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
