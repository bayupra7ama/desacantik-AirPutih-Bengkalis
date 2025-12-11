<?php

namespace App\Filament\Resources\Letters\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LetterInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('type'),
                TextEntry::make('name'),
                TextEntry::make('nik_decrypted')->label('NIK'),


                TextEntry::make('phone_decrypted')->label('Nomor HP'),
                TextEntry::make('tempat_lahir'),
                TextEntry::make('tanggal_lahir')
                    ->date(),
                TextEntry::make('jenis_kelamin'),
                TextEntry::make('agama'),
                TextEntry::make('status'),
                TextEntry::make('pekerjaan'),
                TextEntry::make('status_surat'),

            ]);
    }
}
