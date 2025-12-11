<?php

namespace App\Filament\Resources\Penduduks\Pages;

use App\Filament\Resources\Penduduks\PendudukResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PendudukImport;

class ListPenduduks extends ListRecords
{
    protected static string $resource = PendudukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            Actions\Action::make('import')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    Forms\Components\FileUpload::make('file')
                        ->label('Upload File Excel')
                        ->required()
                        ->disk('public')
                        ->directory('imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                        ]),
                ])
                ->action(function (array $data) {
                    $relativePath = $data['file'];
                    $filePath = Storage::disk('public')->path($relativePath);

                    // 🔹 Cek apakah file ada
                    if (!Storage::disk('public')->exists($relativePath)) {
                        Notification::make()
                            ->title('Gagal Import')
                            ->body('File tidak ditemukan di storage.')
                            ->danger()
                            ->send();
                        return;
                    }

                    // 🔹 Jalankan proses import
                    $import = new PendudukImport();
                    Excel::import($import, $filePath);

                    // 🔹 Ambil hasil dari summary
                    $message = nl2br($import->getSummaryMessage());

                    // 🔹 Tampilkan notifikasi utama
                    Notification::make()
                        ->title('Import Selesai')
                        ->body($message)
                        ->success()
                        ->send();

                    // 🔹 Jika ada duplikat, tampilkan notifikasi kuning
                    if ($import->duplicates > 0) {
                        Notification::make()
                            ->title('Data Duplikat Ditemukan')
                            ->body("Ada {$import->duplicates} data yang sudah ada dan dilewati.")
                            ->warning()
                            ->send();
                    }

                    // 🔹 Jika ada error, tampilkan notifikasi merah
                    if ($import->errors > 0) {
                        Notification::make()
                            ->title('Beberapa Data Gagal Diimport')
                            ->body("Sebanyak {$import->errors} baris gagal diimport karena kesalahan format atau data.")
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
