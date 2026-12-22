<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** An image of a business. */
class Bilder extends Model
{
    protected $fillable = ['laden_id', 'url', 'alt', 'sortierung'];

    public function laden(): BelongsTo
    {
        return $this->belongsTo(Laden::class, 'laden_id');
    }
}
