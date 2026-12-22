<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A customer review: a general star rating plus how halal the customer thinks the business is. */
class Bewertung extends Model
{
    protected $table = 'bewertungen';

    protected $fillable = ['laden_id', 'name', 'sterne', 'halal_sterne', 'kommentar', 'freigegeben', 'ip_hash'];

    protected $hidden = ['ip_hash'];

    protected function casts(): array
    {
        return [
            'sterne' => 'integer',
            'halal_sterne' => 'integer',
            'freigegeben' => 'boolean',
        ];
    }

    public function laden(): BelongsTo
    {
        return $this->belongsTo(Laden::class, 'laden_id');
    }
}
