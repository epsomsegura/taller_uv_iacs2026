<?php

use App\Src\Provider\Presentation\Http\Controllers\Api\ProviderApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('providers', ProviderApiController::class)->parameters([
    'providers' => 'ca_provider',
]);
