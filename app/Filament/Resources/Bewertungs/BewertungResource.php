<?php

namespace App\Filament\Resources\Bewertungs;

use App\Filament\Resources\Bewertungs\Pages\CreateBewertung;
use App\Filament\Resources\Bewertungs\Pages\EditBewertung;
use App\Filament\Resources\Bewertungs\Pages\ListBewertungs;
use App\Filament\Resources\Bewertungs\Schemas\BewertungForm;
use App\Filament\Resources\Bewertungs\Tables\BewertungsTable;
use App\Models\Bewertung;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BewertungResource extends Resource
{
    protected static ?string $model = Bewertung::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $slug = 'bewertungen';

    protected static ?string $modelLabel = 'Bewertung';

    protected static ?string $pluralModelLabel = 'Bewertungen';

    protected static string|\UnitEnum|null $navigationGroup = 'Moderation';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $offen = \App\Models\Bewertung::where('freigegeben', false)->count();

        return $offen > 0 ? (string) $offen : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Warten auf Freigabe';
    }


    public static function form(Schema $schema): Schema
    {
        return BewertungForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BewertungsTable::configure($table);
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
            'index' => ListBewertungs::route('/'),
            'create' => CreateBewertung::route('/create'),
            'edit' => EditBewertung::route('/{record}/edit'),
        ];
    }
}
