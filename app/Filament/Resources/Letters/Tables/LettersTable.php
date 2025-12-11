<?php

namespace App\Filament\Resources\Letters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LettersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Jenis Surat'),
                TextColumn::make('name')
                    ->label('Nama'),

                TextColumn::make('nik_decrypted')
                    ->label('NIK')
                    ->searchable(),

                TextColumn::make('phone_decrypted')->label('Nomor HP')
                    ->label('No. HP'),

                TextColumn::make('alamat_decrypted')->label('Alamat')
                    ->label('Alamat')
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])

            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
