<?php

namespace App\Filament\Resources\Kategories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sortierung')
            ->reorderable('sortierung')
            ->columns([
                TextColumn::make('name')->searchable()->weight('bold'),
                TextColumn::make('slug')->label('URL-Kürzel')->color('gray'),
                TextColumn::make('icon')->color('gray'),
                TextColumn::make('laeden_count')->label('Läden')->counts('laeden')->sortable(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
