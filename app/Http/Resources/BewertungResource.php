<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BewertungResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sterne' => $this->sterne,
            'halal_sterne' => $this->halal_sterne,
            'kommentar' => $this->kommentar,
            'datum' => $this->created_at?->toDateString(),
        ];
    }
}
