<?php

namespace App\Filament\Resources\Ladens\Pages;

use App\Filament\Resources\Ladens\LadenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLadens extends ListRecords
{
    protected static string $resource = LadenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
