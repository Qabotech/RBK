<?php

use App\Http\Controllers\Api\BewertungController;
use App\Http\Controllers\Api\KategorieController;
use App\Http\Controllers\Api\LadenController;
use App\Http\Controllers\Api\OrtController;
use Illuminate\Support\Facades\Route;

Route::get('/kategorien', [KategorieController::class, 'index']);
Route::get('/orte', [OrtController::class, 'index']);
Route::get('/laeden', [LadenController::class, 'index']);
Route::get('/laeden/{slug}', [LadenController::class, 'show']);
Route::post('/laeden/{slug}/bewertungen', [BewertungController::class, 'store'])
    ->middleware('throttle:bewertungen');
