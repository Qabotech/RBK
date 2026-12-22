<?php

namespace App\Filament\Resources\Bewertungs\Pages;

use App\Filament\Resources\Bewertungs\BewertungResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBewertung extends EditRecord
{
    protected static string $resource = BewertungResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
