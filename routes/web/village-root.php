<?php

use App\Http\Controllers\LegacyVillageRedirectController;
use App\Http\Controllers\PublicVillageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public village URLs (loaded last so /{slug} never shadows other routes)
|--------------------------------------------------------------------------
*/

// Legacy /village/{slug}/... -> 301/308 redirect to /{slug}/...
Route::match(['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE'], '/village/{slug}/{any?}', [LegacyVillageRedirectController::class, 'redirect'])
    ->where('slug', '[a-zA-Z0-9\-]+')
    ->where('any', '.*');

// Village profile page: https://chegeniroosta.ir/{slug}
Route::get('/{slug}', [PublicVillageController::class, 'show'])
    ->where('slug', '[a-zA-Z0-9\-]+')
    ->name('public.village.show');
