<?php

namespace App\Filament\Resources\Ladens\RelationManagers;

use App\Filament\Resources\Bewertungs\Schemas\BewertungForm;
use App\Filament\Resources\Bewertungs\Tables\BewertungsTable;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BewertungenRelationManager extends RelationManager
{
    protected static string $relationship = 'bewertungen';

    protected static ?string $title = 'Bewertungen';

    public function form(Schema $schema): Schema
    {
        return BewertungForm::configure($schema, mitLaden: false);
    }

    public function table(Table $table): Table
    {
        return BewertungsTable::configure($table, mitLaden: false)
            ->recordTitleAttribute('name')
            ->headerActions([CreateAction::make()->label('Bewertung hinzufügen')]);
    }
}
