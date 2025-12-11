<?php

namespace App\Filament\Resources\Penduduks\Schemas;

use App\Models\Keluarga;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Helpers\AesService;

class PendudukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Dropdown Nomor KK (hasil dekripsi)
                Select::make('keluarga_id')
                    ->label('Nomor KK')
                    ->options(function () {
                        return Keluarga::all()->mapWithKeys(function ($keluarga) {
                            try {
                                $decoded = AesService::decryptValue($keluarga->kode_keluarga);
                                $label = $decoded;
                                if (!empty($keluarga->nama_kepala_keluarga)) {
                                    $label .= ' — ' . $keluarga->nama_kepala_keluarga;
                                }
                                return [$keluarga->id => $label];
                            } catch (\Exception $e) {
                                return [$keluarga->id => '(data tidak valid)'];
                            }
                        });
                    })
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($state) {
                            Notification::make()
                                ->title('Nomor KK dipilih')
                                ->body('Data keluarga berhasil dimuat. Silakan isi data penduduk.')
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Nomor KK belum dipilih')
                                ->body('Silakan pilih nomor KK terlebih dahulu.')
                                ->danger()
                                ->send();
                        }
                    }),

                // Form lainnya muncul hanya jika keluarga_id sudah dipilih
                TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->numeric()
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required()
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                Select::make('jenis_kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->required()
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('hubungan')
                    ->label('Hubungan Dalam Keluarga')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('usia')
                    ->numeric()
                    ->label('Usia')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('status')
                    ->label('Status Perkawinan')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('agama')
                    ->label('Agama')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('golongan_darah')
                    ->label('Golongan Darah')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('kewarganegaraan')
                    ->default('Indonesia')
                    ->label('Kewarganegaraan')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('etnis_suku')
                    ->label('Etnis / Suku')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('pendidikan')
                    ->label('Pendidikan')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),

                TextInput::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->visible(fn(Get $get) => filled($get('keluarga_id'))),
            ]);
    }
}
