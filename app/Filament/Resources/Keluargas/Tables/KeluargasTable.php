<?php

namespace App\Filament\Resources\Keluargas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KeluargasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_keluarga')
                    ->label('No KK')
                    ->formatStateUsing(fn($record) => \App\Helpers\AesService::decryptValue($record->kode_keluarga ?? ''))
                    ->searchable('kode_keluarga_search')
                    ->sortable(),

                TextColumn::make('nama_kepala_keluarga')
                    ->searchable(),
                TextColumn::make('rw')
                    ->searchable(),
                TextColumn::make('rt')
                    ->searchable(),
                TextColumn::make('dusun')
                    ->searchable(),
                TextColumn::make('alamat')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
