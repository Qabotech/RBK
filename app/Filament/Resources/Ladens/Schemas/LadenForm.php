<?php

namespace App\Filament\Resources\Ladens\Schemas;

use App\Models\Laden;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LadenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Allgemein')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                                if ($operation === 'create' || blank($get('slug'))) {
                                    $set('slug', Str::slug($state ?? ''));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('URL-Kürzel')
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Wird in der Adresse verwendet, z. B. /Category?laden=mein-laden'),
                        Select::make('kategorie_id')
                            ->label('Kategorie')
                            ->relationship('kategorie', 'name')
                            ->required()
                            ->preload()
                            ->searchable(),
                        Select::make('besiter_id')
                            ->label('Inhaber (intern)')
                            ->relationship('besitzer', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([TextInput::make('name')->required()]),
                        TextInput::make('strasse')
                            ->label('Straße & Hausnummer')
                            ->maxLength(255),
                        Select::make('ort_id')
                            ->label('Ort')
                            ->relationship('ort', 'name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->plz} {$record->name}")
                            ->searchable(['plz', 'name'])
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('plz')->label('PLZ')->required()->maxLength(10),
                                TextInput::make('name')->label('Ort')->required(),
                            ]),
                        Textarea::make('beschreibung')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Halal-Bewertung')
                    ->description('Unsere eigene Einschätzung (Monde, 0–5)')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('halal_bewertung')
                            ->label('Bewertung (0–5)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.1)
                            ->suffixIcon('heroicon-o-moon'),
                        Toggle::make('halal_zertifiziert')
                            ->label('Halal-zertifiziert')
                            ->live(),
                        TextInput::make('zertifizierer')
                            ->label('Zertifizierungsstelle')
                            ->visible(fn (Get $get) => $get('halal_zertifiziert'))
                            ->required(fn (Get $get) => $get('halal_zertifiziert')),
                        DatePicker::make('geprueft_am')
                            ->label('Zuletzt geprüft am')
                            ->native(false)
                            ->displayFormat('d.m.Y'),
                        CheckboxList::make('halal_kriterien')
                            ->label('Erfüllte Kriterien')
                            ->options(Laden::HALAL_KRITERIEN)
                            // DB stores {"key": true|false}; converted in LadenForm::kriterienZuListe / kriterienZuObjekt
                            ->columns(1),
                        Toggle::make('ist_demo')
                            ->label('Demo-Eintrag (fiktiv)')
                            ->helperText('Wird beim erneuten Ausführen des Demo-Seeders gelöscht.'),
                    ]),

                Section::make('Kontakt & Bilder')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('telefon')->tel()->maxLength(50),
                        TextInput::make('website')->url()->maxLength(255),
                        TextInput::make('titelbild_url')
                            ->label('Titelbild (URL)')
                            ->url()
                            ->columnSpanFull(),
                        Repeater::make('bilder')
                            ->label('Galerie')
                            ->relationship()
                            ->orderColumn('sortierung')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state) => $state['alt'] ?? $state['url'] ?? null)
                            ->schema([
                                TextInput::make('url')->label('Bild-URL')->url()->required(),
                                TextInput::make('alt')->label('Beschreibung'),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->defaultItems(0),
                    ]),
            ]);
    }

    /** DB format {"key": bool} -> list of checked keys for the form. */
    public static function kriterienZuListe(array $data): array
    {
        $k = (array) ($data['halal_kriterien'] ?? []);
        $data['halal_kriterien'] = array_is_list($k) ? $k : array_keys(array_filter($k));

        return $data;
    }

    /** List of checked keys from the form -> DB format with every criterion as true/false. */
    public static function kriterienZuObjekt(array $data): array
    {
        $checked = (array) ($data['halal_kriterien'] ?? []);
        $data['halal_kriterien'] = collect(Laden::HALAL_KRITERIEN)
            ->map(fn ($label, $key) => in_array($key, $checked, true))
            ->all();

        return $data;
    }
}
