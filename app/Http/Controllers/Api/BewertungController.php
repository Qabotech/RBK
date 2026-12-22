<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBewertungRequest;
use App\Http\Resources\BewertungResource;
use App\Models\Laden;

class BewertungController extends Controller
{
    /** POST /api/laeden/{slug}/bewertungen */
    public function store(StoreBewertungRequest $request, string $slug)
    {
        $laden = Laden::where('slug', $slug)->firstOrFail();

        $bewertung = $laden->bewertungen()->create([
            ...$request->safe()->only(['name', 'sterne', 'halal_sterne', 'kommentar']),
            'freigegeben' => (bool) config('rbk.bewertungen_sofort_freigeben', true),
            'ip_hash' => hash('sha256', $request->ip().config('app.key')),
        ]);

        return BewertungResource::make($bewertung)->response()->setStatusCode(201);
    }
}
