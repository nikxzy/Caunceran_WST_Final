<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\UserProductsController;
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

    // GET /products (list) and GET /products/{product} (one product)
   // GET /products (list), GET /products/{product} (one product), POST /products (create)
// GET /products (list), GET /products/{product} (one product), POST /products (create), DELETE /products/{product}
Route::apiResource('products', ProductController::class)->only(['index', 'show', 'store', 'destroy']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

    // Products of one user: GET /users/{user}/products
    Route::apiResource('users.products', UserProductsController::class)->only(['index']);

    // PUT replaces the whole product (our own method name: replace)
Route::put('products/{product}', [ProductController::class, 'replace']);

// PATCH updates only the fields that were sent
Route::patch('products/{product}', [ProductController::class, 'update']);
});