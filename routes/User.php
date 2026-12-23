<?php

use App\Http\Controllers\Api\User\BookController;
use App\Http\Controllers\Api\User\FavoriteController;
use App\Http\Controllers\Api\User\ProfileController;
use App\Http\Controllers\Api\User\CategoryController;
use App\Http\Controllers\Api\User\AuthorController;
use App\Http\Controllers\Api\User\LoanController;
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
        Route::prefix('books')->name('books.')->group(function () {
            Route::get('/', [BookController::class, 'index'])->name('index');
            Route::get('/{book}', [BookController::class, 'show'])->name('show');
        });

        // Categories
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
        });

        // Authors
        Route::prefix('authors')->name('authors.')->group(function () {
            Route::get('/', [AuthorController::class, 'index'])->name('index');
            Route::get('/{author}', [AuthorController::class, 'show'])->name('show');
        });

        // Favorites
        Route::prefix('favorites')->name('favorites.')->group(function () {
            Route::get('/', [FavoriteController::class, 'index'])->name('index');
            Route::post('/', [FavoriteController::class, 'store'])->name('store');
            Route::delete('/{favorite}', [FavoriteController::class, 'destroy'])->name('destroy');
        });

        // Loans
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/', [LoanController::class, 'index'])->name('index');
            Route::post('/', [LoanController::class, 'store'])->name('store');
            Route::get('/{loan}', [LoanController::class, 'show'])->name('show');
            Route::patch('/{loan}/receive', [LoanController::class, 'receive'])->name('receive');
        });

        // Payments

        // Notifications

        // Reports

    });