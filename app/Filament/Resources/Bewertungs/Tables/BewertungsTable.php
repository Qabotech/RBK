<?php

namespace App\Filament\Resources\Bewertungs\Tables;

use App\Models\Bewertung;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/** Moderation table for reviews, used by the review resource and on each business (without the business column). */
class BewertungsTable
{
    public static function configure(Table $table, bool $mitLaden = true): Table
    {
        return $table
            // reviews waiting for approval first, then newest
            ->defaultSort(fn (Builder $query) => $query->orderBy('freigegeben')->orderByDesc('created_at'))
            ->columns(array_values(array_filter([
                $mitLaden ? TextColumn::make('laden.name')
                    ->label('Laden')
                    ->searchable()
                    ->sortable()
                    ->url(fn (Bewertung $record) => $record->laden
                        ? \App\Filament\Resources\Ladens\LadenResource::getUrl('edit', ['record' => $record->laden])
                        : null) : null,
                TextColumn::make('name')
                    ->label('Von')
                    ->searchable()
                    ->description(fn (Bewertung $record) => $record->created_at?->format('d.m.Y H:i')),
                TextColumn::make('sterne')
                    ->label('Sterne')
                    ->formatStateUsing(fn (int $state) => str_repeat('★', $state).str_repeat('☆', 5 - $state))
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('halal_sterne')
                    ->label('Halal')
                    ->formatStateUsing(fn (int $state) => "{$state}/5")
                    ->icon('heroicon-o-moon')
                    ->color(fn (int $state) => $state >= 4 ? 'success' : ($state >= 3 ? 'warning' : 'danger'))
                    ->sortable(),
                TextColumn::make('kommentar')
                    ->label('Kommentar')
                    ->limit(45)
                    ->tooltip(fn (Bewertung $record) => $record->kommentar)
                    ->searchable(),
                ToggleColumn::make('freigegeben')
                    ->label('Sichtbar'),
                TextColumn::make('created_at')
                    ->label('Datum')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])))
            ->filters(array_values(array_filter([
                TernaryFilter::make('freigegeben')
                    ->label('Status')
                    ->placeholder('Alle')
                    ->trueLabel('Sichtbar')
                    ->falseLabel('Wartet auf Freigabe'),
                $mitLaden ? SelectFilter::make('laden')
                    ->relationship('laden', 'name')
                    ->searchable()
                    ->preload() : null,
                Filter::make('kritisch')
                    ->label('Halal ≤ 2')
                    ->query(fn (Builder $q) => $q->where('halal_sterne', '<=', 2)),
            ])))
            ->recordActions([
                ActionGroup::make([
                    Action::make('freigeben')
                        ->label('Freigeben')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->visible(fn (Bewertung $record) => ! $record->freigegeben)
                        ->action(fn (Bewertung $record) => $record->update(['freigegeben' => true])),
                    Action::make('verbergen')
                        ->label('Verbergen')
                        ->icon('heroicon-o-eye-slash')
                        ->visible(fn (Bewertung $record) => $record->freigegeben)
                        ->action(fn (Bewertung $record) => $record->update(['freigegeben' => false])),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('freigeben')
                        ->label('Freigeben')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records) {
                            $records->each->update(['freigegeben' => true]);
                            Notification::make()->title($records->count().' Bewertung(en) freigegeben')->success()->send();
                        }),
                    BulkAction::make('verbergen')
                        ->label('Verbergen')
                        ->icon('heroicon-o-eye-slash')
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records) {
                            $records->each->update(['freigegeben' => false]);
                            Notification::make()->title($records->count().' Bewertung(en) verborgen')->success()->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
