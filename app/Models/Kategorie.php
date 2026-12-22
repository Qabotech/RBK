<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategorie extends Model
{
    protected $table = 'kategorien';

    protected $fillable = ['name', 'slug', 'icon', 'sortierung'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function laeden(): HasMany
    {
        return $this->hasMany(Laden::class, 'kategorie_id');
    }
}
