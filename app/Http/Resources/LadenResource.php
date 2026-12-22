<?php

namespace App\Http\Resources;

use App\Models\Laden;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Laden */
class LadenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $kriterien = $this->halal_kriterien ?? [];

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'ist_demo' => $this->ist_demo,
            'kategorie' => KategorieResource::make($this->whenLoaded('kategorie')),
            'ort' => $this->whenLoaded('ort', fn () => $this->ort ? [
                'id' => $this->ort->id,
                'plz' => $this->ort->plz,
                'name' => $this->ort->name,
            ] : null),
            'adresse' => trim(collect([
                $this->strasse,
                $this->relationLoaded('ort') && $this->ort ? "{$this->ort->plz} {$this->ort->name}" : null,
            ])->filter()->join(', ')),
            'beschreibung' => $this->beschreibung,
            'titelbild' => $this->titelbild_url,
            'halal' => [
                // Our own assessment, 0–5 moons
                'bewertung' => $this->halal_bewertung,
                'zertifiziert' => $this->halal_zertifiziert,
                'zertifizierer' => $this->zertifizierer,
                'geprueft_am' => $this->geprueft_am?->toDateString(),
                'kriterien' => collect(Laden::HALAL_KRITERIEN)->map(fn ($label, $key) => [
                    'key' => $key,
                    'label' => $label,
                    'erfuellt' => (bool) ($kriterien[$key] ?? false),
                ])->values(),
                // Average of the customers' halal ratings
                'community' => $this->roundOrNull($this->community_halal),
            ],
            'kunden_sterne' => $this->roundOrNull($this->kunden_sterne),
            'bewertungen_anzahl' => (int) ($this->bewertungen_count ?? 0),

            // Detail-only fields
            'telefon' => $this->when($this->detail(), $this->telefon),
            'website' => $this->when($this->detail(), $this->website),
            'bilder' => $this->whenLoaded('bilder', fn () => $this->bilder->map(fn ($b) => [
                'url' => $b->url,
                'alt' => $b->alt ?? $this->name,
            ])),
            'bewertungen' => BewertungResource::collection($this->whenLoaded('freigegebeneBewertungen')),
        ];
    }

    private function detail(): bool
    {
        return $this->relationLoaded('bilder');
    }

    private function roundOrNull($value): ?float
    {
        return $value === null ? null : round((float) $value, 1);
    }
}
