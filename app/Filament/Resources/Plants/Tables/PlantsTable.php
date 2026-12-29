<?php

namespace App\Filament\Resources\Plants\Tables;

use App\Models\Plant;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class PlantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto_url')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->imageHeight(48),
                TextColumn::make('nama_tanaman')
                    ->label('Nama tanaman')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_ilmiah')
                    ->label('Nama ilmiah')
                    ->searchable()
                    ->toggleable()
                    ->fontFamily('serif'),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Sayuran' => 'success',
                        'Buah' => 'warning',
                        'Bunga' => 'pink',
                        'Tanaman Obat' => 'info',
                        'Lainnya' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('famili')
                    ->label('Famili')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === Plant::STATUS_SUDAH ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('estimasi_panen')
                    ->label('Estimasi panen')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('link_bibit')
                    ->label('Link bibit')
                    ->url(fn (?string $state): ?string => filled($state) ? $state : null)
                    ->openUrlInNewTab()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('nama_tanaman')
            ->recordActions([
                Action::make('qr')
                    ->label('QR')
                    ->icon(Heroicon::OutlinedQrCode)
                    ->url(fn (Plant $record): string => route('admin.qr.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('tandai_sudah_ditanam')
                        ->label('Tandai sudah ditanam')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $jumlah = $records->count();

                            $records->each(fn (Plant $plant) => $plant->update(['status' => Plant::STATUS_SUDAH]));

                            Notification::make()
                                ->title("{$jumlah} tanaman ditandai sudah ditanam")
                                ->success()
                                ->send();
                        }),
                    BulkAction::make('tandai_belum_ditanam')
                        ->label('Tandai belum ditanam')
                        ->icon(Heroicon::OutlinedArrowUturnLeft)
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $jumlah = $records->count();

                            $records->each(fn (Plant $plant) => $plant->update(['status' => Plant::STATUS_BELUM]));

                            Notification::make()
                                ->title("{$jumlah} tanaman ditandai belum ditanam")
                                ->success()
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
