<?php

namespace App\Src\Provider\Application\UseCases;

use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ListProvidersUseCase
{
    public function __construct(
        private readonly ProviderRepositoryInterface $repository
    ) {}

    public function execute(int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }
}
