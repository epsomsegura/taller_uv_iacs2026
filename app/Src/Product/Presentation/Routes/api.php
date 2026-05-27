<?php

use App\Src\Product\Presentation\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductApiController::class)->parameters([
    'products' => 'ca_product',
]);
