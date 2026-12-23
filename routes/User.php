<?php

use App\Http\Controllers\Api\User\FavoriteController;
use App\Http\Controllers\Api\User\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')
    ->name('user.')
    ->group(function () {

        // Profile
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [ProfileController::class, 'show'])->name('show');
            Route::put('/', [ProfileController::class, 'update'])->name('update');
            Route::post('/password', [ProfileController::class, 'changePassword'])->name('password');
            Route::post('/language', [ProfileController::class, 'changeLanguage'])->name('language');
            Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])->name('avatar');
        });

        // Books

        // Categories

        // Authors

        // Favorites
        Route::prefix('favorites')->name('favorites.')->group(function () {
            Route::get('/', [FavoriteController::class, 'index'])->name('index');
            Route::post('/', [FavoriteController::class, 'store'])->name('store');
            Route::delete('/{favorite}', [FavoriteController::class, 'destroy'])->name('destroy');
        });

        // Loans

        // Payments

        // Notifications

        // Reports

    });