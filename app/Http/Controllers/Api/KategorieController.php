<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KategorieResource;
use App\Models\Kategorie;

class KategorieController extends Controller
{
    public function index()
    {
        return KategorieResource::collection(
            Kategorie::withCount('laeden')->orderBy('sortierung')->orderBy('name')->get()
        );
    }
}
