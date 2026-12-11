<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web / SPA Fallback Routes
|--------------------------------------------------------------------------
|
| All UI views live in the Vue 3 SPA (`frontend/`). If a built SPA entry
| (`public/index.html`) is present, serve it for non-API routes; otherwise
| return a JSON status response so the backend operates cleanly as an API.
|
*/

Route::get('/{any?}', function () {
    $spaIndex = public_path('index.html');

    if (is_file($spaIndex)) {
        return response()->file($spaIndex);
    }

    return response()->json([
        'name' => config('app.name', 'Expedient'),
        'status' => 'ok',
        'frontend' => 'vue',
    ]);
})->where('any', '^(?!api(?:/|$)|storage(?:/|$)|up(?:/|$)).*')->name('spa.fallback');
