<?php

use Illuminate\Support\Facades\Route;

// The website itself is the Vue app (served by Apache from public/index.html).
// Laravel only answers /api/*; anything that reaches it here goes back to the site.
Route::get('/', fn () => redirect()->away(config('app.url')));
