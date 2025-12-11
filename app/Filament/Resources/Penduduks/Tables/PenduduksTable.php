<?php

namespace App\Filament\Resources\Penduduks\Tables;

use Filament\Tables\Table;
use App\Helpers\AesService;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class PenduduksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('keluarga.kode_keluarga')
                    ->label('No KK')
                    ->getStateUsing(fn($record) => AesService::decryptValue($record->keluarga->kode_keluarga))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('keluarga', function ($q) use ($search) {
                            $q->where('kode_keluarga_search', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(),

                TextColumn::make('nik')
                    ->label('NIK')
                    ->getStateUsing(fn($record) => AesService::decryptValue($record->nik))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('nik_search', 'like', "%{$search}%");
                    })
                    ->sortable(),


                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('jenis_kelamin'),
                TextColumn::make('hubungan')
                    ->searchable(),
                TextColumn::make('tempat_lahir')
                    ->searchable(),
                TextColumn::make('tanggal_lahir')
                    ->date()
                    ->sortable(),
                TextColumn::make('usia')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('agama')
                    ->searchable(),
                TextColumn::make('golongan_darah')
                    ->searchable(),
                TextColumn::make('kewarganegaraan')
                    ->searchable(),
                TextColumn::make('etnis_suku')
                    ->searchable(),
                TextColumn::make('pendidikan')
                    ->searchable(),
                TextColumn::make('pekerjaan')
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
