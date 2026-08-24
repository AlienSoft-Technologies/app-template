<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\OrganisationController;
use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Issue an API token from credentials (public). The legacy tokens route is
    // retained for existing clients; login is the preferred public name.
    Route::post('login', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('api.login');
    Route::post('tokens', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('api.tokens.store');

    Route::middleware('auth:sanctum')->group(function () {
        // Keep the original token routes as backwards-compatible aliases.
        Route::delete('logout', [AuthController::class, 'destroy'])->name('api.logout');
        Route::delete('logout-all', [AuthController::class, 'destroyAll'])->name('api.logout-all');
        Route::delete('tokens', [AuthController::class, 'destroy'])->name('api.tokens.destroy');

        Route::get('profile', [ProfileController::class, 'show'])->name('api.profile');
        Route::get('user', [ProfileController::class, 'show'])->name('api.user');

        Route::get('organisations', [OrganisationController::class, 'index'])->name('api.organisations.index');
    });
});
