<?php

namespace App\Src\Product\Application\UseCases;

use App\Src\Product\Application\DTOs\CreateProductDTO;
use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;
use App\Src\Product\Domain\Entities\ProductEntity;

class CreateProductUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository
    ) {}

    public function execute(CreateProductDTO $dto): ProductEntity
    {
        return $this->repository->create($dto);
    }
}
