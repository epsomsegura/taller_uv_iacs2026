<?php

namespace App\Src\Provider\Infrastructure\Providers;

use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;
use App\Src\Provider\Infrastructure\Repositories\EloquentProviderRepository;
use Illuminate\Support\ServiceProvider;

class ProviderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProviderRepositoryInterface::class,
            EloquentProviderRepository::class
        );
    }
}
