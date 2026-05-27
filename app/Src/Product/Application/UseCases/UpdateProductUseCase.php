<?php

namespace App\Src\Product\Application\UseCases;

use App\Src\Product\Application\DTOs\UpdateProductDTO;
use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;
use App\Src\Product\Domain\Entities\ProductEntity;

class UpdateProductUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository
    ) {}

    public function execute(int $id, UpdateProductDTO $dto): ProductEntity
    {
        return $this->repository->update($id, $dto);
    }
}
