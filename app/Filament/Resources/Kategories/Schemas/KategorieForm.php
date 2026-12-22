<?php

namespace App\Filament\Resources\Kategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class KategorieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(100)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create'
                        ? $set('slug', Str::slug($state ?? '')) : null),
                TextInput::make('slug')
                    ->label('URL-Kürzel')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true),
                TextInput::make('icon')
                    ->label('Icon (Font Awesome)')
                    ->placeholder('fa-utensils')
                    ->helperText('Name eines Font-Awesome-Icons, siehe fontawesome.com/icons'),
                TextInput::make('sortierung')
                    ->label('Reihenfolge')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
