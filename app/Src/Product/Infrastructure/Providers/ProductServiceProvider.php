<?php

namespace App\Src\Product\Infrastructure\Providers;

use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;
use App\Src\Product\Infrastructure\Repositories\EloquentProductRepository;
use Illuminate\Support\ServiceProvider;

class ProductServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );
    }
}
