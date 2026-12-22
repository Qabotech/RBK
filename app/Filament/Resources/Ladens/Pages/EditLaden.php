<?php

namespace App\Filament\Resources\Ladens\Pages;

use App\Filament\Resources\Ladens\LadenResource;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\Ladens\Schemas\LadenForm;
use Filament\Resources\Pages\EditRecord;

class EditLaden extends EditRecord
{
    protected static string $resource = LadenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return LadenForm::kriterienZuListe($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return LadenForm::kriterienZuObjekt($data);
    }
}
