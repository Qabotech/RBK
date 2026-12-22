<?php

namespace App\Filament\Resources\Orts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrtsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('plz')->label('PLZ')->searchable()->sortable(),
                TextColumn::make('name')->label('Ort')->searchable()->sortable(),
                TextColumn::make('laeden_count')->label('Läden')->counts('laeden')->sortable(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
