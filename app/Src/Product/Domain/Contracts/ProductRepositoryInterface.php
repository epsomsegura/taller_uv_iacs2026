<?php

namespace App\Src\Product\Domain\Contracts;

use App\Src\Product\Application\DTOs\CreateProductDTO;
use App\Src\Product\Application\DTOs\UpdateProductDTO;
use App\Src\Product\Domain\Entities\ProductEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ProductEntity;

    public function create(CreateProductDTO $dto): ProductEntity;

    public function update(int $id, UpdateProductDTO $dto): ProductEntity;

    public function delete(int $id): void;
}
