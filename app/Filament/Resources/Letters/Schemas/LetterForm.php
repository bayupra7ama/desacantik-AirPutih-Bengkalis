<?php

namespace App\Filament\Resources\Letters\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LetterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->options(['sktm' => 'Sktm', 'domisili' => 'Domisili', 'pengantar_ktpkk' => 'Pengantar ktpkk'])
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('nik')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('tempat_lahir')
                    ->default(null),
                DatePicker::make('tanggal_lahir'),
                Select::make('jenis_kelamin')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->default(null),
                TextInput::make('agama')
                    ->default(null),
                TextInput::make('status')
                    ->default(null),
                TextInput::make('pekerjaan')
                    ->default(null),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('details')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('signature')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status_surat')
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
