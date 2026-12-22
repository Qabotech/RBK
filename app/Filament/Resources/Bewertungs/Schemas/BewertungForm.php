<?php

namespace App\Filament\Resources\Bewertungs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BewertungForm
{
    public static function configure(Schema $schema, bool $mitLaden = true): Schema
    {
        return $schema
            ->columns(2)
            ->components(array_values(array_filter([
                $mitLaden ? Select::make('laden_id')
                    ->label('Laden')
                    ->relationship('laden', 'name')
                    ->searchable()
                    ->preload()
                    ->required() : null,
                TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(80),
                Select::make('sterne')
                    ->label('Kundenbewertung')
                    ->options(array_combine(range(1, 5), array_map(fn ($n) => str_repeat('★', $n), range(1, 5))))
                    ->required(),
                Select::make('halal_sterne')
                    ->label('Halal-Bewertung')
                    ->options(array_combine(range(1, 5), array_map(fn ($n) => "{$n} / 5", range(1, 5))))
                    ->required(),
                Textarea::make('kommentar')
                    ->rows(4)
                    ->maxLength(2000)
                    ->columnSpanFull(),
                Toggle::make('freigegeben')
                    ->label('Öffentlich sichtbar')
                    ->default(true),
            ])));
    }
}
