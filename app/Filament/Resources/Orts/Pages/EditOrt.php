<?php

namespace App\Filament\Resources\Orts\Pages;

use App\Filament\Resources\Orts\OrtResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrt extends EditRecord
{
    protected static string $resource = OrtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
