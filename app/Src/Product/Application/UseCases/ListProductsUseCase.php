<?php

namespace App\Src\Product\Application\UseCases;

use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ListProductsUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository
    ) {}

    public function execute(int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }
}
