<?php

namespace App\Src\Product\Application\UseCases;

use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;

class DeleteProductUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository
    ) {}

    public function execute(int $id): void
    {
        $this->repository->delete($id);
    }
}
