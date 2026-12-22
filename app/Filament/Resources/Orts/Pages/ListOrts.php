<?php

namespace App\Filament\Resources\Orts\Pages;

use App\Filament\Resources\Orts\OrtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrts extends ListRecords
{
    protected static string $resource = OrtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
