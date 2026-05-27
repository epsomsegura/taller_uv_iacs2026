<?php

namespace App\Src\Category\Domain\Contracts;

use App\Src\Category\Application\DTOs\CreateCategoryDTO;
use App\Src\Category\Application\DTOs\UpdateCategoryDTO;
use App\Src\Category\Domain\Entities\CategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): CategoryEntity;

    public function all(): array;

    public function create(CreateCategoryDTO $dto): CategoryEntity;

    public function update(int $id, UpdateCategoryDTO $dto): CategoryEntity;

    public function delete(int $id): void;
}
