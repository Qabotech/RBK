<?php

namespace App\Filament\Resources\Bewertungs\Pages;

use App\Filament\Resources\Bewertungs\BewertungResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBewertungs extends ListRecords
{
    protected static string $resource = BewertungResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
