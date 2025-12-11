<?php

namespace App\Filament\Resources\Keluargas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KeluargaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_keluarga')
                    ->required(),
                TextInput::make('nama_kepala_keluarga')
                    ->required(),
                TextInput::make('rw')
                    ->default(null),
                TextInput::make('rt')
                    ->default(null),
                TextInput::make('dusun')
                    ->default(null),
                TextInput::make('alamat')
                    ->default(null),
            ]);
    }
}
