<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

    // Rutas de recursos
    Route::resource('providers', ProviderController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    // Clean Architecture Routes
    Route::prefix('clean-architecture')->name('ca.')->group(function () {
        require __DIR__.'/../app/Src/Provider/Presentation/Routes/web.php';
        require __DIR__.'/../app/Src/Category/Presentation/Routes/web.php';
        require __DIR__.'/../app/Src/Product/Presentation/Routes/web.php';
    });
});
