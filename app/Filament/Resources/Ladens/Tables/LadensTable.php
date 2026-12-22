<?php

namespace App\Filament\Resources\Ladens\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LadensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['kategorie', 'ort'])->mitBewertungsStatistik())
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('titelbild_url')
                    ->label('')
                    ->circular()
                    ->imageSize(40),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->ort ? "{$record->ort->plz} {$record->ort->name}" : null),
                TextColumn::make('kategorie.name')
                    ->label('Kategorie')
                    ->badge()
                    ->sortable(),
                TextColumn::make('halal_bewertung')
                    ->label('Halal (unsere)')
                    ->numeric(1)
                    ->icon('heroicon-o-moon')
                    ->color(fn ($state) => match (true) {
                        $state === null => 'gray',
                        $state >= 4 => 'success',
                        $state >= 2.5 => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),
                TextColumn::make('community_halal')
                    ->label('Halal (Kunden)')
                    ->numeric(1)
                    ->placeholder('–')
                    ->sortable(),
                TextColumn::make('kunden_sterne')
                    ->label('Sterne')
                    ->numeric(1)
                    ->icon('heroicon-o-star')
                    ->placeholder('–')
                    ->description(fn ($record) => $record->bewertungen_count.' Bewertungen')
                    ->sortable(),
                IconColumn::make('halal_zertifiziert')
                    ->label('Zertifiziert')
                    ->boolean(),
                IconColumn::make('ist_demo')
                    ->label('Demo')
                    ->boolean()
                    ->trueColor('warning')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('geprueft_am')
                    ->label('Geprüft')
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Geändert')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('kategorie')
                    ->relationship('kategorie', 'name')
                    ->preload(),
                SelectFilter::make('ort')
                    ->relationship('ort', 'name')
                    ->preload(),
                TernaryFilter::make('halal_zertifiziert')->label('Zertifiziert'),
                TernaryFilter::make('ist_demo')->label('Demo-Eintrag'),
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
                ActionGroup::make([
                Action::make('ansehen')
                    ->label('Ansehen')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn ($record) => url('/Category?laden='.$record->slug), shouldOpenInNewTab: true),
                \Filament\Actions\DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
