<?php

namespace App\Filament\Resources\Ladens\Pages;

use App\Filament\Resources\Ladens\LadenResource;
use App\Filament\Resources\Ladens\Schemas\LadenForm;
use Filament\Resources\Pages\CreateRecord;

class CreateLaden extends CreateRecord
{
    protected static string $resource = LadenResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return LadenForm::kriterienZuObjekt($data);
    }
}
