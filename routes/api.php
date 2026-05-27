<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProviderController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;

Route::prefix('v1')->name('api.')->group(function () {
    // Public Auth Route
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('providers', ProviderController::class);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('products', ProductController::class);

        // Clean Architecture API Routes
        Route::prefix('clean-architecture')->name('ca.')->group(function () {
            require __DIR__.'/../app/Src/Provider/Presentation/Routes/api.php';
            require __DIR__.'/../app/Src/Category/Presentation/Routes/api.php';
            require __DIR__.'/../app/Src/Product/Presentation/Routes/api.php';
        });
    });
});
