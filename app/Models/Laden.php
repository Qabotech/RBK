<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A business ("Laden") listed on the site with its halal assessment.
 */
class Laden extends Model
{
    use HasFactory;

    /** Halal criteria a business can meet, with their German labels. */
    public const HALAL_KRITERIEN = [
        'halal_fleisch' => 'Halal-geschlachtetes Fleisch',
        'kein_schwein' => 'Kein Schweinefleisch',
        'kein_alkohol' => 'Kein Alkohol',
        'getrennte_zubereitung' => 'Getrennte Zubereitung',
        'zutaten_transparent' => 'Zutaten offen gelegt',
        'gebetsraum' => 'Gebetsraum vorhanden',
    ];

    protected $fillable = [
        'name', 'slug', 'kategorie_id', 'ort_id', 'besiter_id', 'strasse', 'beschreibung',
        'telefon', 'website', 'titelbild_url', 'halal_bewertung', 'halal_zertifiziert',
        'zertifizierer', 'halal_kriterien', 'geprueft_am', 'ist_demo',
    ];

    protected function casts(): array
    {
        return [
            'halal_bewertung' => 'float',
            'halal_zertifiziert' => 'boolean',
            'halal_kriterien' => 'array',
            'geprueft_am' => 'date',
            'ist_demo' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function kategorie(): BelongsTo
    {
        return $this->belongsTo(Kategorie::class, 'kategorie_id');
    }

    public function ort(): BelongsTo
    {
        return $this->belongsTo(Ort::class, 'ort_id');
    }

    public function besitzer(): BelongsTo
    {
        return $this->belongsTo(Besitzer::class, 'besiter_id');
    }

    public function bilder(): HasMany
    {
        return $this->hasMany(Bilder::class, 'laden_id')->orderBy('sortierung');
    }

    public function bewertungen(): HasMany
    {
        return $this->hasMany(Bewertung::class, 'laden_id');
    }

    public function freigegebeneBewertungen(): HasMany
    {
        return $this->bewertungen()->where('freigegeben', true)->latest();
    }

    /** Adds bewertungen_count, kunden_sterne and community_halal aggregates. */
    public function scopeMitBewertungsStatistik(Builder $query): Builder
    {
        $nurFreigegeben = fn ($q) => $q->where('freigegeben', true);

        return $query
            ->withCount(['bewertungen' => $nurFreigegeben])
            ->withAvg(['bewertungen as kunden_sterne' => $nurFreigegeben], 'sterne')
            ->withAvg(['bewertungen as community_halal' => $nurFreigegeben], 'halal_sterne');
    }
}
