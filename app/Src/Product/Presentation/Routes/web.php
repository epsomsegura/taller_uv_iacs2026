<?php

use App\Src\Product\Presentation\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{ca_product}', [ProductController::class, 'show'])->name('show');
    Route::get('/{ca_product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{ca_product}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{ca_product}', [ProductController::class, 'destroy'])->name('destroy');
});
