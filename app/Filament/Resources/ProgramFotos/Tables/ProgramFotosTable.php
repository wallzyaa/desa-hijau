<?php

namespace App\Filament\Resources\ProgramFotos\Tables;

use App\Models\ProgramFoto;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProgramFotosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->imageWidth(120)
                    ->imageHeight(80),
                TextColumn::make('kunci')
                    ->label('Kegiatan')
                    ->formatStateUsing(fn (string $state): string => ProgramFoto::judulUntuk($state))
                    ->searchable(),
                TextColumn::make('judul')
                    ->label('Judul kartu')
                    ->formatStateUsing(fn (?string $state, ProgramFoto $record): string => $record->judul_tampil)
                    ->limit(40)
                    ->placeholder('—'),
                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->placeholder('—'),
            ])
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
