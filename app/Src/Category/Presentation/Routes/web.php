<?php

use App\Src\Category\Presentation\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/create', [CategoryController::class, 'create'])->name('create');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{ca_category}', [CategoryController::class, 'show'])->name('show');
    Route::get('/{ca_category}/edit', [CategoryController::class, 'edit'])->name('edit');
    Route::put('/{ca_category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{ca_category}', [CategoryController::class, 'destroy'])->name('destroy');
});
