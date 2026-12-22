<?php

namespace App\Filament\Resources\Orts;

use App\Filament\Resources\Orts\Pages\CreateOrt;
use App\Filament\Resources\Orts\Pages\EditOrt;
use App\Filament\Resources\Orts\Pages\ListOrts;
use App\Filament\Resources\Orts\Schemas\OrtForm;
use App\Filament\Resources\Orts\Tables\OrtsTable;
use App\Models\Ort;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrtResource extends Resource
{
    protected static ?string $model = Ort::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $slug = 'orte';

    protected static ?string $modelLabel = 'Ort';

    protected static ?string $pluralModelLabel = 'Orte';

    protected static string|\UnitEnum|null $navigationGroup = 'Verzeichnis';

    protected static ?int $navigationSort = 3;


    public static function form(Schema $schema): Schema
    {
        return OrtForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrtsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrts::route('/'),
            'create' => CreateOrt::route('/create'),
            'edit' => EditOrt::route('/{record}/edit'),
        ];
    }
}
