<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LadenResource;
use App\Models\Laden;
use Illuminate\Http\Request;

class LadenController extends Controller
{
    /**
     * GET /api/laeden
     *  ?kategorie=restaurant  ?ort=1  ?q=text  ?zertifiziert=1  ?min_halal=3
     *  ?sort=halal|kunden|neu|name  ?per_page=12
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'kategorie' => ['nullable', 'string', 'max:60'],
            'ort' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:100'],
            'zertifiziert' => ['nullable', 'boolean'],
            'min_halal' => ['nullable', 'numeric', 'between:0,5'],
            'sort' => ['nullable', 'in:halal,kunden,neu,name'],
            'per_page' => ['nullable', 'integer', 'between:1,50'],
        ]);

        $query = Laden::query()
            ->with(['kategorie', 'ort'])
            ->mitBewertungsStatistik()
            ->when($data['kategorie'] ?? null, fn ($q, $slug) => $q->whereHas('kategorie', fn ($k) => $k->where('slug', $slug)))
            ->when($data['ort'] ?? null, fn ($q, $ort) => $q->where('ort_id', $ort))
            ->when($data['q'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('beschreibung', 'like', "%{$s}%")))
            ->when($request->boolean('zertifiziert'), fn ($q) => $q->where('halal_zertifiziert', true))
            ->when(isset($data['min_halal']), fn ($q) => $q->where('halal_bewertung', '>=', $data['min_halal']));

        match ($data['sort'] ?? 'halal') {
            'kunden' => $query->orderByDesc('kunden_sterne'),
            'neu' => $query->latest(),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('halal_bewertung')->orderByDesc('kunden_sterne'),
        };

        return LadenResource::collection(
            $query->paginate($data['per_page'] ?? 12)->withQueryString()
        );
    }

    /** GET /api/laeden/{slug} */
    public function show(string $slug)
    {
        $laden = Laden::where('slug', $slug)
            ->with(['kategorie', 'ort', 'bilder', 'freigegebeneBewertungen'])
            ->mitBewertungsStatistik()
            ->firstOrFail();

        return LadenResource::make($laden);
    }
}
