<?php

namespace App\Filament\Resources\Ladens;

use App\Filament\Resources\Ladens\Pages\CreateLaden;
use App\Filament\Resources\Ladens\Pages\EditLaden;
use App\Filament\Resources\Ladens\Pages\ListLadens;
use App\Filament\Resources\Ladens\Schemas\LadenForm;
use App\Filament\Resources\Ladens\Tables\LadensTable;
use App\Models\Laden;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LadenResource extends Resource
{
    protected static ?string $model = Laden::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $slug = 'laeden';

    protected static ?string $modelLabel = 'Laden';

    protected static ?string $pluralModelLabel = 'Läden';

    protected static string|\UnitEnum|null $navigationGroup = 'Verzeichnis';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';


    public static function form(Schema $schema): Schema
    {
        return LadenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LadensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\BewertungenRelationManager::class,
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'strasse', 'beschreibung'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLadens::route('/'),
            'create' => CreateLaden::route('/create'),
            'edit' => EditLaden::route('/{record}/edit'),
        ];
    }
}
