<?php

use App\Src\Provider\Presentation\Http\Controllers\ProviderController;
use Illuminate\Support\Facades\Route;

Route::prefix('providers')->name('providers.')->group(function () {
    Route::get('/', [ProviderController::class, 'index'])->name('index');
    Route::get('/create', [ProviderController::class, 'create'])->name('create');
    Route::post('/', [ProviderController::class, 'store'])->name('store');
    Route::get('/{ca_provider}', [ProviderController::class, 'show'])->name('show');
    Route::get('/{ca_provider}/edit', [ProviderController::class, 'edit'])->name('edit');
    Route::put('/{ca_provider}', [ProviderController::class, 'update'])->name('update');
    Route::delete('/{ca_provider}', [ProviderController::class, 'destroy'])->name('destroy');
});
