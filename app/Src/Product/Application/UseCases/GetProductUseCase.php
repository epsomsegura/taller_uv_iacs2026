<?php

namespace App\Src\Product\Application\UseCases;

use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;
use App\Src\Product\Domain\Entities\ProductEntity;

class GetProductUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository
    ) {}

    public function execute(int $id): ProductEntity
    {
        return $this->repository->findById($id);
    }
}
