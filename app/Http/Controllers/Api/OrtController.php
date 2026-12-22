<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ort;

class OrtController extends Controller
{
    public function index()
    {
        return ['data' => Ort::withCount('laeden')->orderBy('name')->get(['id', 'plz', 'name'])];
    }
}
