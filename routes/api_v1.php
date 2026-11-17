<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\UserReviewsController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    Route::apiResource('reviews', ReviewController::class)->only(['index', 'show', 'store', 'destroy']);

    // PUT replaces the whole review (our own method name: replace)
    Route::put('reviews/{review}', [ReviewController::class, 'replace']);

    // PATCH updates only the fields that were sent
    Route::patch('reviews/{review}', [ReviewController::class, 'update']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);
    Route::apiResource('users', UserController::class)->except(['update']);
    Route::put('users/{user}', [UserController::class, 'replace']);
    Route::patch('users/{user}', [UserController::class, 'update']);

    Route::apiResource('users.reviews', UserReviewsController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped(); // the review must belong to the user in the URL (otherwise 404)

    // PUT replaces the whole review
    Route::put('users/{user}/reviews/{review}', [UserReviewsController::class, 'replace'])
        ->scopeBindings();

    // PATCH updates only the fields that were sent
    Route::patch('users/{user}/reviews/{review}', [UserReviewsController::class, 'update'])
        ->scopeBindings();
});
