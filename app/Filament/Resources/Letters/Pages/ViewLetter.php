<?php

namespace App\Filament\Resources\Letters\Pages;

use Illuminate\Support\Arr;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Letters\LetterResource;

class ViewLetter extends ViewRecord
{
    protected static string $resource = LetterResource::class;

    public function getHeading(): string
    {
        return "Detail Pengajuan Surat";
    }

    public function getView(): string
    {
        return 'filament.letters.view-letter';
    }

}
