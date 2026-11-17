<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\UserProductsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UserController;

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

  
    Route::apiResource('products', ProductController::class)->only(['index', 'show', 'store', 'destroy']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);
    Route::apiResource('users', UserController::class)->except(['update']);
Route::put('users/{user}', [UserController::class, 'replace']);
Route::patch('users/{user}', [UserController::class, 'update']);

    Route::apiResource('users.products', UserProductsController::class)
    ->only(['index', 'store', 'destroy'])
    ->scoped(); // the product must belong to the user in the URL (otherwise 404)

    // PUT replaces the whole product (our own method name: replace)
Route::put('users/{user}/products/{product}', [UserProductsController::class, 'replace'])
    ->scopeBindings();

// PATCH updates only the fields that were sent
Route::patch('users/{user}/products/{product}', [UserProductsController::class, 'update'])
    ->scopeBindings();
});