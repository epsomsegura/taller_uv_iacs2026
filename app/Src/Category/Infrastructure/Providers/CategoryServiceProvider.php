<?php

namespace App\Src\Category\Infrastructure\Providers;

use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;
use App\Src\Category\Infrastructure\Repositories\EloquentCategoryRepository;
use Illuminate\Support\ServiceProvider;

class CategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CategoryRepositoryInterface::class,
            EloquentCategoryRepository::class
        );
    }
}
