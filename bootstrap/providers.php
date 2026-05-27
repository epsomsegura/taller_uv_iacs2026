<?php

use App\Providers\AppServiceProvider;
use App\Src\Provider\Infrastructure\Providers\ProviderServiceProvider;
use App\Src\Category\Infrastructure\Providers\CategoryServiceProvider;
use App\Src\Product\Infrastructure\Providers\ProductServiceProvider;

return [
    AppServiceProvider::class,
    ProviderServiceProvider::class,
    CategoryServiceProvider::class,
    ProductServiceProvider::class,
];
