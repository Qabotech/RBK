<?php

namespace App\Filament\Resources\Orts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('plz')
                    ->required(),
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
