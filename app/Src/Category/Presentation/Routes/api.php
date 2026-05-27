<?php

use App\Src\Category\Presentation\Http\Controllers\Api\CategoryApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryApiController::class)->parameters([
    'categories' => 'ca_category',
]);
